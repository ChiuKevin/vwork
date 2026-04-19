<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\DraftShiftRequest;
use App\Services\Web\DraftShiftService;
use Illuminate\Http\JsonResponse;

class DraftShiftController extends Controller
{
    protected DraftShiftService $draftShiftService;

    public function __construct(DraftShiftService $draftShiftService)
    {
        $this->draftShiftService = $draftShiftService;
    }

    /**
     * Generate Draft Shifts
     */
    public function generateShopDraftShifts(DraftShiftRequest $request, string $shop): JsonResponse
    {
        return $this->draftShiftService->generateShopDraftShifts($shop);
    }

    /**
     * Get Shop Draft Shifts
     */
    public function index(DraftShiftRequest $request, string $shop): JsonResponse
    {
        return $this->draftShiftService->getShopDraftShifts($request->validated(), $shop);
    }

    /**
     * Create Shop Draft Shifts
     */
    public function store(DraftShiftRequest $request, string $shop): JsonResponse
    {
        return $this->draftShiftService->createShopDraftShifts($request->validated(), $shop);
    }

    /**
     * Get Shop Draft Shift
     */
    public function getShopDraftShift(DraftShiftRequest $request, string $shop): JsonResponse
    {
        return $this->draftShiftService->getShopDraftShift($request->validated(), $shop);
    }

    /**
     * Update Shop Draft Shift Employee
     */
    public function updateShopDraftShiftEmployee(DraftShiftRequest $request, string $shop, string $draftShift): JsonResponse
    {
        return $this->draftShiftService->updateShopDraftShiftEmployee($request->validated(), $shop, $draftShift);
    }

    /**
     * Delete Shop Draft Shift Employee
     */
    public function deleteShopDraftShiftEmployee(DraftShiftRequest $request, string $shop, string $draftShift): JsonResponse
    {
        return $this->draftShiftService->deleteShopDraftShiftEmployee($request->validated(), $shop, $draftShift);
    }
}
