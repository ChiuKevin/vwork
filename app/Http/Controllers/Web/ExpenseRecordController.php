<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ExpenseRecordRequest;
use App\Services\Web\ExpenseRecordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpenseRecordController extends Controller
{
    protected ExpenseRecordService $expenseRecordService;

    public function __construct(ExpenseRecordService $expenseRecordService)
    {
        $this->expenseRecordService = $expenseRecordService;
    }

    /**
     * Get expense records
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return $this->expenseRecordService->getAllRecords($request->only(['period']));
    }

    /**
     * Create expense record
     *
     * @param ExpenseRecordRequest $request
     * @return JsonResponse
     */
    public function store(ExpenseRecordRequest $request): JsonResponse
    {
        return $this->expenseRecordService->createRecord($request->validated());
    }

    /**
     * Get the specific expense record
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->expenseRecordService->getRecordById($id);
    }

    /**
     * Approved the specific expense record
     *
     * @param ExpenseRecordRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function approve(ExpenseRecordRequest $request, string $id): JsonResponse
    {
        return $this->expenseRecordService->approveRecordById($request->validated(), $id);
    }
}
