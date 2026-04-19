<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\SalaryTypeRequest;
use App\Services\Web\SalaryTypeService;
use Illuminate\Http\JsonResponse;

class SalaryTypeController extends Controller
{
    protected SalaryTypeService $salaryTypeService;

    public function __construct(SalaryTypeService $salaryTypeService)
    {
        $this->salaryTypeService = $salaryTypeService;
    }

    /**
     * Get salary types
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->salaryTypeService->getAllRecords();
    }

    /**
     * Create salary type
     *
     * @param SalaryTypeRequest $request
     * @return JsonResponse
     */
    public function store(SalaryTypeRequest $request): JsonResponse
    {
        return $this->salaryTypeService->createRecord($request->validated());
    }

    /**
     * Get the specific salary type
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->salaryTypeService->getRecordById($id);
    }

    /**
     * Update the specific salary type
     *
     * @param SalaryTypeRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(SalaryTypeRequest $request, string $id): JsonResponse
    {
        return $this->salaryTypeService->updateRecordById($request->validated(), $id);
    }
}
