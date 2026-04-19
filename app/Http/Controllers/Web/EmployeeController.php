<?php

namespace App\Http\Controllers\Web;

use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\EmployeeHongKongLeaveRequest;
use App\Http\Requests\Web\EmployeeRequest;
use App\Http\Requests\Web\EmployeeTaxInfoRequest;
use App\Http\Requests\Web\EmployeeWorkDetailRequest;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\ExpenseRecord;
use App\Models\SalaryRecord;
use App\Services\Web\EmployeeService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    protected EmployeeService $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    /**
     * Get employees
     */
    public function index(): JsonResponse
    {
        return $this->employeeService->getEmployees();
    }

    /**
     * Create employee
     */
    public function store(EmployeeRequest $request): JsonResponse
    {
        return $this->employeeService->createEmployee($request->validated());
    }

    /**
     * Get employee
     */
    public function show(string $id): JsonResponse
    {
        return $this->employeeService->getEmployee($id);
    }

    /**
     * Update employee
     */
    public function update(EmployeeRequest $request, string $id): JsonResponse
    {
        return $this->employeeService->updateEmployee($request->validated(), $id);
    }

    /**
     * Delete employee
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->employeeService->deleteEmployee($id);
    }

    /**
     * Get employee profile
     */
    public function showProfile(string $id): JsonResponse
    {
        return $this->employeeService->showProfile($id);
    }

    /**
     * Update employee profile
     */
    public function updateProfile(EmployeeRequest $request, string $id): JsonResponse
    {
        return $this->employeeService->updateProfile($request->validated(), $id);
    }

    /**
     * Get employee work detail
     */
    public function showWorkDetails(string $id): JsonResponse
    {
        return $this->employeeService->showWorkDetails($id);
    }

    /**
     * Update employee work detail
     */
    public function updateWorkDetails(EmployeeWorkDetailRequest $request, $id): JsonResponse
    {
        return $this->employeeService->updateWorkDetails($request->validated(), $id);
    }

    public function shifts(Request $request, $employeeId)
    {
        $month = Carbon::now()->format('Y-m');

        $validator = Validator::make(['month' => $month], [
            'month' => 'date_format:Y-m',
        ]);

        if ($request->has('month')) {
            $month = $request->input('month');

            if ($validator->fails()) {
                return Response::fail('Validation failed', 422);
            }
        }

        // 獲取當前月份的起始和結束日期
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();

        // 獲取指定僱員當月的排班資料
        $employee = Employee::where('id', $employeeId)
            ->with(['shifts' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            }])
            ->with([
                'shifts.approval',
                'workDetail',
                'workLocations',
                'workLocations.shop',
            ])->first();

        return Response::ok($employee);
    }

    public function attendanceRecords(Request $request, $employeeId)
    {
        $validator = Validator::make($request->all(), [
            'type'   => 'sometimes|string',
            'status' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return Response::fail('Validation failed', 422);
        }

        // 獲取請求中的篩選條件
        $type = $request->input('type');
        $status = $request->input('status');

        // 查詢僱員的請假記錄，並根據請求參數進行篩選和分頁
        $leaveRecords = AttendanceRecord::where('employee_id', $employeeId)
            ->when($type, function ($query, $type) {
                return $query->where('leave_type', $type);
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->where('latest_attendance_id', 0)
            ->with([
                'checkinPoint',
                'approval',
            ])
            ->paginate(10);

        return Response::ok($leaveRecords);
    }

    public function showSalaryRecords($employee_id): JsonResponse
    {
        // 獲取當前公司 ID
        $company_id = app('company_id');

        // 驗證該員工是否屬於當前公司
        $employee_exists = Employee::where([
            'id'         => $employee_id,
            'company_id' => $company_id,
        ])->exists();

        if (!$employee_exists) {
            return Response::fail('員工不屬於當前公司或不存在', 403);
        }

        $salary_records = SalaryRecord::where('employee_id', $employee_id)
            ->orderBy('payroll_date', 'desc')
            ->get()
            ->map(function ($record) {
                $payroll_date = Carbon::parse($record->payroll_date);
                return [
                    'id'                  => $record->id,
                    'year'                => $payroll_date->year,
                    'month'               => $payroll_date->month,
                    'net_salary'          => $record->net_salary,
                    'basic_salary'        => $record->basic_salary,
                    'bonus'               => $record->bonus,
                    'total_allowance'     => $record->total_allowance,
                    'payroll_date'        => $record->payroll_date,
                    'payment_method'      => $record->payment_method,
                    'payment_method_text' => $record->payment_method_text,
                ];
            });

        return Response::ok($salary_records);
    }

    public function expenseRecords(Request $request, $companyId, $employeeId)
    {
        $month = Carbon::now()->format('Y-m');

        $validator = Validator::make(['month' => $month], [
            'month' => 'date_format:Y-m',
        ]);

        if ($request->has('month')) {
            $month = $request->input('month');

            if ($validator->fails()) {
                return Response::fail('Validation failed', 422);
            }
        }

        // 查詢條件
        $query = ExpenseRecord::where('employee_id', $employeeId);

        if ($request->has('month')) {
            // 如果傳遞了月份，則設定起始和結束日期
            $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();
            $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();
            $query->where('application_date', '>=', $startDate)
                ->where('application_date', '<=', $endDate);
        }

        // 查詢結果並分頁
        $expenseRecords = $query->with(['approval'])->paginate(10);

        return Response::ok($expenseRecords);
    }

    /**
     * Get employee's salary adjustments
     *
     * @param Request $request
     * @param string $employee_id
     * @return JsonResponse
     */
    public function getSalaryAdjustments(Request $request, string $employee_id): JsonResponse
    {
        return $this->employeeService->getSalaryAdjustments($request->only(['period']), $employee_id);
    }

    /**
     * Get employees brief
     *
     * @return JsonResponse
     */
    public function showBrief(): JsonResponse
    {
        return $this->employeeService->getEmployeesBrief();
    }

    /**
     * Get selectable employees
     *
     * @param EmployeeRequest $request
     * @return JsonResponse
     */
    public function getSelectableEmployees(EmployeeRequest $request): JsonResponse
    {
        $company_id = app('company_id');
        $activeStatus = \App\Constants\Employee::STATUS_ACTIVE;

        $query = Employee::where('company_id', $company_id)
            ->where('status', $activeStatus)
            ->select('id', 'first_name_en', 'last_name_en', 'first_name_zh', 'last_name_zh');

        // 檢查是否有 department, position, grade, shop 參數，並根據這些參數進行查詢
        if ($request->filled('department')) {
            $department_id = $request->input('department');
            $query->whereHas('workDetail', function ($subQuery) use ($department_id) {
                $subQuery->where('department_id', $department_id);
            });
        }

        if ($request->filled('position')) {
            $position_id = $request->input('position');
            $query->whereHas('workDetail', function ($subQuery) use ($position_id) {
                $subQuery->where('position_id', $position_id);
            });
        }

        if ($request->filled('grade')) {
            $grade_id = $request->input('grade');
            $query->whereHas('workDetail', function ($subQuery) use ($grade_id) {
                $subQuery->where('grade_id', $grade_id);
            });
        }

        if ($request->filled('shop')) {
            $shop_id = $request->input('shop');
            $query->whereHas('workLocations', function ($subQuery) use ($shop_id) {
                $subQuery->where('shop_id', $shop_id);
            });
        }

        // 獲取員工列表
        $employees = $query->get()
            ->mapWithKeys(function ($employee) {
                $name = app('locale') === 'zh'
                    ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                    : "{$employee->first_name_en} {$employee->last_name_en}";
                return [$employee->id => $name];
            });

        return Response::ok($employees);
    }

    /**
     * Get employee's tax page brief
     */
    public function showTaxBrief(string $id): JsonResponse
    {
        return $this->employeeService->getEmployeeTaxBrief($id);
    }

    /**
     * Get employee tax info
     *
     * @param string $id
     * @return JsonResponse
     * @throws NotFoundException
     */
    public function showTaxInfoById(string $id): JsonResponse
    {
        return $this->employeeService->showTaxInfoById($id);
    }

    /**
     * Update employee tax info
     *
     * @param EmployeeTaxInfoRequest $request
     * @param string $id
     * @return JsonResponse
     * @throws NotFoundException
     */
    public function updateTaxInfoById(EmployeeTaxInfoRequest $request, string $id): JsonResponse
    {
        return $this->employeeService->updateTaxInfoById($request->validated(), $id);
    }

    /**
     * Get employee Hong Kong leave
     *
     * @param string $id
     * @return JsonResponse
     * @throws NotFoundException
     */
    public function showHongKongLeaveById(string $id): JsonResponse
    {
        return $this->employeeService->showHongKongLeaveById($id);
    }

    /**
     * Update employee Hong Kong leave
     *
     * @param EmployeeHongKongLeaveRequest $request
     * @param string $id
     * @return JsonResponse
     * @throws NotFoundException
     */
    public function updateHongKongLeaveById(EmployeeHongKongLeaveRequest $request, string $id): JsonResponse
    {
        return $this->employeeService->updateHongKongLeaveById($request->validated(), $id);
    }

    /**
     * Get employee tax form records
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showTaxFormRecords(string $id): JsonResponse
    {
        return $this->employeeService->showTaxFormRecords($id);
    }

    /**
     * Get employee director fees
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showDirectorFees(string $id): JsonResponse
    {
        return $this->employeeService->showDirectorFees($id);
    }

    /**
     * Get employee gain share options
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showGainShareOptions(string $id): JsonResponse
    {
        return $this->employeeService->showGainShareOptions($id);
    }
}
