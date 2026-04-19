<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\LeaveRecordRequest;
use App\Services\Web\LeaveRecordService;
use Illuminate\Http\JsonResponse;

class LeaveRecordController extends Controller
{
    protected LeaveRecordService $leaveRecordService;

    public function __construct(leaveRecordService $leaveRecordService)
    {
        $this->leaveRecordService = $leaveRecordService;
    }

    /**
     * Get leave records
     */
    public function index(LeaveRecordRequest $request, string $employeeId): JsonResponse
    {
        return $this->leaveRecordService->getLeaveRecords($request->validated(), $employeeId);
    }

    /**
     * Create leave record
     */
    public function store(LeaveRecordRequest $request): JsonResponse
    {
        return $this->leaveRecordService->createLeaveRecord($request->validated());
    }

    /**
     * Get leave record
     */
    public function show(string $id): JsonResponse
    {
        return $this->leaveRecordService->getLeaveRecord($id);
    }

    /**
     * Update leave record
     */
    public function update(LeaveRecordRequest $request, string $employeeId, string $id): JsonResponse
    {
        return $this->leaveRecordService->updateLeaveRecord($request->validated(), $id);
    }

    /**
     * Delete leave record
     */
    public function destroy(string $employeeId, string $id): JsonResponse
    {
        return $this->leaveRecordService->deleteLeaveRecord($id);
    }
}
