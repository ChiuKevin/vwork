<?php

namespace App\Services\Web;

use App\Constants\SalaryType as SalaryTypeConstant;
use App\Helps\Response;
use App\Models\SalaryType;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalaryTypeService
{
    use FileTrait;
    use FindRecordTrait;

    public function getAllRecords(): JsonResponse
    {
        $company_id = app('company_id');
        $locale = app('locale');

        $results = SalaryType::where([
            'company_id' => $company_id
        ])->get();

        $results_array = $results->map(function ($result) use ($locale) {
            $data = $result->toArray();

            switch ($data['calculation_method']) {
                case'fixed_amount':
                    $data['calculation_method_text'] = '$' . $data['calculation_amount'];
                    break;
                case'with_limit':
                    $data['calculation_method_text'] = '$' . $data['calculation_amount'] . '/' . $data['calculation_unit_text'] . ' (' . $data['calculation_method_text'] . ')';
                    break;
                case'salary_basis_x':
                    $data['calculation_method_text'] = $data['calculation_method_text'] . ' ' . $data['calculation_percentage'] . '%';
                    break;
            }

            if ($data['payment_cycle'] == 'yearly') {
                if ($locale === 'zh') {
                    $data['payment_cycle_text'] = $data['payment_cycle_text'] . $data['payment_cycle_month_text'];
                } else
                    $data['payment_cycle_text'] = $data['payment_cycle_text'] . ' in ' . $data['payment_cycle_month_text'];
            }

            if ($data['qualification_effective_time'] == 'after_working_full') {
                if ($locale === 'zh') {
                    $data['qualification_effective_time_text'] = $data['qualification_effective_time_text'] . $data['qualification_effective_quantity']. $data['qualification_effective_unit_text'];
                } else
                    $data['qualification_effective_time_text'] = $data['qualification_effective_time_text'] . ' '.$data['qualification_effective_quantity'].' '. $data['qualification_effective_unit_text'];
            }

            unset($data['calculation_amount']);
            unset($data['calculation_unit']);
            unset($data['calculation_percentage']);
            unset($data['payment_cycle_month']);
            unset($data['qualification_effective_quantity']);
            unset($data['qualification_effective_unit']);
            unset($data['remarks']);
            unset($data['desc']);
            unset($data['company_id']);
            unset($data['calculation_unit_text']);
            unset($data['payment_cycle_month_text']);
            unset($data['qualification_effective_unit_text']);

            return $data;
        })->toArray();


        return Response::ok($results_array);
    }

    public function createRecord(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                $data['category'] = SalaryTypeConstant::CATEGORY[$data['category']];
                $data['nature'] = SalaryTypeConstant::NATURE[$data['nature']];
                $data['calculation_method'] = SalaryTypeConstant::CALCULATION_METHOD[$data['calculation_method']];
                $data['calculation_unit'] = $data['calculation_unit'] !== null
                    ? SalaryTypeConstant::CALCULATION_UNIT[$data['calculation_unit']]
                    : $data['calculation_unit'];
                $data['regular_payment'] = SalaryTypeConstant::REGULAR_PAYMENT[$data['regular_payment']];
                $data['payment_cycle'] = SalaryTypeConstant::PAYMENT_CYCLE[$data['payment_cycle']];
                $data['payment_cycle_month'] = SalaryTypeConstant::PAYMENT_CYCLE_MONTH[$data['payment_cycle_month']];
                $data['qualification_effective_time'] = SalaryTypeConstant::QUALIFICATION_EFFECTIVE_TIME[$data['qualification_effective_time']];
                $data['qualification_effective_unit'] = $data['qualification_effective_unit'] !== null
                    ? SalaryTypeConstant::QUALIFICATION_EFFECTIVE_UNIT[$data['qualification_effective_unit']]
                    : $data['qualification_effective_unit'];;
                $data['additional_qualification'] = SalaryTypeConstant::ADDITIONAL_QUALIFICATION[$data['additional_qualification']];

                SalaryType::create($data);
            });

            return Response::ok('Salary type created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create salary type', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create salary type: ' . $e->getMessage());
        }
    }

    public function getRecordById(string $id): JsonResponse
    {
        $result = $this->findRecordById(SalaryType::class, $id, false)
            ->makeHidden('company_id');

        return Response::ok($result);
    }

    public function updateRecordById(array $data, string $id): JsonResponse
    {
        $result = $this->findRecordById(SalaryType::class, $id, false);

        try {
            DB::transaction(function () use ($data, $result) {
                $data['category'] = SalaryTypeConstant::CATEGORY[$data['category']];
                $data['nature'] = SalaryTypeConstant::NATURE[$data['nature']];
                $data['calculation_method'] = SalaryTypeConstant::CALCULATION_METHOD[$data['calculation_method']];
                $data['calculation_unit'] = $data['calculation_unit'] !== null
                    ? SalaryTypeConstant::CALCULATION_UNIT[$data['calculation_unit']]
                    : $data['calculation_unit'];
                $data['regular_payment'] = SalaryTypeConstant::REGULAR_PAYMENT[$data['regular_payment']];
                $data['payment_cycle'] = SalaryTypeConstant::PAYMENT_CYCLE[$data['payment_cycle']];
                $data['payment_cycle_month'] = SalaryTypeConstant::PAYMENT_CYCLE_MONTH[$data['payment_cycle_month']];
                $data['qualification_effective_time'] = SalaryTypeConstant::QUALIFICATION_EFFECTIVE_TIME[$data['qualification_effective_time']];
                $data['qualification_effective_unit'] = $data['qualification_effective_unit'] !== null
                    ? SalaryTypeConstant::QUALIFICATION_EFFECTIVE_UNIT[$data['qualification_effective_unit']]
                    : $data['qualification_effective_unit'];;
                $data['additional_qualification'] = SalaryTypeConstant::ADDITIONAL_QUALIFICATION[$data['additional_qualification']];

                $result->update($data);
            });

            return Response::ok('Salary type updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update salary type', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update salary type: ' . $e->getMessage());
        }
    }
}
