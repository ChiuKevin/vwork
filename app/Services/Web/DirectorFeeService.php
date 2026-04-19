<?php

namespace App\Services\Web;

use App\Constants\DirectorFee as DirectorFeeConstant;
use App\Helps\Response;
use App\Models\DirectorFee;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DirectorFeeService
{
    use FindRecordTrait;

    public function getDirectorFeeById(string $id): JsonResponse
    {
        $director_fee_raw = $this->findRecordById(DirectorFee::class, $id, false);

        $director_fee = [
            'tax_year'   => $director_fee_raw->tax_year,
            'amount'     => (int)$director_fee_raw->amount,
            'start_date' => $director_fee_raw->start_date,
            'end_date'   => $director_fee_raw->end_date,
        ];

        return Response::ok($director_fee);
    }

    public function updateDirectorFeeById(array $data, string $id): JsonResponse
    {
        $director_fee = $this->findRecordById(DirectorFee::class, $id, false);

        try {
            DB::transaction(function () use ($data, $director_fee) {
                $director_fee->update($data);
            });

            return Response::ok('Director fee updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update director fee', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update director fee: ' . $e->getMessage());
        }
    }

    public function toggleDirectorFee(array $data, string $id): JsonResponse
    {
        $director_fee = $this->findRecordById(DirectorFee::class, $id, false);
        $data['status'] = DirectorFeeConstant::STATUS[$data['status']];

        $director_fee->update($data);

        return Response::ok('Director fee updated successfully.');
    }
}
