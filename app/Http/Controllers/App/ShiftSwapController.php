<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\App\ShiftSwapRequest;
use App\Services\App\ShiftSwapService;
use Illuminate\Http\JsonResponse;

class ShiftSwapController extends Controller
{
    protected ShiftSwapService $shiftSwapService;

    public function __construct(ShiftSwapService $shiftSwapService)
    {
        $this->shiftSwapService = $shiftSwapService;
    }

    /**
     * Get Shift Swap Applications
     */
    public function getShiftSwapApplications(ShiftSwapRequest $request): JsonResponse
    {
        return $this->shiftSwapService->getShiftSwapApplications($request->validated());
    }

    /**
     * Get Shift Swap Application Detail
     */
    public function getShiftSwapApplicationDetail(ShiftSwapRequest $request): JsonResponse
    {
        return $this->shiftSwapService->getShiftSwapApplicationDetail($request->validated());
    }

    /**
     * Respond Invitation
     */
    public function respondInvitation(ShiftSwapRequest $request): JsonResponse
    {
        return $this->shiftSwapService->respondInvitation($request->validated());
    }

    /**
     * Get Current Shifts
     */
    public function getCurrentShifts(ShiftSwapRequest $request): JsonResponse
    {
        return $this->shiftSwapService->getCurrentShifts($request->validated());
    }

    /**
     * Get Target Shifts
     */
    public function getTargetShifts(ShiftSwapRequest $request): JsonResponse
    {
        return $this->shiftSwapService->getTargetShifts($request->validated());
    }

    /**
     * Submit Shift Swap
     */
    public function submitShiftSwap(ShiftSwapRequest $request): JsonResponse
    {
        return $this->shiftSwapService->submitShiftSwap($request->validated());
    }
}
