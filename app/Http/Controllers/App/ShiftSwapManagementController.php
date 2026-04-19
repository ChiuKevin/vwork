<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\App\ShiftSwapManagementRequest;
use App\Services\App\ShiftSwapManagementService;
use Illuminate\Http\JsonResponse;

class ShiftSwapManagementController extends Controller
{
    protected ShiftSwapManagementService $shiftSwapManagementService;

    public function __construct(ShiftSwapManagementService $shiftSwapManagementService)
    {
        $this->shiftSwapManagementService = $shiftSwapManagementService;
    }

    /**
     * Get Shift Swap Applications
     */
    public function getShiftSwapApplications(ShiftSwapManagementRequest $request): JsonResponse
    {
        return $this->shiftSwapManagementService->getShiftSwapApplications($request->validated());
    }

    /**
     * Get Shift Swap Application Detail
     */
    public function getShiftSwapApplicationDetail(String $id): JsonResponse
    {
        return $this->shiftSwapManagementService->getShiftSwapApplicationDetail($id);
    }

    /**
     * Approve Shift Swap Application
     */
    public function approveShiftSwapApplication(ShiftSwapManagementRequest $request): JsonResponse
    {
        return $this->shiftSwapManagementService->approveShiftSwapApplication($request->validated());
    }
}
