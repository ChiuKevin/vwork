<?php

namespace App\Constants;

class Constants
{
    const version          = '1.0';
    const appMarketInfo    = 'Apple store Info';
    const vipAppMarketInfo = 'Google play Info';
    const appVersion       = [
        'ios'     => '1.0.0',
        'android' => '1.0.0',
    ];

    public static function getWebConstants(): array
    {
        return [
            'approval'                   => Approval::getApprovalStatusOptions(),
            'attendance_record'          => [
                'type'                  => AttendanceRecord::getTypeOptions(),
                'checkin_type'          => AttendanceRecord::getCheckinTypeOptions(),
                'manual_checkin_reason' => AttendanceRecord::getManualCheckinReasonOptions(),
            ],
            'attendance_rule'            => [
                'base_time'             => AttendanceRule::getBaseTimeOptions(),
                'late_deduction_method' => AttendanceRule::getLateDeductionMethodOptions(),
            ],
            'bank'                       => [
                'bank_code' => BankInfo::getBankCodeOptions(),
            ],
            'checkin'                    => [
                'checkin_type' => CheckinPoint::getCheckinPointTypeOptions(),
            ],
            'employee'                   => [
                'gender'         => Employee::getGenderOptions(),
                'marital_status' => Employee::getMaritalStatusOptions(),
                'salutation'     => Employee::getSalutationOptions(),
                'birth_place'    => Employee::getBirthPlaceOptions(),
                'identity'       => Employee::getIdentityOptions(),
            ],
            'employee_emergency_contact' => [
                'relationship' => EmployeeEmergencyContact::getRelationshipOptions(),
            ],
            'employee_selections'        => [
                'language' => EmployeeSelection::getLanguageOptions(),
            ],
            'employee_work_detail'       => [
                'employment_status'          => EmployeeWorkDetail::getEmploymentStatusOptions(),
                'probation_period'           => EmployeeWorkDetail::getProbationPeriodOptions(),
                'notice_period'              => EmployeeWorkDetail::getNoticePeriodOptions(),
                'resignation_reason'         => EmployeeWorkDetail::getResignationReasonOptions(),
                'resignation_payment_method' => EmployeeWorkDetail::getResignationPaymentMethodOptions(),
                'contract_mode'              => EmployeeWorkDetail::getContractModeOptions(),
                'contract_term'              => EmployeeWorkDetail::getContractTermOptions(),
                'employment_mode'            => ShiftRule::getEmploymentModeOptions(),
                'shift_mode'                 => ShiftRule::getShiftModeOptions(),
                'salary_type'                => EmployeeWorkDetail::getSalaryTypeOptions(),
                'salary_payment_method'      => EmployeeWorkDetail::getSalaryPaymentMethodOptions(),
                'attendance_available_mode'  => EmployeeWorkDetail::getAttendanceAvailableModeOptions(),
            ],
            'file'                       => [
                'file_type'     => File::getFileTypeOptions(),
                'fileable_type' => File::getFileableTypeOptions(),
            ],
            'general'                    => [
                'yes_no'           => General::getYesOrNoOptions(),
                'status'           => General::getStatusOptions(),
                'enabled_disabled' => General::getEnabledOrDisabledOptions(),
            ],
            'holiday_rule'               => [
                'type'               => HolidayRule::getTypeOptions(),
                'self_applicable'    => HolidayRule::getSelfApplicableOptions(),
                'applicable_gender'  => HolidayRule::getApplicableGenderOptions(),
                'calculation_method' => HolidayRule::getCalculationMethodOptions(),
            ],
            'leave_record'               => [
                'type' => LeaveRecord::getTypeOptions(),
            ],
            'salary_type'                => [
                'category'                     => SalaryType::getCategoryOptions(),
                'nature'                       => SalaryType::getNatureOptions(),
                'calculation_method'           => SalaryType::getCalculationMethodOptions(),
                'calculation_unit'             => SalaryType::getCalculationUnitOptions(),
                'payment_cycle'                => SalaryType::getPaymentCycleOptions(),
                'payment_cycle_month'          => SalaryType::getPaymentCycleMonthOptions(),
                'qualification_effective_time' => SalaryType::getQualificationEffectiveTimeOptions(),
                'qualification_effective_unit' => SalaryType::getQualificationEffectiveUnitOptions(),
                'additional_qualification'     => SalaryType::getAdditionalQualificationOptions(),
            ],
            'shift'                      => [
                'status' => Shift::getStatusOptions(),
            ],
            'shift_rule'                 => [
                'type'            => ShiftRule::getTypeOptions(),
                'employment_mode' => ShiftRule::getEmploymentModeOptions(),
                'shift_mode'      => ShiftRule::getShiftModeOptions(),
            ],
            'country_code'               => [
                '+86'  => '+86',
                '+886' => '+886',
                '+852' => '+852',
            ],
            'tax_form'                   => [
                'tax_form_category' => TaxForm::getTaxFormCategoryDescOptions(),
                'form_type'         => TaxForm::getFormTypeOptions(),
                'ir56b_form_type'   => TaxForm::getFormTypeOptions('ir56b'),
                'ir56e_form_type'   => TaxForm::getFormTypeOptions('ir56e'),
                'ir56f_form_type'   => TaxForm::getFormTypeOptions('ir56f'),
                'ir56g_form_type'   => TaxForm::getFormTypeOptions('ir56g'),
                'ir56m_form_type'   => TaxForm::getFormTypeOptions('ir56m'),
                'form_format'       => TaxForm::getFormFormatOptions(),
                'ir56b_form_format' => TaxForm::getFormFormatOptions('ir56b'),
                'ir56e_form_format' => TaxForm::getFormFormatOptions('ir56e'),
                'ir56f_form_format' => TaxForm::getFormFormatOptions('ir56f'),
                'ir56g_form_format' => TaxForm::getFormFormatOptions('ir56g'),
                'ir56m_form_format' => TaxForm::getFormFormatOptions('ir56m'),
            ]
        ];
    }

    public static function getAppConstants(): array
    {
        return [
            'attendance_record' => [
                'type'                  => AttendanceRecord::getTypeOptions(),
                'checkin_type'          => AttendanceRecord::getCheckinTypeOptions(),
                'manual_clock_type'     => AttendanceRecord::getManualClockTypeOptions(),
                'manual_checkin_reason' => AttendanceRecord::getManualCheckinReasonOptions(),
                'filter_status'         => AttendanceRecord::getFilterStatusOptions(),
            ],
            'file'              => [
                'file_type'     => File::getFileTypeOptions(),
                'fileable_type' => File::getFileableTypeOptions(),
            ],
        ];
    }
}
