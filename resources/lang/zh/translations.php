<?php

return [
    'approval'                   => [
        'type'   => [
            'shift'      => '排班',
            'salary'     => '薪酬',
            'leave'      => '請假',
            'attendance' => '出勤',
            'expense'    => '報銷',
        ],
        'status' => [
            'pending'        => '待審批',
            'approved'       => '已通過',
            'rejected'       => '被駁回',
            'closed'         => '已結束',
            'awaiting_reply' => '待回覆'
        ],
    ],
    'auth'                       => [
        'email_required'    => '電子郵件是必填的。',
        'email_invalid'     => '請輸入有效的電子郵件地址。',
        'password_required' => '密碼是必填的。',
        'password_min'      => '密碼必須至少包含 8 個字符。',
    ],
    'employee'                   => [
        'status'         => [
            'active'    => '正式員工',
            'inactive'  => '已離職',
            'pending'   => '留職停薪',
            'probation' => '試用期',
            'resigning' => '離職中',
        ],
        'type'           => [
            'employee' => '僱員',
            'employer' => '僱主',
        ],
        'gender'         => [
            'male'   => '男',
            'female' => '女',
        ],
        'birth_place'    => [
            'hongkong' => '香港',
            'china'    => '中國',
            'taiwan'   => '中國台灣',
            'other'    => '其他'
        ],
        'identity'       => [
            'hk_identity' => '香港身份證',
            'passport'    => '護照',
        ],
        'marital_status' => [
            'single'   => '單身',
            'married'  => '已婚',
            'divorced' => '離婚',
            'widowed'  => '喪偶',
        ],
        'salutation'     => [
            'mr'   => '先生',
            'mrs'  => '太太',
            'ms'   => '女士',
            'miss' => '小姐',
        ],
    ],
    'employee_selections'        => [
        'language' => [
            'cantonese' => '廣東話',
            'english'   => '英語',
            'mandarin'  => '普通話',
            'other'     => '其他'
        ]
    ],
    'employee_emergency_contact' => [
        'relationship' => [
            'spouse'   => '配偶',
            'parent'   => '父母',
            'child'    => '子女',
            'sibling'  => '兄弟姐妹',
            'relative' => '親戚',
            'friend'   => '朋友',
            'other'    => '其他',
        ],
    ],
    'bank_info'                  => [
        'type'      => [
            'company'  => '公司',
            'employer' => '僱主',
            'employee' => '僱員',
        ],
        'bank_code' => [
            'HNCB' => '華南商業銀行',
            'HSBC' => '匯豐銀行',
            'CITI' => '花旗銀行',
            'TBBK' => '台北富邦銀行',
            'ESUN' => '玉山銀行',
            'TCB'  => '合作金庫銀行',
        ],
    ],
    'employee_work_detail'       => [
        'employment_status'          => [
            'active'   => '在職',
            'inactive' => '離職',
            'pending'  => '留職停薪',
        ],
        'probation_period'           => [
            '1_month'  => '1個月',
            '2_months' => '2個月',
            '3_months' => '3個月',
            '4_months' => '4個月',
            '5_months' => '5個月',
            '6_months' => '6個月',
        ],
        'notice_period'              => [
            '1_month'  => '1個月',
            '2_months' => '2個月',
            '3_months' => '3個月',
            '4_months' => '4個月',
            '5_months' => '5個月',
            '6_months' => '6個月',
        ],
        'resignation_reason'         => [
            'resign'          => '辭職',
            'retire'          => '退休',
            'dismissal'       => '解僱',
            'die'             => '身故',
            'leave_hong_kong' => '離港',
        ],
        'long_service_award'         => [
            'no'  => '否',
            'yes' => '是',
        ],
        'resignation_payment_method' => [
            'bank_transfer' => '銀行轉帳',
            'cheque'        => '支票',
        ],
        'contract_mode'              => [
            'permanent' => '永久雇佣',
            'temporary' => '臨時雇佣',
            'contract'  => '合約雇佣',
        ],
        'contract_term'              => [
            '1_month'   => '1個月',
            '2_months'  => '2個月',
            '3_months'  => '3個月',
            '4_months'  => '4個月',
            '5_months'  => '5個月',
            '6_months'  => '6個月',
            '7_months'  => '7個月',
            '8_months'  => '8個月',
            '9_months'  => '9個月',
            '10_months' => '10個月',
            '11_months' => '11個月',
            '1_year'    => '1年',
            '2_years'   => '2年',
        ],
        'special_shift_salary'       => [
            'no'  => '否',
            'yes' => '是',
        ],
        'is_paid'                    => [
            'no'  => '否',
            'yes' => '是',
        ],
        'salary_payment_method'      => [
            'bank_transfer' => '銀行轉帳',
            'cheque'        => '支票',
            'cash'          => '現金',
        ],
        'work_from_home'             => [
            'no'  => '否',
            'yes' => '是',
        ],
        'salary_type'                => [
            'monthly' => '月薪',
            'hourly'  => '時薪',
        ],
        'is_primary'                 => [
            'no'  => '否',
            'yes' => '是',
        ],
        'attendance_available_mode'  => [
            'app'           => 'APP',
            'physical_card' => '實體卡'
        ],
    ],
    'employee_work_location'     => [
        'is_primary' => [
            'no'  => '否',
            'yes' => '是',
        ],
    ],
    'leave'                      => [
        'status' => [
            'pending'   => '待審批',
            'approved'  => '已通過',
            'rejected'  => '被駁回',
            'cancelled' => '已撤回',
        ],
        'type'   => [
            'annual'     => '年假',
            'sick'       => '病假',
            'maternity'  => '產假',
            'paternity'  => '陪產假',
            'compassion' => '恩恤假',
            'unpaid'     => '無薪假',
            'other'      => '其他',
        ],
    ],
    'attendance_record'          => [
        'type'                  => [
            'overtime' => '加班',
            'make_up'  => '補鐘',
        ],
        'checkin_type'          => [
            'bluetooth' => '藍牙',
            'qrcode'    => 'QR Code',
            'gps'       => 'GPS',
            'manual'    => '手動',
        ],
        'manual_checkin_reason' => [
            'device_issue'   => '裝置問題',
            'weak_signal'    => '網路訊號弱',
            'forgot_checkin' => '忘記打卡',
            'without_mobile' => '沒有攜帶手機',
            'traffic'        => '交通事故',
            'body_weak'      => '身體出現狀況',
            'unexpected'     => '突發公事',
            'others'         => '其他原因',
        ],
        'manual_clock_type'     => [
            'clock_in'  => '上班',
            'clock_out' => '下班',
        ],
        'filter_status'         => [
            'on_time'     => '準時',
            'later'       => '遲到',
            'leave_early' => '早退',
            'overtime'    => '加班',
            'make_up'     => '補班',
            'absenteeism' => '曠職'
        ],
    ],
    'attendance_rule'            => [
        'base_time'                    => [
            'contract' => '合約時間',
            'work'     => '工作時間',
        ],
        'late_deduction_method'        => [
            'minutes' => '按薪金比例分鐘計算',
            'day'     => '扣當天一天薪金',
        ],
        'early_leave_deduction_method' => [
            'minutes' => '按薪金比例分鐘計算',
            'day'     => '扣當天一天薪金',
        ],
        'absent_deduction_method'      => [
            'minutes' => '按薪金比例分鐘計算',
            'day'     => '扣當天一天薪金',
        ],
    ],
    'checkin_point'              => [
        'type'   => [
            'bluetooth' => '藍牙',
            'qrcode'    => 'QR Code',
            'gps'       => 'GPS',
        ],
        'status' => [
            'disabled' => '停用',
            'enabled'  => '啟用',
        ],
    ],
    'file'                       => [
        'file_type'     => [
            'jpg'  => 'JPG 圖片',
            'png'  => 'PNG 圖片',
            'pdf'  => 'PDF 文件',
            'doc'  => 'Word 文件',
            'docx' => 'Word 文件',
            'xls'  => 'Excel 表格',
            'xlsx' => 'Excel 表格',
            'ppt'  => 'PowerPoint 演示文稿',
            'pptx' => 'PowerPoint 演示文稿',
            'txt'  => '文本文件',
        ],
        'fileable_type' => [
            'employer_pics'              => '僱主大頭照',
            'employer_identity_file'     => '僱主香港身分證',
            'employer_file'              => '僱主相關檔案',
            'employer_bank_file'         => '僱主銀行文件',
            'employee_pics'              => '僱員大頭照',
            'employee_identity_file'     => '僱員香港身分證',
            'employee_file'              => '僱員相關檔案',
            'employee_bank_file'         => '僱員銀行文件',
            'company_bank_file'          => '公司銀行文件',
            'store_pics'                 => '店舖相片',
            'company_logo'               => '公司標誌',
            'company_stamp'              => '公司印章',
            'company_signature'          => '公司簽名',
            'attendance_file'            => '手動打卡文件',
            'employer_passport_file'     => '僱主護照',
            'employee_passport_file'     => '僱員護照',
            'employer_leave_file'        => '僱主請假證明文件',
            'employee_leave_file'        => '僱員請假證明文件',
            'expense_receipt_file'       => '報銷收據文件',
            'employee_share_option_file' => '僱員股份認購權文件',
        ],
    ],
    'general'                    => [
        'no'       => '否',
        'yes'      => '是',
        'status'   => [
            'inactive' => '禁用',
            'active'   => '啟用',
            'pending'  => '等待中',
        ],
        'disabled' => '禁用',
        'enabled'  => '啟用',
        'month'    => [
            'january'   => '1月',
            'february'  => '2月',
            'march'     => '3月',
            'april'     => '4月',
            'may'       => '5月',
            'june'      => '6月',
            'july'      => '7月',
            'august'    => '8月',
            'september' => '9月',
            'october'   => '10月',
            'november'  => '11月',
            'december'  => '12月',
        ],
    ],
    'leave_record'               => [
        'type' => [
            'paid'   => '帶薪假',
            'unpaid' => '無薪假',
        ],
    ],
    'salary_type'                => [
        'category'                     => [
            'basic'  => '基本',
            'bonus'  => '加薪',
            'deduct' => '扣薪',
        ],
        'nature'                       => [
            'statutory' => '法定',
            'custom'    => '公司特許',
        ],
        'calculation_method'           => [
            'individual'                => '因人而異',
            'fixed_amount'              => '定額發放',
            'with_limit'                => '設有上限',
            'salary_basis_x'            => '基本薪金 ×',
            'income_related'            => '隨僱員有關入息的多少而影響比率',
            'notice_period_average'     => '辭職通知期前12個月內僱員的每月平均工資 × 通知期月數',
            'final_month_service_years' => '（最後一個月全月的工資 × 2/3） × 可追溯的服務年資',
            'late_deduction'            => '基本薪金 ÷ （每天工作時數 × 60分鐘 × 當月天數） × 當月遲到分鐘',
            'overtime'                  => '基本薪金 ÷ 當月天數 ÷ 每天工作時數 × 當月已審批的超時工作時數',
        ],
        'calculation_unit'             => [
            'day'              => '日',
            'month'            => '月',
            'year'             => '年',
            'per_time'         => '每次',
            'upon_achievement' => '每次達標時',
        ],
        'payment_cycle'                => [
            'none'        => '沒有',
            'monthly'     => '每月',
            'yearly'      => '每年',
            'termination' => '中止合約時',
        ],
        'qualification_effective_time' => [
            'none'               => '沒有',
            'after_joining'      => '入職後',
            'after_probation'    => '試用期後',
            'at_termination'     => '離職時',
            'after_working_full' => '工作滿',
        ],
        'qualification_effective_unit' => [
            'day'   => '日',
            'month' => '月',
            'year'  => '年',
        ],
        'additional_qualification'     => [
            'none'                     => '無',
            'agreement_required'       => '需事前協議',
            'attendance_performance'   => '按出勤表現',
            'work_performance'         => '按工作表現',
            'work_duration_5_years_up' => '工作滿5年起，同時符合以下其中條件：',
        ],
    ],
    'shift'                      => [
        'status' => [
            'scheduled' => '已排班',
            'cancelled' => '已取消',
            'updated'   => '已更新',
        ],
    ],
    'shift_rule'                 => [
        'status'          => [
            'disabled' => '停用',
            'enabled'  => '啟用',
        ],
        'type'            => [
            'weekday'        => '工作日',
            'weekend'        => '週末',
            'holiday'        => '假日',
            'public_holiday' => '公共假日',
        ],
        'employment_mode' => [
            'full_time'  => '全職',
            'part_time'  => '兼職',
            'freelancer' => '自由工作者',
        ],
        'shift_mode'      => [
            'fixed'    => '固定',
            'rotating' => '輪班',
            'custom'   => '自訂工時'
        ],
    ],
    'holiday_rule'               => [
        'type'               => [
            'paid'   => '有薪假期',
            'unpaid' => '無薪假期',
        ],
        'self_applicable'    => [
            'uncertain' => '不確定',
        ],
        'applicable'         => [
            'gender' => [
                'all'    => '全部',
                'male'   => '男性',
                'female' => '女性',
            ],
        ],
        'calculation_method' => [
            'seniority'             => '年資',
            'fixed_annual'          => '固定年假',
            'one_time'              => '一次性',
            'unlimited'             => '無限制',
            'continuous_sick_leave' => '連續病假',
        ],
    ],
    'permission'                 => [
        'company_management' => [
            'view_company_profile'             => '可檢視公司檔案',
            'view_department_and_positions'    => '可檢視部門及職位',
            'view_employee_management'         => '可檢視僱員管理',
            'view_permission_management'       => '可檢視權限管理',
            'edit_company_profile'             => '可編輯公司檔案',
            'edit_department_and_positions'    => '可編輯部門及職位',
            'edit_employee_management'         => '可編輯僱員管理',
            'edit_permission_management'       => '可編輯權限管理',
            'approve_company_profile'          => '可審批公司檔案',
            'approve_department_and_positions' => '可審批部門及職位',
            'approve_employee_management'      => '可審批僱員管理',
            'approve_permission_management'    => '可審批權限管理',
        ],

        'attendance_management' => [
            'view_employee_attendance_records'    => '可檢視僱員出勤紀錄',
            'view_overtime_application'           => '可檢視額外工時申請',
            'view_clock_in_system_management'     => '可檢視打卡系統管理',
            'edit_employee_attendance_records'    => '可編輯僱員出勤紀錄',
            'edit_overtime_application'           => '可編輯額外工時申請',
            'edit_clock_in_system_management'     => '可編輯打卡系統管理',
            'approve_employee_attendance_records' => '可審批僱員出勤紀錄',
            'approve_overtime_application'        => '可審批額外工時申請',
            'approve_clock_in_system_management'  => '可審批打卡系統管理',
        ],

        'work_management' => [
            'view_work_schedule'               => '可檢視工作時間表',
            'view_next_month_schedule'         => '可檢視下個月排班',
            'view_shift_change_application'    => '可檢視調耕申請',
            'view_shift_setting'               => '可檢視排班設定',
            'edit_work_schedule'               => '可編輯工作時間表',
            'edit_next_month_schedule'         => '可編輯下個月排班',
            'edit_shift_change_application'    => '可編輯調耕申請',
            'edit_shift_setting'               => '可編輯排班設定',
            'approve_work_schedule'            => '可審批工作時間表',
            'approve_next_month_schedule'      => '可審批下個月排班',
            'approve_shift_change_application' => '可審批調耕申請',
            'approve_shift_setting'            => '可審批排班設定',
        ],

        'leave_management' => [
            'view_leave_application'    => '可檢視請假申請',
            'edit_leave_application'    => '可編輯請假申請',
            'approve_leave_application' => '可審批請假申請',
        ],

        'finance_management' => [
            'view_payroll_management'           => '可檢視薪酬管理',
            'view_salary_adjustment'            => '可檢視薪金調整',
            'view_reimbursement_application'    => '可檢視報銷申請',
            'edit_payroll_management'           => '可編輯薪酬管理',
            'edit_salary_adjustment'            => '可編輯薪金調整',
            'edit_reimbursement_application'    => '可編輯報銷申請',
            'approve_payroll_management'        => '可審批薪酬管理',
            'approve_salary_adjustment'         => '可審批薪金調整',
            'approve_reimbursement_application' => '可審批報銷申請',
        ],

        'tax_management' => [
            'view_tax_forms'              => '可檢視報稅表格',
            'view_employee_tax_status'    => '可檢視僱員報稅狀態',
            'edit_tax_forms'              => '可編輯報稅表格',
            'edit_employee_tax_status'    => '可編輯僱員報稅狀態',
            'approve_tax_forms'           => '可審批報稅表格',
            'approve_employee_tax_status' => '可審批僱員報稅狀態',
        ],

        'policies_and_announcements' => [
            'view_news_and_announcements'    => '可檢視最新消息及公告',
            'view_employee_handbook'         => '可檢視僱員手冊',
            'edit_news_and_announcements'    => '可編輯最新消息及公告',
            'edit_employee_handbook'         => '可編輯僱員手冊',
            'approve_news_and_announcements' => '可審批最新消息及公告',
            'approve_employee_handbook'      => '可審批僱員手冊',
        ],

        'category' => [
            'company_management'         => '公司管理',
            'attendance_management'      => '打卡管理',
            'work_management'            => '工作管理',
            'leave_management'           => '請假管理',
            'finance_management'         => '財務管理',
            'tax_management'             => '稅務管理',
            'policies_and_announcements' => '政策、守則及公告',
        ]
    ],
    'shop'                       => [
        'is_primary' => [
            'no'  => '店鋪',
            'yes' => '總店',
        ]
    ],
    'hong_kong_leave'            => [
        'reason' => [
            'to_origin'  => '返回原居地',
            'secondment' => '借調往其他地方',
            'emigration' => '移民',
            'others'     => '其他',
        ],
    ],
    'tax_form'                   => [
        'tax_form_category'      => [
            'ir56b' => 'IR56B',
            'ir56f' => 'IR56F',
            'ir56e' => 'IR56E',
            'ir56g' => 'IR56G',
            'ir56m' => 'IR56M',
        ],
        'tax_form_category_desc' => [
            'ir56b' => 'IR56B-僱主填報的薪酬及退休金報稅表',
            'ir56f' => 'IR56F-由僱主填報有關其僱員行將停止受僱的通知書',
            'ir56e' => 'IR56E-由僱主填報有關其僱員開始受僱的通知書',
            'ir56g' => 'IR56G-由僱主填報有關其僱員行將離港的通知書',
            'ir56m' => 'IR56M-支付酬金給僱員以外人士的通知書',
        ],
        'form_type'              => [
            'original'      => '正本',
            'additional'    => '附加',
            'replacement'   => '修訂',
            'supplementary' => '補充',
        ],
        'form_format'            => [
            'xml' => 'XML',
            'pdf' => 'PDF',
        ]
    ]
];
