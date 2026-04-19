<?php

namespace App\Services\Web;

use App\Models\Approval;
use App\Models\AttendanceRecord;
use App\Models\CheckinPoint;
use App\Models\ExpenseRecord;
use App\Models\Employee;
use App\Models\EmployeeWorkDetail;
use App\Models\EmployeeWorkLocation;
use App\Models\LeaveRecord;
use App\Models\SalaryRecord;
use App\Models\Shift;
use App\Constants\Approval as ApprovalConstants;
use App\Constants\AttendanceRecord as AttendanceRecordConstants;
use App\Constants\EmployeeWorkLocation as EmployeeWorkLocationConstants;
use App\Constants\File as FileConstants;
use App\Constants\Shift as ShiftConstants;
use App\Exceptions\CustomException;
use App\Traits\FileTrait;

class UserService
{
    use FileTrait;

    public function saveManualAttendance($data)
    {
        $previousAttendanceId = $data['previous_attendance_id'];
        $employeeId = $data['employee_id'];
        $checkinPointId = $data['checkin_point_id'];
        $clockType = AttendanceRecordConstants::CLOCK_TYPE[$data['clock_type']];
        $clockTime = $data['clock_time'];
        $files = $data['files'];
        unset($data['previous_attendance_id']);
        unset($data['clock_type']);
        unset($data['clock_time']);
        unset($data['files']);
        $employee = Employee::where('id', $employeeId)->first();
        $checkinPoint = CheckinPoint::where('id', $checkinPointId)->first();
        \DB::connection()->beginTransaction();
        try {
            $data['company_id'] = $employee->company_id;
            $data['shop_id'] = $checkinPoint->shop_id;
            $data['type'] = AttendanceRecordConstants::TYPE_MAKE_UP;
            $data['checkin_type'] = AttendanceRecordConstants::CHECKIN_TYPE_MANUAL;
            $data['manual_checkin_reason'] = AttendanceRecordConstants::MANUAL_CHECKIN_REASON[$data['manual_checkin_reason']];
            if ($previousAttendanceId !== 0) {
                // 上一筆id不為0,保留上一筆,且取得上一筆其他資料與新修改的合併一筆新紀錄
                // 保留原有的&另外創建新一筆紀錄(attendance_records)
                $previousAttendance = AttendanceRecord::where('id', $previousAttendanceId)->first();
                $data['clock_in_time'] = $previousAttendance->clock_in_time;
                $data['clock_out_time'] = $previousAttendance->clock_out_time;
            }

            if ($clockType === AttendanceRecordConstants::CLOCK_TYPE_IN) {
                $data['clock_in_time'] = $clockTime;
            }

            if ($clockType === AttendanceRecordConstants::CLOCK_TYPE_OUT) {
                $data['clock_out_time'] = $clockTime;
            }

            // create attendance_records
            $attendance = AttendanceRecord::create($data);
            if ($previousAttendanceId !== 0) {
                // 更新上一筆紀錄對應最新的id && 更新所有之前舊紀錄的對應最新id
                AttendanceRecord::where(function ($query) use ($previousAttendanceId) {
                    $query->where('id', $previousAttendanceId)
                        ->orWhere('latest_attendance_id', $previousAttendanceId);
                })->update([
                    'latest_attendance_id' => $attendance->id
                ]);
            }

            // create approvals
            $approvalData['type'] = ApprovalConstants::TYPE_ATTENDANCE;
            $approvalData['related_id'] = $attendance->id;
            $approvalData['status'] = ApprovalConstants::STATUS_PENDING;
            $approvalData['levels'] = [];
            Approval::create($approvalData);
            // 更新檔案
            $this->updateExtraFile($files, FileConstants::FILEABLE_TYPE_ATTENDANCE_FILE, $employeeId);
            \DB::connection()->commit();
        } catch (\Exception $e) {
            \DB::connection()->rollback();
            throw new CustomException('Manual attendance saving gets the exception', $e->getMessage());
        }

        return [
            'message' => 'Manual attendance saving successfully'
        ];
    }

