<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ShiftAdditionRequest;
use App\Services\Web\ShiftAdditionService;
use Illuminate\Http\JsonResponse;

class ShiftAdditionController extends Controller
{
    protected ShiftAdditionService $shiftAdditionService;

    public function __construct(ShiftAdditionService $shiftAdditionService)
    {
        $this->shiftAdditionService = $shiftAdditionService;
    }

    /**
     * Get Shift Additions
     */
    public function getShiftAdditions(ShiftAdditionRequest $request): JsonResponse
    {
        return $this->shiftAdditionService->getShiftAdditions($request->validated());
    }

    /**
     * Create Shift Addition
     */
    public function createShiftAdditions(ShiftAdditionRequest $request): JsonResponse
    {
        return $this->shiftAdditionService->createShiftAddition($request->validated());
    }

    /**
     * Get Shift Addition
     */
    public function getShiftAddition(string $id): JsonResponse
    {
        return $this->shiftAdditionService->getShiftAddition($id);
    }

    /**
     * Approve Shift Addition
     */
    public function approveShiftAddition(ShiftAdditionRequest $request, string $id): JsonResponse
    {
        return $this->shiftAdditionService->approveShiftAddition($request->validated(), $id);
    }
}
