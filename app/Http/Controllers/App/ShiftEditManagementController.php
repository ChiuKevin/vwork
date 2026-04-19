<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\App\ShiftEditManagementRequest;
use App\Services\App\ShiftEditManagementService;
use Illuminate\Http\JsonResponse;

class ShiftEditManagementController extends Controller
{
    protected ShiftEditManagementService $shiftEditManagementService;

    public function __construct(ShiftEditManagementService $shiftEditManagementService)
    {
        $this->shiftEditManagementService = $shiftEditManagementService;
    }

    /**
     * Get Shift Edit Applications
     */
    public function getShiftEditApplications(ShiftEditManagementRequest $request): JsonResponse
    {
        return $this->shiftEditManagementService->getShiftEditApplications($request->validated());
    }

    /**
     * Get Shift Edit Application Detail
     */
    public function getShiftEditApplicationDetail(ShiftEditManagementRequest $request): JsonResponse
    {
        return $this->shiftEditManagementService->getShiftEditApplicationDetail($request->validated());
    }

    /**
     * Check Shift Edit Application
     */
    public function checkShiftEditApplication(ShiftEditManagementRequest $request): JsonResponse
    {
        return $this->shiftEditManagementService->checkShiftEditApplication($request->validated());
    }

    /**
     * Approve Shift Edit Application
     */
    public function approveShiftEditApplication(ShiftEditManagementRequest $request): JsonResponse
    {
        return $this->shiftEditManagementService->approveShiftEditApplication($request->validated());
    }
}
