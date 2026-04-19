<?php

namespace App\Services\App;

use App\Constants\Approval;
use App\Constants\ShiftRule;
use App\Helps\Response;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftEditManagementService
{
    public function getShiftEditApplications(array $data): JsonResponse
    {
        $companyId = app('company_id');
        $dateParts = explode('-', $data['date']);
        $year = $dateParts[0];
        $month = $dateParts[1];
        $employeeIds = $data['employee_ids'] ?? [];
        $perPage = $data['per_page'] ?? 10;
        $page = $data['page'] ?? 1;

        $shiftAdditions = $shiftDeletions = $shiftChanges = [];

        $queryFilter = function ($query) use ($companyId, $employeeIds) {
            $query->where('companies.id', $companyId);

            if (!empty($employeeIds)) {
                $query->whereIn('employees.id', $employeeIds);
            }
        };

        if (in_array('addition', $data['type'])) {
            $shiftAdditions = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_additions', 'shift_additions.employee_id', '=', 'employees.id')
                ->leftJoin('shifts', function ($join) {
                    $join->on('shifts.id', '=', 'shift_additions.shift_id')
                        ->where('shift_additions.type', '=', 1);
                })
                ->leftJoin('shops', function ($join) {
                    $join->on('shops.id', '=', DB::raw('CASE 
                                                WHEN shift_additions.type = 1 THEN shifts.shop_id 
                                                ELSE shift_additions.shop_id 
                                            END'));
                })
                ->whereYear('shift_additions.apply_time', $year)
                ->whereMonth('shift_additions.apply_time', $month)
                ->tap($queryFilter)
                ->select(
                    'shift_additions.id',
                    'shift_additions.status',
                    DB::raw("'addition' as type"),
                    DB::raw("CASE 
                    WHEN shift_additions.type = 1 THEN 'rotating'
                    WHEN shift_additions.type = 2 THEN 'custom'
                END as shift_mode"),
                    'shops.name_' . app('locale') . ' as shop_name',
                    DB::raw('CASE 
                    WHEN shift_additions.type = 1 THEN shifts.date 
                    ELSE shift_additions.date 
                END as date'),
                    DB::raw('CASE 
                    WHEN shift_additions.type = 1 THEN shifts.name 
                    ELSE NULL 
                END as shift_name'),
                    DB::raw('CASE 
                    WHEN shift_additions.type = 1 THEN shifts.start_time 
                    ELSE shift_additions.start_time 
                END as start_time'),
                    DB::raw('CASE 
                    WHEN shift_additions.type = 1 THEN shifts.end_time 
                    ELSE shift_additions.end_time 
                END as end_time'),
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS employee_name"),
                    'positions.name_' . app('locale') . ' as position',
                    'shift_additions.apply_time'
                )
                ->get()
                ->toArray();
        }

        if (in_array('deletion', $data['type'])) {
            $shiftDeletions = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_deletions', 'shift_deletions.employee_id', '=', 'employees.id')
                ->leftJoin('shifts', function ($join) {
                    $join->on('shifts.id', '=', 'shift_deletions.shift_id')
                        ->where('shift_deletions.type', '=', 1);
                })
                ->leftJoin('shift_custom_times', function ($join) {
                    $join->on('shift_custom_times.id', '=', 'shift_deletions.shift_id')
                        ->where('shift_deletions.type', '=', 2);
                })
                ->join('shops', function ($join) {
                    $join->on('shops.id', '=', DB::raw('CASE 
                                                WHEN shift_deletions.type = 1 THEN shifts.shop_id 
                                                ELSE shift_custom_times.shop_id 
                                            END'));
                })
                ->whereYear('shift_deletions.apply_time', $year)
                ->whereMonth('shift_deletions.apply_time', $month)
                ->tap($queryFilter)
                ->select(
                    'shift_deletions.id',
                    'shift_deletions.status',
                    DB::raw("'deletion' as type"),
                    DB::raw("CASE 
                    WHEN shift_deletions.type = 1 THEN 'rotating'
                    WHEN shift_deletions.type = 2 THEN 'custom'
                END as shift_mode"),
                    'shops.name_' . app('locale') . ' as shop_name',
                    DB::raw('CASE 
                    WHEN shift_deletions.type = 1 THEN shifts.date 
                    ELSE shift_custom_times.date 
                END as date'),
                    DB::raw('CASE 
                    WHEN shift_deletions.type = 1 THEN shifts.name 
                    ELSE NULL 
                END as shift_name'),
                    DB::raw('CASE 
                    WHEN shift_deletions.type = 1 THEN shifts.start_time 
                    ELSE shift_custom_times.start_time 
                END as start_time'),
                    DB::raw('CASE 
                    WHEN shift_deletions.type = 1 THEN shifts.end_time 
                    ELSE shift_custom_times.end_time 
                END as end_time'),
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS employee_name"),
                    'positions.name_' . app('locale') . ' as position',
                    'shift_deletions.apply_time'
                )
                ->get()
                ->toArray();
        }

        if (in_array('change', $data['type'])) {
            $shiftChanges = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_changes', 'shift_changes.current_employee_id', '=', 'employees.id')
                ->leftJoin('shifts as current_shift', function ($join) {
                    $join->on('current_shift.id', '=', 'shift_changes.current_shift_id')
                        ->where('shift_changes.type', '=', 1);
                })
                ->leftJoin('shift_custom_times as current_shift_custom', function ($join) {
                    $join->on('current_shift_custom.id', '=', 'shift_changes.current_shift_id')
                        ->where('shift_changes.type', '=', 2);
                })
                ->leftJoin('shifts as target_shift', function ($join) {
                    $join->on('target_shift.id', '=', 'shift_changes.target_shift_id')
                        ->where('shift_changes.type', '=', 1);
                })
                ->join('shops', 'shops.id', '=', 'shift_changes.shop_id')
                ->whereYear('shift_changes.apply_time', $year)
                ->whereMonth('shift_changes.apply_time', $month)
                ->tap($queryFilter)
                ->select(
                    'shift_changes.id',
                    'shift_changes.status',
                    DB::raw("'change' as type"),
                    DB::raw("CASE 
                    WHEN shift_changes.type = 1 THEN 'rotating'
                    WHEN shift_changes.type = 2 THEN 'custom'
                END as shift_mode"),
                    'shops.name_' . app('locale') . ' as shop_name',
                    DB::raw('CASE 
                    WHEN shift_changes.type = 1 THEN current_shift.date 
                    ELSE current_shift_custom.date 
                END as date'),
                    DB::raw('CASE 
                    WHEN shift_changes.type = 1 THEN current_shift.start_time 
                    ELSE current_shift_custom.start_time 
                END as current_start_time'),
                    DB::raw('CASE 
                    WHEN shift_changes.type = 1 THEN current_shift.end_time 
                    ELSE current_shift_custom.end_time 
                END as current_end_time'),
                    DB::raw('CASE 
                    WHEN shift_changes.type = 1 THEN target_shift.start_time 
                    ELSE shift_changes.start_time 
                END as target_start_time'),
                    DB::raw('CASE 
                    WHEN shift_changes.type = 1 THEN target_shift.end_time 
                    ELSE shift_changes.end_time 
                END as target_end_time'),
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS employee_name"),
                    'positions.name_' . app('locale') . ' as position',
                    'shift_changes.apply_time'
                )
                ->get()
                ->toArray();
        }

        $records = array_merge($shiftAdditions, $shiftDeletions, $shiftChanges);

        usort($records, function ($a, $b) {
            return strtotime($b->apply_time) - strtotime($a->apply_time);
        });

        foreach ($records as $record) {
            $record->status = Approval::STATUS_TEXT[$record->status];
            if ($record->type === 'change') {
                $record->current_start_time = Carbon::parse($record->current_start_time)->format('H:i');
                $record->current_end_time   = Carbon::parse($record->current_end_time)->format('H:i');
                $record->target_start_time  = Carbon::parse($record->target_start_time)->format('H:i');
                $record->target_end_time    = Carbon::parse($record->target_end_time)->format('H:i');
            } else {
                $record->start_time = Carbon::parse($record->start_time)->format('H:i');
                $record->end_time   = Carbon::parse($record->end_time)->format('H:i');
            }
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

    public function getShiftEditApplicationDetail(array $data): JsonResponse
    {
        $compnayId = app('company_id');

        if ($data['type'] === 'addition') {
            $detail = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_additions', 'shift_additions.employee_id', '=', 'employees.id')
                ->leftJoin('shifts', function ($join) {
                    $join->on('shifts.id', '=', 'shift_additions.shift_id')
                        ->where('shift_additions.type', '=', ShiftRule::SHIFT_MODE_ROTATING);
                })
                ->leftJoin('shops', function ($join) {
                    $join->on('shops.id', '=', DB::raw("CASE 
                        WHEN shift_additions.type = 1 THEN shifts.shop_id 
                        ELSE shift_additions.shop_id
                    END"));
                })
                ->leftJoin('employees as approver', 'approver.id', '=', 'shift_additions.approved_by')
                ->where([
                    ['companies.id', $compnayId],
                    ['shift_additions.id', $data['id']]
                ])
                ->select(
                    'shift_additions.id',
                    'shift_additions.status',
                    'shift_additions.type',
                    DB::raw("CASE 
                        WHEN shift_additions.type = 1 THEN 'rotating'
                        WHEN shift_additions.type = 2 THEN 'custom'
                    END as shift_mode"),
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS applier"),
                    'positions.name_' . app('locale') . ' as position',
                    'shift_additions.apply_time',
                    'shift_additions.apply_remarks',
                    'shift_additions.approved_at',
                    DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                    'shift_additions.approved_remarks',
                    'shops.id as shop_id',
                    'shops.name_' . app('locale') . ' as shop_name',
                    DB::raw("CASE 
                        WHEN shift_additions.type = 1 THEN shifts.date 
                        ELSE shift_additions.date 
                    END as date"),
                    DB::raw("CASE 
                        WHEN shift_additions.type = 1 THEN shifts.name 
                        ELSE NULL 
                    END as shift_name"),
                    DB::raw("CASE 
                        WHEN shift_additions.type = 1 THEN shifts.start_time 
                        ELSE shift_additions.start_time 
                    END as start_time"),
                    DB::raw("CASE 
                        WHEN shift_additions.type = 1 THEN shifts.end_time 
                        ELSE shift_additions.end_time 
                    END as end_time")
                )
                ->first();
        } elseif ($data['type'] === 'deletion') {
            $detail = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_deletions', 'shift_deletions.employee_id', '=', 'employees.id')
                ->leftJoin('shifts', function ($join) {
                    $join->on('shifts.id', '=', 'shift_deletions.shift_id')
                        ->where('shift_deletions.type', '=', ShiftRule::SHIFT_MODE_ROTATING);
                })
                ->leftJoin('shift_custom_times', function ($join) {
                    $join->on('shift_custom_times.id', '=', 'shift_deletions.shift_id')
                        ->where('shift_deletions.type', '=', ShiftRule::SHIFT_MODE_CUSTOM);
                })
                ->leftJoin('shops', function ($join) {
                    $join->on('shops.id', '=', DB::raw("CASE 
                        WHEN shift_deletions.type = 1 THEN shifts.shop_id 
                        ELSE shift_custom_times.shop_id 
                    END"));
                })
                ->leftJoin('employees as approver', 'approver.id', '=', 'shift_deletions.approved_by')
                ->where([
                    ['companies.id', $compnayId],
                    ['shift_deletions.id', $data['id']]
                ])
                ->select(
                    'shift_deletions.id',
                    'shift_deletions.status',
                    'shift_deletions.type',
                    DB::raw("CASE 
                        WHEN shift_deletions.type = 1 THEN 'rotating'
                        WHEN shift_deletions.type = 2 THEN 'custom'
                    END as shift_mode"),
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS applier"),
                    'positions.name_' . app('locale') . ' as position',
                    'shift_deletions.apply_time',
                    'shift_deletions.apply_remarks',
                    'shift_deletions.approved_at',
                    DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                    'shift_deletions.approved_remarks',
                    'shops.id as shop_id',
                    'shops.name_' . app('locale') . ' as shop_name',
                    DB::raw("CASE 
                        WHEN shift_deletions.type = 1 THEN shifts.date 
                        ELSE shift_custom_times.date 
                    END as date"),
                    DB::raw("CASE 
                        WHEN shift_deletions.type = 1 THEN shifts.name 
                        ELSE NULL
                    END as shift_name"),
                    DB::raw("CASE 
                            WHEN shift_deletions.type = 1 THEN shifts.start_time 
                            ELSE shift_custom_times.start_time 
                        END as start_time"),
                    DB::raw("CASE 
                        WHEN shift_deletions.type = 1 THEN shifts.end_time 
                        ELSE shift_custom_times.end_time 
                    END as end_time")
                )
                ->first();
        } elseif ($data['type'] === 'change') {
            $detail = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('shift_changes', 'shift_changes.shop_id', '=', 'shops.id')
                ->join('employees', 'employees.id', '=', 'shift_changes.current_employee_id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->leftJoin('shifts as current', function ($join) {
                    $join->on('current.id', '=', 'shift_changes.current_shift_id')
                        ->where('shift_changes.type', '=', ShiftRule::SHIFT_MODE_ROTATING);
                })
                ->leftJoin('shifts as target', function ($join) {
                    $join->on('target.id', '=', 'shift_changes.target_shift_id')
                        ->where('shift_changes.type', '=', ShiftRule::SHIFT_MODE_ROTATING);
                })
                ->leftJoin('shift_custom_times as current_custom', function ($join) {
                    $join->on('current_custom.id', '=', 'shift_changes.current_shift_id')
                        ->where('shift_changes.type', '=', ShiftRule::SHIFT_MODE_CUSTOM);
                })
                ->leftJoin('employees as approver', 'approver.id', '=', 'shift_changes.approved_by')
                ->where([
                    ['companies.id', $compnayId],
                    ['shift_changes.id', $data['id']]
                ])
                ->select(
                    'shift_changes.id',
                    'shift_changes.status',
                    'shift_changes.type',
                    DB::raw("CASE 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_ROTATING . " THEN 'rotating'
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_CUSTOM . " THEN 'custom'
                    END as shift_mode"),
                    'shift_changes.apply_time',
                    'shift_changes.apply_remarks',
                    'shift_changes.approved_at',
                    DB::raw("CONCAT(approver.first_name_zh, ' ', approver.last_name_zh) AS approved_by"),
                    'shift_changes.approved_remarks',
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS applier"),
                    'positions.name_' . app('locale') . ' as position',
                    'shops.id as shop_id',
                    'shops.name_' . app('locale') . ' as shop_name',
                    DB::raw("CASE 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_ROTATING . " THEN `current`.`date` 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_CUSTOM . " THEN `current_custom`.`date` 
                        ELSE NULL 
                    END AS `date`"),
                    DB::raw("CASE 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_ROTATING . " THEN `current`.`start_time` 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_CUSTOM . " THEN `current_custom`.`start_time` 
                        ELSE NULL
                    END AS `current_start_time`"),
                    DB::raw("CASE 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_ROTATING . " THEN `current`.`end_time` 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_CUSTOM . " THEN `current_custom`.`end_time` 
                        ELSE NULL
                    END AS `current_end_time`"),
                    DB::raw("CASE 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_ROTATING . " THEN `target`.`start_time` 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_CUSTOM . " THEN `shift_changes`.`start_time` 
                        ELSE NULL
                    END AS `target_start_time`"),
                    DB::raw("CASE 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_ROTATING . " THEN `target`.`end_time` 
                        WHEN shift_changes.type = " . ShiftRule::SHIFT_MODE_CUSTOM . " THEN `shift_changes`.`end_time` 
                        ELSE NULL
                    END AS `target_end_time`")
                )
                ->first();
        }

        if (!$detail) {
            return Response::fail('Detail not found', 404);
        }

        if ($detail->shift_mode === 'rotating') {
            $shiftAdditions = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_additions', 'shift_additions.employee_id', '=', 'employees.id')
                ->join('shifts', 'shifts.id', '=', 'shift_additions.shift_id')
                ->where([
                    ['companies.id', $compnayId],
                    ['shifts.shop_id', $detail->shop_id],
                    ['shifts.date', $detail->date]
                ])
                ->whereIn('shift_additions.status', [Approval::STATUS_PENDING, Approval::STATUS_APPROVED])
                ->select(
                    'shift_additions.id',
                    'shift_additions.status',
                    'shifts.start_time',
                    'shifts.end_time',
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name"),
                    'positions.name_' . app('locale') . ' as position'
                )
                ->get()
                ->toArray();

            $shiftDeletions = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_deletions', 'shift_deletions.employee_id', '=', 'employees.id')
                ->join('shifts', 'shifts.id', '=', 'shift_deletions.shift_id')
                ->where([
                    ['companies.id', $compnayId],
                    ['shifts.shop_id', $detail->shop_id],
                    ['shifts.date', $detail->date]
                ])
                ->whereIn('shift_deletions.status', [Approval::STATUS_PENDING, Approval::STATUS_APPROVED])
                ->select(
                    'shift_deletions.id',
                    'shift_deletions.status',
                    'shifts.start_time',
                    'shifts.end_time',
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name"),
                    'positions.name_' . app('locale') . ' as position'
                )
                ->get()
                ->toArray();

            $shiftChanges = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_changes', 'shift_changes.current_employee_id', '=', 'employees.id')
                ->join('shifts', 'shifts.id', '=', 'shift_changes.current_shift_id')
                ->where([
                    ['companies.id', $compnayId],
                    ['shifts.shop_id', $detail->shop_id],
                    ['shifts.date', $detail->date]
                ])
                ->whereIn('shift_changes.status', [Approval::STATUS_PENDING, Approval::STATUS_APPROVED])
                ->select(
                    'shift_changes.id',
                    'shift_changes.status',
                    'shifts.start_time',
                    'shifts.end_time',
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name"),
                    'positions.name_' . app('locale') . ' as position'
                )
                ->get()
                ->toArray();
        } elseif ($detail->shift_mode === 'custom') {
            $shiftAdditions = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_additions', 'shift_additions.employee_id', '=', 'employees.id')
                ->where([
                    ['companies.id', $compnayId],
                    ['shift_additions.shop_id', $detail->shop_id],
                    ['shift_additions.date', $detail->date]
                ])
                ->whereIn('shift_additions.status', [Approval::STATUS_PENDING, Approval::STATUS_APPROVED])
                ->select(
                    'shift_additions.id',
                    'shift_additions.status',
                    'shift_additions.start_time',
                    'shift_additions.end_time',
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name"),
                    'positions.name_' . app('locale') . ' as position'
                )
                ->get()
                ->toArray();

            $shiftDeletions = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_deletions', 'shift_deletions.employee_id', '=', 'employees.id')
                ->join('shift_custom_times', 'shift_custom_times.id', '=', 'shift_deletions.shift_id')
                ->where([
                    ['companies.id', $compnayId],
                    ['shift_custom_times.shop_id', $detail->shop_id],
                    ['shift_custom_times.date', $detail->date]
                ])
                ->whereIn('shift_deletions.status', [Approval::STATUS_PENDING, Approval::STATUS_APPROVED])
                ->select(
                    'shift_deletions.id',
                    'shift_deletions.status',
                    'shift_custom_times.start_time',
                    'shift_custom_times.end_time',
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name"),
                    'positions.name_' . app('locale') . ' as position'
                )
                ->get()
                ->toArray();

            $shiftChanges = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
                ->join('shift_changes', 'shift_changes.current_employee_id', '=', 'employees.id')
                ->join('shift_custom_times', 'shift_custom_times.id', '=', 'shift_changes.current_shift_id')
                ->where([
                    ['companies.id', $compnayId],
                    ['shift_changes.shop_id', $detail->shop_id],
                    ['shift_custom_times.date', $detail->date]
                ])
                ->whereIn('shift_changes.status', [Approval::STATUS_PENDING, Approval::STATUS_APPROVED])
                ->select(
                    'shift_changes.id',
                    'shift_changes.status',
                    'shift_changes.start_time',
                    'shift_changes.end_time',
                    DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name"),
                    'positions.name_' . app('locale') . ' as position'
                )
                ->get()
                ->toArray();
        }

        $records = array_merge($shiftAdditions, $shiftDeletions, $shiftChanges);

        foreach ($records as $record) {
            $record->status = Approval::STATUS_TEXT[$record->status];
        }

        $applications = [
            Approval::STATUS_TEXT[Approval::STATUS_PENDING]  => [],
            Approval::STATUS_TEXT[Approval::STATUS_APPROVED] => [],
        ];

        $applications = collect($records)->groupBy('status')->reduce(function ($result, $item, $key) {
            if (isset($result[$key])) {
                $result[$key] = $item;
            } else {
                $result[$key] = $item;
            }
            return $result;
        }, $applications);

        $detail->status = Approval::STATUS_TEXT[$detail->status];
        $detail->type = $data['type'];
        $detail->applications = $applications;

        if ($data['type'] === 'change') {
            $detail->current_start_time = Carbon::parse($detail->current_start_time)->format('H:i');
            $detail->current_end_time   = Carbon::parse($detail->current_end_time)->format('H:i');
            $detail->target_start_time  = Carbon::parse($detail->target_start_time)->format('H:i');
            $detail->target_end_time    = Carbon::parse($detail->target_end_time)->format('H:i');
        } else {
            $detail->start_time = Carbon::parse($detail->start_time)->format('H:i');
            $detail->end_time   = Carbon::parse($detail->end_time)->format('H:i');
        }

        return Response::ok($detail);
    }

    public function checkShiftEditApplication(array $data): JsonResponse
    {
        $table = "shift_{$data['type']}s";
        $employeeColumn = ($data['type'] === 'change') ? "{$table}.current_employee_id" : "{$table}.employee_id";
        $shiftColumn = ($data['type'] === 'change') ? "{$table}.current_shift_id" : "{$table}.shift_id";

        $application = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join($table, $employeeColumn, '=', 'employees.id')
            ->leftJoin('shifts', 'shifts.id', '=', $shiftColumn)
            ->where([
                ['companies.id', app('company_id')],
                ["{$table}.id", $data['id']],
                ["{$table}.status", Approval::STATUS_PENDING]
            ])
            ->select(
                "{$table}.id",
                "{$table}.type",
                'employees.id as employee_id',
                'shifts.id as shift_id',
                'shifts.suggested_people',
                'shifts.date',
            )
            ->first();

        if (!$application) {
            return Response::fail('Application not found', 404);
        }

        if ($data['type'] === 'deletion' && $application->type === ShiftRule::SHIFT_MODE_CUSTOM) {
            return Response::fail('Invalid shift mode');
        }

        $response = [
            'id'     => $application->id,
            'type'   => $data['type'],
            'result' => 'ok'
        ];

        if ($data['type'] === 'addition') {
            if ($application->type === ShiftRule::SHIFT_MODE_ROTATING) {
                $weekStart = Carbon::parse($application->date)->startOfWeek(Carbon::MONDAY);
                $weekEnd = Carbon::parse($application->date)->endOfWeek(Carbon::SUNDAY);

                $shifts = DB::table('shift_employees')
                    ->join('shifts', 'shift_employees.shift_id', '=', 'shifts.id')
                    ->where('shift_employees.employee_id', $application->employee_id)
                    ->whereBetween('shifts.date', [$weekStart, $weekEnd])
                    ->select('shifts.start_time', 'shifts.end_time')
                    ->get();

                $totalMinutes = 0;

                foreach ($shifts as $shift) {
                    $startTime = Carbon::parse($shift->start_time);
                    $endTime = Carbon::parse($shift->end_time);
                    $totalMinutes += $endTime->diffInMinutes($startTime);
                }

                $totalHours = $totalMinutes / 60;

                if ($totalHours > 48) {
                    $response['result'] = 'overtime';
                    return Response::ok($response);
                }
            } elseif ($application->type === ShiftRule::SHIFT_MODE_CUSTOM) {
                $shiftAddition = DB::table('shift_additions')
                    ->where('shift_additions.id', $application->id)
                    ->select(
                        'shift_additions.shop_id',
                        'shift_additions.employee_id',
                        'shift_additions.date'
                    )
                    ->first();

                $weekStart = Carbon::parse($shiftAddition->date)->startOfWeek(Carbon::MONDAY);
                $weekEnd = Carbon::parse($shiftAddition->date)->endOfWeek(Carbon::SUNDAY);

                $times = DB::table('shift_custom_times')
                    ->where([
                        ['employee_id', $shiftAddition->employee_id]
                    ])
                    ->whereBetween('date',  [$weekStart, $weekEnd])
                    ->select(
                        'start_time',
                        'end_time'
                    )
                    ->get();

                $totalMinutes = 0;

                foreach ($times as $time) {
                    $startTime = Carbon::parse($time->start_time);
                    $endTime = Carbon::parse($time->end_time);
                    $totalMinutes += $endTime->diffInMinutes($startTime);
                }

                $totalHours = round($totalMinutes / 60, 2);

                if ($totalHours > 48) {
                    $response['result'] = 'overtime';
                    return Response::ok($response);
                }
            }
        } elseif ($data['type'] === 'deletion') {
            $shift = DB::table('shifts')
                ->join('shift_employees', 'shift_employees.shift_id', 'shifts.id')
                ->where([
                    ['shifts.id', $application->shift_id]
                ])
                ->select(DB::raw('COUNT(shift_employees.id) as current_people'))
                ->first();

            if ($shift->current_people < $application->suggested_people) {
                $response['result'] = 'less';
                $response['current_people'] = $shift->current_people;
                return Response::ok($response);
            }
        }

        return Response::ok($response);
    }

    public function approveShiftEditApplication(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            if ($data['type'] === 'addition') {
                $application = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_additions', 'shift_additions.employee_id', '=', 'employees.id')
                    ->leftJoin('shifts', 'shifts.id', '=', 'shift_additions.shift_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_additions.id', $data['id']]
                    ])
                    ->select(
                        'shift_additions.id',
                        'shift_additions.status',
                        'shift_additions.type',
                        'shift_additions.shift_id',
                        'shift_additions.employee_id',
                        DB::raw("CASE 
                            WHEN shift_additions.type = 2 THEN shift_additions.shop_id 
                            ELSE shifts.shop_id 
                        END AS shop_id"),
                        DB::raw("CASE 
                            WHEN shift_additions.type = 2 THEN shift_additions.date 
                            ELSE shifts.date 
                        END AS date"),
                        DB::raw("CASE 
                            WHEN shift_additions.type = 2 THEN shift_additions.start_time 
                            ELSE shifts.start_time 
                        END AS start_time"),
                        DB::raw("CASE 
                            WHEN shift_additions.type = 2 THEN shift_additions.end_time 
                            ELSE shifts.end_time 
                        END AS end_time")
                    )
                    ->first();
            } elseif ($data['type'] === 'deletion') {
                $application = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_deletions', 'shift_deletions.employee_id', '=', 'employees.id')
                    ->leftJoin('shifts', 'shifts.id', '=', 'shift_deletions.shift_id')
                    ->leftJoin('shift_custom_times', 'shift_custom_times.id', '=', 'shift_deletions.shift_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_deletions.id', $data['id']]
                    ])
                    ->select(
                        'shift_deletions.id',
                        'shift_deletions.status',
                        'shift_deletions.type',
                        DB::raw("CASE 
                            WHEN shift_deletions.type = 2 THEN shift_custom_times.shop_id 
                            ELSE shifts.shop_id 
                        END AS shop_id"),
                        DB::raw("CASE 
                            WHEN shift_deletions.type = 2 THEN shift_custom_times.id 
                            ELSE shift_deletions.shift_id 
                        END AS shift_id"),
                        DB::raw("CASE 
                            WHEN shift_deletions.type = 2 THEN shift_custom_times.date 
                            ELSE shifts.date 
                        END AS date"),
                        DB::raw("CASE 
                                WHEN shift_deletions.type = 2 THEN shift_custom_times.start_time 
                                ELSE shifts.start_time 
                            END AS start_time"),
                        DB::raw("CASE 
                            WHEN shift_deletions.type = 2 THEN shift_custom_times.end_time 
                            ELSE shifts.end_time 
                        END AS end_time"),
                        'shift_deletions.employee_id'
                    )
                    ->first();
            } elseif ($data['type'] === 'change') {
                $application = DB::table('companies')
                    ->join('employees', 'employees.company_id', '=', 'companies.id')
                    ->join('shift_changes', 'shift_changes.current_employee_id', '=', 'employees.id')
                    ->leftJoin('shifts', 'shifts.id', '=', 'shift_changes.current_shift_id')
                    ->leftJoin('shift_custom_times', 'shift_custom_times.id', '=', 'shift_changes.current_shift_id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['shift_changes.id', $data['id']]
                    ])
                    ->select(
                        'shift_changes.id',
                        'shift_changes.status',
                        'shift_changes.type',
                        DB::raw("CASE 
                            WHEN shift_changes.type = 2 THEN shift_custom_times.id 
                            ELSE shift_changes.current_shift_id 
                        END AS current_shift_id"),
                        'shift_changes.current_employee_id',
                        'shift_changes.target_shift_id',
                        'shift_changes.start_time',
                        'shift_changes.end_time'
                    )
                    ->first();
            }

            if (!$application) {
                return Response::fail('Application not found', 404);
            }

            if ($application->status != Approval::STATUS_PENDING) {
                return Response::fail('Invalid status');
            }

            $table = "shift_{$data['type']}s";

            if ($data['action'] === 'reject') {
                DB::table($table)
                    ->where('id', $application->id)
                    ->update([
                        'status'           => Approval::STATUS_REJECTED,
                        'approved_at'      => now(),
                        'approved_by'      => auth()->id(),
                        'approved_remarks' => $data['approved_remarks']
                    ]);
            } elseif ($data['action'] === 'accept') {
                if ($data['type'] === 'addition') {
                    if ($application->type === ShiftRule::SHIFT_MODE_ROTATING) {
                        DB::table('shift_employees')->insert([
                            'shift_id'    => $application->shift_id,
                            'employee_id' => $application->employee_id
                        ]);
                    } elseif ($application->type === ShiftRule::SHIFT_MODE_CUSTOM) {
                        DB::table('shift_custom_times')->insert([
                            'shop_id'     => $application->shop_id,
                            'employee_id' => $application->employee_id,
                            'date'        => $application->date,
                            'start_time'  => $application->start_time,
                            'end_time'    => $application->end_time,
                        ]);
                    }
                } elseif ($data['type'] === 'deletion') {
                    if ($application->type === ShiftRule::SHIFT_MODE_ROTATING) {
                        DB::table('shift_employees')
                            ->where('shift_id', $application->shift_id)
                            ->where('employee_id', $application->employee_id)
                            ->delete();
                    } elseif ($application->type === ShiftRule::SHIFT_MODE_CUSTOM) {
                        DB::table('shift_custom_times')
                            ->where('shop_id', $application->shop_id)
                            ->where('employee_id', $application->employee_id)
                            ->where('date', $application->date)
                            ->where('start_time', $application->start_time)
                            ->where('end_time', $application->end_time)
                            ->delete();
                    }
                } elseif ($data['type'] === 'change') {
                    if ($application->type === ShiftRule::SHIFT_MODE_ROTATING) {
                        DB::table('shift_employees')
                            ->where('shift_id', $application->current_shift_id)
                            ->where('employee_id', $application->current_employee_id)
                            ->delete();

                        DB::table('shift_employees')->insert([
                            'shift_id'    => $application->target_shift_id,
                            'employee_id' => $application->current_employee_id
                        ]);
                    } elseif ($application->type === ShiftRule::SHIFT_MODE_CUSTOM) {
                        DB::table('shift_custom_times')
                            ->where('id', $application->current_shift_id)
                            ->update([
                                'start_time' => $application->start_time,
                                'end_time'   => $application->end_time
                            ]);
                    }
                }

                DB::table($table)
                    ->where('id', $application->id)
                    ->update([
                        'status'           => Approval::STATUS_APPROVED,
                        'approved_at'      => now(),
                        'approved_by'      => auth()->id(),
                        'approved_remarks' => $data['approved_remarks']
                    ]);
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift edit approved successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to approve shift edit', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to approve shift edit');
        }
    }
}
