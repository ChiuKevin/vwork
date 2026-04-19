<?php

namespace App\Services\Web;

use App\Helps\Response;
use App\Models\SalaryRecord;
use App\Traits\FindRecordTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use JetBrains\PhpStorm\NoReturn;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SalaryRecordService
{
    use FindRecordTrait;

    public function getAllRecords(array $data): JsonResponse
    {
        //todo 應完善實付薪金的計算方式
        $company_id = app('company_id');
        $locale = app('locale');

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
        } catch (Exception $e) {
            return Response::fail('Invalid period format. Expected format: YYYY-MM', 422);
        }

        $start_date = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $end_date = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        $results = SalaryRecord::where([
            'company_id' => $company_id
        ])->whereBetween('payroll_date', [$start_date, $end_date])
            ->with([
                'employee',
                'employee.employeeAvatar',
                'employee.position',
                'employee.workDetail',
            ])->get()
            ->map(function ($record) use ($locale) {
                return [
                    'id'                         => $record->id,
                    'employee'                   => [
                        'id'     => $record->employee->id,
                        'code'   => $record->employee->code,
                        'name'   => $locale === 'zh'
                            ? "{$record->employee->last_name_zh}{$record->employee->first_name_zh}"
                            : "{$record->employee->first_name_en} {$record->employee->last_name_en}",
                        'avatar' => $record->employee->employeeAvatar->url ?? null,
                    ],
                    'position'                   => $locale === 'zh'
                        ? $record->employee->position->name_zh
                        : $record->employee->position->name_en,
                    'employment_mode'            => $record->employee->workDetail->employment_mode,
                    'employment_mode_text'       => $record->employee->workDetail->employment_mode_text,
                    'net_salary'                 => $record->net_salary,
                    'salary_adjustment'          => rand(0, 1) === 1 ? 'yes' : 'no',
                    'employment_status'          => $record->employee->workDetail->employment_status,
                    'employment_status_text'     => $record->employee->workDetail->employment_status_text,
                    'payroll_date'               => $record->payroll_date,
                    'salary_payment_method'      => $record->employee->workDetail->salary_payment_method,
                    'salary_payment_method_text' => $record->employee->workDetail->salary_payment_method_text,
                ];
            });

        return Response::ok($results);
    }

    public function getRecordsBrief(): JsonResponse
    {
        $company_id = app('company_id');

        // 抓取現在月份資料
        $year = now()->year;
        $month = now()->month;

        $start_date = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $end_date = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        $results = SalaryRecord::where([
            'company_id' => $company_id
        ])->whereBetween('payroll_date', [$start_date, $end_date])
            ->with([
                'employee',
                'employee.employeeAvatar',
                'employee.workDetail'
            ])->get();

        $inactive_count = 0;
        $pending_count = 0;
        $inactive_avatars = [];
        $pending_avatars = [];

        foreach ($results as $result) {
            // 確保關聯資料存在，避免空值錯誤
            if ($result->employee->workDetail && $result->employee->workDetail->employment_status) {
                switch ($result->employee->workDetail->employment_status) {
                    case 'inactive':
                        $inactive_count++;
                        if ($result->employee->employeeAvatar) {
                            $inactive_avatars[] = $result->employee->employeeAvatar->url;
                        }
                        break;
                    case 'pending':
                        $pending_count++;
                        if ($result->employee->employeeAvatar) {
                            $pending_avatars[] = $result->employee->employeeAvatar->url;
                        }
                        break;
                }
            }
        }
        // 組裝結果
        $grouped_results = [
            'inactive' => [
                'employee_count'   => $inactive_count,
                'employee_avatars' => $inactive_avatars,
            ],
            'pending'  => [
                'employee_count'   => $pending_count,
                'employee_avatars' => $pending_avatars,
            ],
        ];

        return Response::ok($grouped_results);
    }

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
