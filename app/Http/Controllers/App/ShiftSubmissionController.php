<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\App\ShiftSubmissionRequest;
use App\Services\App\ShiftSubmissionService;
use Illuminate\Http\JsonResponse;

class ShiftSubmissionController extends Controller
{
    protected ShiftSubmissionService $shiftSubmissionService;

    public function __construct(ShiftSubmissionService $shiftSubmissionService)
    {
        $this->shiftSubmissionService = $shiftSubmissionService;
    }

    /**
     * Get Shift Submissions Applications
     */
    public function getShiftSubmissionsApplications(ShiftSubmissionRequest $request): JsonResponse
    {
        return $this->shiftSubmissionService->getShiftSubmissionsApplications($request->validated());
    }

    /**
     * Get Shift Submissions Application
     */
    public function getShiftSubmissionsApplication(string $id): JsonResponse
    {
        return $this->shiftSubmissionService->getShiftSubmissionsApplication($id);
    }

    /**
     * Get Calendar
     */
    public function getCalendar(): JsonResponse
    {
        return $this->shiftSubmissionService->getCalendar();
    }

    /**
     * Submit Draft Shifts
     */
    public function submitDraftShifts(ShiftSubmissionRequest $request): JsonResponse
    {
        return $this->shiftSubmissionService->submitDraftShifts($request->validated());
    }
}
