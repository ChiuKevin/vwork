<?php

namespace App\Services\App;

use App\Constants\Approval;
use App\Helps\Response;
use App\Models\ShiftEmployee;
use App\Models\ShiftSwap;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftSwapManagementService
{
    public function getShiftSwapApplications(array $data): JsonResponse
    {
        $companyId = app('company_id');
        $dateParts = explode('-', $data['date']);
        $year = $dateParts[0];
        $month = $dateParts[1];
        $employeeIds = $data['employee_ids'] ?? [];
        $perPage = $data['per_page'] ?? 10;
        $page = $data['page'] ?? 1;

        $query = DB::table('companies')
            ->join('employees as current_employee', 'current_employee.company_id', '=', 'companies.id')
            ->join('shift_swaps', 'shift_swaps.current_employee_id', '=', 'current_employee.id')
            ->join('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
            ->join('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
            ->join('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
            ->join('employee_work_details as current_employee_work_details', 'current_employee_work_details.employee_id', '=', 'current_employee.id')
            ->join('employee_work_details as target_employee_work_details', 'target_employee_work_details.employee_id', '=', 'target_employee.id')
            ->leftJoin('positions as current_employee_position', 'current_employee_position.id', '=', 'current_employee_work_details.position_id')
            ->leftJoin('positions as target_employee_position', 'target_employee_position.id', '=', 'target_employee_work_details.position_id')
            ->where('companies.id', $companyId)
            ->whereYear('shift_swaps.apply_time', $year)
            ->whereMonth('shift_swaps.apply_time', $month);

        if (!empty($employeeIds)) {
            $query->whereIn('current_employee.id', $employeeIds);
        }

        $records = $query->select(
            'shift_swaps.id',
            'shift_swaps.status',
            'current_shift.date as current_shift_date',
            'current_shift.name as current_shift_name',
            DB::raw("CONCAT(current_employee.first_name_zh, ' ', current_employee.last_name_zh) AS current_employee_name"),
            'current_employee_position.name_' . app('locale') . ' as current_employee_position',
            'target_shift.date as target_shift_date',
            'target_shift.name as target_shift_name',
            DB::raw("CONCAT(target_employee.first_name_zh, ' ', target_employee.last_name_zh) AS target_employee_name"),
            'target_employee_position.name_' . app('locale') . ' as target_employee_position'
        )
            ->orderBy('shift_swaps.apply_time', 'desc')
            ->get()
            ->toArray();

        foreach ($records as $record) {
            $record->status = Approval::STATUS_TEXT[$record->status];
        }

        $total = count($records);
        $totalPages = ceil($total / $perPage);

        $offset = ($page - 1) * $perPage;
        $pagedData = array_slice($records, $offset, $perPage);

        return Response::ok([
            'list'       => $pagedData,
            'pagination' => [
                'page'        => $page,
                'per_page'    => $perPage,
                'total'       => $total,
                'total_pages' => $totalPages
            ]
        ]);
    }

    public function getShiftSwapApplicationDetail(String $id): JsonResponse
    {
        $application = DB::table('companies')
            ->join('employees as current_employee', 'current_employee.company_id', '=', 'companies.id')
            ->join('shift_swaps', 'shift_swaps.current_employee_id', '=', 'current_employee.id')
            ->join('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
            ->join('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
            ->join('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
            ->join('shops as current_shop', 'current_shop.id', '=', 'current_shift.shop_id')
            ->join('shops as target_shop', 'target_shop.id', '=', 'target_shift.shop_id')
            ->join('employee_work_details as current_employee_work_details', 'current_employee_work_details.employee_id', '=', 'current_employee.id')
            ->join('employee_work_details as target_employee_work_details', 'target_employee_work_details.employee_id', '=', 'target_employee.id')
            ->leftJoin('positions as current_employee_position', 'current_employee_position.id', '=', 'current_employee_work_details.position_id')
            ->leftJoin('positions as target_employee_position', 'target_employee_position.id', '=', 'target_employee_work_details.position_id')
            ->join('shift_swap_invitations', 'shift_swap_invitations.shift_swap_id', '=', 'shift_swaps.id')
            ->leftJoin('employees as approver', 'approver.id', '=', 'shift_swaps.approved_by')
            ->where([
                ['companies.id', app('company_id')],
                ['shift_swaps.id', $id],
                ['shift_swap_invitations.status', Approval::STATUS_APPROVED]
            ])
            ->select(
                'shift_swaps.id',
                'shift_swaps.status',
                'shift_swaps.apply_time',
                'shift_swaps.apply_remarks',
                'shift_swaps.approved_at',
                DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approver"),
                'shift_swaps.approved_remarks',
                'shift_swap_invitations.respond_time',
                'current_shop.name_' . app('locale') . ' as current_shop',
                'current_shift.date as current_shift_date',
                'current_shift.name as current_shift_name',
                'current_shift.start_time as current_shift_start_time',
                'current_shift.end_time as current_shift_end_time',
                DB::raw("CONCAT(current_employee.first_name_zh, ' ', current_employee.last_name_zh) AS current_employee_name"),
                'current_employee_position.name_' . app('locale') . ' as current_employee_position',
                'target_shop.id as target_shop_id',
                'target_shop.name_' . app('locale') . ' as target_shop',
                'target_shift.date as target_shift_date',
                'target_shift.name as target_shift_name',
                'target_shift.start_time as target_shift_start_time',
                'target_shift.end_time as target_shift_end_time',
                DB::raw("CONCAT(target_employee.first_name_zh, ' ', target_employee.last_name_zh) AS target_employee_name"),
                'target_employee_position.name_' . app('locale') . ' as target_employee_position'
            )->first();

        if (!$application) {
            return Response::fail('Application not found', 404);
        }

        $targetDate = Carbon::parse($application->target_shift_date);
        $startOfWeek = $targetDate->startOfWeek();
        $endOfWeek = $targetDate->endOfWeek();

        $records = DB::table('shifts')
            ->join('shops', 'shops.id', '=', 'shifts.shop_id')
            ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
            ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->where('shifts.shop_id', $application->target_shop_id)
            ->whereBetween('shifts.date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->select(
                'shops.name_' . app('locale') . ' as shop_name',
                'shifts.id as shift_id',
                'shifts.name as shift_name',
                'shifts.date',
                'shifts.start_time',
                'shifts.end_time',
                'shifts.suggested_people',
                'employees.id as employee_id',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) as employee_name"),
                'positions.name_' . app('locale') . ' as position'
            )
            ->get();

        $groupedRecords = $records->groupBy('shift_id')->map(fn($group) => [
            'shop_name'        => $group->first()->shop_name,
            'shift_id'         => $group->first()->shift_id,
            'shift_name'       => $group->first()->shift_name,
            'date'             => $group->first()->date,
            'start_time'       => Carbon::parse($group->first()->start_time)->format('H:i'),
            'end_time'         => Carbon::parse($group->first()->end_time)->format('H:i'),
            'current_people'   => $group->count(),
            'suggested_people' => $group->first()->suggested_people,
            'employees'        => $group->map(fn($item) => [
                'id'           => $item->employee_id,
                'name'         => $item->employee_name,
                'position'     => $item->position,
                'hours'  => 0,
            ])->values()->toArray()
        ])->values()->toArray();

        foreach ($groupedRecords as &$shift) {
            foreach ($shift['employees'] as &$employee) {
                $employeeId = $employee['id'];
                $employeeShifts = $records->filter(fn($record) => $record->employee_id == $employeeId);
                $totalHours = 0;

                foreach ($employeeShifts as $shiftRecord) {
                    $startTime = Carbon::parse($shiftRecord->start_time);
                    $endTime = Carbon::parse($shiftRecord->end_time);
                    $totalHours += $startTime->diffInHours($endTime) + ($startTime->diffInMinutes($endTime) % 60) / 60;
                }

                $employee['hours'] = number_format($totalHours, 2);
            }
        }

        $application->status = Approval::STATUS_TEXT[$application->status];
        $application->current_shift_start_time = Carbon::parse($application->current_shift_start_time)->format('H:i');
        $application->current_shift_end_time   = Carbon::parse($application->current_shift_end_time)->format('H:i');
        $application->target_shift_start_time  = Carbon::parse($application->target_shift_start_time)->format('H:i');
        $application->target_shift_end_time    = Carbon::parse($application->target_shift_end_time)->format('H:i');
        $application->shift_details            = $groupedRecords;

        return Response::ok($application);
    }

    public function approveShiftSwapApplication(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $shiftSwap = DB::table('companies')
                ->join('employees as current_employee', 'current_employee.company_id', '=', 'companies.id')
                ->join('shift_swaps', 'shift_swaps.current_employee_id', '=', 'current_employee.id')
                ->join('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
                ->join('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
                ->join('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shift_swaps.id', $data['id']],
                    ['shift_swaps.status', Approval::STATUS_PENDING]
                ])
                ->select(
                    'shift_swaps.id',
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

            if ($data['action'] === 'reject') {
                ShiftSwap::where('id', $shiftSwap->id)
                    ->update([
                        'status'           => Approval::STATUS_REJECTED,
                        'approved_at'      => now(),
                        'approved_by'      => auth()->id(),
                        'approved_remarks' => $data['approved_remarks']
                    ]);
            } elseif ($data['action'] === 'accept') {
                ShiftEmployee::whereIn('shift_id', [$shiftSwap->current_shift_id, $shiftSwap->target_shift_id])
                    ->whereIn('employee_id', [$shiftSwap->current_employee_id, $shiftSwap->target_employee_id])
                    ->delete();

                ShiftEmployee::create([
                    'shift_id'    => $shiftSwap->target_shift_id,
                    'employee_id' => $shiftSwap->current_employee_id
                ]);

                ShiftEmployee::create([
                    'shift_id'    => $shiftSwap->current_shift_id,
                    'employee_id' => $shiftSwap->target_employee_id
                ]);

                ShiftSwap::where('id', $shiftSwap->id)
                    ->update([
                        'status'           => Approval::STATUS_APPROVED,
                        'approved_at'      => now(),
                        'approved_by'      => auth()->id(),
                        'approved_remarks' => $data['approved_remarks']
                    ]);
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift swap approved successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to approve shift swap', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to approve shift swap');
        }
    }
}
