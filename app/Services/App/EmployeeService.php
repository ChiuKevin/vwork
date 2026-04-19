<?php

namespace App\Services\App;

use App\Constants\ShiftRule;
use App\Helps\Response;
use App\Models\Employee;
use App\Models\EmployeeWorkDetail;
use App\Models\ExpenseRecord;
use App\Models\SalaryRecord;
use App\Services\Web\TaxFormService;
use App\Traits\FindRecordTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EmployeeService
{
    use FindRecordTrait;

    protected TaxFormService $taxFormService;

    public function __construct(TaxFormService $taxFormService)
    {
        $this->taxFormService = $taxFormService;
    }

    public function getEmployeesGroupedByShiftMode(): JsonResponse
    {
        $employees = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->select(
                'employees.id as employee_id',
                'employee_work_details.shift_mode',
                'users.email'
            )
            ->get();

        foreach ($employees as $employee) {
            $employee->shift_mode = ShiftRule::SHIFT_MODE_TEXT[$employee->shift_mode];
        }

        $groupedEmployees = $employees->groupBy('shift_mode')->map(function ($group) {
            return $group->map(function ($employee) {
                return [
                    'id'    => $employee->employee_id,
                    'email' => $employee->email,
                ];
            });
        });

        return Response::ok($groupedEmployees);
    }

    public function getSalaryRecordsList(string $employeeId): JsonResponse
    {
        // 驗證該員工是否存在
        $employee_exists = Employee::where('id', $employeeId)->exists();

        if (!$employee_exists) {
            return Response::fail('員工不存在', 404);
        }

        // 獲取該員工的所有薪資記錄日期，並按年份分組
        $salaryRecordsByYear = SalaryRecord::where('employee_id', $employeeId)
            ->select(DB::raw('YEAR(payroll_date) as year, MONTH(payroll_date) as month'))
            ->orderBy('payroll_date', 'desc')
            ->get()
            ->groupBy('year')
            ->map(function ($yearRecords) {
                return $yearRecords->map(function ($record) {
                    return [
                        'date' => sprintf('%04d-%02d', $record->year, $record->month)
                    ];
                });
            });

        return Response::ok($salaryRecordsByYear);
    }

    public function getEmployeeSalaryRecords(array $data, string $id): JsonResponse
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

        // 從 $data 數組中獲取 date 參數
        $date = $data['date'] ?? null;

        if (!$date) {
            return Response::fail('請提供日期參數', 400);
        }

        // 解析傳入的 date 參數
        [$year, $month] = explode('-', $date);

        // 獲取該月份的第一筆薪資記錄
        $salary_record = SalaryRecord::where('employee_id', $id)
            ->whereYear('payroll_date', $year)
            ->whereMonth('payroll_date', $month)
            ->first();

        if (!$salary_record) {
            return Response::fail('該月份無薪資記錄', 404);
        }

        $payroll_date = Carbon::parse($salary_record->payroll_date);

        // 薪金區塊
        $salaries = [
            'basic_salary'     => round($salary_record->basic_salary, 2), // 底薪
            'attendance_bonus' => 0, // 勤工獎，暫時給0
            'commission'       => round($salary_record->bonus, 2), // 佣金
        ];

        // 計算 relative_income
        $relative_income = array_sum($salaries);

        // 扣減區塊
        $deduction = [
            'salary_deduction_late' => 100,
        ];

        // 計算扣減總額
        $total_deduction = array_sum($deduction);

        // 強積金供款
        $mpf_contribution_rate = 0.05; // 5%
        $mpf = [
            'mpf_employer' => $relative_income * $mpf_contribution_rate,
            'mpf_employee' => $relative_income * $mpf_contribution_rate,
        ];

        // 計算 net_pay
        $net_pay = $relative_income - $total_deduction - $mpf['mpf_employee'];

        // 休假區塊（使用假資料）
        $leave = [
            'sick_leave_used'           => 0, // 病假已用
            'personal_leave_used'       => 0, // 事假已用
            'annual_leave_used'         => 4.5, // 有薪假期使用日數
            'annual_leave_remaining'    => 6.28, // 有薪假期餘下日數
            'statutory_leave_used'      => null, // 勞工假期使用日數
            'statutory_leave_remaining' => null, // 勞工假期餘下日數
            'leave_dates'               => '2023-02-17, 2023-03-23, 2023-04-14, 2023-05-18, 2023-07-24', // 請假日子
            'work_days'                 => 31, // 工作日
            'total_work_days'           => 31, // 總工作日
        ];

        $response = [
            'id'                  => $salary_record->id,
            'year'                => $payroll_date->year,
            'month'               => $payroll_date->month,
            'payment_method'      => $salary_record->payment_method,
            'payment_method_text' => $salary_record->payment_method_text,
            'relative_income'     => round($relative_income, 2),
            'net_pay'             => round($net_pay, 2),

            // 薪金區塊
            'salary'              => $salaries,
            // 扣減區塊
            'deduction'           => $deduction,
            // 強積金供款
            'mpf'                 => $mpf,
            // 休假區塊
            'leave'               => $leave,
            'created_at'          => $salary_record->created_at,
            'approved_by'         => 'HR',
        ];

        return Response::ok($response);
    }

    public function getEmployeeExpenseRecords(array $data, string $id): JsonResponse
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

        $locale = app('locale');

        // 預設抓取當前年月
        $start_time = !empty($data['start_time']) ? $data['start_time'] : now()->format('Y-m');
        $end_time = !empty($data['end_time']) ? $data['end_time'] : now()->format('Y-m');

        // 驗證並解析傳入的 start_time 和 end_time
        try {
            [$start_year, $start_month] = explode('-', $start_time);
            $start_year = intval($start_year);
            $start_month = intval($start_month);

            [$end_year, $end_month] = explode('-', $end_time);
            $end_year = intval($end_year);
            $end_month = intval($end_month);

            // 確保 start_time 和 end_time 是有效的日期
            if ($start_month < 1 || $start_month > 12 || $start_year < 1900 || $start_year > now()->year) {
                throw new Exception('Invalid start_time format. Expected format: YYYY-MM');
            }
            if ($end_month < 1 || $end_month > 12 || $end_year < 1900 || $end_year > now()->year) {
                throw new Exception('Invalid end_time format. Expected format: YYYY-MM');
            }

            // 確保 end_time 不小於 start_time
            if ($end_year < $start_year || ($end_year == $start_year && $end_month < $start_month)) {
                throw new Exception('End time cannot be less than start time.');
            }
        } catch (Exception $e) {
            return Response::fail($e->getMessage(), 422);
        }

        $query = ExpenseRecord::with('approval')->where('employee_id', $id);

        // 根據 start_time 和 end_time 設置查詢條件
        $query->whereBetween('application_date', [
            Carbon::create($start_year, $start_month, 1)->startOfMonth(),
            Carbon::create($end_year, $end_month, 1)->endOfMonth()
        ]);

        // 添加 types 篩選條件
        if (!empty($data['types'])) {
            $query->whereIn('type', $data['types']);
        }

        $results = $query->get()
            ->map(function ($record) use ($locale) {
                return [
                    'id'             => $record->id,
                    'type'           => $record->expenseType->id,
                    'type_text'      => $record->expenseType->name,
                    'status'         => $record->approval->status,
                    'status_text'    => $record->approval->status_text,
                    'payment_date'   => date_format($record->payment_date, 'Y-m-d') . ' ' . $record->payment_date->locale($locale)->dayName,
                    'name'           => $record->name,
                    'expense_amount' => $record->expense_amount ?: null,
                ];
            })
            ->values();

        return Response::ok($results);
    }

    public function showTaxFormYears(string $id): JsonResponse
    {
        $join_date = EmployeeWorkDetail::where('employee_id', $id)->first()->join_date;
        $current_date = Carbon::today();

        // 計算加入日期的稅務年度
        $join_tax_year = $this->getTaxYear(Carbon::parse($join_date));

        // 計算當前日期的稅務年度
        $current_tax_year = $this->getTaxYear($current_date);

        return Response::ok(range($join_tax_year, $current_tax_year));
    }

    private function getTaxYear(Carbon $date): int
    {
        // 如果日期在 1 月 1 日 到 3 月 31 日，屬於前一年的稅務年度
        if ($date->month < 4) {
            return $date->year;
        }

        // 如果日期在 4 月 1 日 到 12 月 31 日，屬於今年的稅務年度
        return $date->year + 1;
    }

    public function downloadTaxForm(string $id, string $tax_year): BinaryFileResponse
    {
        $result['tax_form_category'] = 'ir56b';
        $result['tax_year'] = $tax_year;
        $result['form_type'] = 'original';
        $result['form_format'] = 'pdf';
        $result['employee_ids'] = [$id];

        return $this->taxFormService->generateAndDownloadTaxForms($result);
    }
}
