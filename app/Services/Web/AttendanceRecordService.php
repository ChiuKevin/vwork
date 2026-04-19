<?php

namespace App\Services\Web;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeWorkDetail;
use App\Constants\Approval as ApprovalConstants;
use App\Constants\AttendanceRecord as AttendanceRecordConstants;
use App\Constants\EmployeeWorkLocation as EmployeeWorkLocationConstants;
use App\Constants\LeaveRecord as LeaveRecordConstants;
use App\Constants\Shift as ShiftConstants;

class AttendanceRecordService
{
    public function getCompanyAttendances($parameter)
    {
        $results = [];
        $companyId = $parameter['companyId'];
        $date = $parameter['date'];
        $departments = $parameter['departments'] ?? '';
        $filterStatus = $parameter['filterStatus'];
        $inputFilterStatus = AttendanceRecordConstants::FILTER_STATUS_TEXT;
        if (empty($departments)) {
            $departments = Department::where('company_id', $companyId)
                ->where('deleted_at', NULL)
                ->pluck('id');
        } else {
            $departments = explode(',', $departments);
        }

        if (!empty($filterStatus)) {
            $inputFilterStatus = explode(',', $filterStatus);
        }

        $employeeIdsByDep = EmployeeWorkDetail::whereIn('department_id', $departments)
            ->pluck('employee_id');
        $employees = Employee::where('company_id', $companyId)
            ->whereIn('id', $employeeIdsByDep)
            ->with(['workDetail' => function ($wdQuery) {
                $wdQuery->with(['department'])->with(['position']);
            }])
            ->with(['shifts' => function ($sQuery) use ($date) {
                $sQuery->where('date', $date)
                    ->where('status', ShiftConstants::STATUS_SCHEDULED)
                    ->with(['approval']);
            }])
            ->with(['attendanceRecords' => function ($arQuery) use ($date) {
                $arQuery->where('date', $date)->with(['approval']);
            }])
            ->with(['workLocations' => function ($wlQuery) {
                $wlQuery->where('is_primary', EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_YES)
                    ->with(['shop']);
            }])
            ->get();

        foreach ($employees as $employee) {
            if (!$employee->workDetail) {
                continue;
            }

            $show = 0;
            $isAbsenteeism = 0;
            $shiftStartTime = '';
            $shiftEndTime = '';
            $attendanceRecords = $employee->attendanceRecords;
            $attendanceClockInTime = '';
            $attendanceClockOutTime = '';
            $laterMinute = 0;
            $leaveEarlyMinute = 0;
            $overtimeMinute = 0;
            $makeUpMinute = 0;
            if ($employee->shifts && count($employee->shifts)
                && $employee->shifts[0]->approval->status === ApprovalConstants::STATUS_APPROVED) {
                $shiftStartTime = $employee->shifts[0]->start_time ?? '';
                $shiftEndTime = $employee->shifts[0]->end_time ?? '';
            }

            foreach ($attendanceRecords as $attendanceRecord) {
                // 一般打卡
                if ($attendanceRecord->type === AttendanceRecordConstants::TYPE_BASIC) {
                    $attendanceClockInTime = $attendanceRecord->clock_in_time;
                    $attendanceClockOutTime = $attendanceRecord->clock_out_time;
                    // 遲到
                    if (!empty($attendanceClockInTime) && ($attendanceClockInTime > $shiftStartTime)) {
                        $diffMinute = \Carbon\Carbon::parse($attendanceClockInTime)->diffInMinutes(\Carbon\Carbon::parse($shiftStartTime));
                        $laterMinute += $diffMinute;
                        // 顯示條件是否符合勾選遲到狀態
                        if (in_array(AttendanceRecordConstants::FILTER_STATUS_TEXT[AttendanceRecordConstants::FILTER_STATUS_LATER], $inputFilterStatus)) {
                            $show = 1;
                        }

                    }

                    // 早退
                    if (!empty($attendanceClockOutTime) && ($attendanceClockOutTime < $shiftEndTime)) {
                        $diffMinute = \Carbon\Carbon::parse($attendanceClockOutTime)->diffInMinutes(\Carbon\Carbon::parse($shiftEndTime));
                        $leaveEarlyMinute += $diffMinute;
                        // 顯示條件是否符合勾選早退狀態
                        if (in_array(AttendanceRecordConstants::FILTER_STATUS_TEXT[AttendanceRecordConstants::FILTER_STATUS_LEAVE_EARLY], $inputFilterStatus)) {
                            $show = 1;
                        }

                    }

                }

                // 加班且有核准
                if ($attendanceRecord->type === AttendanceRecordConstants::TYPE_OVERTIME &&
                    $attendanceRecord->approval->status === ApprovalConstants::STATUS_APPROVED) {
                    $diffMinute = \Carbon\Carbon::parse($attendanceClockInTime)->diffInMinutes(\Carbon\Carbon::parse($attendanceClockOutTime));
                    $overtimeMinute += $diffMinute;
                    // 顯示條件是否符合勾選加班狀態
                    if (in_array(AttendanceRecordConstants::FILTER_STATUS_TEXT[AttendanceRecordConstants::FILTER_STATUS_OVERTIME], $inputFilterStatus)) {
                        $show = 1;
                    }

                }

                // 補鐘且有核准
                if ($attendanceRecord->type === AttendanceRecordConstants::TYPE_MAKE_UP &&
                    $attendanceRecord->approval->status === ApprovalConstants::STATUS_APPROVED) {
                    $diffMinute = \Carbon\Carbon::parse($attendanceClockInTime)->diffInMinutes(\Carbon\Carbon::parse($attendanceClockOutTime));
                    $makeUpMinute += $diffMinute;
                    // 顯示條件是否符合勾選補鐘狀態
                    if (in_array(AttendanceRecordConstants::FILTER_STATUS_TEXT[AttendanceRecordConstants::FILTER_STATUS_MAKE_UP], $inputFilterStatus)) {
                        $show = 1;
                    }

                }

            }

            // 顯示條件是否符合勾選曠職狀態
            if (in_array(AttendanceRecordConstants::FILTER_STATUS_TEXT[AttendanceRecordConstants::FILTER_STATUS_ABSENTEEISM], $inputFilterStatus) &&
                empty($attendanceClockInTime) && empty($attendanceClockOutTime)) {
                $show = 1;
                $isAbsenteeism = 1;
            }

            // 顯示條件是否符合勾選準點狀態
            if (in_array(AttendanceRecordConstants::FILTER_STATUS_TEXT[AttendanceRecordConstants::FILTER_STATUS_ON_TIME], $inputFilterStatus) &&
                ($laterMinute === 0 && $leaveEarlyMinute === 0) &&
                (!empty($attendanceClockInTime) && !empty($attendanceClockOutTime))) {
                $show = 1;
            }

            if ($show === 1) {
                $results[] = [
                    'employee_id'                => $employee->id,
                    'last_name_zh'               => $employee->last_name_zh,
                    'first_name_zh'              => $employee->first_name_zh,
                    'last_name_en'               => $employee->last_name_en,
                    'first_name_en'              => $employee->first_name_en,
                    'attendance_clock_in_time'   => $attendanceClockInTime,
                    'attendance_clock_out_time'  => $attendanceClockOutTime,
                    'shift_start_time'           => $shiftStartTime,
                    'shift_end_time'             => $shiftEndTime,
                    'work_location_shop_name_zh' => $employee->workLocations[0]->shop->name_zh ?? '',
                    'work_location_shop_name_en' => $employee->workLocations[0]->shop->name_en ?? '',
                    'department_en'              => $employee->workDetail->department->name_en ?? '',
                    'department_zh'              => $employee->workDetail->department->name_en ?? '',
                    'position_en'                => $employee->workDetail->position->name_en ?? '',
                    'position_zh'                => $employee->workDetail->position->name_zh ?? '',
                    'later_minute'               => $laterMinute,
                    'leave_early_minute'         => $leaveEarlyMinute,
                    'overtime_minute'            => $overtimeMinute,
                    'make_up_minute'             => $makeUpMinute,
                    'is_absenteeism'             => $isAbsenteeism
                ];
            }

        }

        return [
            'employees' => $results
        ];
    }

