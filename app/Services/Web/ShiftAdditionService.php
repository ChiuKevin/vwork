<?php

namespace App\Services\Web;

use App\Constants\Approval;
use App\Constants\File;
use App\Constants\ShiftRule;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\ShiftAddition;
use App\Models\ShiftEmployee;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftAdditionService
{
    public function getShiftAdditions(): JsonResponse
    {
        $shiftAdditions = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->join('shift_additions', 'shift_additions.shift_id', '=', 'shifts.id')
            ->join('employees', 'employees.id', '=', 'shift_additions.employee_id')
            ->leftJoin('files', function ($join) {
                $join->on('files.fileable_id', '=', 'employees.id')
                    ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->where([
                ['companies.id', app('company_id')]
            ])
            ->select(
                'shift_additions.id',
                'shift_additions.apply_time as apply_date',
                'shift_additions.status',
                'shops.name_' . app('locale') . ' as shop_name',
                'employees.code',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en"),
                'files.file_path as avatar',
                'shifts.name',
                'shifts.date',
                'shifts.start_time',
                'shifts.end_time'
            )
            ->get();

        $groupedShiftAdditions = [
            'pending'  => [],
            'approved' => [],
            'rejected' => [],
        ];

        foreach ($shiftAdditions as $shiftAddition) {
            $status = Approval::STATUS_TEXT[$shiftAddition->status];

            $shiftAddition->status = __('translations.approval.status.' . Approval::STATUS_TEXT[$shiftAddition->status]);
            $shiftAddition->avatar = $shiftAddition->avatar ? url('storage/' . $shiftAddition->avatar) : null;
            $shiftAddition->apply_date = Carbon::parse($shiftAddition->apply_date)->format('Y-m-d');
            $shiftAddition->start_time = Carbon::parse($shiftAddition->start_time)->format('H:i');
            $shiftAddition->end_time = Carbon::parse($shiftAddition->end_time)->format('H:i');

            $groupedShiftAdditions[$status][] = $shiftAddition;
        }

        return Response::ok($groupedShiftAdditions);
    }

    public function createShiftAddition(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $shift = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shifts.id', $data['shift_id']]
                ])
                ->select(
                    'shifts.id',
                    'shifts.shop_id',
                    'shifts.start_time',
                    'shifts.end_time'
                )
                ->first();

            if (!$shift) {
                return Response::fail('Shift not found', 404);
            }

            $shiftTime = DB::table('shift_times')
                ->where([
                    ['company_id', app('company_id')],
                    ['start_time', $shift->start_time],
                    ['end_time', $shift->end_time]
                ])->first();

            if (!$shiftTime) {
                return Response::fail('Invalid shift time');
            }

            $employee = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('employee_work_locations', 'employee_work_locations.shop_id', '=', 'shops.id')
                ->join('employees', 'employees.id', '=', 'employee_work_locations.employee_id')
                ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shops.id', $shift->shop_id],
                    ['employees.id', $data['employee_id']],
                    ['employee_shift_times.shift_time_id', $shiftTime->id]
                ])
                ->select('employees.id')
                ->first();

            if (!$employee) {
                return Response::fail('Invalid employee');
            }

            $exists = DB::table('shift_employees')
                ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
                ->where([
                    ['shift_employees.shift_id', $shift->id],
                    ['shift_employees.employee_id', $employee->id],
                ])
                ->exists();

            if ($exists) {
                return Response::fail('Employee is already in the shift');
            }

            $shiftAddition = DB::table('shift_additions')
                ->where([
                    ['shift_id', $shift->id],
                    ['employee_id', $employee->id],
                    ['status', Approval::STATUS_PENDING]
                ])
                ->exists();

            if ($shiftAddition) {
                return Response::fail('Duplicate application');
            }

            $data['status'] = Approval::STATUS_PENDING;
            $data['type'] = ShiftRule::SHIFT_MODE_ROTATING;
            $data['apply_time'] = now();

            ShiftAddition::create($data);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => 'Shift addition created successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to create shift addition', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create shift addition');
        }
    }

    public function getShiftAddition(string $id): JsonResponse
    {
        $shiftAddition = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->join('shift_additions', 'shift_additions.shift_id', '=', 'shifts.id')
            ->join('employees', 'employees.id', '=', 'shift_additions.employee_id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('departments', 'departments.id', '=', 'employee_work_details.department_id')
            ->join('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->leftJoin('files', function ($join) {
                $join->on('files.fileable_id', '=', 'employees.id')
                    ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->where([
                ['companies.id', app('company_id')],
                ['shift_additions.id', $id]
            ])
            ->select(
                'shift_additions.id',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en"),
                'departments.name_' . app('locale') . ' as department',
                'positions.name_' . app('locale') . ' as position',
                'employees.code',
                'files.file_path as avatar',
                'shops.name_' . app('locale') . ' as shop',
                'shift_additions.status',
                'shift_additions.apply_time as apply_date',
                'shift_additions.apply_remarks',
                'shift_additions.approved_at',
                'shift_additions.approved_by',
                'shift_additions.approved_remarks',
                'shifts.date',
                'shifts.start_time',
                'shifts.end_time'
            )
            ->first();

        if (!$shiftAddition) {
            throw new NotFoundException('Shift addition not found');
        }

        $shiftAddition->status = Approval::STATUS_TEXT[$shiftAddition->status];
        $shiftAddition->avatar = $shiftAddition->avatar ? url('storage/' . $shiftAddition->avatar) : null;
        $shiftAddition->apply_date = Carbon::parse($shiftAddition->apply_date)->format('Y-m-d');
        $shiftAddition->start_time = Carbon::parse($shiftAddition->start_time)->format('H:i');
        $shiftAddition->end_time = Carbon::parse($shiftAddition->end_time)->format('H:i');

        return Response::ok($shiftAddition);
    }

    public function approveShiftAddition(array $data, string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $shiftAddition = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_additions', 'shift_additions.shift_id', '=', 'shifts.id')
                ->join('employees', 'employees.id', '=', 'shift_additions.employee_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shift_additions.id', $id]
                ])
                ->select(
                    'shift_additions.id as shift_addition_id',
                    'shift_additions.status',
                    'shifts.id as shift_id',
                    'employees.id as employee_id'
                )
                ->first();

            if (!$shiftAddition) {
                return Response::fail('Shift addition not found', 404);
            }

            if ($shiftAddition->status !== Approval::STATUS_PENDING) {
                return Response::fail('Invalid shift addition status');
            }

            if ($data['status'] === Approval::STATUS_TEXT[Approval::STATUS_PENDING]) {
                ShiftAddition::where('id', $shiftAddition->shift_addition_id)->update(['approved_remarks' => $data['approved_remarks']]);

                DB::commit();

                return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift addition updated successfully']);
            }

            $shiftEmployee = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                ->where([
                    ['shifts.id', $shiftAddition->shift_id],
                    ['shift_employees.employee_id', $shiftAddition->employee_id]
                ])
                ->first();

            if ($shiftEmployee) {
                return Response::fail('Duplicate employee');
            }

            $data['status']      = Approval::STATUS[$data['status']];
            $data['approved_at'] = now()->toDateTimeString();
            $data['approved_by'] = Auth::user()->id;

            if ($data['status'] === Approval::STATUS_APPROVED) {
                $insert = [
                    'shift_id'    => $shiftAddition->shift_id,
                    'employee_id' => $shiftAddition->employee_id
                ];

                ShiftEmployee::insert($insert);
            }

            ShiftAddition::where('id', $shiftAddition->shift_addition_id)->update($data);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift addition approved successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to approve shift addition', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to approve shift addition');
        }
    }
}
