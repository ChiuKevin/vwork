<?php

namespace App\Services\Web;

use App\Constants\General;
use App\Helps\Response;
use App\Models\ExpenseType;
use App\Models\Shop;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExpenseTypeService
{
    use FileTrait;
    use FindRecordTrait;

    public function getAllRecords(): JsonResponse
    {
        $company_id = app('company_id');

        $expense_types = ExpenseType::where([
            'company_id' => $company_id
        ])
            ->get()
            ->makeHidden([
                'company_id'
            ]);

        $shops = Shop::where([
            'company_id' => $company_id,
            'status'     => General::ACTIVE
        ])
            ->get()
            ->map(function ($shop) {
                return [
                    'name' => app('locale') === 'zh' ? $shop->name_zh : $shop->name_en,
                ];
            })
            ->pluck('name');


        return Response::ok([
            'expense_types'    => $expense_types,
            'approval_persons' => [
                [
                    'approval_unit'    => '財務部經理',
                    'management_scope' => $shops
                ]
            ]
        ]);
    }

    public function createRecord(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                ExpenseType::create($data);
            });

            return Response::ok('Expense type created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create expense type', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create expense type: ' . $e->getMessage());
        }
    }

    public function getRecordById(string $id): JsonResponse
    {
        $result = $this->findRecordById(ExpenseType::class, $id, false)
            ->makeHidden('company_id');

        return Response::ok($result);
    }

    public function updateRecordById(array $data, string $id): JsonResponse
    {
        $result = $this->findRecordById(ExpenseType::class, $id, false);

        try {
            DB::transaction(function () use ($data, $result) {
                $result->update($data);
            });

            return Response::ok('Expense type updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update expense type', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update expense type: ' . $e->getMessage());
        }
    }
}
