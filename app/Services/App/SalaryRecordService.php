<?php

namespace App\Services\App;

use App\Models\SalaryRecord;
use App\Traits\FindRecordTrait;
use JetBrains\PhpStorm\NoReturn;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SalaryRecordService
{
    use FindRecordTrait;

    #[NoReturn] public function downloadSalarySlip(string $id): void
    {
        $salary_record = $this->findRecordById(SalaryRecord::class, $id, false)
            ->load([
                'employee',
                'employee.workDetail',
                'employee.banks',
                'employee.department',
                'employee.position',
            ]);

        $locale = app('locale');
        $employee = $salary_record->employee;

        $code = $employee->code;
        $name = $locale === 'zh'
            ? "{$employee->last_name_zh}{$employee->first_name_zh}"
            : "{$employee->first_name_en} {$employee->last_name_en}";

        $position = $locale === 'zh'
            ? $employee->position->name_zh
            : $employee->position->name_en;

        $department = $locale === 'zh'
            ? $employee->department->name_zh
            : $employee->department->name_en;

        $birth_date = $employee->birth_date;
        $identity_number = $employee->identity_number;

        $address = $locale === 'zh'
            ? $employee->address_zh
            : $employee->address_en;

        $phone = $employee->phone;
        $marital_status = $employee->marital_status_text;
        $join_date = $employee->workDetail->join_date;
        $account_number = $employee->banks[0]->account_number;

        $basic_salary = $salary_record->employee->workDetail->basic_salary;
        $bonus = $salary_record->bonus;

        // 讀取薪資單模板
        $input_file_name = 'salary_slip_template.xlsx';
        $spreadsheet = IOFactory::load($input_file_name);
        $sheet = $spreadsheet->getActiveSheet();

        // 填充資料
        $sheet->setCellValue('B4', $name); // 姓名
        $sheet->setCellValue('B5', $position); // 職位
        $sheet->setCellValue('D5', $department); // 部門
        $sheet->setCellValue('G4', $birth_date); // 出生日期
        $sheet->setCellValue('G5', $identity_number); // 身分證號碼
        $sheet->setCellValue('G6', $address); // 通訊地址
        $sheet->setCellValue('G7', $phone); // 手提電話
        $sheet->setCellValue('G8', $marital_status); // 婚姻狀況
        $sheet->setCellValue('G9', $join_date); // 入職日期
        $sheet->setCellValue('G10', $position); // 職位
        $sheet->setCellValue('G11', $account_number); // 銀行戶口
        $sheet->setCellValue('B7', $basic_salary); // 底薪
        $sheet->setCellValue('B10', $bonus); // 個人佣金(現以 bonus 演示)

        // 設置文件名
        $filename = 'salary_slip_' . $code . '_' . date('Ymd') . '.xlsx';

        // 設置響應頭，強制下載
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type, Content-Disposition');

        // 創建 Excel 寫入器並保存到輸出流
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');

        exit;
    }
}