    public function getTodayShiftsBySelf($employeeId)
    {
        $today = date('Y-m-d');
        $todayShiftStart = '';
        $todayShiftEnd = '';
        // 本月份上班(遲到比對用)
        $getMonthWorkDays = [];
        // 待審核
        $approvals = [];
        // 上班日數
        $monthWorkDays = 0;
        // 工作時數
        $monthWorkHours = 0;
        // 加班時數
        $monthOverHours = 0;
        // 加班次數
        $monthOverTimes = 0;
        // 請假次數
        $monthLeaveTimes = 0;
        // 遲到次數
        $monthLateTimes = 0;
        // 排班申請
        $registShifts = 0;
        // 調更申請
        $exchangeShifts = 0;
        // 編排申請
        $updateShifts = 0;
        // 報銷申請
        $registerExpenses = 0;
        // 假期申請
        $registerLeaves = 0;
        // 額外工時申請
        $registerOvertimes = 0;
        // 手動打卡申請
        $registerManualClocks = 0;
        // 取得本月資料
        $getData = $this->getDataByThisMonth($employeeId);
        $monthAttendances = $getData['monthAttendances'];
        $expenses = $getData['expenses'];
        $monthLeaves = $getData['monthLeaves'];
        $salaries = $getData['salaries'];
        $monthShifts = $getData['monthShifts'];
        // attendance_records
        foreach ($monthAttendances as $attendance) {
            // 工作時數增加(一般打卡)
            if ($attendance->type === AttendanceRecordConstants::TYPE_BASIC) {
                $monthWorkHours += $attendance->duration;
                $monthWorkDays++;
                // 本月份上班紀錄新增到getMonthWorkDays(遲到比對用)
                $getMonthWorkDays[] = $attendance;
            }

            // 工作時數增加(補鐘) 且申請是通過的狀態
            if (
                $attendance->approval && $attendance->approval->status === ApprovalConstants::STATUS_APPROVED &&
                $attendance->type === AttendanceRecordConstants::TYPE_MAKE_UP
            ) {
                $monthWorkHours += $attendance->duration;
                $monthWorkDays++;
                // 本月份上班紀錄新增到getMonthWorkDays(遲到比對用)
                $getMonthWorkDays[] = $attendance;
            }

            // 加班時數增加, 加班次數增加 且申請是通過的狀態
            if (
                $attendance->approval && $attendance->approval->status === ApprovalConstants::STATUS_APPROVED &&
                $attendance->type === AttendanceRecordConstants::TYPE_OVERTIME
            ) {
                $monthOverHours += $attendance->duration;
                $monthOverTimes++;
            }

            if ($attendance->approval && $attendance->approval->status === ApprovalConstants::STATUS_PENDING) {
                $attendance->approval_type = ApprovalConstants::TYPE_TEXT[ApprovalConstants::TYPE_ATTENDANCE];
                unset($attendance->approval);
                unset($attendance->created_at);
                unset($attendance->updated_at);
                // 待審核
                $approvals[] = $attendance;
                if ($attendance->type === AttendanceRecordConstants::TYPE_OVERTIME) {
                    // 額外工時申請
                    $registerOvertimes++;
                }

                if ($attendance->checkin_type === AttendanceRecordConstants::CHECKIN_TYPE_MANUAL) {
                    // 手動打卡申請
                    $registerManualClocks++;
                }
            }
        }

        // expense_records
        foreach ($expenses as $expense) {
            if ($expense->approval && $expense->approval->status === ApprovalConstants::STATUS_PENDING) {
                $expense->approval_type = ApprovalConstants::TYPE_TEXT[ApprovalConstants::TYPE_EXPENSE];
                unset($expense->approval);
                unset($expense->created_at);
                unset($expense->updated_at);
                // 待審核
                $approvals[] = $expense;
                // 報銷申請
                $registerExpenses++;
            }
        }

        // leave_records
        foreach ($monthLeaves as $leave) {
            if ($leave->approval && $leave->approval->status === ApprovalConstants::STATUS_APPROVED) {
                // 請假次數
                $monthLeaveTimes++;
            }

            if ($leave->approval && $leave->approval->status === ApprovalConstants::STATUS_PENDING) {
                $leave->approval_type = ApprovalConstants::TYPE_TEXT[ApprovalConstants::TYPE_LEAVE];
                unset($leave->approval);
                unset($leave->created_at);
                unset($leave->updated_at);
                // 待審核
                $approvals[] = $leave;
                // 假期申請
                $registerLeaves++;
            }
        }

        // salary_records
        foreach ($salaries as $salary) {
            if ($salary->approval && $salary->approval->status === ApprovalConstants::STATUS_PENDING) {
                $salary->approval_type = ApprovalConstants::TYPE_TEXT[ApprovalConstants::TYPE_SALARY];
                unset($salary->approval);
                unset($salary->created_at);
                unset($salary->updated_at);
                // 待審核
                $approvals[] = $salary;
            }
        }

        // shifts
        foreach ($monthShifts as $shift) {
            if ($shift->approval && $shift->approval->status === ApprovalConstants::STATUS_APPROVED) {
                // 今日僱員排班資訊(已排班)
                if ($shift->date === $today && $shift->status === ShiftConstants::STATUS_SCHEDULED) {
                    $todayShiftStart = $shift->start_time ?? '';
                    $todayShiftEnd = $shift->end_time ?? '';
                    // 用本月份"排班"的日期比對出本月份"上班"相同日期的index
                    $findWorkIndex = array_search($shift->date, array_column($getMonthWorkDays, 'date'));
                    // 比對是否遲到(本月份"上班"相同日期的上班打卡時間 > 本月份"排班"相同日期的上班時間)
                    if ($getMonthWorkDays[$findWorkIndex]['clock_in_time'] > $shift->start_time) {
                        // 遲到次數
                        $monthLateTimes++;
                    }
                }
            }

            if ($shift->approval && $shift->approval->status === ApprovalConstants::STATUS_PENDING) {
                unset($shift->approval);
                unset($shift->created_at);
                unset($shift->updated_at);
                $shift->approval_type = ApprovalConstants::TYPE_TEXT[ApprovalConstants::TYPE_SHIFT];
                // 待審核
                $approvals[] = $shift;
                if ($shift->status === ShiftConstants::STATUS_SCHEDULED) {
                    // 排班申請
                    $registShifts++;
                }

                if ($shift->status === ShiftConstants::STATUS_UPDATED) {
                    // 編排申請
                    $updateShifts++;
                }
            }
        }

        return [
            'todayShiftStart'      => $todayShiftStart,
            'todayShiftEnd'        => $todayShiftEnd,
            'todayShiftName'       => $getData['workDetail']->shiftSchedule->name ?? '',
            'todayShiftShop'       => $getData['primaryShop']->shop->name_zh ?? '',
            'monthWorkDays'        => $monthWorkDays,
            'monthWorkHours'       => $monthWorkHours,
            'monthOverHours'       => $monthOverHours,
            'monthLeaveTimes'      => $monthLeaveTimes,
            'monthOverTimes'       => $monthOverTimes,
            'monthLateTimes'       => $monthLateTimes,
            'registShifts'         => $registShifts,
            'exchangeShifts'       => $exchangeShifts,
            'updateShifts'         => $updateShifts,
            'registerExpenses'     => $registerExpenses,
            'registerLeaves'       => $registerLeaves,
            'registerOvertimes'    => $registerOvertimes,
            'registerManualClocks' => $registerManualClocks,
            'approvals'            => $approvals,
        ];
    }

