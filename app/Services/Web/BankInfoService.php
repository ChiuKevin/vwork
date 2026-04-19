<?php

namespace App\Services\Web;

use App\Constants\File as FileConstants;
use App\Helps\Response;
use App\Models\File;
use App\Models\BankInfo;
use App\Exceptions\NotFoundException;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BankInfoService
{
    use FileTrait;
    use FindRecordTrait;

    public function getAllBankInfos(): JsonResponse
    {
        $bank_infos = BankInfo::where(['type' => 0, 'related_id' => app('company_id')])->get();

        $bank_infos = $bank_infos->map(function ($bank_info) {
            $bank_info->load('bankFile');

            return $bank_info;
        });

        return Response::ok($bank_infos);
    }

    public function createBankInfo(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                $data['type'] = 0;
                $data['related_id'] = app('company_id');

                BankInfo::create($data);
            });

            return Response::ok('Bank info created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create bank info', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create bank info: ' . $e->getMessage());
        }
    }

    public function getBankInfoById(string $id): JsonResponse
    {
        $bank_info = $this->findRecordById(BankInfo::class, $id, false)
            ->load('bankFile');

        return Response::ok($bank_info);
    }

    public function updateBankInfo(array $data, string $id): JsonResponse
    {
        $bank_info = $this->findRecordById(BankInfo::class, $id, false);

        try {
            DB::transaction(function () use ($data, $bank_info) {
                $bank_info->update($data);

                if (isset($data['bank_file_id'])) {
                    $bank_file = File::find($data['bank_file_id']);
                    if (!$bank_file) {
                        throw new NotFoundException('Bank file not found');
                    }
                    $this->deleteOriginFile($data['bank_file_id'], $bank_info->id, FileConstants::FILEABLE_TYPE_COMPANY_BANK_FILE);
                    $bank_file->update(['fileable_id' => $bank_info->id]);
                }
            });

            return Response::ok('Bank info updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update bank info', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update bank info: ' . $e->getMessage());
        }
    }

    public function deleteBankInfo(string $id): JsonResponse
    {
        $bank_info = $this->findRecordById(BankInfo::class, $id, false);

        $bank_info->delete();

        return Response::ok('Bank info deleted successfully.');
    }
}
