<?php

namespace App\Services\Web;

use App\Constants\Approval;
use App\Constants\File;
use App\Constants\ShiftRule;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\ShiftDeletion;
use App\Models\ShiftEmployee;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftDeletionService
{
    public function getShiftDeletions(): JsonResponse
    {
        $shiftDeletions = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->join('shift_deletions', 'shift_deletions.shift_id', '=', 'shifts.id')
            ->join('employees', 'employees.id', '=', 'shift_deletions.employee_id')
            ->leftJoin('files', function ($join) {
                $join->on('files.fileable_id', '=', 'employees.id')
                    ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->where([
                ['companies.id', app('company_id')]
            ])
            ->select(
                'shift_deletions.id',
                'shift_deletions.apply_time as apply_date',
                'shift_deletions.status',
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

        $groupedShiftDeletions = [
            'pending'  => [],
            'approved' => [],
            'rejected' => [],
        ];

        foreach ($shiftDeletions as $shiftDeletion) {
            $status = Approval::STATUS_TEXT[$shiftDeletion->status];

            $shiftDeletion->status = __('translations.approval.status.' . Approval::STATUS_TEXT[$shiftDeletion->status]);
            $shiftDeletion->avatar = $shiftDeletion->avatar ? url('storage/' . $shiftDeletion->avatar) : null;
            $shiftDeletion->apply_date = Carbon::parse($shiftDeletion->apply_date)->format('Y-m-d');
            $shiftDeletion->start_time = Carbon::parse($shiftDeletion->start_time)->format('H:i');
            $shiftDeletion->end_time = Carbon::parse($shiftDeletion->end_time)->format('H:i');

            $groupedShiftDeletions[$status][] = $shiftDeletion;
        }

        return Response::ok($groupedShiftDeletions);
    }

    public function createShiftDeletion(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $shift = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shifts.id', $data['shift_id']],
                    ['employees.id', $data['employee_id']]
                ])
                ->select(
                    'shifts.id as shift_id',
                    'employees.id as employee_id'
                )
                ->first();

            if (!$shift) {
                return Response::fail('Shift not found', 404);
            }

            $shiftDeletion = DB::table('shift_deletions')
                ->where([
                    ['shift_id', $shift->shift_id],
                    ['employee_id', $shift->employee_id],
                    ['status', Approval::STATUS_PENDING]
                ])
                ->exists();

            if ($shiftDeletion) {
                return Response::fail('Duplicate application');
            }

            $data['status'] = Approval::STATUS_PENDING;
            $data['type'] = ShiftRule::SHIFT_MODE_ROTATING;
            $data['apply_time'] = now();

            ShiftDeletion::create($data);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => 'Shift deletion created successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to create shift deletion', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create shift deletion');
        }
    }

    public function getShiftDeletion(string $id): JsonResponse
    {
        $shiftDeletion = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->join('shift_deletions', 'shift_deletions.shift_id', '=', 'shifts.id')
            ->join('employees', 'employees.id', '=', 'shift_deletions.employee_id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('departments', 'departments.id', '=', 'employee_work_details.department_id')
            ->join('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->leftJoin('files', function ($join) {
                $join->on('files.fileable_id', '=', 'employees.id')
                    ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->where([
                ['companies.id', app('company_id')],
                ['shift_deletions.id', $id]
            ])
            ->select(
                'shift_deletions.id',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en"),
                'departments.name_' . app('locale') . ' as department',
                'positions.name_' . app('locale') . ' as position',
                'employees.code',
                'files.file_path as avatar',
                'shops.name_' . app('locale') . ' as shop',
                'shift_deletions.status',
                'shift_deletions.apply_time as apply_date',
                'shift_deletions.apply_remarks',
                'shift_deletions.approved_at',
                'shift_deletions.approved_by',
                'shift_deletions.approved_remarks',
                'shifts.date',
                'shifts.start_time',
                'shifts.end_time'
            )
            ->first();

        if (!$shiftDeletion) {
            throw new NotFoundException('Shift deletion not found');
        }

        $shiftDeletion->status = Approval::STATUS_TEXT[$shiftDeletion->status];
        $shiftDeletion->avatar = $shiftDeletion->avatar ? url('storage/' . $shiftDeletion->avatar) : null;
        $shiftDeletion->apply_date = Carbon::parse($shiftDeletion->apply_date)->format('Y-m-d');
        $shiftDeletion->start_time = Carbon::parse($shiftDeletion->start_time)->format('H:i');
        $shiftDeletion->end_time = Carbon::parse($shiftDeletion->end_time)->format('H:i');

        return Response::ok($shiftDeletion);
    }

    public function approveShiftDeletion(array $data, string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $shiftDeletion = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_deletions', 'shift_deletions.shift_id', '=', 'shifts.id')
                ->join('employees', 'employees.id', '=', 'shift_deletions.employee_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shift_deletions.id', $id],
                ])
                ->select(
                    'shift_deletions.id as shift_deletion_id',
                    'shift_deletions.status',
                    'shifts.id as shift_id',
                    'employees.id as employee_id'
                )
                ->first();

            if (!$shiftDeletion) {
                return Response::fail('Shift deletion not found', 404);
            }

            if ($shiftDeletion->status !== Approval::STATUS_PENDING) {
                return Response::fail('Invalid shift deletion status');
            }

            if ($data['status'] === Approval::STATUS_TEXT[Approval::STATUS_PENDING]) {
                ShiftDeletion::where('id', $shiftDeletion->shift_deletion_id)->update(['approved_remarks' => $data['approved_remarks']]);

                DB::commit();

                return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift deletion updated successfully']);
            }

            $shiftEmployee = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                ->where([
                    ['shifts.id', $shiftDeletion->shift_id],
                    ['shift_employees.employee_id', $shiftDeletion->employee_id]
                ])
                ->select('shift_employees.id')
                ->first();

            if (!$shiftEmployee) {
                return Response::fail('Invalid employee');
            }

            $data['status']      = Approval::STATUS[$data['status']];
            $data['approved_at'] = now()->toDateTimeString();
            $data['approved_by'] = Auth::user()->id;

            if ($data['status'] === Approval::STATUS_APPROVED) {
                ShiftEmployee::where('id', $shiftEmployee->id)->delete();
            }

            ShiftDeletion::where('id', $shiftDeletion->shift_deletion_id)->update($data);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift deletion approved successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to approve shift deletion', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to approve shift deletion');
        }
    }
}