    private function getDataByThisMonth($employeeId)
    {
        $month = date('Y-m');
        return [
            'workDetail'       => EmployeeWorkDetail::where('employee_id', $employeeId)
                ->with(['shiftSchedule'])
                ->first(),
            'primaryShop'      => EmployeeWorkLocation::where('employee_id', $employeeId)
                ->where('is_primary', EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_YES)
                ->with(['shop'])
                ->first(),
            'monthAttendances' => AttendanceRecord::selectRaw('*, TIMESTAMPDIFF(hour, clock_in_time, clock_out_time) as duration')
                ->where('employee_id', $employeeId)
                ->where('date', 'like', '%' . $month . '%')
                ->where('latest_attendance_id', 0)
                ->with(['approval'])
                ->get(),
            'expenses'         => ExpenseRecord::where('employee_id', $employeeId)
                ->with(['approval'])
                ->get(),
            'monthLeaves'      => LeaveRecord::where('employee_id', $employeeId)
                ->where('start_at', 'like', '%' . $month . '%')
                ->with(['approval'])
                ->get(),
            'salaries'         => SalaryRecord::where('employee_id', $employeeId)
                ->with(['approval'])
                ->get(),
            'monthShifts'      => Shift::where('employee_id', $employeeId)
                ->where('date', 'like', '%' . $month . '%')
                ->with(['approval'])
                ->get()
        ];
    }
}