    public function getCompanyEmployeeAttendances($parameter)
    {
        $companyId = $parameter['companyId'];
        $employeesId = $parameter['employeesId'];
        $date = $parameter['date'];
        $day = \Carbon\Carbon::parse($date)->dayOfWeek;
        $monthArray = explode('-', $date);
        $month = $monthArray[0] . '-' . $monthArray[1];
        $results = [];
        $laterCount = 0;
        $leaveEarlyCount = 0;
        $overtimeCount = 0;
        $makeUpCount = 0;
        $absenteeismCount = 0;
        $dailyClockIn = '';
        $dailyClockOut = '';
        $dailyShiftStart = '';
        $dailyShiftEnd = '';
        $dailyLaterMinute = 0;
        $dailyLeaveEarlyMinute = 0;
        $dailyOvertimeMinute = 0;
        $dailyMakeUpMinute = 0;
        $dailyAbsenteeism = 0;
        $dailyCheckPointShopEn = '';
        $dailyCheckPointShopCn = '';
        $employee = Employee::where('company_id', $companyId)
            ->where('id', $employeesId)
            ->with(['workDetail' => function ($wdQuery) {
                $wdQuery->with(['department'])
                    ->with(['position']);
            }])
            ->with(['shifts' => function ($sQuery) use ($month) {
                $sQuery->where('date', 'like', '%' . $month . '%')
                    ->where('status', ShiftConstants::STATUS_SCHEDULED)
                    ->with(['approval']);
            }])
            ->with(['attendanceRecords' => function ($arQuery) use ($month) {
                $arQuery->where('date', 'like', '%' . $month . '%')
                    ->with(['approval'])
                    ->with(['checkinPoint' => function ($cpQuery) {
                        $cpQuery->with(['shop']);
                    }]);
            }])
            ->with(['workLocations' => function ($wlQuery) {
                $wlQuery->where('is_primary', EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_YES)
                    ->with(['shop']);
            }])
            ->with(['leaveRecords' => function ($lrQuery) use ($month) {
                $lrQuery->where('start_at', 'like', '%' . $month . '%')
                    ->with(['approval']);
            }])
            ->first();
        if (!$employee && !$employee->workDetail) {
            return $results;
        }

        $attendanceRecords = $employee->attendanceRecords;
        $leaveRecords = $employee->leaveRecords;
        // 有核准的排班
        $shifts = $this->checkshifts($employee->shifts);
        foreach ($attendanceRecords as $attendanceRecord) {
            // 找出與上下班打卡相同日期的排班
            $findShiftIndex = array_search($attendanceRecord->date, array_column($shifts, 'date'));
            $shiftStartTime = $shifts[$findShiftIndex]->start_time ?? '';
            $shiftEndTime = $shifts[$findShiftIndex]->end_time ?? '';
            // 一般打卡
            if ($attendanceRecord->type === AttendanceRecordConstants::TYPE_BASIC) {
                $attendanceClockInTime = $attendanceRecord->clock_in_time;
                $attendanceClockOutTime = $attendanceRecord->clock_out_time;
                // 所選日期狀況
                if ($attendanceRecord->date === $date) {
                    $dailyClockIn = $attendanceRecord->clock_in_time;
                    $dailyClockOut = $attendanceRecord->clock_out_time;
                    $dailyShiftStart = $shiftStartTime;
                    $dailyShiftEnd = $shiftEndTime;
                    $dailyCheckPointShopEn = $attendanceRecord->checkinPoint->shop->name_en ?? '';
                    $dailyCheckPointShopCn = $attendanceRecord->checkinPoint->shop->name_zh ?? '';
                }

                // 遲到
                if (!empty($attendanceClockInTime) && ($attendanceClockInTime > $shiftStartTime)) {
                    $laterCount++;
                    if ($attendanceRecord->date === $date) {
                        $diffMinute = \Carbon\Carbon::parse($dailyClockIn)->diffInMinutes(\Carbon\Carbon::parse($shiftStartTime));
                        $dailyLaterMinute += $diffMinute;
                    }
                }

                // 早退
                if (!empty($attendanceClockOutTime) && ($attendanceClockOutTime < $shiftEndTime)) {
                    $leaveEarlyCount++;
                    if ($attendanceRecord->date === $date) {
                        $diffMinute = \Carbon\Carbon::parse($dailyClockOut)->diffInMinutes(\Carbon\Carbon::parse($shiftEndTime));
                        $dailyLeaveEarlyMinute += $diffMinute;
                    }
                }

                // 曠職
                if ((!empty($shiftStartTime) && !empty($shiftEndTime)) &&
                    empty($attendanceClockInTime) && empty($attendanceClockOutTime)) {
                    $absenteeismCount++;
                    if ($attendanceRecord->date === $date) {
                        $dailyAbsenteeism = 1;
                    }
                }

            }

            // 加班且有核准
            $resultOvertime = $this->attendanceExceptBasic($attendanceRecord, $date, AttendanceRecordConstants::TYPE_OVERTIME);
            $overtimeCount += $resultOvertime['count'];
            $dailyOvertimeMinute += $resultOvertime['diffMinute'];
            // 補鐘且有核准
            $resultMakeUp = $this->attendanceExceptBasic($attendanceRecord, $date, AttendanceRecordConstants::TYPE_MAKE_UP);
            $makeUpCount += $resultMakeUp['count'];
            $dailyMakeUpMinute += $resultMakeUp['diffMinute'];
        }

        // 請假紀錄
        $resultLeaveRecordCount = $this->leaveRecordCount($date, $leaveRecords);
        $results = [
            'month'                      => $month,
            'date'                       => $date,
            'day'                        => $day,
            'employee_id'                => $employee->id,
            'employee_code'              => $employee->code,
            'last_name_zh'               => $employee->last_name_zh,
            'first_name_zh'              => $employee->first_name_zh,
            'last_name_en'               => $employee->last_name_en,
            'first_name_en'              => $employee->first_name_en,
            'work_location_shop_name_zh' => $employee->workLocations[0]->shop->name_zh ?? '',
            'work_location_shop_name_en' => $employee->workLocations[0]->shop->name_en ?? '',
            'department_en'              => $employee->workDetail->department->name_en ?? '',
            'department_zh'              => $employee->workDetail->department->name_en ?? '',
            'position_en'                => $employee->workDetail->position->name_en ?? '',
            'position_zh'                => $employee->workDetail->position->name_zh ?? '',
            'laterCount'                 => $laterCount,
            'leave_early_count'          => $leaveEarlyCount,
            'overtime_count'             => $overtimeCount,
            'make_up_count'              => $makeUpCount,
            'leave_count'                => $resultLeaveRecordCount['leaveCount'],
            'leave_paid_count'           => $resultLeaveRecordCount['leavePaidCount'],
            'leave_un_paid_count'        => $resultLeaveRecordCount['leaveUnPaidCount'],
            'absenteeism_count'          => $absenteeismCount,
            'daily_clock_in'             => $dailyClockIn,
            'daily_clock_out'            => $dailyClockOut,
            'daily_shift_start'          => $dailyShiftStart,
            'daily_shift_end'            => $dailyShiftEnd,
            'daily_later_minute'         => $dailyLaterMinute,
            'daily_leave_early_minute'   => $dailyLeaveEarlyMinute,
            'daily_overtime_minute'      => $dailyOvertimeMinute,
            'daily_absenteeism'          => $dailyAbsenteeism,
            'daily_leave'                => $resultLeaveRecordCount['dailyLeave'],
            'daily_check_point_shop_en'  => $dailyCheckPointShopEn,
            'daily_check_point_shop_zh'  => $dailyCheckPointShopCn
        ];
        return $results;
    }

