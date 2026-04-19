<?php

namespace App\Constants;

class File
{
    const FILEABLE_TYPE_EMPLOYER_PICS              = 0;
    const FILEABLE_TYPE_EMPLOYER_IDENTITY_FILE     = 1;
    const FILEABLE_TYPE_EMPLOYER_FILE              = 2;
    const FILEABLE_TYPE_EMPLOYER_BANK_FILE         = 3;
    const FILEABLE_TYPE_EMPLOYEE_PICS              = 4;
    const FILEABLE_TYPE_EMPLOYEE_IDENTITY_FILE     = 5;
    const FILEABLE_TYPE_EMPLOYEE_FILE              = 6;
    const FILEABLE_TYPE_EMPLOYEE_BANK_FILE         = 7;
    const FILEABLE_TYPE_COMPANY_BANK_FILE          = 8;
    const FILEABLE_TYPE_STORE_PICS                 = 9;
    const FILEABLE_TYPE_COMPANY_LOGO               = 10;
    const FILEABLE_TYPE_COMPANY_STAMP              = 11;
    const FILEABLE_TYPE_COMPANY_SIGNATURE          = 12;
    const FILEABLE_TYPE_ATTENDANCE_FILE            = 13;
    const FILEABLE_TYPE_EMPLOYER_PASSPORT_FILE     = 14;
    const FILEABLE_TYPE_EMPLOYEE_PASSPORT_FILE     = 15;
    const FILEABLE_TYPE_EMPLOYER_LEAVE_FILE        = 16;
    const FILEABLE_TYPE_EMPLOYEE_LEAVE_FILE        = 17;
    const FILEABLE_TYPE_EXPENSE_RECEIPT_FILE       = 18;
    const FILEABLE_TYPE_EMPLOYEE_SHARE_OPTION_FILE = 19;

    const FILEABLE_TYPE = [
        'employer_pics'              => self::FILEABLE_TYPE_EMPLOYER_PICS,
        'employer_identity_file'     => self::FILEABLE_TYPE_EMPLOYER_IDENTITY_FILE,
        'employer_file'              => self::FILEABLE_TYPE_EMPLOYER_FILE,
        'employer_bank_file'         => self::FILEABLE_TYPE_EMPLOYER_BANK_FILE,
        'employee_pics'              => self::FILEABLE_TYPE_EMPLOYEE_PICS,
        'employee_identity_file'     => self::FILEABLE_TYPE_EMPLOYEE_IDENTITY_FILE,
        'employee_file'              => self::FILEABLE_TYPE_EMPLOYEE_FILE,
        'employee_bank_file'         => self::FILEABLE_TYPE_EMPLOYEE_BANK_FILE,
        'company_bank_file'          => self::FILEABLE_TYPE_COMPANY_BANK_FILE,
        'store_pics'                 => self::FILEABLE_TYPE_STORE_PICS,
        'company_logo'               => self::FILEABLE_TYPE_COMPANY_LOGO,
        'company_stamp'              => self::FILEABLE_TYPE_COMPANY_STAMP,
        'company_signature'          => self::FILEABLE_TYPE_COMPANY_SIGNATURE,
        'attendance_file'            => self::FILEABLE_TYPE_ATTENDANCE_FILE,
        'employer_passport_file'     => self::FILEABLE_TYPE_EMPLOYER_PASSPORT_FILE,
        'employee_passport_file'     => self::FILEABLE_TYPE_EMPLOYEE_PASSPORT_FILE,
        'employer_leave_file'        => self::FILEABLE_TYPE_EMPLOYER_LEAVE_FILE,
        'employee_leave_file'        => self::FILEABLE_TYPE_EMPLOYEE_LEAVE_FILE,
        'expense_receipt_file'       => self::FILEABLE_TYPE_EXPENSE_RECEIPT_FILE,
        'employee_share_option_file' => self::FILEABLE_TYPE_EMPLOYEE_SHARE_OPTION_FILE,
    ];

    const FILEABLE_TYPE_TEXT = [
        self::FILEABLE_TYPE_EMPLOYER_PICS              => 'employer_pics',
        self::FILEABLE_TYPE_EMPLOYER_IDENTITY_FILE     => 'employer_identity_file',
        self::FILEABLE_TYPE_EMPLOYER_FILE              => 'employer_file',
        self::FILEABLE_TYPE_EMPLOYER_BANK_FILE         => 'employer_bank_file',
        self::FILEABLE_TYPE_EMPLOYEE_PICS              => 'employee_pics',
        self::FILEABLE_TYPE_EMPLOYEE_IDENTITY_FILE     => 'employee_identity_file',
        self::FILEABLE_TYPE_EMPLOYEE_FILE              => 'employee_file',
        self::FILEABLE_TYPE_EMPLOYEE_BANK_FILE         => 'employee_bank_file',
        self::FILEABLE_TYPE_COMPANY_BANK_FILE          => 'company_bank_file',
        self::FILEABLE_TYPE_STORE_PICS                 => 'store_pics',
        self::FILEABLE_TYPE_COMPANY_LOGO               => 'company_logo',
        self::FILEABLE_TYPE_COMPANY_STAMP              => 'company_stamp',
        self::FILEABLE_TYPE_COMPANY_SIGNATURE          => 'company_signature',
        self::FILEABLE_TYPE_ATTENDANCE_FILE            => 'attendance_file',
        self::FILEABLE_TYPE_EMPLOYER_PASSPORT_FILE     => 'employer_passport_file',
        self::FILEABLE_TYPE_EMPLOYEE_PASSPORT_FILE     => 'employee_passport_file',
        self::FILEABLE_TYPE_EMPLOYER_LEAVE_FILE        => 'employer_leave_file',
        self::FILEABLE_TYPE_EMPLOYEE_LEAVE_FILE        => 'employee_leave_file',
        self::FILEABLE_TYPE_EXPENSE_RECEIPT_FILE       => 'expense_receipt_file',
        self::FILEABLE_TYPE_EMPLOYEE_SHARE_OPTION_FILE => 'employee_share_option_file',
    ];

