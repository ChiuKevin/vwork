<?php

namespace App\Services\Web;

use App\Helps\Response;
use App\Models\ShiftSetting;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftSettingService
{
    public function getShiftSetting(): JsonResponse
    {
        $shiftSettings = ShiftSetting::select('handover_start_day', 'handover_end_day')
            ->where('company_id', app('company_id'))
            ->first();

        return Response::ok($shiftSettings);
    }

    public function updateShiftSetting(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $updateData = array_filter($data, fn($value) => !is_null($value));

            if (isset($updateData['handover_start_day']) && isset($updateData['handover_end_day'])) {
                if ($updateData['handover_end_day'] <= $updateData['handover_start_day']) {
                    return Response::fail('handover_end_day must be greater than handover_start_day', 422);
                }
            }

            $currentSettings = ShiftSetting::where('company_id', app('company_id'))->first();

            if (
                isset($updateData['handover_end_day']) &&
                !isset($updateData['handover_start_day']) &&
                $updateData['handover_end_day'] <= $currentSettings->handover_start_day
            ) {
                return Response::fail('handover_end_day must be greater than the current handover_start_day', 422);
            }

            if (
                isset($updateData['handover_start_day']) &&
                !isset($updateData['handover_end_day']) &&
                $currentSettings->handover_end_day <= $updateData['handover_start_day']
            ) {
                return Response::fail('handover_start_day must be less than the current handover_end_day', 422);
            }

            if (empty($updateData)) {
                return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'No changes']);
            }

            $updated = ShiftSetting::where('company_id', app('company_id'))->update($updateData);

            if ($updated === 0) {
                throw new Exception('No records updated');
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift setting updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to update shift setting', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update shift setting');
        }
    }
}
