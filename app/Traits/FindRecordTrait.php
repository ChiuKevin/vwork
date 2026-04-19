<?php

namespace App\Traits;

use App\Exceptions\NotFoundException;
use App\Models\BankInfo;

trait FindRecordTrait
{
    /**
     * 通用查詢紀錄方法
     *
     * 傳入 model 名及 id，預設查詢 status = 1 的紀錄。
     * 若該表不是用 status 來判斷狀態，請設定為 false。
     * 第四個及第五個引數可以加上額外條件或自訂條件。
     *
     * @param string $model_class
     * @param string $id
     * @param bool $check_status
     * @param array $additional_conditions
     * @param array $custom_conditions
     * @return mixed
     * @throws NotFoundException
     */
    protected function findRecordById(string $model_class, string $id, bool $check_status = true, array $additional_conditions = [], array $custom_conditions = []): mixed
    {
        $conditions = $custom_conditions ?: $this->buildConditions($model_class, $id, $check_status, $additional_conditions);

        $record = $model_class::where($conditions)->first();

        if (!$record) {
            $model_name = class_basename($model_class);
            throw new NotFoundException("{$model_name} {$id} not found!");
        }

        return $record;
    }

    private function buildConditions(string $model_class, string $id, bool $check_status, array $additional_conditions): array
    {
        $conditions = match ($model_class) {
            BankInfo::class => [
                'type'       => 0,
                'related_id' => app('company_id'),
                'id'         => $id,
            ],
            default => [
                'company_id' => app('company_id'),
                'id'         => $id,
            ],
        };

        return array_merge(
            $conditions,
            $additional_conditions,
            $check_status ? ['status' => 1] : []
        );
    }
}
