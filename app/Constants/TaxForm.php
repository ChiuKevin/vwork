<?php

namespace App\Constants;

class TaxForm
{
    const TAX_FORM_CATEGORY_IR56B = 0;
    const TAX_FORM_CATEGORY_IR56E = 1;
    const TAX_FORM_CATEGORY_IR56F = 2;
    const TAX_FORM_CATEGORY_IR56G = 3;
    const TAX_FORM_CATEGORY_IR56M = 4;

    const TAX_FORM_CATEGORY_TEXT = [
        self::TAX_FORM_CATEGORY_IR56B => 'ir56b',
        self::TAX_FORM_CATEGORY_IR56E => 'ir56e',
        self::TAX_FORM_CATEGORY_IR56F => 'ir56f',
        self::TAX_FORM_CATEGORY_IR56G => 'ir56g',
        self::TAX_FORM_CATEGORY_IR56M => 'ir56m',
    ];

    const TAX_FORM_CATEGORY = [
        'ir56b' => self::TAX_FORM_CATEGORY_IR56B,
        'ir56e' => self::TAX_FORM_CATEGORY_IR56E,
        'ir56f' => self::TAX_FORM_CATEGORY_IR56F,
        'ir56g' => self::TAX_FORM_CATEGORY_IR56G,
        'ir56m' => self::TAX_FORM_CATEGORY_IR56M
    ];

    const FORM_TYPE_ORIGINAL      = 0;
    const FORM_TYPE_ADDITIONAL    = 1;
    const FORM_TYPE_REPLACEMENT   = 2;
    const FORM_TYPE_SUPPLEMENTARY = 3;

    const FORM_TYPE_TEXT = [
        self::FORM_TYPE_ORIGINAL      => 'original',
        self::FORM_TYPE_ADDITIONAL    => 'additional',
        self::FORM_TYPE_REPLACEMENT   => 'replacement',
        self::FORM_TYPE_SUPPLEMENTARY => 'supplementary',
    ];

    const FORM_TYPE = [
        'original'      => self::FORM_TYPE_ORIGINAL,
        'additional'    => self::FORM_TYPE_ADDITIONAL,
        'replacement'   => self::FORM_TYPE_REPLACEMENT,
        'supplementary' => self::FORM_TYPE_SUPPLEMENTARY,
    ];

    const IR56B_FORM_TYPE_TEXT = [
        self::FORM_TYPE_ORIGINAL      => 'original',
        self::FORM_TYPE_ADDITIONAL    => 'additional',
        self::FORM_TYPE_REPLACEMENT   => 'replacement',
        self::FORM_TYPE_SUPPLEMENTARY => 'supplementary',
    ];

    const IR56B_FORM_TYPE = [
        'original'      => self::FORM_TYPE_ORIGINAL,
        'additional'    => self::FORM_TYPE_ADDITIONAL,
        'replacement'   => self::FORM_TYPE_REPLACEMENT,
        'supplementary' => self::FORM_TYPE_SUPPLEMENTARY,
    ];

    const IR56E_FORM_TYPE_TEXT = [
        self::FORM_TYPE_ORIGINAL    => 'original',
        self::FORM_TYPE_REPLACEMENT => 'replacement',
    ];

    const IR56E_FORM_TYPE = [
        'original'    => self::FORM_TYPE_ORIGINAL,
        'replacement' => self::FORM_TYPE_REPLACEMENT,
    ];

    const IR56F_FORM_TYPE_TEXT = [
        self::FORM_TYPE_ORIGINAL    => 'original',
        self::FORM_TYPE_ADDITIONAL  => 'additional',
        self::FORM_TYPE_REPLACEMENT => 'replacement',
    ];

    const IR56F_FORM_TYPE = [
        'original'    => self::FORM_TYPE_ORIGINAL,
        'additional'  => self::FORM_TYPE_ADDITIONAL,
        'replacement' => self::FORM_TYPE_REPLACEMENT,
    ];

    const IR56G_FORM_TYPE_TEXT = [
        self::FORM_TYPE_ORIGINAL    => 'original',
        self::FORM_TYPE_ADDITIONAL  => 'additional',
        self::FORM_TYPE_REPLACEMENT => 'replacement',
    ];

