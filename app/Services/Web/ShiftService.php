<?php

namespace App\Services\Web;

use App\Models\Approval;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeWorkDetail;
use App\Models\Grade;
use App\Models\Shift;
use App\Constants\Approval as ApprovalConstants;
use App\Constants\EmployeeWorkLocation as EmployeeWorkLocationConstants;
use App\Constants\File;
use App\Constants\Shift as ShiftConstants;
use App\Constants\ShiftRule;
use App\Exceptions\CustomException;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ShiftService
{
    public function getShopShifts(array $data, string $shopId): JsonResponse
    {
        $type = $data['type'];

        $query = DB::table('shifts')
            ->leftJoin('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
            ->where('shifts.shop_id', $shopId)
            ->whereBetween('shifts.date', [
                Carbon::parse($data['start_time'])->toDateString(),
                Carbon::parse($data['end_time'])->toDateString()
            ])
            ->select(
                'shifts.id',
                'shifts.date',
                'shifts.name',
                'shifts.start_time',
                'shifts.end_time',
                'shifts.suggested_people',
                DB::raw('COUNT(shift_employees.id) AS employee_count')
            )
            ->groupBy('shifts.id');

        if (in_array($type, ['week', 'day'])) {
            $query->leftJoin('employees', 'shift_employees.employee_id', '=', 'employees.id')
                ->leftJoin('files', function ($join) {
                    $join->on('files.fileable_id', '=', 'employees.id')
                        ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
                })
                ->addSelect(DB::raw("GROUP_CONCAT(
                JSON_OBJECT(
                    'id', employees.id,
                    'name', CONCAT(employees.first_name_zh, ' ', employees.last_name_zh),
                    'avatar', files.file_path
                )
            ) AS employees"));
        }

        $shifts = $query->get();

        $result = $shifts->map(function ($shift) use ($type) {
            $status = $shift->employee_count < $shift->suggested_people ? 'short' : ($shift->employee_count == $shift->suggested_people ? 'ok' : 'over');

            $response = [
                'id'            => $shift->id,
                'start'         => Carbon::parse("{$shift->date} {$shift->start_time}")->toDateTimeString(),
                'end'           => Carbon::parse("{$shift->date} {$shift->end_time}")->toDateTimeString(),
                'title'         => "{$shift->name}-{$shift->employee_count}/{$shift->suggested_people}",
                'status'        => $status,
            ];

            if (in_array($type, ['week', 'day'])) {
                $response['employees'] = !empty($shift->employees)
                    ? collect(json_decode("[{$shift->employees}]", true))
                    ->filter(fn($employee) => $employee['id'] && $employee['name'] && $employee['avatar'])
                    ->map(fn($employee) => [
                        'id' => $employee['id'],
                        'name' => $employee['name'],
                        'avatar' => url('storage/' . $employee['avatar']),
                    ])
                    ->values()
                    ->all()
                    : [];
            }

            return $response;
        });

        return Response::ok($result);
    }

    public function getShopShift(string $shopId, string $shiftId): JsonResponse
    {
        $shiftRecords = DB::table('shops')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->join('shift_rule_times', 'shift_rule_times.id', '=', 'shifts.shift_rule_time_id')
            ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
            ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->join('companies', 'companies.id', '=', 'shops.company_id')
            ->where([
                ['shops.id', '=', $shopId],
                ['shifts.id', '=', $shiftId],
                ['companies.id', '=', app('company_id')],
            ])
            ->select(
                'shifts.id as shift_id',
                'shifts.date',
                'shift_rule_times.name',
                'shift_rule_times.start_time',
                'shift_rule_times.end_time',
                'employees.id AS employee_id',
                'employees.code',
                'employees.remarks',
                'employee_work_details.position_id',
                'employee_work_details.employment_mode',
                'positions.name_' . app('locale') . ' as position',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en")
            )
            ->get();

        if ($shiftRecords->isEmpty()) {
            throw new NotFoundException('Shift not found');
        }

        $shiftData = $shiftRecords->groupBy('date')->map(function ($shiftsGroup) {
            $baseShift = $shiftsGroup->first();

            $employees = $shiftsGroup->map(function ($record) {
                return [
                    'id'              => $record->employee_id,
                    'code'            => $record->code,
                    'name_zh'         => $record->name_zh,
                    'name_en'         => $record->name_en,
                    'position'        => $record->position,
                    'employment_mode' => __('translations.shift_rule.employment_mode.' . ShiftRule::EMPLOYMENT_MODE_TEXT[$record->employment_mode]),
                    'remarks'         => $record->remarks
                ];
            })->toArray();

            return [
                'id'         => $baseShift->shift_id,
                'date'       => $baseShift->date,
                'name'       => $baseShift->name,
                'start_time' => $baseShift->start_time,
                'end_time'   => $baseShift->end_time,
                'employees'  => $employees,
            ];
        })->values()->toArray();

        return Response::ok($shiftData);
    }

    public function getShopAvailableEmployees(string $shopId): JsonResponse
    {
        $employees = DB::table('shops')
            ->select(
                'employees.id',
                'employees.code',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en")
            )
            ->join('employee_work_locations', 'employee_work_locations.shop_id', '=', 'shops.id')
            ->join('employees', 'employees.id', '=', 'employee_work_locations.employee_id')
            ->where('shops.id', $shopId)
            ->get();

        return Response::ok($employees);
    }

    public function getShopShiftEmployee(string $shopId, string $shiftId, string $employeeId): JsonResponse
    {
        $shopShiftEmployee = DB::table('shops')
            ->join('companies', 'companies.id', '=', 'shops.company_id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->join('shift_rule_times', 'shift_rule_times.id', '=', 'shifts.shift_rule_time_id')
            ->join('shift_rules', 'shift_rules.id', '=', 'shift_rule_times.shift_rule_id')
            ->join('shift_employees', 'shift_employees.shift_id', '=', 'shifts.id')
            ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->where([
                ['shops.id', '=', $shopId],
                ['shifts.id', '=', $shiftId],
                ['employees.id', '=', $employeeId],
                ['companies.id', '=', app('company_id')],
            ])
            ->select(
                'employees.id as employee_id',
                'employees.code',
                DB::raw("CONCAT(employees.first_name_zh, employees.last_name_zh) as employee_name_zh"),
                DB::raw("CONCAT(employees.first_name_en, employees.last_name_en) as employee_name_en"),
                'employees.phone',
                'employees.personal_email as email',
                'employee_work_details.grade_id',
                'positions.name_' . app('locale') . ' as position',
                'shops.id as shop_id',
                'shops.name_zh as shop_name_zh',
                'shops.name_en as shop_name_en',
                'shift_rules.type',
                'shifts.date',
                'shift_rule_times.name as shift_rule_time_name',
                'shift_rule_times.start_time',
                'shift_rule_times.end_time',
            )
            ->first();

        if (!$shopShiftEmployee) {
            throw new NotFoundException('Shop shift employee not found');
        }

        $shopShiftEmployee->type = __('translations.shift_rule.type.' . ShiftRule::TYPE_TEXT[$shopShiftEmployee->type]);

        return Response::ok($shopShiftEmployee);
    }

    public function getApprovalByDepartments($parameter, $companyId)
    {
        $shifts = [];
        $departments = $parameter['departments'] ?? '';
        if (empty($departments)) {
            $departments = Department::where('company_id', $companyId)
                ->where('deleted_at', NULL)
                ->pluck('id');
        } else {
            $departments = explode(',', $departments);
        }

        $employeeIdsByDep = EmployeeWorkDetail::whereIn('department_id', $departments)
            ->pluck('employee_id');
        $employees = Employee::where('company_id', $companyId)
            ->whereIn('id', $employeeIdsByDep)
            ->where('deleted_at', NULL)
            ->with(['workDetail' => function ($wdQuery) {
                $wdQuery->with(['department'])->with(['position']);
            }])
            ->with(['shifts' => function ($sQuery) {
                $sQuery->where('status', '<>', ShiftConstants::STATUS_CANCELLED)
                    ->with(['approval'])
                    ->orderby('date', 'desc')
                    ->orderby('start_time', 'asc');
            }])
            ->with(['workLocations' => function ($wlQuery) {
                $wlQuery->where('is_primary', EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_YES)
                    ->with(['shop']);
            }])
            ->get();
        foreach ($employees as $employee) {
            $employeeLastNameCn = $employee->last_name_zh ?? '';
            $employeeFirstNameCn = $employee->first_name_zh ?? '';
            $employeeLastNameEn = $employee->last_name_en ?? '';
            $employeeFirstNameEn = $employee->first_name_en ?? '';
            $employeeNickName = $employee->nickname ?? '';
            $departmentNameCn = $employee->workDetail->department->name_zh ?? '';
            $departmentNameEn = $employee->workDetail->department->name_en ?? '';
            $positionNameCn = $employee->workDetail->position->name_zh ?? '';
            $positionNameEn = $employee->workDetail->position->name_en ?? '';
            $shopNameCn = $employee->workLocations[0]->shop->name_zh ?? '';
            $shopNameEn = $employee->workLocations[0]->shop->name_en ?? '';
            if (!$employee->shifts) {
                continue;
            }

            foreach ($employee->shifts as $shift) {
                if (!$shift->approval->status === ApprovalConstants::STATUS_WAITING) {
                    continue;
                }

                list($getYear, $getMonth, $getDay) = explode('-', $shift->date);
                $shifts[$employee->id][$getYear . '-' . $getMonth][] = [
                    'employee_id'            => $employee->id,
                    'employee_last_name_zh'  => $employeeLastNameCn,
                    'employee_last_name_en'  => $employeeLastNameEn,
                    'employee_first_name_zh' => $employeeFirstNameCn,
                    'employee_first_name_en' => $employeeFirstNameEn,
                    'employee_nickname'      => $employeeNickName,
                    'department_name_zh'     => $departmentNameCn,
                    'department_name_en'     => $departmentNameEn,
                    'position_name_zh'       => $positionNameCn,
                    'position_name_en'       => $positionNameEn,
                    'shop_name_zh'           => $shopNameCn,
                    'shop_name_en'           => $shopNameEn,
                    'shift_id'               => $shift->id,
                    'shift_date'             => $shift->date,
                    'shift_start_time'       => $shift->start_time,
                    'shift_end_time'         => $shift->end_time,
                    'approval_created_at'    => $shift->approval->created_at->format('Y-m-d')
                ];
            }
        }

        return $shifts;
    }

    public function updateShift($data, $companyId)
    {
        $getShifts = Shift::where('company_id', $companyId)
            ->whereIn('id', $data['shift_ids'])
            ->get();
        $levels = $this->makeLevels($companyId);
        \DB::connection()->beginTransaction();
        try {
            foreach ($getShifts as $shift) {
                $shiftId = $shift->id;
                $employeeId = $shift->employee_id;
                // 檢查同一日目標修正時段, 是否與其他時段衝突
                $sameDateShifts = Shift::where('company_id', $companyId)
                    ->where('employee_id', $employeeId)
                    ->where('date', $shift['date'])
                    ->where('id', '<>', $shiftId)
                    ->where('status', '<>', ShiftConstants::STATUS_CANCELLED)
                    ->get();
                $pass = 1;
                // 不更新相同時段
                if (
                    \Carbon\Carbon::parse($data['start_time'])->format('H:i') === \Carbon\Carbon::parse($shift->start_time)->format('H:i') &&
                    \Carbon\Carbon::parse($data['end_time'])->format('H:i') === \Carbon\Carbon::parse($shift->end_time)->format('H:i')
                ) {
                    continue;
                }

                foreach ($sameDateShifts as $sameDateShift) {
                    // 修改的start & end 在其他時段的區間內
                    if (
                        $data['start_time'] > $sameDateShift->start_time && $data['start_time'] < $sameDateShift->end_time &&
                        $data['end_time'] > $sameDateShift->start_time && $data['end_time'] < $sameDateShift->end_time
                    ) {
                        $pass = 0;
                        break;
                    }

                    // 修改的start 在其他時段的區間內
                    if (
                        $data['start_time'] > $sameDateShift->start_time && $data['start_time'] < $sameDateShift->end_time &&
                        $data['end_time'] > $sameDateShift->start_time && $data['end_time'] > $sameDateShift->end_time
                    ) {
                        $pass = 0;
                        break;
                    }

                    // 修改的end 在其他時段的區間內
                    if (
                        $data['start_time'] < $sameDateShift->start_time && $data['start_time'] < $sameDateShift->end_time &&
                        $data['end_time'] > $sameDateShift->start_time && $data['end_time'] < $sameDateShift->end_time
                    ) {
                        $pass = 0;
                        break;
                    }

                    // 修改的start & end 包含在其他時段的區間
                    if (
                        $data['start_time'] < $sameDateShift->start_time && $data['start_time'] < $sameDateShift->end_time &&
                        $data['end_time'] > $sameDateShift->start_time && $data['end_time'] > $sameDateShift->end_time
                    ) {
                        $pass = 0;
                        break;
                    }
                }

                if ($pass === 0) {
                    continue;
                }

                // 新建一筆新的shift
                $newShift = Shift::create([
                    'status'      => ShiftConstants::STATUS_UPDATED,
                    'date'        => $shift['date'],
                    'start_time'  => $data['start_time'],
                    'end_time'    => $data['end_time'],
                    'employee_id' => $shift['employee_id'],
                    'company_id'  => $companyId
                ]);
                Approval::insert([
                    'type'       => ApprovalConstants::TYPE_SHIFT,
                    'related_id' => $newShift->id,
                    'status'     => ApprovalConstants::STATUS_WAITING,
                    'levels'     => json_encode($levels)
                ]);
                // 更新所有之前關聯的歷程
                Shift::where('latest_shift_id', $shiftId)->update([
                    'latest_shift_id' => $newShift->id
                ]);
                // 更新上一筆資料
                Shift::where('id', $shiftId)->update([
                    'latest_shift_id' => $newShift->id,
                    'status'          => ShiftConstants::STATUS_CANCELLED
                ]);
            }

            \DB::connection()->commit();
        } catch (\Exception $e) {
            \Log::emergency($e->getMessage());
            \DB::connection()->rollback();
            throw new CustomException('An exception occurred while saving the approval shifts: ', $e->getMessage());
        }
        return [
            'message' => 'Update shifts have been saved successfully'
        ];
    }

    public function saveApprovalMonthly($data, $companyId)
    {
        $getShifts = $this->queryShift($companyId, $data['year_month']);
        $levels = $this->makeLevels($companyId);
        $insertData = [];
        foreach ($getShifts as $shift) {
            if ($shift->approval) {
                continue;
            }

            $insertData[] = [
                'type'       => ApprovalConstants::TYPE_SHIFT,
                'related_id' => $shift->id,
                'status'     => ApprovalConstants::STATUS_WAITING,
                'levels'     => json_encode($levels)
            ];
        }

        \DB::connection()->beginTransaction();
        try {
            Approval::insert($insertData);
            \DB::connection()->commit();
        } catch (\Exception $e) {
            \DB::connection()->rollback();
            throw new CustomException('An exception occurred while saving the approval shifts: ', $e->getMessage());
        }
        return [
            'message' => 'Approval shifts have been saved successfully'
        ];
    }

    public function saveDraftMonthly($data, $companyId)
    {
        $insertData = [];
        foreach ($data['schedules'] as $schedule) {
            foreach ($data['employee_ids'] as $employeeId) {
                $insertData[] = [
                    'status'      => ShiftConstants::STATUS_SCHEDULED,
                    'date'        => $data['year_month'] . '-' . $schedule['day'],
                    'start_time'  => $schedule['start_time'],
                    'end_time'    => $schedule['end_time'],
                    'employee_id' => $employeeId,
                    'company_id'  => $companyId
                ];
            }
        }

        \DB::connection()->beginTransaction();
        try {
            Shift::insert($insertData);
            \DB::connection()->commit();
        } catch (\Exception $e) {
            \DB::connection()->rollback();
            throw new CustomException('An exception occurred while saving the draft shifts: ', $e->getMessage());
        }
        return [
            'message' => 'Draft shifts have been saved successfully'
        ];
    }

    public function getAllYearly($parameter)
    {
        $shifts = [];
        $companyId = $parameter['companyId'];
        $year = $parameter['year'];
        $getShifts = $this->queryShift($companyId, $year);
        foreach ($getShifts as $shift) {
            list($getYear, $getMonth, $getDay) = explode('-', $shift->date);
            $totalCount = 1;
            $approvalCreatedAt = '';
            $draftCount = 0;
            $draftScheduled = 0;
            $draftUpdated = 0;
            $approvedScheduled = 0;
            $approvedUpdated = 0;
            $waitingScheduled = 0;
            $waitingUpdated = 0;
            $rejectedScheduled = 0;
            $rejectedUpdated = 0;
            // 如果是審核狀態
            if ($shift->approval) {
                $approvalCreatedAt = \Carbon\Carbon::parse($shift->approval->created_at)->format('Y-m-d');
                if (
                    $shift->approval->status === ApprovalConstants::STATUS_APPROVED
                    && $shift->status === ShiftConstants::STATUS_SCHEDULED
                ) {
                    $approvedScheduled = 1;
                }

                if (
                    $shift->approval->status === ApprovalConstants::STATUS_APPROVED
                    && $shift->status === ShiftConstants::STATUS_UPDATED
                ) {
                    $approvedUpdated = 1;
                }

                if (
                    $shift->approval->status === ApprovalConstants::STATUS_WAITING
                    && $shift->status === ShiftConstants::STATUS_SCHEDULED
                ) {
                    $waitingScheduled = 1;
                }

                if (
                    $shift->approval->status === ApprovalConstants::STATUS_WAITING
                    && $shift->status === ShiftConstants::STATUS_UPDATED
                ) {
                    $waitingUpdated = 1;
                }

                if (
                    $shift->approval->status === ApprovalConstants::STATUS_REJECTED
                    && $shift->status === ShiftConstants::STATUS_SCHEDULED
                ) {
                    $rejectedScheduled = 1;
                }

                if (
                    $shift->approval->status === ApprovalConstants::STATUS_REJECTED
                    && $shift->status === ShiftConstants::STATUS_UPDATED
                ) {
                    $rejectedUpdated = 1;
                }
            } else {
                $draftCount = 1;
                if ($shift->status === ShiftConstants::STATUS_SCHEDULED) {
                    $draftScheduled = 1;
                }

                if ($shift->status === ShiftConstants::STATUS_UPDATED) {
                    $draftUpdated = 1;
                }
            }

            if (!isset($shifts[$getMonth])) {
                $approvalCreatedAts = [];
                if (!empty($approvalCreatedAt)) {
                    $approvalCreatedAts[] = $approvalCreatedAt;
                }
            } else {
                $totalCount = (int)$shifts[$getMonth]['total_count'] + 1;
                $draftCount = (int)$shifts[$getMonth]['draft_count'] + $draftCount;
                $draftScheduled = (int)$shifts[$getMonth]['draft_scheduled'] + $draftScheduled;
                $draftUpdated = (int)$shifts[$getMonth]['draft_updated'] + $draftUpdated;
                $approvedScheduled = (int)$shifts[$getMonth]['approved_scheduled'] + $approvedScheduled;
                $approvedUpdated = (int)$shifts[$getMonth]['approved_updated'] + $approvedUpdated;
                $waitingScheduled = (int)$shifts[$getMonth]['waiting_scheduled'] + $waitingScheduled;
                $waitingUpdated = (int)$shifts[$getMonth]['waiting_updated'] + $waitingUpdated;
                $rejectedScheduled = (int)$shifts[$getMonth]['rejected_scheduled'] + $rejectedScheduled;
                $rejectedUpdated = (int)$shifts[$getMonth]['rejected_updated'] + $rejectedUpdated;
                $approvalCreatedAts = $shifts[$getMonth]['approval_created_at'];
                if (!empty($approvalCreatedAt) && !in_array($approvalCreatedAt, $approvalCreatedAts)) {
                    $approvalCreatedAts[] = $approvalCreatedAt;
                }
            }

            $shifts[$getMonth] = [
                'total_count'         => $totalCount,
                'draft_count'         => $draftCount,
                'draft_scheduled'     => $draftScheduled,
                'draft_updated'       => $draftUpdated,
                'approved_scheduled'  => $approvedScheduled,
                'approved_updated'    => $approvedUpdated,
                'waiting_scheduled'   => $waitingScheduled,
                'waiting_updated'     => $waitingUpdated,
                'rejected_scheduled'  => $rejectedScheduled,
                'rejected_updated'    => $rejectedUpdated,
                'approval_created_at' => $approvalCreatedAts
            ];
        }

        return $shifts;
    }

    public function getAllMonthly($parameter)
    {
        $shifts = [];
        $companyId = $parameter['companyId'];
        $year = $parameter['year'];
        $month = $parameter['month'];
        $getShifts = $this->queryShift($companyId, $year . '-' . $month);
        foreach ($getShifts as $shift) {
            list($getYear, $getMonth, $getDay) = explode('-', $shift->date);
            $shiftStatus = ShiftConstants::STATUS_TEXT[$shift->status];
            $isDraft = ShiftConstants::IS_DRAFT_YES;
            $approvalStatus = '';
            $approvalCreatedAt = '';
            $updatedRecords = [];
            if ($shift->approval) {
                $isDraft = ShiftConstants::IS_DRAFT_NO;
                $approvalStatus = ApprovalConstants::APPROVAL_STATUS_TEXT[$shift->approval->status];
                $approvalCreatedAt = \Carbon\Carbon::parse($shift->approval->created_at)->format('Y-m-d');
            }

            if ($shift->updatedRecords) {
                foreach ($shift->updatedRecords as $updatedRecord) {
                    $updatedRecords[] = [
                        'shift_id'     => $updatedRecord->id,
                        'employee'     => $updatedRecord->employee_id,
                        'start_time'   => $updatedRecord->start_time,
                        'end_time'     => $updatedRecord->end_time,
                        'shift_status' => ShiftConstants::STATUS_TEXT[$updatedRecord->status],
                        'created_at'   => \Carbon\Carbon::parse($updatedRecord->created_at)->format('Y-m-d H:i:s')
                    ];
                }
            }

            $showData = [
                'shift_id'            => $shift->id,
                'employee'            => $shift->employee_id,
                'start_time'          => $shift->start_time,
                'end_time'            => $shift->end_time,
                'shift_status'        => $shiftStatus,
                'is_draft'            => $isDraft,
                'approval_status'     => $approvalStatus,
                'approval_created_at' => $approvalCreatedAt,
                'updated_records'     => $updatedRecords
            ];
            if (!isset($shifts[$getDay])) {
                $shifts[$getDay][] = $showData;
            } else {
                $getHistories = $shifts[$getDay];
                $getHistories[] = $showData;
                $shifts[$getDay] = $getHistories;
            }
        }
        return $shifts;
    }

    private function queryShift($companyId, $date)
    {
        return Shift::where('company_id', $companyId)
            ->where('status', '<>', ShiftConstants::STATUS_CANCELLED)
            ->where('date', 'like', '%' . $date . '%')
            ->with(['approval'])
            ->with(['updatedRecords'])
            ->get();
    }

    private function makeLevels($companyId)
    {
        $levels = [];
        $grades = Grade::where('company_id', $companyId)->get();
        $numLevels = 3;
        for ($i = 0; $i < $numLevels; $i++) {
            $levels[] = [
                'grade_id'  => $grades->random()->id,
                'status'    => ApprovalConstants::STATUS_WAITING,
                'timestamp' => null,
                'comments'  => '',
            ];
        }

        return $levels;
    }
}
