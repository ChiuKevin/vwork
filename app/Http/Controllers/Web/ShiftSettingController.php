<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Web\ShiftSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShiftSettingController extends Controller
{
    protected ShiftSettingService $shiftSettingService;

    public function __construct(ShiftSettingService $shiftSettingService)
    {
        $this->shiftSettingService = $shiftSettingService;
    }

    /**
     * Get Shift Settings
     */
    public function getShiftSetting(): JsonResponse
    {
        return $this->shiftSettingService->getShiftSetting();
    }

    /**
     * Update Shift Setting
     */
    public function updateShiftSetting(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'handover_start_day' => 'sometimes|integer|min:1',
            'handover_end_day'   => 'sometimes|integer|max:24',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $this->shiftSettingService->updateShiftSetting($validator->validated());
    }
}