    const IR56G_FORM_TYPE = [
        'original'    => self::FORM_TYPE_ORIGINAL,
        'additional'  => self::FORM_TYPE_ADDITIONAL,
        'replacement' => self::FORM_TYPE_REPLACEMENT,
    ];

    const IR56M_FORM_TYPE_TEXT = [
        self::FORM_TYPE_ORIGINAL    => 'original',
        self::FORM_TYPE_ADDITIONAL  => 'additional',
        self::FORM_TYPE_REPLACEMENT => 'replacement',
    ];

    const IR56M_FORM_TYPE = [
        'original'    => self::FORM_TYPE_ORIGINAL,
        'additional'  => self::FORM_TYPE_ADDITIONAL,
        'replacement' => self::FORM_TYPE_REPLACEMENT,
    ];

    const FORM_TYPE_MAP = [
        'ir56b' => self::IR56B_FORM_TYPE_TEXT,
        'ir56e' => self::IR56E_FORM_TYPE_TEXT,
        'ir56f' => self::IR56F_FORM_TYPE_TEXT,
        'ir56g' => self::IR56G_FORM_TYPE_TEXT,
        'ir56m' => self::IR56M_FORM_TYPE_TEXT,
    ];

    const FORM_FORMAT_XML = 0;
    const FORM_FORMAT_PDF = 1;

    const FORM_FORMAT_TEXT = [
        self::FORM_FORMAT_XML => 'xml',
        self::FORM_FORMAT_PDF => 'pdf',
    ];

    const FORM_FORMAT = [
        'xml' => self::FORM_FORMAT_XML,
        'pdf' => self::FORM_FORMAT_PDF,
    ];

    const IR56B_FORM_FORMAT_TEXT = [
        self::FORM_FORMAT_XML => 'xml',
        self::FORM_FORMAT_PDF => 'pdf',
    ];

    const IR56B_FORM_FORMAT = [
        'xml' => self::FORM_FORMAT_XML,
        'pdf' => self::FORM_FORMAT_PDF,
    ];

    const IR56E_FORM_FORMAT_TEXT = [
        self::FORM_FORMAT_PDF => 'pdf',
    ];

    const IR56E_FORM_FORMAT = [
        'pdf' => self::FORM_FORMAT_PDF,
    ];

    const IR56F_FORM_FORMAT_TEXT = [
        self::FORM_FORMAT_XML => 'xml',
        self::FORM_FORMAT_PDF => 'pdf',
    ];

    const IR56F_FORM_FORMAT = [
        'xml' => self::FORM_FORMAT_XML,
        'pdf' => self::FORM_FORMAT_PDF,
    ];

    const IR56G_FORM_FORMAT_TEXT = [
        self::FORM_FORMAT_PDF => 'pdf',
    ];

    const IR56G_FORM_FORMAT = [
        'pdf' => self::FORM_FORMAT_PDF,
    ];

    const IR56M_FORM_FORMAT_TEXT = [
        self::FORM_FORMAT_XML => 'xml',
        self::FORM_FORMAT_PDF => 'pdf',
    ];

    const IR56M_FORM_FORMAT = [
        'xml' => self::FORM_FORMAT_XML,
        'pdf' => self::FORM_FORMAT_PDF,
    ];

    const FORM_FORMAT_MAP = [
        'ir56b' => self::IR56B_FORM_FORMAT_TEXT,
        'ir56e' => self::IR56E_FORM_FORMAT_TEXT,
        'ir56f' => self::IR56F_FORM_FORMAT_TEXT,
        'ir56g' => self::IR56G_FORM_FORMAT_TEXT,
        'ir56m' => self::IR56M_FORM_FORMAT_TEXT,
    ];

    public static function getTaxFormCategoryOptions()
    {
        return [
            'ir56b' => __('translations.tax_form.tax_form_category.ir56b'),
            'ir56f' => __('translations.tax_form.tax_form_category.ir56f'),
            'ir56e' => __('translations.tax_form.tax_form_category.ir56e'),
            'ir56g' => __('translations.tax_form.tax_form_category.ir56g'),
            'ir56m' => __('translations.tax_form.tax_form_category.ir56m'),
        ];
    }

