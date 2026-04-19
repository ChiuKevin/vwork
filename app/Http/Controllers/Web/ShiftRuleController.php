<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ShiftRuleRequest;
use App\Services\Web\ShiftRuleService;
use Illuminate\Http\JsonResponse;

class ShiftRuleController extends Controller
{
    protected ShiftRuleService $shiftRuleService;

    public function __construct(ShiftRuleService $shiftRuleService)
    {
        $this->shiftRuleService = $shiftRuleService;
    }

    /**
     * Get Shift Rules
     */
    public function index(): JsonResponse
    {
        return $this->shiftRuleService->getShiftRules();
    }

    /**
     * Create Shift Rule
     */
    public function store(ShiftRuleRequest $request): JsonResponse
    {
        return $this->shiftRuleService->createShiftRule($request->validated());
    }

    /**
     * Get Shift Rule
     */
    public function show(string $id): JsonResponse
    {
        return $this->shiftRuleService->getShiftRule($id);
    }

    /**
     * Update Shift Rule
     */
    public function update(ShiftRuleRequest $request, string $id): JsonResponse
    {
        return $this->shiftRuleService->updateShiftRule($request->validated(), $id);
    }

    /**
     * Delete Shift Rule
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->shiftRuleService->deleteShiftRule($id);
    }

    /**
     * Get Shift Rule Times
     */
    public function getShiftRuleTimes(): JsonResponse
    {
        return $this->shiftRuleService->getShiftRuleTimes();
    }
}
