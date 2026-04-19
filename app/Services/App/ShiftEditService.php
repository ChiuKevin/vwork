<?php

namespace App\Services\App;

use App\Constants\Approval;
use App\Constants\ShiftRule;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\ShiftAddition;
use App\Models\ShiftChange;
use App\Models\ShiftDeletion;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftEditService
{
    public function getShiftEditsApplications(array $data): JsonResponse
    {
        $employee = DB::table('users')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('companies', 'companies.id', '=', 'employees.company_id')
            ->where([
                ['companies.id', app('company_id')],
                ['employees.user_id', Auth::id()]
            ])
            ->select(
                'employees.id',
                'employee_work_details.shift_mode'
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

        $shiftAdditions = $shiftDeletions = $shiftChanges = [];

        if (in_array('addition', $data['type'])) {
            if (($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING)) {
                $shiftAdditions = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_additions', 'shift_additions.employee_id', '=', 'employees.id')
                    ->join('shifts', 'shifts.id', '=', 'shift_additions.shift_id')
                    ->join('shops', 'shops.id', '=', 'shifts.shop_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['employees.id', $employee->id]
                    ])
                    ->whereYear('shift_additions.apply_time', $year)
                    ->whereMonth('shift_additions.apply_time', $month)
                    ->select(
                        'shift_additions.id',
                        'shift_additions.status',
                        DB::raw("'addition' as type"),
                        'shops.name_' . app('locale') . ' as shop_name',
                        'shifts.date',
                        'shifts.name as shift_name',
                        'shifts.start_time',
                        'shifts.end_time'
                    )
                    ->get()
                    ->toArray();
            } elseif (($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM)) {
                $shiftAdditions = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_additions', 'shift_additions.employee_id', '=', 'employees.id')
                    ->join('shops', 'shops.id', '=', 'shift_additions.shop_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['employees.id', $employee->id]
                    ])
                    ->whereYear('shift_additions.apply_time', $year)
                    ->whereMonth('shift_additions.apply_time', $month)
                    ->select(
                        'shift_additions.id',
                        'shift_additions.status',
                        DB::raw("'addition' as type"),
                        'shops.name_' . app('locale') . ' as shop_name',
                        'shift_additions.date',
                        'shift_additions.start_time',
                        'shift_additions.end_time'
                    )
                    ->get()
                    ->toArray();
            }

            foreach ($shiftAdditions as $shiftAddition) {
                $shiftAddition->status = Approval::STATUS_TEXT[$shiftAddition->status];
                $shiftAddition->start_time = Carbon::parse($shiftAddition->start_time)->format('H:i');
                $shiftAddition->end_time = Carbon::parse($shiftAddition->end_time)->format('H:i');
            }
        }

        if (in_array('deletion', $data['type'])) {
            if (($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING)) {
                $shiftDeletions = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_deletions', 'shift_deletions.employee_id', '=', 'employees.id')
                    ->join('shifts', 'shifts.id', '=', 'shift_deletions.shift_id')
                    ->join('shops', 'shops.id', '=', 'shifts.shop_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['employees.id', $employee->id]
                    ])
                    ->whereYear('shift_deletions.apply_time', $year)
                    ->whereMonth('shift_deletions.apply_time', $month)
                    ->select(
                        'shift_deletions.id',
                        'shift_deletions.status',
                        DB::raw("'deletion' as type"),
                        'shops.name_' . app('locale') . ' as shop_name',
                        'shifts.date',
                        'shifts.name as shift_name',
                        'shifts.start_time',
                        'shifts.end_time'
                    )
                    ->get()
                    ->toArray();
            } elseif (($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM)) {
                $shiftDeletions = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_deletions', 'shift_deletions.employee_id', '=', 'employees.id')
                    ->join('shift_custom_times', 'shift_custom_times.id', '=', 'shift_deletions.shift_id')
                    ->join('shops', 'shops.id', '=', 'shift_custom_times.shop_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['employees.id', $employee->id]
                    ])
                    ->whereYear('shift_deletions.apply_time', $year)
                    ->whereMonth('shift_deletions.apply_time', $month)
                    ->select(
                        'shift_deletions.id',
                        'shift_deletions.status',
                        DB::raw("'deletion' as type"),
                        'shops.name_' . app('locale') . ' as shop_name',
                        'shift_custom_times.date',
                        'shift_custom_times.start_time',
                        'shift_custom_times.end_time'
                    )
                    ->get()
                    ->toArray();
            }

            foreach ($shiftDeletions as $shiftDeletion) {
                $shiftDeletion->status = Approval::STATUS_TEXT[$shiftDeletion->status];
                $shiftDeletion->start_time = Carbon::parse($shiftDeletion->start_time)->format('H:i');
                $shiftDeletion->end_time = Carbon::parse($shiftDeletion->end_time)->format('H:i');
            }
        }

        if (in_array('change', $data['type'])) {
            if (($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING)) {
                $shiftChanges = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_changes', 'shift_changes.current_employee_id', '=', 'employees.id')
                    ->join('shifts as current', 'current.id', '=', 'shift_changes.current_shift_id')
                    ->join('shifts as target', 'target.id', '=', 'shift_changes.target_shift_id')
                    ->join('shops', 'shops.id', '=', 'shift_changes.shop_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['employees.id', $employee->id]
                    ])
                    ->whereYear('shift_changes.apply_time', $year)
                    ->whereMonth('shift_changes.apply_time', $month)
                    ->select(
                        'shift_changes.id',
                        'shift_changes.status',
                        DB::raw("'change' as type"),
                        'shops.name_' . app('locale') . ' as shop_name',
                        'current.date',
                        'current.start_time as current_start_time',
                        'current.end_time as current_end_time',
                        'target.start_time as target_start_time',
                        'target.end_time as target_end_time'
                    )
                    ->get()
                    ->toArray();
            } elseif (($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM)) {
                $shiftChanges = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_changes', 'shift_changes.current_employee_id', '=', 'employees.id')
                    ->join('shift_custom_times as current', 'current.id', '=', 'shift_changes.current_shift_id')
                    ->join('shops', 'shops.id', '=', 'shift_changes.shop_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['employees.id', $employee->id]
                    ])
                    ->whereYear('shift_changes.apply_time', $year)
                    ->whereMonth('shift_changes.apply_time', $month)
                    ->select(
                        'shift_changes.id',
                        'shift_changes.status',
                        DB::raw("'change' as type"),
                        'shops.name_' . app('locale') . ' as shop_name',
                        'current.date',
                        'current.start_time as current_start_time',
                        'current.end_time as current_end_time',
                        'shift_changes.start_time as target_start_time',
                        'shift_changes.end_time as target_end_time'
                    )
                    ->get()
                    ->toArray();
            }

            foreach ($shiftChanges as $shiftChange) {
                $shiftChange->status = Approval::STATUS_TEXT[$shiftChange->status];
                $shiftChange->current_start_time = Carbon::parse($shiftChange->current_start_time)->format('H:i');
                $shiftChange->current_end_time = Carbon::parse($shiftChange->current_end_time)->format('H:i');
                $shiftChange->target_start_time = Carbon::parse($shiftChange->target_start_time)->format('H:i');
                $shiftChange->target_end_time = Carbon::parse($shiftChange->target_end_time)->format('H:i');
            }
        }

        $records = array_merge($shiftAdditions, $shiftDeletions, $shiftChanges);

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

    public function getShiftEditsApplicationDetail(array $data): JsonResponse
    {
        $employee =  DB::table('users')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('companies', 'companies.id', '=', 'employees.company_id')
            ->where([
                ['companies.id', app('company_id')],
                ['employees.user_id', Auth::id()]
            ])
            ->select(
                'employees.id',
                'employee_work_details.shift_mode'
            )
            ->first();

        if (!$employee) {
            return Response::fail('Employee not found', 404);
        }

        if ($data['type'] === 'addition') {
            if (($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING)) {
                $detail = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                    ->join('shift_additions', 'shift_additions.shift_id', '=', 'shifts.id')
                    ->leftJoin('employees as approver', 'approver.id', '=', 'shift_additions.approved_by')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_additions.id', $data['id']],
                        ['shift_additions.employee_id', $employee->id]
                    ])
                    ->select(
                        'shift_additions.id',
                        'shift_additions.status',
                        'shift_additions.type',
                        'shift_additions.apply_time',
                        'shift_additions.apply_remarks',
                        'shift_additions.approved_at',
                        DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                        'shift_additions.approved_remarks',
                        'shops.name_' . app('locale') . ' as shop_name',
                        'shifts.date',
                        'shifts.start_time',
                        'shifts.end_time',
                    )
                    ->first();
            } elseif (($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM)) {
                $detail = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shift_additions', 'shift_additions.shop_id', '=', 'shops.id')
                    ->leftJoin('employees as approver', 'approver.id', '=', 'shift_additions.approved_by')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_additions.id', $data['id']],
                        ['shift_additions.employee_id', $employee->id]
                    ])
                    ->select(
                        'shift_additions.id',
                        'shift_additions.status',
                        'shift_additions.type',
                        'shift_additions.apply_time',
                        'shift_additions.apply_remarks',
                        'shift_additions.approved_at',
                        DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                        'shift_additions.approved_remarks',
                        'shops.name_' . app('locale') . ' as shop_name',
                        'shift_additions.date',
                        'shift_additions.start_time',
                        'shift_additions.end_time',
                    )
                    ->first();
            }
        } elseif ($data['type'] === 'deletion') {
            if (($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING)) {
                $detail = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                    ->join('shift_deletions', 'shift_deletions.shift_id', '=', 'shifts.id')
                    ->leftJoin('employees as approver', 'approver.id', '=', 'shift_deletions.approved_by')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_deletions.id', $data['id']],
                        ['shift_deletions.employee_id', $employee->id]
                    ])
                    ->select(
                        'shift_deletions.id',
                        'shift_deletions.status',
                        'shift_deletions.type',
                        'shift_deletions.apply_time',
                        'shift_deletions.apply_remarks',
                        'shift_deletions.approved_at',
                        DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                        'shift_deletions.approved_remarks',
                        'shops.name_' . app('locale') . ' as shop_name',
                        'shifts.date',
                        'shifts.start_time',
                        'shifts.end_time',
                    )
                    ->first();
            } elseif (($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM)) {
                $detail = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shift_custom_times', 'shift_custom_times.shop_id', '=', 'shops.id')
                    ->join('shift_deletions', 'shift_deletions.shift_id', '=', 'shift_custom_times.id')
                    ->leftJoin('employees as approver', 'approver.id', '=', 'shift_deletions.approved_by')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_deletions.id', $data['id']],
                        ['shift_deletions.employee_id', $employee->id]
                    ])
                    ->select(
                        'shift_deletions.id',
                        'shift_deletions.status',
                        'shift_deletions.type',
                        'shift_deletions.apply_time',
                        'shift_deletions.apply_remarks',
                        'shift_deletions.approved_at',
                        DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                        'shift_deletions.approved_remarks',
                        'shops.name_' . app('locale') . ' as shop_name',
                        'shift_custom_times.date',
                        'shift_custom_times.start_time',
                        'shift_custom_times.end_time',
                    )
                    ->first();
            }
        } elseif ($data['type'] === 'change') {
            if (($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING)) {
                $detail = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shift_changes', 'shift_changes.shop_id', '=', 'shops.id')
                    ->join('shifts as current', 'current.id', '=', 'shift_changes.current_shift_id')
                    ->join('shifts as target', 'target.id', '=', 'shift_changes.target_shift_id')
                    ->leftJoin('employees as approver', 'approver.id', '=', 'shift_changes.approved_by')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_changes.id', $data['id']],
                        ['shift_changes.current_employee_id', $employee->id]
                    ])
                    ->select(
                        'shift_changes.id',
                        'shift_changes.status',
                        'shift_changes.type',
                        'shift_changes.apply_time',
                        'shift_changes.apply_remarks',
                        'shift_changes.approved_at',
                        DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                        'shift_changes.approved_remarks',
                        'shops.name_' . app('locale') . ' as shop_name',
                        'current.date',
                        'current.start_time as current_start_time',
                        'current.end_time as current_end_time',
                        'target.start_time as target_start_time',
                        'target.end_time as target_end_time',
                    )
                    ->first();
            } elseif (($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM)) {
                $detail = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shift_changes', 'shift_changes.shop_id', '=', 'shops.id')
                    ->join('shift_custom_times as current', 'current.id', '=', 'shift_changes.current_shift_id')
                    ->leftJoin('employees as approver', 'approver.id', '=', 'shift_changes.approved_by')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_changes.id', $data['id']],
                        ['current.employee_id', $employee->id]
                    ])
                    ->select(
                        'shift_changes.id',
                        'shift_changes.status',
                        'shift_changes.type',
                        'shift_changes.apply_time',
                        'shift_changes.apply_remarks',
                        'shift_changes.approved_at',
                        DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                        'shift_changes.approved_remarks',
                        'shops.name_' . app('locale') . ' as shop_name',
                        'current.date',
                        'current.start_time as current_start_time',
                        'current.end_time as current_end_time',
                        'shift_changes.start_time as target_start_time',
                        'shift_changes.end_time as target_end_time',
                    )
                    ->first();
            }
        }

        if (!$detail) {
            return Response::fail('Detail not found', 404);
        }

        $detail->status = Approval::STATUS_TEXT[$detail->status];
        $detail->type = $data['type'];

        if ($data['type'] === 'change') {
            $detail->current_start_time = Carbon::parse($detail->current_start_time)->format('H:i');
            $detail->current_end_time = Carbon::parse($detail->current_end_time)->format('H:i');
            $detail->target_start_time = Carbon::parse($detail->target_start_time)->format('H:i');
            $detail->target_end_time = Carbon::parse($detail->target_end_time)->format('H:i');
        } else {
            $detail->start_time = Carbon::parse($detail->start_time)->format('H:i');
            $detail->end_time = Carbon::parse($detail->end_time)->format('H:i');
        }

        return Response::ok($detail);
    }

    public function getShiftEditsCalendar(array $data): JsonResponse
    {
        $employee = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->where([
                ['companies.id', app('company_id')],
                ['users.id', Auth::user()->id],
                ['employee_work_locations.is_primary', 1]
            ])
            ->select(
                'employees.id',
                'employee_work_details.shift_mode',
                'employee_work_locations.shop_id'
            )
            ->first();

        if (!$employee) {
            throw new NotFoundException('Employee not found');
        }

        if ($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM) {
            $shifts = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shift_custom_times', 'shift_custom_times.shop_id', '=', 'shops.id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shift_custom_times.employee_id', $employee->id]
                ])
                ->whereBetween('shift_custom_times.date', [
                    Carbon::parse($data['start_time'])->toDateString(),
                    Carbon::parse($data['end_time'])->toDateString()
                ])
                ->select(
                    'shops.id as shop_id',
                    'shops.name_' . app('locale') . ' as shop_name',
                    'shift_custom_times.id as shift_id',
                    'shift_custom_times.date',
                    'shift_custom_times.start_time',
                    'shift_custom_times.end_time'
                )
                ->orderBy('shift_custom_times.date')
                ->get();

            $shifts = collect($shifts)->groupBy('date')->mapWithKeys(function ($group, $date) {
                return [
                    $date => $group->groupBy('shop_id')->map(function ($shopGroup, $shopId) {
                        return [
                            'id'     => $shopId,
                            'name'   => $shopGroup->first()->shop_name,
                            'shifts' => $shopGroup->map(function ($shift) {
                                return [
                                    'id'         => $shift->shift_id,
                                    'start_time' => Carbon::parse($shift->start_time)->format('H:i'),
                                    'end_time'   => Carbon::parse($shift->end_time)->format('H:i'),
                                ];
                            })->values(),
                        ];
                    })->values(),
                ];
            });
        } else {
            $shifts = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['employees.user_id', Auth::user()->id]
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
        }

        return Response::ok($shifts);
    }

    public function submitShiftAddition(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $employee =  DB::table('users')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->join('companies', 'companies.id', '=', 'employees.company_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['employees.user_id', Auth::id()]
                ])
                ->select(
                    'employees.id',
                    'employee_work_details.shift_mode'
                )
                ->first();

            if (!$employee) {
                return Response::fail('Employee not found', 404);
            }

            if ($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING) {
                $employeeShiftTime =  DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['employees.id', $employee->id],
                        ['employee_shift_times.shift_time_id', $data['shift_time_id']]
                    ])
                    ->select(
                        'employee_shift_times.id',
                        'employee_shift_times.shift_time_id'
                    )
                    ->first();

                if (!$employeeShiftTime) {
                    return Response::fail('Invalid shift time');
                }

                $shiftTime = DB::table('shift_times')
                    ->where('id', $employeeShiftTime->shift_time_id)
                    ->select('id', 'start_time', 'end_time')
                    ->first();

                if (!$shiftTime) {
                    return Response::fail('Shift time not found', 404);
                }

                $shift = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shops.id',  $data['shop_id']],
                        ['shifts.date', $data['date']],
                        ['shifts.start_time', $shiftTime->start_time],
                        ['shifts.end_time', $shiftTime->end_time]
                    ])
                    ->select(
                        'shifts.id'
                    )
                    ->first();

                if (!$shift) {
                    return Response::fail('Shift not found', 404);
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

                $insert = [
                    'type'          => ShiftRule::SHIFT_MODE_ROTATING,
                    'employee_id'   => $employee->id,
                    'shift_id'      => $shift->id,
                    'apply_time'    => now(),
                    'apply_remarks' => $data['apply_remarks']
                ];
            } elseif ($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM) {
                $shiftAddition = DB::table('shift_additions')
                    ->where([
                        ['shop_id', $data['shop_id']],
                        ['date', $data['date']],
                        ['employee_id', $employee->id],
                        ['status', Approval::STATUS_PENDING]
                    ])
                    ->where(function ($query) use ($data) {
                        $query->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                            ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                            ->orWhere(function ($subQuery) use ($data) {
                                $subQuery->where('start_time', '<=', $data['start_time'])
                                    ->where('end_time', '>=', $data['end_time']);
                            });
                    })
                    ->exists();

                if ($shiftAddition) {
                    return Response::fail('Duplicate application');
                }

                $insert = [
                    'type'          => ShiftRule::SHIFT_MODE_CUSTOM,
                    'employee_id'   => $employee->id,
                    'shop_id'       => $data['shop_id'],
                    'date'          => $data['date'],
                    'start_time'    => $data['start_time'],
                    'end_time'      => $data['end_time'],
                    'apply_time'    => now(),
                    'apply_remarks' => $data['apply_remarks']
                ];
            }

            ShiftAddition::insert($insert);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift addition submit successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to submit shift addition', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to submit shift addition');
        }
    }

    public function submitShiftDeletion(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $employee =  DB::table('users')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->join('companies', 'companies.id', '=', 'employees.company_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['employees.user_id', Auth::id()]
                ])
                ->select(
                    'employees.id',
                    'employee_work_details.shift_mode'
                )
                ->first();

            if (!$employee) {
                return Response::fail('Employee not found', 404);
            }

            if ($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING) {
                $shift = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                    ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                    ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shifts.id', $data['shift_id']],
                        ['employees.id', $employee->id]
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

                $insert = [
                    'type'          => ShiftRule::SHIFT_MODE_ROTATING,
                    'employee_id'   => $employee->id,
                    'shift_id'      => $shift->shift_id,
                    'apply_time'    => now(),
                    'apply_remarks' => $data['apply_remarks']
                ];
            } elseif ($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM) {
                $shift = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shift_custom_times', 'shift_custom_times.shop_id', '=', 'shops.id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_custom_times.id', $data['shift_id']],
                        ['shift_custom_times.employee_id', $employee->id]
                    ])
                    ->select(
                        'shift_custom_times.id as shift_id',
                        'shift_custom_times.employee_id'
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

                $insert = [
                    'type'          => ShiftRule::SHIFT_MODE_CUSTOM,
                    'employee_id'   => $employee->id,
                    'shift_id'      => $shift->shift_id,
                    'apply_time'    => now(),
                    'apply_remarks' => $data['apply_remarks']
                ];
            }

            ShiftDeletion::insert($insert);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift deletion submit successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to submit shift deletion', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to submit shift deletion');
        }
    }

    public function submitShiftChange(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $employee = DB::table('users')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->join('companies', 'companies.id', '=', 'employees.company_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['employees.user_id', Auth::id()]
                ])
                ->select(
                    'employees.id',
                    'employee_work_details.shift_mode'
                )
                ->first();

            if (!$employee) {
                return Response::fail('Employee not found', 404);
            }

            if ($employee->shift_mode === ShiftRule::SHIFT_MODE_ROTATING) {
                $shift = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
                    ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shifts.id', $data['shift_id']],
                        ['shift_employees.employee_id', $employee->id],
                    ])
                    ->select(
                        'shifts.id',
                        'shifts.shop_id',
                        'shifts.date'
                    )
                    ->first();

                if (!$shift) {
                    return Response::fail('Shift not found', 404);
                }

                $employeeShiftTime = DB::table('employees')
                    ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
                    ->where([
                        ['employees.id', $employee->id],
                        ['employee_shift_times.shift_time_id', $data['shift_time_id']],
                    ])
                    ->select(
                        'employee_shift_times.id',
                        'employee_shift_times.shift_time_id'
                    )
                    ->first();

                if (!$employeeShiftTime) {
                    return Response::fail('Invalid shift time');
                }

                $shiftTime = DB::table('shift_times')
                    ->where([['id', $employeeShiftTime->shift_time_id]])
                    ->select(
                        'start_time',
                        'end_time'
                    )
                    ->first();

                $targetShift = DB::table('shifts')
                    ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
                    ->where([
                        ['shifts.shop_id', $shift->shop_id],
                        ['shifts.date', $shift->date],
                        ['shifts.start_time', $shiftTime->start_time],
                        ['shifts.end_time', $shiftTime->end_time],
                    ])
                    ->select(
                        'shifts.id',
                        'shift_employees.employee_id'
                    )
                    ->get();

                if (!$targetShift) {
                    return Response::fail('Target shift not found', 404);
                }

                $targetShift = [
                    'id' => $targetShift->first()->id ?? null,
                    'employeeIds' => $targetShift->pluck('employee_id')->toArray(),
                ];

                if (in_array($employee->id, $targetShift['employeeIds'])) {
                    return Response::fail('Already in the shift');
                }

                $shiftChange = DB::table('shift_changes')
                    ->where([
                        ['status', Approval::STATUS_PENDING],
                        ['type', ShiftRule::SHIFT_MODE_ROTATING],
                        ['current_employee_id', $employee->id],
                        ['current_shift_id', $shift->id],
                        ['target_employee_id', $employee->id],
                        ['target_shift_id', $targetShift['id']],
                    ])
                    ->select('id')
                    ->first();

                if ($shiftChange) {
                    return Response::fail('Duplicate application');
                }

                $insert = [
                    'type'                => ShiftRule::SHIFT_MODE_ROTATING,
                    'shop_id'             => $shift->shop_id,
                    'current_shift_id'    => $shift->id,
                    'current_employee_id' => $employee->id,
                    'target_shift_id'     => $targetShift['id'],
                    'target_employee_id'  => $employee->id,
                    'apply_time'          => now(),
                    'apply_remarks'       => $data['apply_remarks']
                ];
            } elseif ($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM) {
                $shift = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('shift_custom_times', 'shift_custom_times.shop_id', '=', 'shops.id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_custom_times.id', $data['shift_id']],
                        ['shift_custom_times.employee_id', $employee->id],
                    ])
                    ->select(
                        'shift_custom_times.id',
                        'shift_custom_times.shop_id',
                        'shift_custom_times.start_time',
                        'shift_custom_times.end_time'
                    )
                    ->first();

                if (!$shift) {
                    return Response::fail('Shift not found', 404);
                }

                $shiftStart = $shift->start_time;
                $shiftEnd = $shift->end_time;
                $dataStart = $data['start_time'];
                $dataEnd = $data['end_time'];

                // 待確認是否需判斷重疊時間
                // if ($this->isTimeOverlapping($shiftStart, $shiftEnd, $dataStart, $dataEnd)) {
                //     return Response::fail('Shift time overlaps with the existing shift', 400);
                // }

                $shiftChange = DB::table('shift_changes')
                    ->where([
                        ['status', Approval::STATUS_PENDING],
                        ['type', ShiftRule::SHIFT_MODE_CUSTOM],
                        ['current_employee_id', $employee->id],
                        ['current_shift_id', $shift->id],
                        ['target_employee_id', $employee->id],
                        ['target_shift_id', $shift->id],
                    ])
                    ->select('id')
                    ->first();

                if ($shiftChange) {
                    return Response::fail('Duplicate application');
                }

                $insert = [
                    'type'                => ShiftRule::SHIFT_MODE_CUSTOM,
                    'shop_id'             => $shift->shop_id,
                    'current_shift_id'    => $shift->id,
                    'current_employee_id' => $employee->id,
                    'target_shift_id'     => $shift->id,
                    'target_employee_id'  => $employee->id,
                    'start_time'          => $data['start_time'],
                    'end_time'            => $data['end_time'],
                    'apply_time'          => now(),
                    'apply_remarks'       => $data['apply_remarks']
                ];
            }

            ShiftChange::insert($insert);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift change submit successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to submit shift change', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to submit shift change');
        }
    }

    private function isTimeOverlapping($start1, $end1, $start2, $end2): Bool
    {
        // 將時間轉換為分鐘數（考慮跨日）
        $start1Minutes = strtotime($start1);
        $end1Minutes = strtotime($end1) < $start1Minutes ? strtotime($end1) + 86400 : strtotime($end1);
        $start2Minutes = strtotime($start2);
        $end2Minutes = strtotime($end2) < $start2Minutes ? strtotime($end2) + 86400 : strtotime($end2);

        return !($end1Minutes <= $start2Minutes || $start1Minutes >= $end2Minutes);
    }
}
