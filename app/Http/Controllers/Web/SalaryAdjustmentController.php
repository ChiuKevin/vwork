<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\SalaryAdjustmentRequest;
use App\Services\Web\SalaryAdjustmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalaryAdjustmentController extends Controller
{
    protected SalaryAdjustmentService $salaryAdjustmentService;

    public function __construct(SalaryAdjustmentService $salaryAdjustmentService)
    {
        $this->salaryAdjustmentService = $salaryAdjustmentService;
    }

    /**
     * Get salary adjustments
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return $this->salaryAdjustmentService->getAllRecords($request->only(['period']));
    }

    /**
     * Create salary adjustment
     *
     * @param SalaryAdjustmentRequest $request
     * @return JsonResponse
     */
    public function store(SalaryAdjustmentRequest $request): JsonResponse
    {
        return $this->salaryAdjustmentService->createRecord($request->validated());
    }

    /**
     * Get the specific salary adjustment
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->salaryAdjustmentService->getRecordById($id);
    }

    /**
     * Update the specific salary adjustment
     *
     * @param SalaryAdjustmentRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(SalaryAdjustmentRequest $request, string $id): JsonResponse
    {
        return $this->salaryAdjustmentService->updateRecordById($request->validated(), $id);
    }

    /**
     * Filter employees for salary adjustment
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function filterEmployees(Request $request): JsonResponse
    {
        return $this->salaryAdjustmentService->filterEmployees($request->all());
    }

    /**
     * Batch Update the salary adjustments
     *
     * @param SalaryAdjustmentRequest $request
     * @return JsonResponse
     */
    public function batchUpdate(SalaryAdjustmentRequest $request): JsonResponse
    {
        return $this->salaryAdjustmentService->batchUpdateSalaryAdjustments($request->validated());
    }

    /**
     * Delete the specific salary adjustment
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->salaryAdjustmentService->deleteRecordById($id);
    }
}
