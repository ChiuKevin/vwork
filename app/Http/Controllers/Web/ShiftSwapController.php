<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ShiftSwapRequest;
use App\Services\Web\ShiftSwapService;
use Illuminate\Http\JsonResponse;

class ShiftSwapController extends Controller
{
    protected ShiftSwapService $shiftSwapService;

    public function __construct(ShiftSwapService $shiftSwapService)
    {
        $this->shiftSwapService = $shiftSwapService;
    }

    /**
     * Get Shift Swaps
     */
    public function getShiftSwaps(ShiftSwapRequest $request): JsonResponse
    {
        return $this->shiftSwapService->getShiftSwaps($request->validated());
    }

    /**
     * Get Shift Swap
     */
    public function getShiftSwap(string $id): JsonResponse
    {
        return $this->shiftSwapService->getShiftSwap($id);
    }

    /**
     * Approve Shift Swap
     */
    public function approveShiftSwap(ShiftSwapRequest $request, string $id): JsonResponse
    {
        return $this->shiftSwapService->approveShiftSwap($request->validated(), $id);
    }
}
