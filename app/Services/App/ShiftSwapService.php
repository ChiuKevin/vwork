<?php

namespace App\Services\App;

use App\Constants\Approval;
use App\Helps\Response;
use App\Models\Employee;
use App\Models\ShiftSwap;
use App\Models\ShiftSwapInvitation;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftSwapService
{
    public function getShiftSwapApplications(array $data): JsonResponse
    {
        $employee = DB::table('users')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->join('companies', 'companies.id', '=', 'employees.company_id')
            ->where([
                ['companies.id', app('company_id')],
                ['employees.user_id', Auth::id()]
            ])
            ->select(
                'employees.id',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en"),
                'positions.name_' . app('locale') . ' as position',
            )
            ->first();

        if (!$employee) {
            return Response::fail('Employee not found', 404);
        }

        $dateParts = explode('-', $data['date']);
        $year = $dateParts[0];
        $month = $dateParts[1];
        $perPage = $data['per_page'] ?? 10;
        $page = $data['page'] ?? 1;

        $applications = $invitations = [];

        if (in_array('application', $data['type'])) {
            $applications = DB::table('shift_swaps')
                ->join('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
                ->leftJoin('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
                ->leftJoin('employees as current_employee', 'current_employee.id', '=', 'shift_swaps.current_employee_id')
                ->leftJoin(
                    'employee_work_details as current_employee_work_details',
                    'current_employee_work_details.employee_id',
                    '=',
                    'current_employee.id'
                )
                ->leftJoin(
                    'positions as current_employee_position',
                    'current_employee_position.id',
                    '=',
                    'current_employee_work_details.position_id'
                )
                ->leftJoin('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
                ->leftJoin(
                    'employee_work_details as target_employee_work_details',
                    'target_employee_work_details.employee_id',
                    '=',
                    'target_employee.id'
                )
                ->leftJoin(
                    'positions as target_employee_position',
                    'target_employee_position.id',
                    '=',
                    'target_employee_work_details.position_id'
                )
                ->leftJoin('shift_swap_invitations', function ($join) {
                    $join->on('shift_swap_invitations.shift_swap_id', '=', 'shift_swaps.id')
                        ->where('shift_swaps.status', '=', Approval::STATUS_AWAITING_REPLY);
                })
                ->leftJoin('employees as invitation_employee', 'invitation_employee.id', '=', 'shift_swap_invitations.employee_id')
                ->leftJoin(
                    'employee_work_details as invitation_employee_work_details',
                    'invitation_employee_work_details.employee_id',
                    '=',
                    'invitation_employee.id'
                )
                ->leftJoin(
                    'positions as invitation_employee_position',
                    'invitation_employee_position.id',
                    '=',
                    'invitation_employee_work_details.position_id'
                )
                ->where([
                    ['shift_swaps.current_employee_id', $employee->id]
                ])
                ->whereYear('shift_swaps.apply_time', $year)
                ->whereMonth('shift_swaps.apply_time', $month)
                ->select(
                    'shift_swaps.id',
                    'shift_swaps.status',
                    'shift_swaps.apply_time',
                    DB::raw("'application' as type"),
                    'current_shift.date as current_shift_date',
                    'current_shift.name as current_shift_name',
                    DB::raw("CONCAT(current_employee.first_name_zh, ' ', current_employee.last_name_zh) AS current_employee_name_zh"),
                    DB::raw("CONCAT(current_employee.first_name_en, ' ', current_employee.last_name_en) AS current_employee_name_en"),
                    'current_employee_position.name_' . app('locale') . ' as current_employee_position',
                    'target_shift.date as target_shift_date',
                    'target_shift.name as target_shift_name',
                    DB::raw("CONCAT(target_employee.first_name_zh, ' ', target_employee.last_name_zh) AS target_employee_name_zh"),
                    DB::raw("CONCAT(target_employee.first_name_en, ' ', target_employee.last_name_en) AS target_employee_name_en"),
                    'target_employee_position.name_' . app('locale') . ' as target_employee_position',
                    DB::raw("
                    GROUP_CONCAT(DISTINCT CONCAT(
                        invitation_employee.id, '|',
                        invitation_employee.first_name_zh, ' ', invitation_employee.last_name_zh, '|',
                        invitation_employee_position.name_" . app('locale') . "
                    ) SEPARATOR ',') as target_employees
                ")
                )
                ->groupBy(
                    'shift_swaps.id',
                    'shift_swaps.status',
                    'shift_swaps.apply_time',
                    'current_shift.date',
                    'current_shift.name',
                    'current_employee.first_name_zh',
                    'current_employee.last_name_zh',
                    'current_employee.first_name_en',
                    'current_employee.last_name_en',
                    'current_employee_position.name_' . app('locale'),
                    'target_shift.date',
                    'target_shift.name',
                    'target_employee.first_name_zh',
                    'target_employee.last_name_zh',
                    'target_employee.first_name_en',
                    'target_employee.last_name_en',
                    'target_employee_position.name_' . app('locale')
                )
                ->orderBy('shift_swaps.apply_time', 'desc')
                ->get()
                ->map(function ($item) {
                    if ($item->status === Approval::STATUS_AWAITING_REPLY) {
                        $item->target_employees = collect(explode(',', $item->target_employees ?? ''))
                            ->filter()
                            ->map(function ($entry) {
                                [$id, $name, $position] = explode('|', $entry);
                                return [
                                    'id'       => $id,
                                    'name'     => $name,
                                    'position' => $position,
                                ];
                            })
                            ->toArray();
                    } else {
                        unset($item->target_employees);
                    }

                    return $item;
                })
                ->toArray();
        }

        if (in_array('invitation', $data['type'])) {
            $invitations = DB::table('shift_swap_invitations')
                ->join('shift_swaps', 'shift_swaps.id', '=', 'shift_swap_invitations.shift_swap_id')
                ->leftJoin('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
                ->leftJoin('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
                ->leftJoin('employees as current_employee', 'current_employee.id', '=', 'shift_swaps.current_employee_id')
                ->leftJoin(
                    'employee_work_details as current_employee_work_details',
                    'current_employee_work_details.employee_id',
                    '=',
                    'current_employee.id'
                )
                ->leftJoin(
                    'positions as current_employee_position',
                    'current_employee_position.id',
                    '=',
                    'current_employee_work_details.position_id'
                )
                ->where([['shift_swap_invitations.employee_id', $employee->id]])
                ->whereYear('shift_swaps.apply_time', $year)
                ->whereMonth('shift_swaps.apply_time', $month)
                ->select(
                    'shift_swaps.id',
                    'shift_swaps.status',
                    'shift_swaps.apply_time',
                    DB::raw("'invitation' as type"),
                    'current_shift.date as current_shift_date',
                    'current_shift.name as current_shift_name',
                    DB::raw("CONCAT(current_employee.first_name_zh, ' ', current_employee.last_name_zh) AS current_employee_name_zh"),
                    DB::raw("CONCAT(current_employee.first_name_en, ' ', current_employee.last_name_en) AS current_employee_name_en"),
                    'current_employee_position.name_' . app('locale') . ' as current_employee_position',
                    'target_shift.date as target_shift_date',
                    'target_shift.name as target_shift_name',
                )
                ->orderBy('shift_swaps.apply_time', 'desc')
                ->get()
                ->toArray();

            foreach ($invitations as &$invitation) {
                $invitation->target_employee_name_zh  = $employee->name_zh;
                $invitation->target_employee_name_en  = $employee->name_en;
                $invitation->target_employee_position = $employee->position;
            }
        }

        $records = array_merge($applications, $invitations);

        usort($records, function ($a, $b) {
            return strtotime($b->apply_time) <=> strtotime($a->apply_time);
        });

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

    public function getShiftSwapApplicationDetail(array $data): JsonResponse
    {
        $employee =  DB::table('users')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->join('companies', 'companies.id', '=', 'employees.company_id')
            ->where([
                ['companies.id', app('company_id')],
                ['employees.user_id', Auth::id()]
            ])
            ->select('employees.id')
            ->first();

        if (!$employee) {
            return Response::fail('Employee not found', 404);
        }

        if ($data['type'] === 'application') {
            $detail = DB::table('shift_swaps')
                ->leftJoin('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
                ->leftJoin('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
                ->leftJoin('shops as current_shop', 'current_shop.id', '=', 'current_shift.shop_id')
                ->leftJoin('shops as target_shop', 'target_shop.id', '=', 'target_shift.shop_id')
                ->leftJoin('employees as current_employee', 'current_employee.id', '=', 'shift_swaps.current_employee_id')
                ->leftJoin(
                    'employee_work_details as current_employee_work_details',
                    'current_employee_work_details.employee_id',
                    '=',
                    'current_employee.id'
                )
                ->leftJoin(
                    'positions as current_employee_position',
                    'current_employee_position.id',
                    '=',
                    'current_employee_work_details.position_id'
                )
                ->leftJoin('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
                ->leftJoin(
                    'employee_work_details as target_employee_work_details',
                    'target_employee_work_details.employee_id',
                    '=',
                    'target_employee.id'
                )
                ->leftJoin(
                    'positions as target_employee_position',
                    'target_employee_position.id',
                    '=',
                    'target_employee_work_details.position_id'
                )
                ->leftJoin('employees as approver', 'approver.id', '=', 'shift_swaps.approved_by')
                ->where([
                    ['shift_swaps.id', $data['id']],
                    ['shift_swaps.current_employee_id', $employee->id]
                ])
                ->select(
                    'shift_swaps.id',
                    'shift_swaps.status',
                    'shift_swaps.apply_time',
                    'shift_swaps.apply_remarks',
                    'shift_swaps.approved_at',
                    DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                    'shift_swaps.approved_remarks',
                    'current_shop.name_' . app('locale') . ' as current_shop_name',
                    'current_shift.date as current_shift_date',
                    'current_shift.start_time as current_shift_start_time',
                    'current_shift.end_time as current_shift_end_time',
                    DB::raw("CONCAT(current_employee.first_name_zh, ' ', current_employee.last_name_zh) AS current_employee_name_zh"),
                    DB::raw("CONCAT(current_employee.first_name_en, ' ', current_employee.last_name_en) AS current_employee_name_en"),
                    'current_employee_position.name_' . app('locale') . ' as current_employee_position',
                    'target_shop.name_' . app('locale') . ' as target_shop_name',
                    'target_shift.date as target_shift_date',
                    'target_shift.start_time as target_shift_start_time',
                    'target_shift.end_time as target_shift_end_time',
                    DB::raw("CONCAT(target_employee.first_name_zh, ' ', target_employee.last_name_zh) AS target_employee_name_zh"),
                    DB::raw("CONCAT(target_employee.first_name_en, ' ', target_employee.last_name_en) AS target_employee_name_en"),
                    'target_employee_position.name_' . app('locale') . ' as target_employee_position',
                )
                ->first();
        }

        if ($data['type'] === 'invitation') {
            $detail = DB::table('shift_swaps')
                ->leftJoin('shift_swap_invitations', 'shift_swap_invitations.shift_swap_id', '=', 'shift_swaps.id')
                ->leftJoin('shifts as current_shift', 'current_shift.id', '=', 'shift_swaps.current_shift_id')
                ->leftJoin('shifts as target_shift', 'target_shift.id', '=', 'shift_swaps.target_shift_id')
                ->leftJoin('shops as current_shop', 'current_shop.id', '=', 'current_shift.shop_id')
                ->leftJoin('shops as target_shop', 'target_shop.id', '=', 'target_shift.shop_id')
                ->leftJoin('employees as current_employee', 'current_employee.id', '=', 'shift_swaps.current_employee_id')
                ->leftJoin(
                    'employee_work_details as current_employee_work_details',
                    'current_employee_work_details.employee_id',
                    '=',
                    'current_employee.id'
                )
                ->leftJoin(
                    'positions as current_employee_position',
                    'current_employee_position.id',
                    '=',
                    'current_employee_work_details.position_id'
                )
                ->leftJoin('employees as target_employee', 'target_employee.id', '=', 'shift_swaps.target_employee_id')
                ->leftJoin(
                    'employee_work_details as target_employee_work_details',
                    'target_employee_work_details.employee_id',
                    '=',
                    'target_employee.id'
                )
                ->leftJoin(
                    'positions as target_employee_position',
                    'target_employee_position.id',
                    '=',
                    'target_employee_work_details.position_id'
                )
                ->leftJoin('employees as approver', 'approver.id', '=', 'shift_swaps.approved_by')
                ->where([
                    ['shift_swaps.id', $data['id']],
                    ['shift_swap_invitations.employee_id', $employee->id]
                ])
                ->select(
                    'shift_swaps.id',
                    'shift_swaps.status',
                    'shift_swaps.apply_time',
                    'shift_swaps.apply_remarks',
                    'shift_swaps.approved_at',
                    DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                    'shift_swaps.approved_remarks',
                    'current_shop.name_' . app('locale') . ' as current_shop_name',
                    'current_shift.date as current_shift_date',
                    'current_shift.start_time as current_shift_start_time',
                    'current_shift.end_time as current_shift_end_time',
                    DB::raw("CONCAT(current_employee.first_name_zh, ' ', current_employee.last_name_zh) AS current_employee_name_zh"),
                    DB::raw("CONCAT(current_employee.first_name_en, ' ', current_employee.last_name_en) AS current_employee_name_en"),
                    'current_employee_position.name_' . app('locale') . ' as current_employee_position',
                    'target_shop.name_' . app('locale') . ' as target_shop_name',
                    'target_shift.date as target_shift_date',
                    'target_shift.start_time as target_shift_start_time',
                    'target_shift.end_time as target_shift_end_time',
                    DB::raw("CONCAT(target_employee.first_name_zh, ' ', target_employee.last_name_zh) AS target_employee_name_zh"),
                    DB::raw("CONCAT(target_employee.first_name_en, ' ', target_employee.last_name_en) AS target_employee_name_en"),
                    'target_employee_position.name_' . app('locale') . ' as target_employee_position',
                )
                ->first();
        }
        if (!$detail) {
            return Response::fail('Detail not found', 404);
        }

        $detail->status = Approval::STATUS_TEXT[$detail->status];
        $detail->type = $data['type'];
        $detail->current_shift_start_time = Carbon::parse($detail->current_shift_start_time)->format('H:i');
        $detail->current_shift_end_time = Carbon::parse($detail->current_shift_end_time)->format('H:i');
        $detail->target_shift_start_time = Carbon::parse($detail->target_shift_start_time)->format('H:i');
        $detail->target_shift_end_time = Carbon::parse($detail->target_shift_end_time)->format('H:i');

        return Response::ok($detail);
    }

    public function respondInvitation(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $employee =  DB::table('users')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->join('companies', 'companies.id', '=', 'employees.company_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['employees.user_id', Auth::id()]
                ])
                ->select('employees.id')
                ->first();

            if (!$employee) {
                return Response::fail('Employee not found', 404);
            }

            $shiftSwap = DB::table('shift_swaps')
                ->join('shift_swap_invitations', 'shift_swap_invitations.shift_swap_id', '=', 'shift_swaps.id')
                ->where([
                    ['shift_swaps.id', $data['id']],
                    ['shift_swap_invitations.employee_id', $employee->id],
                    ['shift_swap_invitations.status', Approval::STATUS_PENDING]
                ])
                ->whereNull('shift_swaps.target_employee_id')
                ->select(
                    'shift_swaps.id as shift_swap_id',
                    'shift_swaps.target_employee_id',
                    'shift_swap_invitations.id as shift_swap_invitation_id'
                )
                ->first();

            if (!$shiftSwap) {
                return Response::fail('Shift swap found', 404);
            }

            if ($data['respond'] === 'accept') {
                ShiftSwap::where('id', $shiftSwap->shift_swap_id)
                    ->update([
                        'status'             => Approval::STATUS_PENDING,
                        'target_employee_id' => $employee->id
                    ]);

                ShiftSwapInvitation::where('id', $shiftSwap->shift_swap_invitation_id)
                    ->update([
                        'status'       => Approval::STATUS_APPROVED,
                        'respond_time' => now()
                    ]);

                ShiftSwapInvitation::where('shift_swap_id', $shiftSwap->shift_swap_id)
                    ->where('id', '!=', $shiftSwap->shift_swap_invitation_id)
                    ->update(['status' => Approval::STATUS_CLOSED]);
            } elseif ($data['respond'] === 'reject') {
                ShiftSwapInvitation::where('id', $shiftSwap->shift_swap_invitation_id)
                    ->update(['status' => Approval::STATUS_REJECTED]);
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Respond successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to respond invitation', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to respond invitation');
        }
    }

    public function getCurrentShifts(array $data): JsonResponse
    {
        $employee =  DB::table('users')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->join('companies', 'companies.id', '=', 'employees.company_id')
            ->where([
                ['companies.id', app('company_id')],
                ['employees.user_id', Auth::id()]
            ])
            ->select('employees.id')
            ->first();

        if (!$employee) {
            return Response::fail('Employee not found', 404);
        }

        $shifts = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
            ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
            ->where([
                ['companies.id', app('company_id')],
                ['employees.id', $employee->id]
            ])
            ->whereBetween('shifts.date', [
                Carbon::parse($data['start_time'])->toDateString(),
                Carbon::parse($data['end_time'])->toDateString()
            ])
            ->select(
                'shops.id as shop_id',
                'shops.name_' . app('locale') . ' as shop_name',
                'shifts.id as shift_id',
                'shifts.date',
                'shifts.name',
                'shifts.start_time',
                'shifts.end_time'
            )
            ->orderBy('shifts.date')
            ->get();

        $shifts = $shifts->groupBy('date')->mapWithKeys(function ($dayShifts, $date) {
            return [
                $date => $dayShifts->groupBy('shop_id')->map(function ($shopShifts) {
                    return [
                        'id' => $shopShifts->first()->shop_id,
                        'name' => $shopShifts->first()->shop_name,
                        'shifts' => $shopShifts->map(function ($shift) {
                            return [
                                'id'         => $shift->shift_id,
                                'name'       => $shift->name,
                                'start_time' => Carbon::parse($shift->start_time)->format('H:i'),
                                'end_time'   => Carbon::parse($shift->end_time)->format('H:i'),
                            ];
                        })->values()
                    ];
                })->values()
            ];
        });

        return Response::ok($shifts);
    }

    public function getTargetShifts(array $data): JsonResponse
    {
        $employee =  DB::table('users')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->join('companies', 'companies.id', '=', 'employees.company_id')
            ->where([
                ['companies.id', app('company_id')],
                ['employees.user_id', Auth::id()]
            ])
            ->select('employees.id')
            ->first();

        if (!$employee) {
            return Response::fail('Employee not found', 404);
        }

        $employeeShiftTimes = DB::table('employee_shift_times')
            ->join('shift_times', 'shift_times.id', '=', 'employee_shift_times.shift_time_id')
            ->where('employee_shift_times.employee_id', $employee->id)
            ->select(
                'shift_times.id',
                'shift_times.start_time',
                'shift_times.end_time'
            )
            ->get();

        $shifts = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->leftJoin('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
            ->leftJoin('employees', 'employees.id', '=', 'shift_employees.employee_id')
            ->where('companies.id', app('company_id'))
            ->whereNotIn('shifts.id', function ($query) use ($employee) {
                $query->select('shift_id')
                    ->from('shift_employees')
                    ->where('employee_id', $employee->id);
            })
            ->whereBetween('shifts.date', [
                Carbon::parse($data['start_time'])->toDateString(),
                Carbon::parse($data['end_time'])->toDateString()
            ])
            ->where(function ($query) use ($employeeShiftTimes) {
                foreach ($employeeShiftTimes as $timeRange) {
                    $query->orWhere(function ($subQuery) use ($timeRange) {
                        $subQuery
                            ->where('shifts.start_time', '=', $timeRange->start_time)
                            ->where('shifts.end_time', '=', $timeRange->end_time);
                    });
                }
            })
            ->select(
                'shops.id as shop_id',
                'shops.name_' . app('locale') . ' as shop_name',
                'shifts.id as shift_id',
                'shifts.date',
                'shifts.name',
                'shifts.start_time',
                'shifts.end_time',
                'shifts.suggested_people',
                DB::raw('COUNT(shift_employees.id) AS current_people'),
                DB::raw('GROUP_CONCAT(DISTINCT employees.id) AS employee_ids'),
                DB::raw('GROUP_CONCAT(DISTINCT CONCAT(employees.first_name_zh, " ", employees.last_name_zh)) AS employee_names_zh'),
                DB::raw('GROUP_CONCAT(DISTINCT CONCAT(employees.first_name_en, " ", employees.last_name_en)) AS employee_names_en')
            )
            ->groupBy('shifts.id')
            ->orderBy('shifts.id')
            ->get();

        $employeeIds = $shifts->pluck('employee_ids')
            ->filter()
            ->flatMap(fn($ids) => explode(',', $ids))
            ->unique();

        $employees = Employee::whereIn('id', $employeeIds)
            ->select('id', 'first_name_zh', 'last_name_zh', 'first_name_en', 'last_name_en')
            ->get()
            ->keyBy('id');

        $shifts = $shifts->groupBy('date')->mapWithKeys(function ($dayShifts, $date) use ($employees) {
            return [
                $date => $dayShifts->groupBy('shop_id')->map(function ($shopShifts) use ($employees) {
                    return [
                        'id'     => $shopShifts->first()->shop_id,
                        'name'   => $shopShifts->first()->shop_name,
                        'shifts' => $shopShifts->map(function ($shift) use ($employees) {
                            $employeeIds = $shift->employee_ids ? explode(',', $shift->employee_ids) : [];

                            $shiftEmployees = collect($employeeIds)->map(function ($employeeId) use ($employees) {
                                $employee = $employees->get($employeeId);
                                return $employee ? [
                                    'id'      => $employee->id,
                                    'name_zh' => $employee->first_name_zh . ' ' . $employee->last_name_zh,
                                    'name_en' => $employee->first_name_en . ' ' . $employee->last_name_en
                                ] : null;
                            })->filter()->values();

                            return [
                                'id'               => $shift->shift_id,
                                'name'             => $shift->name,
                                'start_time'       => Carbon::parse($shift->start_time)->format('H:i'),
                                'end_time'         => Carbon::parse($shift->end_time)->format('H:i'),
                                'current_people'   => $shift->current_people,
                                'suggested_people' => $shift->suggested_people,
                                'employees'        => $shiftEmployees
                            ];
                        })->values()
                    ];
                })->values()
            ];
        });

        return Response::ok($shifts);
    }

    public function submitShiftSwap(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $employee =  DB::table('users')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->join('companies', 'companies.id', '=', 'employees.company_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['employees.user_id', Auth::id()]
                ])
                ->select('employees.id')
                ->first();

            if (!$employee) {
                return Response::fail('Employee not found', 404);
            }

            $currentShift = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shifts.id', $data['current_shift_id']],
                    ['shift_employees.employee_id', $employee->id]
                ])
                ->select('shifts.id')
                ->first();

            if (!$currentShift) {
                return Response::fail('Current shift not found', 404);
            }

            $targetShift = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shifts.id', $data['target_shift_id']]
                ])
                ->select(
                    'shifts.id',
                    'shifts.start_time',
                    'shifts.end_time',
                    'shift_employees.employee_id'
                )
                ->get()
                ->groupBy('id')
                ->map(function ($shiftGroup) {
                    return [
                        'id'           => $shiftGroup->first()->id,
                        'start_time'   => $shiftGroup->first()->start_time,
                        'end_time'     => $shiftGroup->first()->end_time,
                        'employee_ids' => $shiftGroup->pluck('employee_id')->unique()->values()->all(),
                    ];
                })
                ->first();

            if (!$targetShift) {
                return Response::fail('Target shift not found', 404);
            }

            $exists = DB::table('shift_swaps')
                ->whereIn('status', [
                    Approval::STATUS_PENDING,
                    Approval::STATUS_AWAITING_REPLY
                ])
                ->where([
                    ['current_shift_id', $currentShift->id],
                    ['current_employee_id', $employee->id],
                    ['target_shift_id', $targetShift['id']]
                ])
                ->exists();

            if ($exists) {
                return Response::fail('Duplicate application');
            }

            $employeeShiftTimes = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
                ->join('shift_times', 'shift_times.id', '=', 'employee_shift_times.shift_time_id')
                ->where([
                    ['shift_times.company_id', app('company_id')],
                    ['employee_shift_times.employee_id', $employee->id]
                ])
                ->select(
                    'shift_times.id',
                    'shift_times.start_time',
                    'shift_times.end_time'
                )
                ->get();

            $isValid = $employeeShiftTimes->contains(function ($shift) use ($targetShift) {
                return $shift->start_time == $targetShift['start_time'] && $shift->end_time == $targetShift['end_time'];
            });

            if (!$isValid) {
                return Response::fail('Invalid shift time');
            }

            if (!empty($data['target_employee_ids'])) {
                $targetEmployeeIds = $targetShift['employee_ids'];

                if (in_array($employee->id, $targetEmployeeIds)) {
                    return Response::fail('Already in the target shift');
                }

                $invalidIds = array_filter($data['target_employee_ids'], function ($id) use ($targetEmployeeIds) {
                    return !in_array($id, $targetEmployeeIds);
                });

                if (!empty($invalidIds)) {
                    return Response::fail('Some target employee IDs are invalid: ' . implode(', ', $invalidIds));
                }
            }

            $status = (!empty($data['target_employee_ids']))
                ? Approval::STATUS_AWAITING_REPLY
                : Approval::STATUS_PENDING;

            $shiftSwap = [
                'status'              => $status,
                'current_shift_id'    => $currentShift->id,
                'current_employee_id' => $employee->id,
                'target_shift_id'     => $targetShift['id'],
                'apply_time'          => now(),
                'apply_remarks'       => $data['apply_remarks']
            ];

            $shiftSwap = ShiftSwap::create($shiftSwap);

            if (!empty($data['target_employee_ids'])) {
                $invitations = [];

                foreach ($data['target_employee_ids'] as $targetEmployeeId) {
                    $invitations[] = [
                        'shift_swap_id' => $shiftSwap->id,
                        'employee_id'   => $targetEmployeeId
                    ];
                }

                ShiftSwapInvitation::insert($invitations);
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift swap submit successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to submit shift swap', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to submit shift swap');
        }
    }
}