    private function checkshifts($shifts)
    {
        $newshifts = [];
        foreach ($shifts as $shift) {
            if ($shift->approval->status !== ApprovalConstants::STATUS_APPROVED) {
                continue;
            }

            $newshifts[] = $shift;
        }

        return $newshifts;
    }

    private function attendanceExceptBasic($attendanceRecord, $date, $checkType)
    {
        $count = 0;
        $diffMinute = 0;
        // 加班且有核准
        if ($attendanceRecord->type === $checkType && $attendanceRecord->approval->status === ApprovalConstants::STATUS_APPROVED) {
            $count = 1;
            // 所選日之分鐘計算
            if ($attendanceRecord->date === $date) {
                $diffMinute = \Carbon\Carbon::parse($attendanceRecord->clock_in_time)
                    ->diffInMinutes(\Carbon\Carbon::parse($attendanceRecord->clock_out_time));
            }

        }

        return [
            'count'      => $count,
            'diffMinute' => $diffMinute
        ];
    }

    private function leaveRecordCount($date, $leaveRecords)
    {
        $leaveCount = 0;
        $leavePaidCount = 0;
        $leaveUnPaidCount = 0;
        $dailyLeave = 0;
        foreach ($leaveRecords as $leaveRecord) {
            if ($leaveRecord->approval->status !== ApprovalConstants::STATUS_APPROVED) {
                continue;
            }

            // 查看是否所選日期為請假的日期內
            $dateInLeaveRecord = \Carbon\Carbon::parse($date)->between(\Carbon\Carbon::parse($leaveRecord->start_at), \Carbon\Carbon::parse($leaveRecord->start_at));
            if ($dateInLeaveRecord) {
                $dailyLeave = 1;
            }

            // 有薪假
            if ($leaveRecord->type === LeaveRecordConstants::TYPE_PAID) {
                $leavePaidCount++;

            }

            // 無薪假
            if ($leaveRecord->type === LeaveRecordConstants::TYPE_UNPAID) {
                $leaveUnPaidCount++;
                $leaveCount++;
            }

            $leaveCount++;
        }

        return [
            'leaveCount'       => $leaveCount,
            'leavePaidCount'   => $leavePaidCount,
            'leaveUnPaidCount' => $leaveUnPaidCount,
            'dailyLeave'       => $dailyLeave
        ];
    }

}
