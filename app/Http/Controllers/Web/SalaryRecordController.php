<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Web\SalaryRecordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalaryRecordController extends Controller
{
    protected SalaryRecordService $salaryRecordService;

    public function __construct(SalaryRecordService $salaryRecordService)
    {
        $this->salaryRecordService = $salaryRecordService;
    }

    /**
     * Get salary records
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return $this->salaryRecordService->getAllRecords($request->only(['period']));
    }

    /**
     * Get the salary records brief
     *
     * @return JsonResponse
     */
    public function showBrief(): JsonResponse
    {
        return $this->salaryRecordService->getRecordsBrief();
    }

    /**
     * Download the salary slip
     *
     * @param string $id
     * @return void
     */
    public function downloadSalarySlip(string $id): void
    {
        $this->salaryRecordService->downloadSalarySlip($id);
    }
}
