<?php

namespace App\Services\Web;

use App\Constants\GainShareOption as GainShareOptionConstant;
use App\Helps\Response;
use App\Models\GainShareOption;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GainShareOptionService
{
    use FindRecordTrait;

    public function getGainShareOptionById(string $id): JsonResponse
    {
        $gain_share_option_raw = $this->findRecordById(GainShareOption::class, $id, false);

        $gain_share_option = [
            'tax_year'   => $gain_share_option_raw->tax_year,
            'amount'     => (int)$gain_share_option_raw->amount,
            'start_date' => $gain_share_option_raw->start_date,
            'end_date'   => $gain_share_option_raw->end_date,
        ];

        return Response::ok($gain_share_option);
    }

    public function updateGainShareOptionById(array $data, string $id): JsonResponse
    {
        $gain_share_option = $this->findRecordById(GainShareOption::class, $id, false);

        try {
            DB::transaction(function () use ($data, $gain_share_option) {
                $gain_share_option->update($data);
            });

            return Response::ok('Gain share option updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update gain share option', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update gain share option: ' . $e->getMessage());
        }
    }

    public function toggleGainShareOption(array $data, string $id): JsonResponse
    {
        $director_fee = $this->findRecordById(GainShareOption::class, $id, false);
        $data['status'] = GainShareOptionConstant::STATUS[$data['status']];

        $director_fee->update($data);

        return Response::ok('Gain share option updated successfully.');
    }
}
