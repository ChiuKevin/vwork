<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ExpenseTypeRequest;
use App\Services\Web\ExpenseTypeService;
use Illuminate\Http\JsonResponse;

class ExpenseTypeController extends Controller
{
    protected ExpenseTypeService $expenseTypeService;

    public function __construct(ExpenseTypeService $expenseTypeService)
    {
        $this->expenseTypeService = $expenseTypeService;
    }

    /**
     * Get expense types
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->expenseTypeService->getAllRecords();
    }

    /**
     * Create expense type
     *
     * @param ExpenseTypeRequest $request
     * @return JsonResponse
     */
    public function store(ExpenseTypeRequest $request): JsonResponse
    {
        return $this->expenseTypeService->createRecord($request->validated());
    }

    /**
     * Get the specific expense type
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->expenseTypeService->getRecordById($id);
    }

    /**
     * Update the specific expense type
     *
     * @param ExpenseTypeRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(ExpenseTypeRequest $request, string $id): JsonResponse
    {
        return $this->expenseTypeService->updateRecordById($request->validated(), $id);
    }
}
