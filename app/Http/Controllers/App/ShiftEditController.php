<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\App\ShiftEditRequest;
use App\Services\App\ShiftEditService;
use Illuminate\Http\JsonResponse;

class ShiftEditController extends Controller
{
    protected ShiftEditService $shiftEditService;

    public function __construct(ShiftEditService $shiftEditService)
    {
        $this->shiftEditService = $shiftEditService;
    }

    /**
     * Get Shift Edits Applications
     */
    public function getShiftEditsApplications(ShiftEditRequest $request): JsonResponse
    {
        return $this->shiftEditService->getShiftEditsApplications($request->validated());
    }

    /**
     * Get Shift Edits Applications Detail
     */
    public function getShiftEditsApplicationDetail(ShiftEditRequest $request): JsonResponse
    {
        return $this->shiftEditService->getShiftEditsApplicationDetail($request->validated());
    }

    /**
     * Get Shift Edits Calendar
     */
    public function getShiftEditsCalendar(ShiftEditRequest $request): JsonResponse
    {
        return $this->shiftEditService->getShiftEditsCalendar($request->validated());
    }

    /**
     * Submit Shift Addition
     */
    public function submitShiftAddition(ShiftEditRequest $request): JsonResponse
    {
        return $this->shiftEditService->submitShiftAddition($request->validated());
    }

    /**
     * Submit Shift Deletion
     */
    public function submitShiftDeletion(ShiftEditRequest $request): JsonResponse
    {
        return $this->shiftEditService->submitShiftDeletion($request->validated());
    }

    /**
     * Submit Shift Change
     */
    public function submitShiftChange(ShiftEditRequest $request): JsonResponse
    {
        return $this->shiftEditService->submitShiftChange($request->validated());
    }
}