    public static function getTaxFormCategoryDescOptions()
    {
        return [
            'ir56b' => __('translations.tax_form.tax_form_category_desc.ir56b'),
            'ir56e' => __('translations.tax_form.tax_form_category_desc.ir56e'),
            'ir56f' => __('translations.tax_form.tax_form_category_desc.ir56f'),
            'ir56g' => __('translations.tax_form.tax_form_category_desc.ir56g'),
            'ir56m' => __('translations.tax_form.tax_form_category_desc.ir56m'),
        ];
    }

    public static function getFormTypeOptions($tax_form_category = '')
    {
        $options = self::FORM_TYPE_MAP[$tax_form_category] ?? self::FORM_TYPE_TEXT;

        $result = [];
        foreach ($options as $value) {
            $result[$value] = __('translations.tax_form.form_type.' . $value);
        }

        return $result;
    }

    public static function getFormFormatOptions($tax_form_category = '')
    {
        $options = self::FORM_FORMAT_MAP[$tax_form_category] ?? self::FORM_FORMAT_TEXT;

        $result = [];
        foreach ($options as $value) {
            $result[$value] = __('translations.tax_form.form_format.' . $value);
        }

        return $result;
    }

    public static function getFieldMappings()
    {
        return [
            'xml' => [
                'common' => [
                    // 頂層資料
                    'section'          => 'section',
                    'ern'              => 'ern',
                    'yr_er_return'     => 'yr_er_return',
                    'ass_yr'           => 'yr_er_return',
                    'sub_date'         => 'sub_date',
                    'er_name'          => 'er_name',
                    'payer_name'       => 'er_name',
                    'name_of_signer'   => 'name_of_signer',
                    'designation'      => 'designation',
                    'no_record_batch'  => 'no_record_batch',
                    'tot_income_batch' => 'tot_income_batch',
                    'ir56_ver'         => 'ir56_ver',

                    // 子欄位資料
                    'employees'        => [
                        'sheet_no'                 => 'sheet_no',
                        'hkid'                     => 'hkid',
                        'pp_num'                   => 'pp_num',
                        'type_of_form'             => 'type_of_form',
                        'surname'                  => 'surname_en',
                        'given_name'               => 'given_name_en',
                        'name_in_english'          => 'name_in_english',
                        'name_in_chinese'          => 'name_in_chinese',
                        'sex'                      => 'sex',
                        'marital_status'           => 'marital_status',
                        'spouse_name'              => 'spouse_name',
                        'spouse_hkid'              => 'spouse_hkid',
                        'spouse_pp_num'            => 'spouse_pp_num',
                        'res_addr_line1'           => 'res_addr_line1',
                        'res_addr_line2'           => 'res_addr_line2',
                        'res_addr_line3'           => 'res_addr_line3',
                        'area_code_res_addr'       => 'area_code_res_addr',
                        'pos_addr_line1'           => 'pos_addr_line1',
                        'pos_addr_line2'           => 'pos_addr_line2',
                        'pos_addr_line3'           => 'pos_addr_line3',
                        'pos_addr'                 => 'pos_addr',
                        'pos_addr_area'            => 'pos_addr_area',
                        'area_code_pos_addr'       => 'pos_addr_area',
                        'phone_num'                => 'phone_num',
                        'capacity'                 => 'capacity',
                        'rtn_ass_yr'               => 'rtn_ass_yr',
                        'start_date_of_emp'        => 'start_date_of_emp',
                        'start_date_of_service'    => 'start_date_of_emp',
                        'end_date_of_emp'          => 'end_date_of_emp',
                        'cessation_date'           => 'end_date_of_emp',
                        'end_date_of_service'      => 'end_date_of_emp',
                        'place_of_res_ind'         => 'place_of_res_ind',
                        'addr_of_place1'           => 'addr_of_place1',
                        'nature_of_place1'         => 'nature_of_place1',
                        'per_of_place1'            => 'per_of_place1',
                        'rent_paid_er1'            => 'rent_paid_er1',
                        'rent_paid_ee1'            => 'rent_paid_ee1',
                        'rent_refund1'             => 'rent_refund1',
                        'rent_paid_er_by_ee1'      => 'rent_paid_er_by_ee1',
                        'addr_of_place2'           => 'addr_of_place2',
                        'nature_of_place2'         => 'nature_of_place2',
                        'per_of_place2'            => 'per_of_place2',
                        'rent_paid_er2'            => 'rent_paid_er2',
                        'rent_paid_ee2'            => 'rent_paid_ee2',
                        'rent_refund2'             => 'rent_refund2',
                        'rent_paid_er_by_ee2'      => 'rent_paid_er_by_ee2',
                        'oversea_inc_ind'          => 'oversea_inc_ind',
                        'amt_paid_oversea_co'      => 'amt_paid_oversea_co',
                        'name_of_oversea_co'       => 'name_of_oversea_co',
                        'addr_of_oversea_co'       => 'addr_of_oversea_co',
                        'ind_of_remark'            => 'ind_of_remark',
                        'remarks'                  => 'remarks',

                        // 入息相關
                        'per_of_salary'            => 'per_of_salary',
                        'amt_of_salary'            => 'amt_of_salary',
                        'per_of_leave_pay'         => 'per_of_leave_pay',
                        'amt_of_leave_pay'         => 'amt_of_leave_pay',
                        'per_of_director_fee'      => 'per_of_director_fee',
                        'amt_of_director_fee'      => 'amt_of_director_fee',
                        'per_of_comm_fee'          => 'per_of_comm_fee',
                        'amt_of_comm_fee'          => 'amt_of_comm_fee',
                        'per_of_bonus'             => 'per_of_bonus',
                        'amt_of_bonus'             => 'amt_of_bonus',
                        'per_of_bp_etc'            => 'per_of_bp_etc',
                        'amt_of_bp_etc'            => 'amt_of_bp_etc',
                        'per_of_pay_retire'        => 'per_of_pay_retire',
                        'amt_of_pay_retire'        => 'amt_of_pay_retire',
                        'per_of_sal_tax_paid'      => 'per_of_sal_tax_paid',
                        'amt_of_sal_tax_paid'      => 'amt_of_sal_tax_paid',
                        'per_of_edu_ben'           => 'per_of_edu_ben',
                        'amt_of_edu_ben'           => 'amt_of_edu_ben',
                        'per_of_gain_share_option' => 'per_of_gain_share_option',
                        'amt_of_gain_share_option' => 'amt_of_gain_share_option',
                        'nature_other_rap1'        => 'nature_other_rap1',
                        'per_of_other_rap1'        => 'per_of_other_rap1',
                        'amt_of_other_rap1'        => 'amt_of_other_rap1',
                        'nature_other_rap2'        => 'nature_other_rap2',
                        'per_of_other_rap2'        => 'per_of_other_rap2',
                        'amt_of_other_rap2'        => 'amt_of_other_rap2',
                        'nature_other_rap3'        => 'nature_other_rap3',
                        'per_of_other_rap3'        => 'per_of_other_rap3',
                        'amt_of_other_rap3'        => 'amt_of_other_rap3',
                        'total_income'             => 'total_income',
                    ]
                ],
                'ir56b'  => [
                    'employees' => [
                        'per_of_pension' => 'per_of_pension',
                        'amt_of_pension' => 'amt_of_pension',
                    ]
                ],
                'ir56f'  => [
                    'employees' => [
                        'cessation_reason'       => 'cessation_reason',
                        'cessation_reason_other' => 'cessation_reason_other',
                        'nature_payment_left'    => 'nature_payment_left',
                        'other_payments_amt'     => 'other_payments_amt',
                    ]
                ],
                'ir56m'  => [
                    'employees' => [
                        'com_rec_name_eng'    => 'com_rec_name_eng',
                        'com_rec_name_chi'    => 'com_rec_name_chi',
                        'com_rec_brn'         => 'com_rec_brn',
                        'ind_of_sum_withheld' => 'ind_of_sum_withheld',
                        'amt_of_sum_withheld' => 'amt_of_sum_withheld',
                        'amt_of_type1'        => 'amt_of_type1',
                        'amt_of_type2'        => 'amt_of_type2',
                        'amt_of_type3'        => 'amt_of_type3',
                        'amt_of_artist_fee'   => 'amt_of_artist_fee',
                        'amt_of_copyright'    => 'amt_of_copyright',
                        'amt_of_consult_fee'  => 'amt_of_consult_fee',
                        'nature_other_inc1'   => 'nature_other_inc1',
                        'amt_of_other_inc1'   => 'amt_of_other_inc1',
                        'nature_other_inc2'   => 'nature_other_inc2',
                        'amt_of_other_inc2'   => 'amt_of_other_inc2',
                    ]
                ]
            ],
            'pdf' => [
                'common' => [
                    // 頂層資料
                    'Section Number of Employer\'s File'                                              => 'section',
                    'Employer\'s File Number'                                                         => 'ern',
                    'Employer\'s HKID Number'                                                         => 'er_hkid',
                    'Reporting Year'                                                                  => 'yr_er_return',
                    'Comment on Reporting Year'                                                       => 'comment_on_reporting_year',
                    'Replacement Date'                                                                => 'replacement_date',
                    'Replacement - Date of Previous IR56 Form'                                        => 'replacement_date',
                    'Replacement Sheet Number'                                                        => 'replacement_sheet_no',
                    'Date of Signing'                                                                 => 'sub_date',
                    'Name of Employer'                                                                => 'er_name',
                    'Name of Payer'                                                                   => 'er_name',
                    'Address of Employer'                                                             => 'er_address',
                    'Address of Payer'                                                                => 'er_address',
                    'Telephone Number'                                                                => 'er_phone',
                    'Fax Number'                                                                      => 'er_fax',
                    'Name of Signer'                                                                  => 'name_of_signer',
                    'Designation'                                                                     => 'designation',
                    'Check Box - Additional IR56 Form'                                                => 'check_additional',
                    'Check Box - Replacement IR56 Form'                                               => 'check_replacement',

                    // 子欄位資料
                    'Sheet Number'                                                                    => 'sheet_no',
                    'HKID Number - Prefix'                                                            => 'hkid_prefix',
                    'HKID Number - Digits'                                                            => 'hkid_digits',
                    'HKID Number - Check Digit'                                                       => 'hkid_check_digit',
                    'Employee\'s Passport Details'                                                    => 'pp_num',
                    'Chinese Surname'                                                                 => 'surname_ch',
                    'Chinese Given Name'                                                              => 'given_name_ch',
                    'English Surname'                                                                 => 'surname_en',
                    'English Given Name'                                                              => 'given_name_en',
                    'English Name'                                                                    => 'name_in_english',
                    'English Name of Recipient'                                                       => 'name_in_english',
                    'Chinese Name'                                                                    => 'name_in_chinese',
                    'Chinese Name of Recipient'                                                       => 'name_in_chinese',
                    'Indicator - Sex'                                                                 => 'sex',
                    'Title - Mr'                                                                      => 'title_mr',
                    'Title - Mrs'                                                                     => 'title_mrs',
                    'Title - Ms'                                                                      => 'title_ms',
                    'Title - Miss'                                                                    => 'title_miss',
                    'Indicator - Marital Status'                                                      => 'marital_status',
                    'Name of Employee\'s Spouse'                                                      => 'spouse_name',
                    'Name of Recipient\'s Spouse'                                                     => 'spouse_name',
                    'Spouse\'s HKID Number or Passport Details'                                       => 'spouse_hkid_pp_num',
                    'Residential Address'                                                             => 'res_addr_line1',
                    'Postal Address'                                                                  => 'pos_addr_line1',
                    'Recipient\'s Postal Address'                                                     => 'pos_addr_line1',
                    'Recipient\'s Telephone Number'                                                   => 'phone_num',
                    'Capacity Engaged'                                                                => 'capacity',
                    'Start Date'                                                                      => 'start_date_of_emp',
                    'Commencement Date'                                                               => 'start_date_of_emp',
                    'End Date'                                                                        => 'end_date_of_emp',
                    'Indicator - Place of Residence Provided'                                         => 'place_of_res_ind',
                    'Residence Provided - Address_1'                                                  => 'addr_of_place1',
                    'Residence Provided - Nature_1'                                                   => 'nature_of_place1',
                    'Residence Provided - Start Date_1'                                               => 'start_date_of_place1',
                    'Residence Provided - End Date_1'                                                 => 'end_date_of_place1',
                    'Residence Provided - Rent Paid to Landlord by Employer_1'                        => 'rent_paid_er1',
                    'Residence Provided - Rent Paid to Landlord by Employee_1'                        => 'rent_paid_ee1',
                    'Residence Provided - Rent Refunded to Employee by Employer_1'                    => 'rent_refund1',
                    'Residence Provided - Rent Paid to Employer by Employee_1'                        => 'rent_paid_er_by_ee1',
                    'Residence Provided - Address_2'                                                  => 'addr_of_place2',
                    'Residence Provided - Nature_2'                                                   => 'nature_of_place2',
                    'Residence Provided - Start Date_2'                                               => 'start_date_of_place2',
                    'Residence Provided - End Date_2'                                                 => 'end_date_of_place2',
                    'Residence Provided - Rent Paid to Landlord by Employer_2'                        => 'rent_paid_er2',
                    'Residence Provided - Rent Paid to Landlord by Employee_2'                        => 'rent_paid_ee2',
                    'Residence Provided - Rent Refunded to Employee by Employer_2'                    => 'rent_refund2',
                    'Residence Provided - Rent Paid to Employer by Employee_2'                        => 'rent_paid_er_by_ee2',
                    'Indicator - Sum Paid by Non-HK Company'                                          => 'oversea_inc_ind',
                    'Name of Non-HK Company'                                                          => 'name_of_oversea_co',
                    'Address of Non-HK Company'                                                       => 'addr_of_oversea_co',
                    'Amount Paid by Non-HK Company'                                                   => 'amt_paid_oversea_co',
                    'Remarks'                                                                         => 'remarks',

                    // 入息相關
                    'Start Date - Salary / Wages'                                                     => 'start_date_of_salary',
                    'End Date - Salary / Wages'                                                       => 'end_date_of_salary',
                    'Amount - Salary / Wages'                                                         => 'amt_of_salary',
                    'Start Date - Leave Pay'                                                          => 'start_date_of_leave_pay',
                    'End Date - Leave Pay'                                                            => 'end_date_of_leave_pay',
                    'Amount - Leave Pay'                                                              => 'amt_of_leave_pay',
                    'Start Date - Director\'s Fee'                                                    => 'start_date_of_director_fee',
                    'End Date - Director\'s Fee'                                                      => 'end_date_of_director_fee',
                    'Amount - Director\'s Fee'                                                        => 'amt_of_director_fee',
                    'Start Date - Commission or Fees'                                                 => 'start_date_of_comm_fee',
                    'End Date - Commission or Fees'                                                   => 'end_date_of_comm_fee',
                    'Amount - Commission or Fees'                                                     => 'amt_of_comm_fee',
                    'Start Date - Bonus'                                                              => 'start_date_of_bonus',
                    'End Date - Bonus'                                                                => 'end_date_of_bonus',
                    'Amount - Bonus'                                                                  => 'amt_of_bonus',
                    'Start Date - Back Pay, Payment in Lieu of Notice, Terminal Awards or Gratuities' => 'start_date_of_bp_etc',
                    'End Date - Back Pay, Payment in Lieu of Notice, Terminal Awards or Gratuities'   => 'end_date_of_bp_etc',
                    'Amount - Back Pay, Payment in Lieu of Notice, Terminal Awards or Gratuities'     => 'amt_of_bp_etc',
                    'Start Date - Certain Payments from Retirement Schemes'                           => 'start_date_of_pay_retire',
                    'End Date - Certain Payments from Retirement Schemes'                             => 'end_date_of_pay_retire',
                    'Amount - Certain Payments from Retirement Schemes'                               => 'amt_of_pay_retire',
                    'Start Date - Salaries Tax paid by Employer'                                      => 'start_date_of_sal_tax_paid',
                    'End Date - Salaries Tax paid by Employer'                                        => 'end_date_of_sal_tax_paid',
                    'Amount - Salaries Tax paid by Employer'                                          => 'amt_of_sal_tax_paid',
                    'Start Date - Education Benefits'                                                 => 'start_date_of_edu_ben',
                    'End Date - Education Benefits'                                                   => 'end_date_of_edu_ben',
                    'Amount - Education Benefits'                                                     => 'amt_of_edu_ben',
                    'Start Date - Gain realized under Share Option Scheme'                            => 'start_date_of_gain_share_option',
                    'End Date - Gain realized under Share Option Scheme'                              => 'end_date_of_gain_share_option',
                    'Amount - Gain realized under Share Option Scheme'                                => 'amt_of_gain_share_option',
                    'Nature of Other Income'                                                          => 'nature_other_rap_all',
                    'Start Date - Other Rewards, Allowances or Perquisites'                           => 'start_date_of_other_rap_all',
                    'End Date - Other Rewards, Allowances or Perquisites'                             => 'end_date_of_other_rap_all',
                    'Amount - Other Rewards, Allowances or Perquisites'                               => 'amt_of_other_rap_all',
                    'Amount - Total Incomes'                                                          => 'total_income',
                ],
                'ir56b'  => [
                    'Start Date - Pensions' => 'start_date_of_pension',
                    'End Date - Pensions'   => 'end_date_of_pension',
                    'Amount - Pensions'     => 'amt_of_pension',
                ],
                'ir56e'  => [
                    'Indicator - Share Option'    => 'share_option',
                    'Amount - Fixed Income'       => 'fixed_income',
                    'Amount - Allowance'          => 'allowance',
                    'Amount - Fluctuating Income' => 'fluctuating_income',

                ],
                'ir56f'  => [
                    'Reason for Cessation'                                  => 'cessation_reason_text',
                    'Nature of Payments Made After Cessation of Employment' => 'nature_payment_left',
                    'Amount - Payments Made After Cessation of Employment'  => 'other_payments_amt',
                ],
                'ir56g'  => [
                    'Date Leaving Hong Kong'                                     => 'date_leave_hk',
                    'Employee\'s Tax File Number'                                => 'employee_tax_no',
                    'Check Box - Employee\'s Salaries Tax Borne By Employer'     => 'check_tax_borne_by_er',
                    'Check Box - Employee\'s Salaries Tax Not Borne By Employer' => 'check_tax_not_borne_by_er',
                    'Check Box - Money Held'                                     => 'check_money_held',
                    'Amount Held'                                                => 'amt_held',
                    'Check Box - Money Not Held'                                 => 'check_money_not_held',
                    'Reason For Amount Not Held'                                 => 'reason_amt_not_held',
                    'Check Box - Return To Homeland'                             => 'check_return_to_homeland',
                    'Check Box - Secondment'                                     => 'check_secondment',
                    'Check Box - Emigration'                                     => 'check_emigration',
                    'Check Box - Other Reason For Departure'                     => 'check_other_reason',
                    'Departure Reason'                                           => 'other_departure_reason',
                    'Check Box - Employee Would Return Hong Kong'                => 'check_would_return_hk',
                    'Probable Date Of Return'                                    => 'probable_date_of_return',
                    'Check Box - Employee Would Not Return Hong Kong'            => 'check_would_not_return_hk',
                    'Check Box - Share Grant But Not Yet Exercised'              => 'check_share_grant_but_not_yet_exercised',
                    'Number Of Shares Not Yet Exercised'                         => 'number_of_shares_not_yet_exercised',
                    'Date Of Grant'                                              => 'date_of_grant',
                    'Check Box - No Shares Granted'                              => 'check_not_share_granted',
                    'Nature of Payments Made After Cessation of Employment'      => 'nature_payment_left',
                    'Amount - Payments Made After Cessation of Employment'       => 'other_payments_amt',
                ],
                'ir56m'  => [
                    'Name of Partnership or Unincorporated Body of Persons' => 'com_rec_name',
                    'Name of Sole-proprietorship'                           => 'com_rec_name',
                    'BRN of Partnership or Unincorporated Body of Persons'  => 'com_rec_brn',
                    'BRN of Sole-proprietorship'                            => 'com_rec_brn',
                    'Indicator - Sum Withheld'                              => 'ind_of_sum_withheld',
                    'Amount - Sum Withheld'                                 => 'amt_of_sum_withheld',
                    'Amount - Subcontracting Fees'                          => 'amt_of_type1',
                    'Amount - Commission'                                   => 'amt_of_type2',
                    'Amount - Writer\'s / Contributor\'s Fees'              => 'amt_of_type3',
                    'Amount - Artiste\'s Fees'                              => 'amt_of_artist_fee',
                    'Amount - Copyright / Royalties'                        => 'amt_of_copyright',
                    'Amount - Consultancy / Management Fees'                => 'amt_of_consult_fee',
                    'Amount - Service Fees'                                 => 'amt_of_other_inc1',
                    'Nature of Other Income 2'                              => 'nature_other_inc2',
                    'Amount - Other Income 2'                               => 'amt_of_other_inc2',
                ]
            ]
        ];
    }
}
