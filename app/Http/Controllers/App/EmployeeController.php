<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\App\TaxFormRequest;
use App\Services\App\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EmployeeController extends Controller
{
    protected EmployeeService $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    /**
     * Get Employee Grouped By Shift Mode
     */
    public function getEmployeesGroupedByShiftMode(): JsonResponse
    {
        return $this->employeeService->getEmployeesGroupedByShiftMode();
    }

    /**
     * Get specific employee's salary records list
     *
     * @param string $id
     * @return JsonResponse
     */
    public function getSalaryRecordsList(string $id): JsonResponse
    {
        return $this->employeeService->getSalaryRecordsList($id);
    }

    /**
     * Get specific employee's salary records
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function getEmployeeSalaryRecords(Request $request, string $id): JsonResponse
    {
        return $this->employeeService->getEmployeeSalaryRecords($request->only(['date']), $id);
    }

    /**
     * Get specific employee's expense records
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function getEmployeeExpenseRecords(Request $request, string $id): JsonResponse
    {
        return $this->employeeService->getEmployeeExpenseRecords($request->only(['start_time', 'end_time', 'types']), $id);
    }

    /**
     * Get specific employee's tax form years
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showTaxFormYears(string $id): JsonResponse
    {
        return $this->employeeService->showTaxFormYears($id);
    }

    /**
     * Download specific employee's IR56 tax form
     *
     * @param string $id
     * @param string $tax_year
     * @return BinaryFileResponse
     */
    public function downloadTaxForm(string $id, string $tax_year): BinaryFileResponse
    {
        return $this->employeeService->downloadTaxForm($id, $tax_year);
    }
}
