<?php

namespace App\Services\Web;

use App\Constants\File;
use App\Constants\ShiftRule;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\User;
use App\Services\App\MailService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AuthService
{
    public function getUserInfo(): JsonResponse
    {
        $employee = DB::table('users')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->join('shops', 'shops.id', '=', 'employee_work_locations.shop_id')
            ->join('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->join('companies', 'companies.id', '=', 'employees.company_id')
            ->leftJoin('files', function ($join) {
                $join->on('files.fileable_id', '=', 'employees.id')
                    ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->where([
                ['users.id', auth()->user()->id],
                ['employee_work_locations.is_primary', 1]
            ])
            ->select(
                'employees.id',
                'employees.code',
                'files.file_path as avatar',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en"),
                'companies.id as company_id',
                'companies.name_' . app('locale') . ' as company',
                'shops.name_' . app('locale') . ' as shop',
                'positions.name_' . app('locale') . ' as position',
                'employee_work_details.employment_mode',
                'employee_work_details.shift_mode',
            )
            ->first();

        if (!$employee) {
            throw new NotFoundException('Employee not found');
        }

        $workShops = DB::table('employees')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->join('shops', 'shops.id', '=', 'employee_work_locations.shop_id')
            ->where([['employees.id', $employee->id]])
            ->select(
                'shops.id',
                'shops.name_' . app('locale') . ' as name'
            )
            ->get();

        $shiftTimes = DB::table('employee_shift_times')
            ->join('shift_times', 'shift_times.id', '=', 'employee_shift_times.shift_time_id')
            ->where([['employee_shift_times.employee_id', $employee->id]])
            ->select(
                'shift_times.id',
                'shift_times.name',
                'shift_times.start_time',
                'shift_times.end_time'
            )
            ->get()
            ->map(function ($shift) {
                $shift->start_time = Carbon::parse($shift->start_time)->format('H:i');
                $shift->end_time = Carbon::parse($shift->end_time)->format('H:i');
                return $shift;
            });

        $employee->avatar = $employee->avatar ? url('storage/' . $employee->avatar) : '';
        $employee->employment_mode = ShiftRule::EMPLOYMENT_MODE_TEXT[$employee->employment_mode];
        $employee->shift_mode = ShiftRule::SHIFT_MODE_TEXT[$employee->shift_mode];
        $employee->work_shops = $workShops;
        $employee->shift_times = $shiftTimes;

        if (auth()->user()->hasRole('Admin')) {
            $shopEmployees = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('employee_work_locations', 'employee_work_locations.shop_id', '=', 'shops.id')
                ->join('employees', 'employees.id', '=', 'employee_work_locations.employee_id')
                ->where([
                    ['companies.id', $employee->company_id]
                ])
                ->whereIn('shops.id', $workShops->pluck('id'))
                ->select(
                    'employees.id',
                    'employees.first_name_zh',
                    'employees.last_name_zh',
                    'shops.id as shop_id',
                    'shops.name_' . app('locale') . ' as shop_name'
                )
                ->get()
                ->groupBy('shop_id')
                ->map(function ($group, $shopId) {
                    return [
                        'id'        => $shopId,
                        'name'      => $group->first()->shop_name,
                        'employees' => $group->map(function ($item) {
                            return [
                                'id'   => $item->id,
                                'name' => $item->first_name_zh . ' ' . $item->last_name_zh,
                            ];
                        })
                    ];
                })
                ->values();

            $employee->shop_employees = $shopEmployees;
        }

        return Response::ok($employee);
    }

    public function sendResetCode(array $data): JsonResponse
    {
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $data['email']],
            ['token' => md5($code), 'created_at' => now()]
        );

        $blade = view("emails.reset_password", ['code' => $code])->render();

        $mailService = new MailService();

        return $mailService->sendMail($data['email'], '您的密碼重設驗證碼', $blade);
    }

    public function verifyResetCode(array $data): JsonResponse
    {
        $reset = DB::table('password_reset_tokens')
            ->where('email', $data['email'])
            ->where('token', md5($data['code']))
            ->first();

        if (!$reset || now()->diffInMinutes($reset->created_at) > 15) {
            return response::fail('驗證碼無效或已過期');
        }

        // 找到使用者
        $user = User::where('email', $data['email'])->first();
        if (!$user) {
            response::fail('使用者不存在');
        }

        // 清除驗證碼記錄
        DB::table('password_reset_tokens')
            ->where('email', $data['email'])
            ->where('token', md5($data['code']))
            ->delete();

        $token = auth()->login($user);

        return Response::ok([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth()->factory()->getTTL() * 60
        ]);
    }
}
