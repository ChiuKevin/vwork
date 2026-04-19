<?php

namespace App\Services\Web;

use App\Constants\File as FileConstants;
use App\Constants\Employee as EmployeeConstants;
use App\Constants\EmployeeSelection as EmployeeSelectionConstants;
use App\Constants\EmployeeWorkLocation as EmployeeWorkLocationConstants;
use App\Constants\EmployeeEmergencyContact as EmployeeEmergencyContactConstants;
use App\Constants\EmployeeWorkDetail as EmployeeWorkDetailConstants;
use App\Constants\General;
use App\Constants\HongKongLeave;
use App\Constants\SalaryType as SalaryTypeConstants;
use App\Constants\ShiftRule;
use App\Models\AttendanceRule;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DirectorFee;
use App\Models\Employee;
use App\Models\EmployeeEmergencyContact;
use App\Models\BankInfo;
use App\Models\EmployeeHongKongLeave;
use App\Models\EmployeeSelection;
use App\Models\EmployeeShiftTime;
use App\Models\EmployeeTaxInfo;
use App\Models\EmployeeWorkDetail;
use App\Models\EmployeeWorkLocation;
use App\Models\EmployeeAllowance;
use App\Models\File;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\GainShareOption;
use App\Models\Grade;
use App\Models\LeaveRule;
use App\Models\Position;
use App\Models\SalaryAdjustment;
use App\Models\SalaryRecord;
use App\Models\SalaryRule;
use App\Models\SalaryType;
use App\Models\Shop;
use App\Models\TaxFormRecord;
use App\Models\User;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeeService
{
    use FileTrait;
    use FindRecordTrait;

    public function getEmployees(): JsonResponse
    {
        $employees = Employee::where([
            'company_id' => app('company_id'),
            'type'       => EmployeeConstants::TYPE_EMPLOYEE,
            'status'     => EmployeeConstants::STATUS_ACTIVE,
        ])->with([
            'employeeAvatar',
            'position',
            'workDetail',
            'department',
            'primaryWorkLocation',
            'grade',
            'banks'
        ])->get()
            ->map(function ($employee) {
                return [
                    'id'                       => $employee->id,
                    'name'                     => app('locale') === 'zh'
                        ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                        : "{$employee->first_name_en} {$employee->last_name_en}",
                    'code'                     => $employee->code,
                    'avatar'                   => $employee->employeeAvatar,
                    'position'                 => app('locale') === 'zh'
                        ? $employee->position->name_zh
                        : $employee->position->name_en,
                    'employment_mode'          => __('translations.shift_rule.employment_mode.' . $employee->workDetail->employment_mode),
                    'department'               => app('locale') === 'zh'
                        ? $employee->department->name_zh
                        : $employee->department->name_en,
                    'primary_work_location_id' => $employee->primaryWorkLocation->id,
                    'primary_work_location'    => app('locale') === 'zh'
                        ? $employee->primaryWorkLocation->name_zh
                        : $employee->primaryWorkLocation->name_en,
                    'grade'                    => $employee->grade->name,
                    'phone'                    => $employee->phone,
                    'personal_email'           => $employee->personal_email,
                    'status'                   => $employee->status,
                    'status_text'              => $employee->status_text,
                    'banks'                    => $employee->banks,
                ];
            });

        return Response::ok($employees);
    }

    public function createEmployee(array $data): JsonResponse
    {
        if (isset($data['pic_id'])) {
            $pic = File::find($data['pic_id']);
            if (!$pic) {
                throw new NotFoundException('Pic not found');
            }
        }

        DB::beginTransaction();

        try {
            // 新增一名 user
            $user = User::create([
                'name'     => $data['nickname'],
                'email'    => $data['personal_email'],
                'password' => bcrypt('password')
            ]);

            // 新增一名 employee
            $data['user_id'] = $user->id;
            $data['status'] = EmployeeConstants::STATUS_ACTIVE;
            $data['type'] = EmployeeConstants::TYPE_EMPLOYEE;
            $data['is_primary_employer'] = General::NO;
            $data['gender'] = EmployeeConstants::GENDER[$data['gender']];
            $data['salutation'] = EmployeeConstants::SALUTATION[$data['salutation']];
            $data['birth_place'] = EmployeeConstants::BIRTH_PLACE[$data['birth_place']];
            $data['identity'] = EmployeeConstants::IDENTITY[$data['identity']];
            $data['marital_status'] = EmployeeConstants::MARITAL_STATUS[$data['marital_status']];
            if (isset($data['spouse_identity'])) {
                $data['spouse_identity'] = EmployeeConstants::IDENTITY[$data['spouse_identity']];
            }

            // 新增僱員基本資訊
            $employee = Employee::create($data);
            $id = $employee->id;
            // 轉換語言技能格式
            $formatted_languages = [];
            foreach ($data['language_ids'] as $language) {
                $formatted_languages[] = [
                    'field_name'    => 'language',
                    'field_content' => $language,
                    'remarks'       => $language === 'other' ? $data['language_other_remarks'] : null,
                ];
            }
            // 更新緊急聯絡人
            $this->updateExtraData([
                'model'        => new EmployeeEmergencyContact(),
                'targetName'   => 'emergencyContent',
                'data'         => $data['emergency_contacts'],
                'employeeType' => EmployeeConstants::TYPE_EMPLOYEE,
                'employeeId'   => $id,
            ]);
            // 更新銀行資訊
            $this->updateExtraData([
                'model'        => new BankInfo(),
                'targetName'   => 'bankInfo',
                'data'         => $data['banks'],
                'employeeType' => EmployeeConstants::TYPE_EMPLOYEE,
                'employeeId'   => $id,
            ]);
            // 更新語言技能
            $this->updateExtraData([
                'model'        => new EmployeeSelection(),
                'targetName'   => 'language',
                'data'         => $formatted_languages,
                'employeeType' => EmployeeConstants::TYPE_EMPLOYEE,
                'employeeId'   => $id,
            ]);
            // 更新大頭照
            if (isset($data['pic_id'])) {
                $this->deleteOriginFile($data['pic_id'], $id, FileConstants::FILEABLE_TYPE_EMPLOYEE_PICS);
                $pic->update([
                    'fileable_id' => $id
                ]);
            }
            // 更新證件檔案
            if (isset($data['identity_file_ids'])) {
                $this->updateExtraFile($data['identity_file_ids'], FileConstants::FILEABLE_TYPE_EMPLOYEE_IDENTITY_FILE, $id);
            }

            // 新增一個該員的空工作資料
            $grade_id = Grade::where('company_id', app('company_id'))->first()->id;
            $position_id = Position::where('company_id', app('company_id'))->first()->id;
            $department_id = Department::where([
                'company_id' => app('company_id'),
                'status'     => General::ACTIVE,
            ])->first()->id;
            $salary_rule_id = SalaryRule::where([
                'company_id' => app('company_id'),
                'status'     => General::ACTIVE,
            ])->first()->id;
            $attendance_rule_id = AttendanceRule::where([
                'company_id' => app('company_id'),
                'status'     => General::ACTIVE,
            ])->first()->id;
            $leave_rule_id = LeaveRule::where('company_id', app('company_id'))->first()->id;

            EmployeeWorkDetail::create([
                'employee_id'                => $id,
                'employment_status'          => EmployeeWorkDetailConstants::STATUS_ACTIVE,
                'grade_id'                   => $grade_id,
                'position_id'                => $position_id,
                'department_id'              => $department_id,
                'work_phone_country_code'    => '+852',
                'work_phone'                 => '',
                'work_email'                 => '',
                'join_date'                  => $employee->created_at,
                'probation_period'           => EmployeeWorkDetailConstants::PROBATION_PERIOD_3_MONTHS,
                'notice_period'              => EmployeeWorkDetailConstants::NOTICE_PERIOD_1_MONTH,
                'contract_mode'              => EmployeeWorkDetailConstants::CONTRACT_MODE_PERMANENT,
                'employment_mode'            => ShiftRule::EMPLOYMENT_MODE_FULL_TIME,
                'shift_mode'                 => ShiftRule::SHIFT_MODE_FIXED,
                'salary_type'                => EmployeeWorkDetailConstants::SALARY_TYPE_MONTHLY,
                'basic_salary'               => 0,
                'salary_rule_id'             => $salary_rule_id,
                'salary_payment_method'      => EmployeeWorkDetailConstants::SALARY_PAYMENT_METHOD_CHEQUE,
                'attendance_rule_id'         => $attendance_rule_id,
                'attendance_available_modes' => json_encode([EmployeeWorkDetailConstants::CLOCKING_METHOD_APP]),
                'work_from_home'             => EmployeeWorkDetailConstants::WORK_FROM_HOME_NO,
                'leave_rule_id'              => $leave_rule_id
            ]);

            // 新增一個主要工作地點
            $shop_id = Shop::where([
                'company_id' => app('company_id'),
                'status'     => General::ACTIVE,
            ])->first()->id;

            EmployeeWorkLocation::create([
                'is_primary'  => EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_YES,
                'employee_id' => $id,
                'shop_id'     => $shop_id,
            ]);

            // 新增一個基本稅務附加資料
            EmployeeTaxInfo::create([
                'employee_id' => $id,
            ]);

            // 新增一個離職及即將離港的僱員資料
            EmployeeHongKongLeave::create([
                'employee_id' => $id,
            ]);

            DB::commit();

            return Response::ok([
                'id' => $id
            ]);
        } catch (Exception $e) {
            DB::rollback();

            Log::error('Failed to create employee', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create employee');
        }
    }

    public function getEmployee(string $id): JsonResponse
    {
        $employee = $this->findRecordById(Employee::class, $id, true, ['type' => EmployeeConstants::TYPE_EMPLOYEE])
            ->load([
                'position',
                'grade',
                'workDetail',
                'workLocations',
                'employeeAvatar',
            ]);;

        // todo 本月完成更次 遲到早退 剩餘年假計算

        $translate = function ($model, $field_zh, $field_en) {
            return app('locale') === 'zh' ? $model->{$field_zh} : $model->{$field_en};
        };

        return Response::ok([
            'id'                       => $employee->id,
            'name_zh'                  => $employee->last_name_zh . $employee->first_name_zh,
            'name_en'                  => $employee->first_name_en . ' ' . $employee->last_name_en,
            'code'                     => $employee->code,
            'phone'                    => $employee->phone,
            'personal_email'           => $employee->personal_email,
            'grade'                    => $employee->grade->name,
            'position_employment_type' => $translate($employee->position, 'name_zh', 'name_en') . ' - ' .
                __("translations.shift_rule.employment_mode.{$employee->workDetail->employment_mode}"),
            'work_locations'           => $employee->workLocations->map(function ($location) use ($translate) {
                return $translate($location, 'name_zh', 'name_en');
            })->implode(' '),
            'avatar'                   => $employee->employeeAvatar,
        ]);
    }

    public function updateEmployee(): JsonResponse
    {
        return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Employee updated successfully.']);
    }

    public function deleteEmployee(string $id): JsonResponse
    {
        $employee = $this->findRecordById(Employee::class, $id, true, ['type' => EmployeeConstants::TYPE_EMPLOYEE]);

        DB::beginTransaction();

        try {
            $employee->delete();

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Employee deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete employee', ['exception' => $e]);

            return Response::fail('Failed to delete employee');
        }
    }

    public function showProfile(string $id): JsonResponse
    {
        $employee = $this->findRecordById(Employee::class, $id, true, ['type' => EmployeeConstants::TYPE_EMPLOYEE]);

        $employee->load([
            'employeeAvatar',
            'employeeIdentityFiles',
            'emergencyContacts',
            'banks',
            'employeeSelections',
        ])->makeHidden([
            'user_id',
            'company_id',
            'is_primary_employer',
            'is_primary_employer_text',
            'employeeAvatar',
            'employeeIdentityFiles',
            'employeeSelections',
        ]);

        $employee->avatar = $employee->employeeAvatar;
        $employee->identity_files = $employee->employeeIdentityFiles;

        // 獲取 LANGUAGE_ARRAY 常數
        $language_options = EmployeeSelectionConstants::LANGUAGE_ARRAY;
        // 初始化一個結果數組，將所有語言選項設為 0
        $language_results = array_fill_keys(array_keys($language_options), 0);
        $remarks = ''; // 用於存儲 "other" 的 remarks 值
        // 遍歷 employeeSelections 檢查 field_content
        foreach ($employee->employeeSelections as $selection) {
            if ($selection->type == EmployeeSelectionConstants::TYPE_LANGUAGE) {
                // 檢查 field_content 是否在 LANGUAGE_ARRAY 中
                if (array_key_exists($selection->field_content, $language_results)) {
                    $language_results[$selection->field_content] = 1; // 設置為 1
                }
                // 如果 field_content 是 "other"，存儲 remarks 值
                if ($selection->field_content === EmployeeSelectionConstants::LANGUAGE_OTHER) {
                    $remarks = $selection->remarks;
                }
            }
        }

        $employee->languages = $language_results;
        $employee->language_other_remarks = $remarks;

        return Response::ok($employee);
    }

    public function updateProfile(array $data, string $id): JsonResponse
    {
        $employee = $this->findRecordById(Employee::class, $id, true, ['type' => EmployeeConstants::TYPE_EMPLOYEE]);

        if (isset($data['pic_id'])) {
            $pic = File::find($data['pic_id']);
            if (!$pic) {
                throw new NotFoundException('Pic not found');
            }
        }

        DB::beginTransaction();

        try {
            $data['gender'] = EmployeeConstants::GENDER[$data['gender']];
            $data['salutation'] = EmployeeConstants::SALUTATION[$data['salutation']];
            $data['birth_place'] = EmployeeConstants::BIRTH_PLACE[$data['birth_place']];
            $data['identity'] = EmployeeConstants::IDENTITY[$data['identity']];
            $data['marital_status'] = EmployeeConstants::MARITAL_STATUS[$data['marital_status']];
            if (isset($data['spouse_identity'])) {
                $data['spouse_identity'] = EmployeeConstants::IDENTITY[$data['spouse_identity']];
            }

            $employee->update($data);

            // 轉換語言技能格式
            $formatted_languages = [];
            foreach ($data['language_ids'] as $language) {
                $formatted_languages[] = [
                    'field_name'    => 'language',
                    'field_content' => $language,
                    'remarks'       => $language === 'other' ? $data['language_other_remarks'] : null,
                ];
            }

            // 更新緊急聯絡人
            $this->updateExtraData([
                'model'        => new EmployeeEmergencyContact(),
                'targetName'   => 'emergencyContent',
                'data'         => $data['emergency_contacts'],
                'employeeType' => EmployeeConstants::TYPE_EMPLOYEE,
                'employeeId'   => $id,
            ]);

            // 更新銀行資訊
            $this->updateExtraData([
                'model'        => new BankInfo(),
                'targetName'   => 'bankInfo',
                'data'         => $data['banks'],
                'employeeType' => EmployeeConstants::TYPE_EMPLOYEE,
                'employeeId'   => $id,
            ]);

            // 更新語言技能
            $this->updateExtraData([
                'model'        => new EmployeeSelection(),
                'targetName'   => 'language',
                'data'         => $formatted_languages,
                'employeeType' => EmployeeConstants::TYPE_EMPLOYEE,
                'employeeId'   => $id,
            ]);

            // 更新大頭照
            if (isset($data['pic_id'])) {
                $this->deleteOriginFile($data['pic_id'], $id, FileConstants::FILEABLE_TYPE_EMPLOYEE_PICS);
                $pic->update([
                    'fileable_id' => $id
                ]);
            }

            // 更新證件檔案
            if (isset($data['identity_file_ids'])) {
                $this->updateExtraFile($data['identity_file_ids'], FileConstants::FILEABLE_TYPE_EMPLOYEE_IDENTITY_FILE, $id);
            }

            DB::commit();

            return Response::ok('Employee updated successfully.');
        } catch (Exception $e) {
            DB::rollback();

            Log::error('Failed to update employee', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update employee');
        }
    }

    public function showWorkDetails(string $id): JsonResponse
    {
        // todo 扣除有薪年假餘額
        $detail = EmployeeWorkDetail::where('employee_id', $id)->first();

        if (!$detail) {
            throw new NotFoundException('Employee work detail not found');
        }

        $detail->load([
            'employee',
            'employee.primaryWorkLocation',
            'employee.workLocations',
            'employee.allowances',
            'employee.allowances.salaryType',
            'employee.shiftTimes',
            'grade',
            'position',
            'department',
            'salaryRule',
            'attendanceRule',
            'leaveRule'
        ])->makeHidden([
            'employee',
            'grade',
            'position',
            'department',
            'salaryRule',
            'attendanceRule',
            'leaveRule'
        ]);

        $attendance_available_modes = json_decode($detail->attendance_available_modes, true);

        $mapped_modes = array_map(function ($mode) {
            return EmployeeWorkDetailConstants::CLOCKING_METHOD_TEXT[$mode] ?? null;
        }, $attendance_available_modes);

        $detail->attendance_available_modes = array_filter($mapped_modes);

        $locale = app('locale');
        $field_name = $locale == 'zh' ? 'name_zh' : 'name_en';

        $detail->grade_text = $detail->grade->name;
        $detail->position_text = $detail->position->$field_name . '-' . $detail->position->code;
        $detail->department_text = $detail->department->$field_name . '-' . $detail->department->code;

        $detail->salary_rule_text = $detail->salaryRule->name;
        $detail->attendance_rule_text = $detail->attendanceRule->rule_name;
        $detail->leave_rule_text = $detail->leaveRule->rule_name;

        $shift_times = [];
        if (!empty($detail->employee->shiftTimes)) {
            foreach ($detail->employee->shiftTimes as $shift_time) {
                $shift_times[] = $shift_time->id;
            }
        }
        $detail->shift_times = $shift_times;

        $detail->work_primary_location = $detail->employee->primaryWorkLocation ? $detail->employee->primaryWorkLocation->id : 0;
        $work_other_locations = [];
        if (!empty($detail->employee->workLocations)) {
            foreach ($detail->employee->workLocations as $location) {
                if ($location->id !== optional($detail->employee->primaryWorkLocation)->id) {
                    $work_other_locations[] = $location->id;
                }
            }
        }
        $detail->work_other_locations = $work_other_locations;

        $allowances = [];
        if (!empty($detail->employee->allowances)) {
            foreach ($detail->employee->allowances as $allowance) {
                $allowances[] = [
                    'salary_type_id'     => $allowance->salary_type_id,
                    'payment_cycle'      => $allowance->payment_cycle,
                    'salary_type_text'   => $allowance->salaryType->name,
                    'payment_cycle_text' => $allowance->payment_cycle_text,
                    'amount'             => $allowance->amount,
                ];
            }
        }
        $detail->allowances = $allowances;

        $detail->files = $detail->employee->employeeFiles;

        return Response::ok($detail);
    }

    public function updateWorkDetails(array $data, string $id): JsonResponse
    {
        $workDetail = EmployeeWorkDetail::where('employee_id', $id)->first();

        if (!$workDetail) {
            throw new NotFoundException('Employee work detail not found');
        }

        DB::beginTransaction();

        try {
            $data['employment_status'] = EmployeeWorkDetailConstants::STATUS[$data['employment_status']];
            $data['probation_period'] = EmployeeWorkDetailConstants::PROBATION_PERIOD[$data['probation_period']];
            $data['notice_period'] = EmployeeWorkDetailConstants::NOTICE_PERIOD[$data['notice_period']];
            $data['resignation_reason'] = EmployeeWorkDetailConstants::RESIGNATION_REASON[$data['resignation_reason']];
            $data['long_service_award'] = EmployeeWorkDetailConstants::LONG_SERVICE_AWARD[$data['long_service_award']];
            $data['resignation_payment_method'] = EmployeeWorkDetailConstants::RESIGNATION_PAYMENT_METHOD[$data['resignation_payment_method']];
            $data['contract_mode'] = EmployeeWorkDetailConstants::CONTRACT_MODE[$data['contract_mode']];
            $data['contract_term'] = EmployeeWorkDetailConstants::CONTRACT_TERM[$data['contract_term']];
            $data['employment_mode'] = ShiftRule::EMPLOYMENT_MODE[$data['employment_mode']];
            $data['shift_mode'] = ShiftRule::SHIFT_MODE[$data['shift_mode']];
            $data['special_shift_salary'] = EmployeeWorkDetailConstants::SPECIAL_SHIFT_SALARY[$data['special_shift_salary']];
            $data['salary_type'] = EmployeeWorkDetailConstants::SALARY_TYPE[$data['salary_type']];
            $data['salary_payment_method'] = EmployeeWorkDetailConstants::SALARY_PAYMENT_METHOD[$data['salary_payment_method']];
            $data['work_from_home'] = EmployeeWorkDetailConstants::WORK_FROM_HOME[$data['work_from_home']];

            $data['attendance_available_modes'] = array_map(
                fn($mode) => EmployeeWorkDetailConstants::CLOCKING_METHOD[$mode] ?? null,
                $data['attendance_available_modes']
            );

            $workDetail->update($data);

            $shift_times = $data['shift_times'];
            $data['shift_times'] = [];
            if (!empty($shift_times)) {
                foreach ($shift_times as $shift_time) {
                    $data['shift_times'][] = ['shift_time_id' => $shift_time];
                }
            }

            $work_primary_location = $data['work_primary_location'];
            $data['work_primary_location'] = [];
            $data['work_primary_location'][] = ['shop_id' => $work_primary_location];

            $work_other_locations = $data['work_other_locations'];
            $data['work_other_locations'] = [];
            if (!empty($work_other_locations)) {
                foreach ($work_other_locations as $location) {
                    $data['work_other_locations'][] = ['shop_id' => $location];
                }
            }

            // 更新適用更次
            $this->updateExtraData([
                'model'      => new EmployeeShiftTime(),
                'targetName' => 'shiftTime',
                'data'       => $data['shift_times'],
                'employeeId' => $id,
            ]);

            // 更新主要工作地點
            $this->updateExtraData([
                'model'      => new EmployeeWorkLocation(),
                'targetName' => 'primaryLocation',
                'data'       => $data['work_primary_location'],
                'employeeId' => $id,
            ]);

            // 更新其他工作地點
            $this->updateExtraData([
                'model'      => new EmployeeWorkLocation(),
                'targetName' => 'otherLocation',
                'data'       => $data['work_other_locations'],
                'employeeId' => $id,
            ]);

            // 更新個別津貼
            $this->updateExtraData([
                'model'      => new EmployeeAllowance(),
                'targetName' => 'allowance',
                'data'       => $data['allowances'],
                'employeeId' => $id,
                'companyId'  => app('company_id')
            ]);

            // 更新其他檔案
            if (isset($data['file_ids'])) {
                $this->updateExtraFile($data['file_ids'], FileConstants::FILEABLE_TYPE_EMPLOYEE_FILE, $id);
            }

            DB::commit();

            return Response::ok('Employee work detail updated successfully.');
        } catch (Exception $e) {
            DB::rollback();

            Log::error('Failed to update employee work detail', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update employee work detail');
        }
    }

    public function updateExtraData($parameters): void
    {
        $multipleData = [];
        foreach ($parameters['data'] as $data) {
            $item = $data;
            if ($parameters['targetName'] === 'emergencyContent') {
                $item['employee_id'] = $parameters['employeeId'];
                if (!empty($item['relationship'])) {
                    $item['relationship'] = EmployeeEmergencyContactConstants::RELATIONSHIP[$item['relationship']];
                }
            }

            if ($parameters['targetName'] === 'bankInfo') {
                $item['type'] = $parameters['employeeType'];
                $item['related_id'] = $parameters['employeeId'];
            }

            if ($parameters['targetName'] === 'language') {
                $item['employee_id'] = $parameters['employeeId'];
                $item['type'] = EmployeeSelectionConstants::TYPE_LANGUAGE;
                $item['field_name'] = EmployeeSelectionConstants::TYPE_TEXT[EmployeeSelectionConstants::TYPE_LANGUAGE];
            }

            if ($parameters['targetName'] === 'shiftTime') {
                $item['employee_id'] = $parameters['employeeId'];
            }

            if ($parameters['targetName'] === 'primaryLocation') {
                $item['employee_id'] = $parameters['employeeId'];
                $item['is_primary'] = EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_YES;
            }

            if ($parameters['targetName'] === 'otherLocation') {
                $item['employee_id'] = $parameters['employeeId'];
                $item['is_primary'] = EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_NO;
            }

            if ($parameters['targetName'] === 'allowance') {
                $item['employee_id'] = $parameters['employeeId'];
                $item['company_id'] = $parameters['companyId'];
                $item['payment_cycle'] = SalaryTypeConstants::PAYMENT_CYCLE[$item['payment_cycle']];
            }

            $multipleData[] = $item;
        }

        // 先刪除所有的
        if ($parameters['targetName'] === 'emergencyContent' || $parameters['targetName'] === 'language') {
            $parameters['model']->where('employee_id', $parameters['employeeId'])->delete();
        }

        if ($parameters['targetName'] === 'bankInfo') {
            $parameters['model']->where('related_id', $parameters['employeeId'])->where('type', $parameters['employeeType'])->delete();
        }

        if ($parameters['targetName'] === 'shiftTime') {
            $parameters['model']->where('employee_id', $parameters['employeeId'])->delete();
        }

        if ($parameters['targetName'] === 'primaryLocation') {
            $parameters['model']->where('employee_id', $parameters['employeeId'])->where('is_primary', EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_YES)->delete();
            if ($parameters['data'][0]['shop_id'] === 0) {
                return;
            }
        }

        if ($parameters['targetName'] === 'otherLocation') {
            $parameters['model']->where('employee_id', $parameters['employeeId'])->where('is_primary', EmployeeWorkLocationConstants::WORK_LOCATION_IS_PRIMARY_NO)->delete();
        }

        if ($parameters['targetName'] === 'allowance') {
            $parameters['model']->where('employee_id', $parameters['employeeId'])->delete();
        }

        $parameters['model']->insert($multipleData);
    }

    public function getEmployeesBrief(): JsonResponse
    {
        $company_id = app('company_id');
        $locale = app('locale');
        $colors = ['bg-primary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info'];

        $shops = Shop::where([
            'company_id' => $company_id,
            'status'     => General::ACTIVE,
        ])
            ->withCount('primaryEmployees')
            ->get()
            ->map(function ($shop) use ($locale, &$colors) {
                $color = current($colors); // 選擇當前顏色
                next($colors); // 移動到下一個顏色

                if (key($colors) === null) { // 如果已經到達陣列末尾
                    reset($colors); // 從頭開始
                }

                return [
                    'shop_id'   => $shop->id,
                    'shop_name' => $locale === 'zh'
                        ? $shop->name_zh
                        : $shop->name_en,
                    'employee'  => $shop->primary_employees_count,
                    'color'     => $color
                ];
            });

        reset($colors);
        $grades = Grade::where('company_id', $company_id)
            ->withCount('employees')
            ->get()
            ->map(function ($grade) use ($locale, &$colors) {
                $color = current($colors); // 選擇當前顏色
                next($colors); // 移動到下一個顏色

                if (key($colors) === null) { // 如果已經到達陣列末尾
                    reset($colors); // 從頭開始
                }

                return [
                    'grade_id'   => $grade->id,
                    'grade_name' => $grade->name,
                    'employee'   => $grade->employees_count,
                    'color'      => $color
                ];
            });

        return Response::ok(['shops' => $shops, 'grades' => $grades]);
    }

    public function getSalaryAdjustments(array $data, string $id): JsonResponse
    {
        // 獲取當前公司 ID
        $company_id = app('company_id');

        // 驗證該員工是否屬於當前公司
        $employee_exists = Employee::where([
            'id'         => $id,
            'company_id' => $company_id,
        ])->exists();

        if (!$employee_exists) {
            return Response::fail('員工不屬於當前公司或不存在', 403);
        }

        // 預設抓取當前年月
        $period = !empty($data['period']) ? $data['period'] : now()->format('Y-m');

        // 驗證並解析傳入的 period
        try {
            [$year, $month] = explode('-', $period);
            $year = intval($year);
            $month = intval($month);

            // 確保 year 和 month 是有效的日期
            if ($month < 1 || $month > 12 || $year < 1900 || $year > now()->year) {
                throw new Exception('Invalid period format.');
            }

            // 計算前一個月的年月
            $previousMonth = Carbon::createFromFormat('Y-m', $period)->subMonth();
            $previousYear = $previousMonth->year;
            $previousMonth = $previousMonth->month;
        } catch (Exception $e) {
            return Response::fail('Invalid period format. Expected format: YYYY-MM', 422);
        }

        $locale = app('locale');
        $currentDate = Carbon::now();

        // 獲取該員工在指定年月的調薪紀錄
        $salary_adjustments = SalaryAdjustment::where('employee_id', $id)
            ->whereYear('adjustment_date', $year)
            ->whereMonth('adjustment_date', $month)
            ->with([
                'salaryType',
                'employee',
                'employee.workDetail',
                'employee.position',
                'employee.department',
                'employee.employeeAvatar'
            ])
            ->get()
            ->map(function ($record) use ($currentDate, $locale, $previousYear, $previousMonth) {
                // 獲取前一個月的基本薪資
                $previousSalaryRecord = SalaryRecord::where('employee_id', $record->employee_id)
                    ->whereYear('payroll_date', $previousYear)
                    ->whereMonth('payroll_date', $previousMonth)
                    ->first();

                $previousBasicSalary = $previousSalaryRecord ? $previousSalaryRecord->basic_salary : $record->employee->workDetail->basic_salary;

                return [
                    'id'                    => $record->id,
                    'employee'              => [
                        'id'     => $record->employee->id,
                        'code'   => $record->employee->code,
                        'name'   => $locale === 'zh'
                            ? "{$record->employee->last_name_zh}{$record->employee->first_name_zh}"
                            : "{$record->employee->first_name_en} {$record->employee->last_name_en}",
                        'avatar' => $record->employee->employeeAvatar->url ?? null,
                    ],
                    'position'              => $locale === 'zh'
                        ? $record->employee->position->name_zh
                        : $record->employee->position->name_en,
                    'department'            => $locale === 'zh'
                        ? $record->employee->department->name_zh
                        : $record->employee->department->name_en,
                    'previous_basic_salary' => '$' . number_format($previousBasicSalary, 0, '.', ','),
                    'salary_type_id'        => $record->salaryType->id,
                    'salary_type'           => $record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'add'
                        ? $record->salaryType->code . '_add'
                        : ($record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'deduct'
                            ? $record->salaryType->code . '_deduct'
                            : $record->salaryType->code),
                    'salary_type_text'      => $record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'add'
                        ? $record->salaryType->name . '(增加)'
                        : ($record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'deduct'
                            ? $record->salaryType->name . '(減少)'
                            : $record->salaryType->name),
                    'adjustment_type'       => $record->adjustment_type,
                    'adjustment_value'      => $record->adjustment_value,
                    'adjustment_unit'       => $record->adjustment_unit,
                    'adjustment_date'       => $record->adjustment_date,
                    'remarks'               => $record->remarks,
                    'updated_at'            => $record->updated_at,
                    'is_editable'           => Carbon::parse($record->adjustment_date)->gt($currentDate)
                ];
            });

        if ($salary_adjustments->isEmpty()) {
            return Response::fail('No salary adjustments found for the specified employee and period.');
        }

        // 依據該員的薪資規則取得對應的調薪類別
        $work_detail = EmployeeWorkDetail::where('employee_id', $id)->with('salaryRule')->first();
        $salaryRule = $work_detail->salaryRule;
        $statutoryIds = collect($salaryRule->statutory_salary_types)->flatMap(function ($item) {
            return $item;
        })->all();
        $customIds = collect($salaryRule->custom_salary_types)->flatMap(function ($item) {
            return $item;
        })->all();
        $allSalaryTypeIds = array_merge($statutoryIds, $customIds);

        $available_salary_adjustment_types = [
            'basic_salary_add'    => '基本薪金(增加)',
            'basic_salary_deduct' => '基本薪金(減少)'
        ];

        $salary_adjustment_types = SalaryType::whereNot(function ($query) {
            $query->where('category', SalaryTypeConstants::CATEGORY['basic'])
                ->where('calculation_method', SalaryTypeConstants::CALCULATION_METHOD['with_limit'])
                ->orWhere('code', 'basic_salary');
        })
            ->whereIn('id', $allSalaryTypeIds)
            ->where('additional_qualification', '!=', SalaryTypeConstants::ADDITIONAL_QUALIFICATION['attendance_performance'])
            ->where('calculation_method', '!=', SalaryTypeConstants::CALCULATION_METHOD['income_related'])
            ->get();

        foreach ($salary_adjustment_types as $type) {
            $available_salary_adjustment_types[$type->code] = $type->name;
        }

        // 獲取該員的調薪異動日誌
        $audit_logs = $this->getAuditLogsForAdjustmentsByEmployeeId($id, $locale);

        return Response::ok([
            'salary_adjustments'                => $salary_adjustments,
            'available_salary_adjustment_types' => $available_salary_adjustment_types,
            'audit_logs'                        => $audit_logs,
        ]);
    }

    private function getAuditLogsForAdjustmentsByEmployeeId(string $id, string $locale = 'zh')
    {
        return AuditLog::where('user_id', $id)
            ->where('table_name', 'salary_adjustments')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($log) use ($locale) {
                // 獲取員工信息
                $employee = Employee::with('employeeAvatar')->find($log->user_id);

                $employeeInfo = [
                    'id'     => $employee ? $employee->id : null,
                    'code'   => $employee ? $employee->code : null,
                    'name'   => $employee
                        ? ($locale === 'zh'
                            ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                            : "{$employee->first_name_en} {$employee->last_name_en}")
                        : 'Unknown',
                    'avatar' => $employee && $employee->employeeAvatar ? $employee->employeeAvatar->url : null,
                ];

                return [
                    'employee'   => $employeeInfo,
                    'created_at' => date('Y-m-d', strtotime($log->created_at)),
                ];
            });
    }

    public function getEmployeeTaxBrief(string $id): JsonResponse
    {
        $employee = $this->findRecordById(Employee::class, $id, true, ['type' => EmployeeConstants::TYPE_EMPLOYEE])
            ->load([
                'position',
                'grade',
                'workDetail',
                'workLocations',
                'employeeAvatar',
            ]);

        $translate = function ($model, $field_zh, $field_en) {
            return app('locale') === 'zh' ? $model->{$field_zh} : $model->{$field_en};
        };

        return Response::ok([
            'id'                       => $employee->id,
            'name_zh'                  => $employee->last_name_zh . $employee->first_name_zh,
            'name_en'                  => $employee->first_name_en . ' ' . $employee->last_name_en,
            'code'                     => $employee->code,
            'phone'                    => $employee->phone,
            'personal_email'           => $employee->personal_email,
            'grade'                    => $employee->grade->name,
            'position_employment_type' => $translate($employee->position, 'name_zh', 'name_en') . ' - ' .
                __("translations.shift_rule.employment_mode.{$employee->workDetail->employment_mode}"),
            'work_locations'           => $employee->workLocations->map(function ($location) use ($translate) {
                return $translate($location, 'name_zh', 'name_en');
            })->implode(' '),
            'avatar'                   => $employee->employeeAvatar,
            'join_date'                => $employee->workDetail->join_date,
            'resignation_date'         => $employee->workDetail->resignation_date,
        ]);
    }

    public function showTaxInfoById(string $id): JsonResponse
    {
        $tax_info = EmployeeTaxInfo::where('employee_id', $id)->first()->load('shareOptionFiles');

        if (!$tax_info) {
            throw new NotFoundException('Employee tax info not found');
        }

        return Response::ok($tax_info);
    }

    public function updateTaxInfoById(array $data, string $id): JsonResponse
    {
        $tax_info = EmployeeTaxInfo::where('employee_id', $id)->first();

        if (!$tax_info) {
            throw new NotFoundException('Employee tax info not found');
        }

        DB::beginTransaction();

        try {
            $data['has_provided_accommodation'] = General::YES_OR_NO[$data['has_provided_accommodation']];
            $data['income_paid_by_non_hk_company'] = General::YES_OR_NO[$data['income_paid_by_non_hk_company']];
            $data['share_option_before_employment'] = General::YES_OR_NO[$data['share_option_before_employment']];

            $tax_info->update($data);

            // 更新其他檔案
            if (isset($data['share_option_file_ids'])) {
                $this->updateExtraFile($data['share_option_file_ids'], FileConstants::FILEABLE_TYPE_EMPLOYEE_SHARE_OPTION_FILE, $id);
            }

            DB::commit();

            return Response::ok('Employee tax info updated successfully.');
        } catch (Exception $e) {
            DB::rollback();

            Log::error('Failed to update employee tax info', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update employee tax info');
        }
    }

    public function showHongKongLeaveById(string $id): JsonResponse
    {
        $hong_kong_leave = EmployeeHongKongLeave::where('employee_id', $id)->first();

        if (!$hong_kong_leave) {
            throw new NotFoundException('Employee Hong Kong leave not found');
        }

        return Response::ok($hong_kong_leave);
    }

    public function updateHongKongLeaveById(array $data, string $id): JsonResponse
    {
        $hong_kong_leave = EmployeeHongKongLeave::where('employee_id', $id)->first();

        if (!$hong_kong_leave) {
            throw new NotFoundException('Employee Hong Kong leave not found');
        }

        DB::beginTransaction();

        try {
            $data['employer_pays_salary_tax'] = General::YES_OR_NO[$data['employer_pays_salary_tax']];
            $data['deduction_under_tax_term'] = General::YES_OR_NO[$data['deduction_under_tax_term']];
            $data['leaving_reason'] = HongKongLeave::REASON[$data['leaving_reason']];
            $data['will_return_to_hk'] = General::YES_OR_NO[$data['will_return_to_hk']];
            $data['has_unexercised_share_options'] = General::YES_OR_NO[$data['has_unexercised_share_options']];

            $hong_kong_leave->update($data);

            DB::commit();

            return Response::ok('Employee Hong Kong leave updated successfully.');
        } catch (Exception $e) {
            DB::rollback();

            Log::error('Failed to update employee Hong Kong leave', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update employee Hong Kong leave');
        }
    }

    public function showTaxFormRecords(string $id): JsonResponse
    {
        $tax_form_records = TaxFormRecord::where('employee_id', $id)
            ->get()
            ->map(function ($record) {
                $data = $record->toArray();
                $data['created_at'] = $record->created_at->format('Y-m-d');
                unset($data['updated_at']);
                return $data;
            });

        return Response::ok($tax_form_records);
    }

    public function showDirectorFees(string $id): JsonResponse
    {
        $this->findRecordById(Employee::class, $id);

        $director_fees = DirectorFee::where('employee_id', $id)
            ->get()
            ->map(function ($record) {
                $data = $record->toArray();
                $data['amount'] = (int)$record->amount;
                $data['created_at'] = $record->created_at->format('Y-m-d');
                unset($data['updated_at']);
                return $data;
            });

        return Response::ok($director_fees);
    }

    public function showGainShareOptions(string $id): JsonResponse
    {
        $this->findRecordById(Employee::class, $id);

        $gain_share_options = GainShareOption::where('employee_id', $id)
            ->get()
            ->map(function ($record) {
                $data = $record->toArray();
                $data['amount'] = (int)$record->amount;
                $data['created_at'] = $record->created_at->format('Y-m-d');
                unset($data['updated_at']);
                return $data;
            });

        return Response::ok($gain_share_options);
    }
}
