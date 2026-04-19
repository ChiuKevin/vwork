<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\SalaryRuleRequest;
use App\Services\Web\SalaryRuleService;
use Illuminate\Http\JsonResponse;

class SalaryRuleController extends Controller
{
    protected SalaryRuleService $salaryRuleService;

    public function __construct(SalaryRuleService $salaryRuleService)
    {
        $this->salaryRuleService = $salaryRuleService;
    }

    /**
     * Get salary rules
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->salaryRuleService->getAllRecords();
    }

    /**
     * Create salary rule
     *
     * @param SalaryRuleRequest $request
     * @return JsonResponse
     */
    public function store(SalaryRuleRequest $request): JsonResponse
    {
        return $this->salaryRuleService->createRecord($request->validated());
    }

    /**
     * Get the specific salary rule
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->salaryRuleService->getRecordById($id);
    }

    /**
     * Update the specific salary rule
     *
     * @param SalaryRuleRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(SalaryRuleRequest $request, string $id): JsonResponse
    {
        return $this->salaryRuleService->updateRecordById($request->validated(), $id);
    }

    /**
     * Toggle the specific salary rule status
     *
     * @param SalaryRuleRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function toggle(SalaryRuleRequest $request, string $id): JsonResponse
    {
        return $this->salaryRuleService->toggleRecord($request->validated(), $id);
    }
}