    const FILEABLE_TYPE_PATH = [
        self::FILEABLE_TYPE_EMPLOYER_PICS              => 'employers/pics/',
        self::FILEABLE_TYPE_EMPLOYER_IDENTITY_FILE     => 'employers/identity/',
        self::FILEABLE_TYPE_EMPLOYER_FILE              => 'employers/file/',
        self::FILEABLE_TYPE_EMPLOYER_BANK_FILE         => 'employers/bank/',
        self::FILEABLE_TYPE_EMPLOYEE_PICS              => 'employees/pics/',
        self::FILEABLE_TYPE_EMPLOYEE_IDENTITY_FILE     => 'employees/identity/',
        self::FILEABLE_TYPE_EMPLOYEE_FILE              => 'employees/file/',
        self::FILEABLE_TYPE_EMPLOYEE_BANK_FILE         => 'employees/bank/',
        self::FILEABLE_TYPE_COMPANY_BANK_FILE          => 'companies/bank/',
        self::FILEABLE_TYPE_STORE_PICS                 => 'store/pics/',
        self::FILEABLE_TYPE_COMPANY_LOGO               => 'companies/logo/',
        self::FILEABLE_TYPE_COMPANY_STAMP              => 'companies/stamp/',
        self::FILEABLE_TYPE_COMPANY_SIGNATURE          => 'companies/signature/',
        self::FILEABLE_TYPE_ATTENDANCE_FILE            => 'attendance/file/',
        self::FILEABLE_TYPE_EMPLOYER_PASSPORT_FILE     => 'employers/passport/',
        self::FILEABLE_TYPE_EMPLOYEE_PASSPORT_FILE     => 'employees/passport/',
        self::FILEABLE_TYPE_EMPLOYER_LEAVE_FILE        => 'employers/leave/',
        self::FILEABLE_TYPE_EMPLOYEE_LEAVE_FILE        => 'employees/leave/',
        self::FILEABLE_TYPE_EXPENSE_RECEIPT_FILE       => 'expense/receipt/',
        self::FILEABLE_TYPE_EMPLOYEE_SHARE_OPTION_FILE => 'employees/share_option/',
    ];

    const FILE_TYPE_JPG  = 0;
    const FILE_TYPE_PNG  = 1;
    const FILE_TYPE_PDF  = 2;
    const FILE_TYPE_DOC  = 3;
    const FILE_TYPE_DOCX = 4;
    const FILE_TYPE_XLS  = 5;
    const FILE_TYPE_XLSX = 6;
    const FILE_TYPE_PPT  = 7;
    const FILE_TYPE_PPTX = 8;
    const FILE_TYPE_TXT  = 9;

    public static function getFileTypeOptions()
    {
        return [
            'jpg'  => __('translations.file.file_type.jpg'),
            'png'  => __('translations.file.file_type.png'),
            'pdf'  => __('translations.file.file_type.pdf'),
            'doc'  => __('translations.file.file_type.doc'),
            'docx' => __('translations.file.file_type.docx'),
            'xls'  => __('translations.file.file_type.xls'),
            'xlsx' => __('translations.file.file_type.xlsx'),
            'ppt'  => __('translations.file.file_type.ppt'),
            'pptx' => __('translations.file.file_type.pptx'),
            'txt'  => __('translations.file.file_type.txt'),
        ];
    }

    public static function getFileableTypeOptions()
    {
        return [
            'employer_pics'              => __('translations.file.fileable_type.employer_pics'),
            'employer_identity_file'     => __('translations.file.fileable_type.employer_identity_file'),
            'employer_file'              => __('translations.file.fileable_type.employer_file'),
            'employer_bank_file'         => __('translations.file.fileable_type.employer_bank_file'),
            'employee_pics'              => __('translations.file.fileable_type.employee_pics'),
            'employee_identity_file'     => __('translations.file.fileable_type.employee_identity_file'),
            'employee_file'              => __('translations.file.fileable_type.employee_file'),
            'employee_bank_file'         => __('translations.file.fileable_type.employee_bank_file'),
            'company_bank_file'          => __('translations.file.fileable_type.company_bank_file'),
            'store_pics'                 => __('translations.file.fileable_type.store_pics'),
            'company_logo'               => __('translations.file.fileable_type.company_logo'),
            'company_stamp'              => __('translations.file.fileable_type.company_stamp'),
            'company_signature'          => __('translations.file.fileable_type.company_signature'),
            'attendance_file'            => __('translations.file.fileable_type.attendance_file'),
            'employer_passport_file'     => __('translations.file.fileable_type.employer_passport_file'),
            'employee_passport_file'     => __('translations.file.fileable_type.employee_passport_file'),
            'employer_leave_file'        => __('translations.file.fileable_type.employer_leave_file'),
            'employee_leave_file'        => __('translations.file.fileable_type.employee_leave_file'),
            'expense_receipt_file'       => __('translations.file.fileable_type.expense_receipt_file'),
            'employee_share_option_file' => __('translations.file.fileable_type.employee_share_option_file'),
        ];
    }
}
