<?php

namespace App\Services\Web;

use App\Constants\Approval;
use App\Constants\File;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\ShiftSwap;
use App\Models\ShiftEmployee;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftSwapService
{
    public function getShiftSwaps(): JsonResponse
    {
        $shiftSwaps = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shift_swaps', 'shift_swaps.shop_id', '=', 'shops.id')
            ->join('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
            ->join('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
            ->join('employees as current_employee', 'current_employee.id', '=', 'shift_swaps.current_employee_id')
            ->leftJoin('files as current_employee_files', function ($join) {
                $join->on('current_employee_files.fileable_id', '=', 'current_employee.id')
                    ->where('current_employee_files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->join('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
            ->leftJoin('files as target_employee_files', function ($join) {
                $join->on('target_employee_files.fileable_id', '=', 'target_employee.id')
                    ->where('target_employee_files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->where([
                ['companies.id', app('company_id')]
            ])
            ->select(
                'shift_swaps.id',
                'shift_swaps.apply_time as apply_date',
                'shift_swaps.status',
                'shops.name_' . app('locale') . ' as shop_name',
                'current_employee.code as current_employee_code',
                'target_employee.code as target_employee_code',
                DB::raw("CONCAT(current_employee.first_name_zh, ' ', current_employee.last_name_zh) AS current_employee_name_zh"),
                DB::raw("CONCAT(current_employee.first_name_en, ' ', current_employee.last_name_en) AS current_employee_name_en"),
                DB::raw("CONCAT(target_employee.first_name_zh, ' ', target_employee.last_name_zh) AS target_employee_name_zh"),
                DB::raw("CONCAT(target_employee.first_name_en, ' ', target_employee.last_name_en) AS target_employee_name_en"),
                'current_employee_files.file_path as current_employee_avatar',
                'target_employee_files.file_path as target_employee_avatar',
                'current_shift.name as current_shift_name',
                'target_shift.name as target_shift_name',
                'current_shift.date as current_shift_date',
                'target_shift.date as target_shift_date',
            )
            ->get();

        $groupedShiftSwaps = [
            'pending'  => [],
            'approved' => [],
            'rejected' => [],
        ];

        foreach ($shiftSwaps as $shiftSwap) {
            $status = Approval::STATUS_TEXT[$shiftSwap->status];

            $shiftSwap->status = __('translations.approval.status.' . Approval::STATUS_TEXT[$shiftSwap->status]);
            $shiftSwap->current_employee_avatar = $shiftSwap->current_employee_avatar ? url('storage/' . $shiftSwap->current_employee_avatar) : null;
            $shiftSwap->target_employee_avatar = $shiftSwap->target_employee_avatar ? url('storage/' . $shiftSwap->target_employee_avatar) : null;
            $shiftSwap->apply_date = Carbon::parse($shiftSwap->apply_date)->format('Y-m-d');

            $groupedShiftSwaps[$status][] = $shiftSwap;
        }

        return Response::ok($groupedShiftSwaps);
    }

    public function getShiftSwap(string $id): JsonResponse
    {
        $shiftSwap = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shift_swaps', 'shift_swaps.shop_id', '=', 'shops.id')
            ->join('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
            ->join('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
            ->join('employees as current_employee', 'current_employee.id', '=', 'shift_swaps.current_employee_id')
            ->leftJoin('files as current_employee_files', function ($join) {
                $join->on('current_employee_files.fileable_id', '=', 'current_employee.id')
                    ->where('current_employee_files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->join('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
            ->leftJoin('files as target_employee_files', function ($join) {
                $join->on('target_employee_files.fileable_id', '=', 'target_employee.id')
                    ->where('target_employee_files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->join('employee_work_details as current_employee_work_detail', 'current_employee_work_detail.employee_id', '=', 'current_employee.id')
            ->join('employee_work_details as target_employee_work_detail', 'target_employee_work_detail.employee_id', '=', 'target_employee.id')
            ->join('departments as current_employee_department', 'current_employee_department.id', '=', 'current_employee_work_detail.department_id')
            ->join('departments as target_employee_department', 'target_employee_department.id', '=', 'target_employee_work_detail.department_id')
            ->join('positions as current_employee_position', 'current_employee_position.id', '=', 'current_employee_work_detail.position_id')
            ->join('positions as target_employee_position', 'target_employee_position.id', '=', 'target_employee_work_detail.position_id')
            ->where([
                ['companies.id', app('company_id')],
                ['shift_swaps.id', $id]
            ])
            ->select(
                'shift_swaps.id',
                'shift_swaps.status',
                'shift_swaps.apply_time as apply_date',
                'shift_swaps.apply_remarks',
                'shift_swaps.approved_at',
                'shift_swaps.approved_by',
                'shift_swaps.approved_remarks',
                'shops.name_' . app('locale') . ' as shop',
                DB::raw("CONCAT(current_employee.first_name_zh, ' ', current_employee.last_name_zh) AS current_employee_name_zh"),
                DB::raw("CONCAT(current_employee.first_name_en, ' ', current_employee.last_name_en) AS current_employee_name_en"),
                'current_employee_department.name_' . app('locale') . ' as current_employee_department',
                'current_employee_position.name_' . app('locale') . ' as current_employee_position',
                'current_employee.code as current_employee_code',
                'current_employee_files.file_path as current_employee_avatar',
                DB::raw("CONCAT(target_employee.first_name_zh, ' ', target_employee.last_name_zh) AS target_employee_name_zh"),
                DB::raw("CONCAT(target_employee.first_name_en, ' ', target_employee.last_name_en) AS target_employee_name_en"),
                'target_employee_department.name_' . app('locale') . ' as target_employee_department',
                'target_employee_position.name_' . app('locale') . ' as target_employee_position',
                'target_employee.code as target_employee_code',
                'target_employee_files.file_path as target_employee_avatar',
                'current_shift.date as current_shift_date',
                'current_shift.name as current_shift_name',
                'current_shift.start_time as current_shift_start_time',
                'current_shift.end_time as current_shift_end_time',
                'target_shift.date as target_shift_date',
                'target_shift.name as target_shift_name',
                'target_shift.start_time as target_shift_start_time',
                'target_shift.end_time as target_shift_end_time',
            )
            ->first();

        if (!$shiftSwap) {
            throw new NotFoundException('Shift swap not found');
        }

        $shiftTimes = DB::table('shift_times')
            ->where('company_id', app('company_id'))
            ->pluck('id', 'name')
            ->toArray();

        $shiftSwap->status = Approval::STATUS_TEXT[$shiftSwap->status];
        $shiftSwap->apply_date = Carbon::parse($shiftSwap->apply_date)->format('Y-m-d');
        $shiftSwap->current_employee_avatar = $shiftSwap->current_employee_avatar ? url('storage/' . $shiftSwap->current_employee_avatar) : null;
        $shiftSwap->target_employee_avatar = $shiftSwap->target_employee_avatar ? url('storage/' . $shiftSwap->target_employee_avatar) : null;
        $shiftSwap->current_shift_time_id = $shiftTimes[$shiftSwap->current_shift_name];
        $shiftSwap->current_shift_start_time = Carbon::parse($shiftSwap->current_shift_start_time)->format('H:i');
        $shiftSwap->current_shift_end_time = Carbon::parse($shiftSwap->current_shift_end_time)->format('H:i');
        $shiftSwap->target_shift_time_id = $shiftTimes[$shiftSwap->target_shift_name];
        $shiftSwap->target_shift_start_time = Carbon::parse($shiftSwap->target_shift_start_time)->format('H:i');
        $shiftSwap->target_shift_end_time = Carbon::parse($shiftSwap->target_shift_end_time)->format('H:i');
        $shiftSwap->current_shift_type = Carbon::parse($shiftSwap->current_shift_date)->isWeekend() ? '週末' : '工作日';
        $shiftSwap->target_shift_type = Carbon::parse($shiftSwap->target_shift_date)->isWeekend() ? '週末' : '工作日';

        return Response::ok($shiftSwap);
    }

    public function approveShiftSwap(array $data, string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $shiftSwap = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shift_swaps', 'shift_swaps.shop_id', '=', 'shops.id')
                ->join('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
                ->join('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
                ->join('employees as current_employee', 'current_employee.id', '=', 'shift_swaps.current_employee_id')
                ->join('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shift_swaps.id', $id],
                ])
                ->select(
                    'shift_swaps.id as shift_swap_id',
                    'shift_swaps.status',
                    'current_shift.id as current_shift_id',
                    'current_employee.id as current_employee_id',
                    'target_shift.id as target_shift_id',
                    'target_employee.id as target_employee_id'
                )
                ->first();

            if (!$shiftSwap) {
                return Response::fail('Shift swap not found', 404);
            }

            if ($shiftSwap->status !== Approval::STATUS_PENDING) {
                return Response::fail('Invalid shift swap status');
            }

            if ($data['status'] === Approval::STATUS_TEXT[Approval::STATUS_PENDING]) {
                ShiftSwap::where('id', $shiftSwap->shift_swap_id)->update(['approved_remarks' => $data['approved_remarks']]);

                DB::commit();

                return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift swap updated successfully']);
            }

            $currentShiftEmployee = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shifts.id', $shiftSwap->current_shift_id],
                    ['shift_employees.employee_id', $shiftSwap->current_employee_id]
                ])
                ->select('shift_employees.id')
                ->first();

            if (!$currentShiftEmployee) {
                return Response::fail('Invalid current employee');
            }

            $targetShiftEmployee = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shifts.id', $shiftSwap->target_shift_id],
                    ['shift_employees.employee_id', $shiftSwap->target_employee_id]
                ])
                ->select('shift_employees.id')
                ->first();

            if (!$targetShiftEmployee) {
                return Response::fail('Invalid target employee');
            }

            $data['status']      = Approval::STATUS[$data['status']];
            $data['approved_at'] = now()->toDateTimeString();
            $data['approved_by'] = Auth::user()->id;

            if ($data['status'] === Approval::STATUS_APPROVED) {
                ShiftEmployee::where('id', $currentShiftEmployee->id)->update([
                    'employee_id' => $shiftSwap->target_employee_id
                ]);

                ShiftEmployee::where('id', $targetShiftEmployee->id)->update([
                    'employee_id' => $shiftSwap->current_employee_id
                ]);
            }

            ShiftSwap::where('id', $shiftSwap->shift_swap_id)->update($data);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift swap approved successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to approve shift swap', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to approve shift swap');
        }
    }
}
