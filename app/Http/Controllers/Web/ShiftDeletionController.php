<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ShiftDeletionRequest;
use App\Services\Web\ShiftDeletionService;
use Illuminate\Http\JsonResponse;

class ShiftDeletionController extends Controller
{
    protected ShiftDeletionService $shiftDeletionService;

    public function __construct(ShiftDeletionService $shiftDeletionService)
    {
        $this->shiftDeletionService = $shiftDeletionService;
    }

    /**
     * Get Shift Deletions
     */
    public function getShiftDeletions(ShiftDeletionRequest $request): JsonResponse
    {
        return $this->shiftDeletionService->getShiftDeletions($request->validated());
    }

    /**
     * Create Shift Deletion
     */
    public function createShiftDeletions(ShiftDeletionRequest $request): JsonResponse
    {
        return $this->shiftDeletionService->createShiftDeletion($request->validated());
    }

    /**
     * Get Shift Deletion
     */
    public function getShiftDeletion(string $id): JsonResponse
    {
        return $this->shiftDeletionService->getShiftDeletion($id);
    }

    /**
     * Approve Shift Deletion
     */
    public function approveShiftDeletion(ShiftDeletionRequest $request, string $id): JsonResponse
    {
        return $this->shiftDeletionService->approveShiftDeletion($request->validated(), $id);
    }
}
