<?php

namespace App\Services\Web;

use App\Constants\File as FileConstants;
use App\Constants\Shop as ShopConstants;
use App\Helps\Response;
use App\Models\File;
use App\Models\Shop;
use App\Exceptions\NotFoundException;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShopService
{
    use FileTrait;
    use FindRecordTrait;

    public function getAllShops(): JsonResponse
    {
        $shops = Shop::where([
            'company_id' => app('company_id'),
            'status'     => ShopConstants::STATUS_ACTIVE,
        ])->with([
            'employee',
            'employee.employeeAvatar'
        ])->get()
            ->map(function ($shop) {
                $start_time = Carbon::parse($shop->start_business_time)->format('h:i A');
                $end_time = Carbon::parse($shop->end_business_time)->format('h:i A');

                return [
                    'id'              => $shop->id,
                    'status'          => $shop->status,
                    'code'            => $shop->code,
                    'is_primary'      => $shop->is_primary,
                    'name'            => app('locale') === 'zh' ? $shop->name_zh : $shop->name_en,
                    'address'         => app('locale') === 'zh' ? $shop->address_zh : $shop->address_en,
                    'phone'           => $shop->phone,
                    'business_time'   => "{$start_time} - {$end_time}",
                    'status_text'     => $shop->status_text,
                    'is_primary_text' => $shop->is_primary_text,
                    'employee'        => [
                        'id'     => $shop->employee->id,
                        'code'   => $shop->employee->code,
                        'name'   => app('locale') === 'zh'
                            ? "{$shop->employee->last_name_zh}{$shop->employee->first_name_zh}"
                            : "{$shop->employee->first_name_en} {$shop->employee->last_name_en}",
                        'avatar' => $shop->employee->employeeAvatar,
                    ]
                ];
            });

        return Response::ok($shops);
    }

    public function createShop(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                $data['status'] = ShopConstants::STATUS[$data['status']];
                $data['is_primary'] = ShopConstants::IS_PRIMARY[$data['is_primary']];

                if ($data['is_primary'] == ShopConstants::IS_PRIMARY_YES) {
                    Shop::where([
                        'company_id' => app('company_id'),
                        'is_primary' => 1
                    ])->update(['is_primary' => 0]);
                }
                Shop::create($data);
            });

            return Response::ok('Shop created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create shop', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create shop: ' . $e->getMessage());
        }
    }

    public function getShopById(string $id): JsonResponse
    {
        $shop = $this->findRecordById(Shop::class, $id)
            ->load([
                'pic',
                'primaryEmployees',
            ]);

        $shop->start_business_time = Carbon::createFromFormat('H:i:s', $shop->start_business_time)->format('H:i');
        $shop->end_business_time = Carbon::createFromFormat('H:i:s', $shop->end_business_time)->format('H:i');

        $shop->employee_name = app('locale') === 'zh'
            ? "{$shop->employee->last_name_zh}{$shop->employee->first_name_zh}"
            : "{$shop->employee->first_name_en} {$shop->employee->last_name_en}";

        $shop->employees = $shop->primaryEmployees->map(function ($primary_employee) {
            return [
                'id'                    => $primary_employee->id,
                'name'                  => app('locale') === 'zh'
                    ? "{$primary_employee->last_name_zh}{$primary_employee->first_name_zh}"
                    : "{$primary_employee->first_name_en} {$primary_employee->last_name_en}",
                'code'                  => $primary_employee->code,
                'avatar'                => $primary_employee->employeeAvatar,
                'position'              => app('locale') === 'zh'
                    ? $primary_employee->position->name_zh
                    : $primary_employee->position->name_en,
                'employment_mode'       => __('translations.shift_rule.employment_mode.' . $primary_employee->workDetail->employment_mode),
                'department'            => app('locale') === 'zh'
                    ? $primary_employee->department->name_zh
                    : $primary_employee->department->name_en,
                'primary_work_location' => app('locale') === 'zh'
                    ? $primary_employee->primaryWorkLocation->name_zh
                    : $primary_employee->primaryWorkLocation->name_en,
                'grade'                 => $primary_employee->grade->name,
                'phone'                 => $primary_employee->phone,
                'personal_email'        => $primary_employee->personal_email,
                'status'                => $primary_employee->status,
                'status_text'           => $primary_employee->status_text,
                'banks'                 => $primary_employee->banks,
            ];
        });

        unset($shop->primaryEmployees);

        return Response::ok($shop);
    }

    public function updateShop(array $data, string $id): JsonResponse
    {
        $shop = $this->findRecordById(Shop::class, $id);

        try {
            DB::transaction(function () use ($data, $shop) {
                $data['status'] = ShopConstants::STATUS[$data['status']];
                $data['is_primary'] = ShopConstants::IS_PRIMARY[$data['is_primary']];

                if ($data['is_primary'] == ShopConstants::IS_PRIMARY_YES) {
                    Shop::where('company_id', app('company_id'))
                        ->where('is_primary', 1)
                        ->where('id', '!=', $shop->id)
                        ->update(['is_primary' => 0]);
                }
                $shop->update($data);

                if (isset($data['pic_id'])) {
                    $pic = File::find($data['pic_id']);
                    if (!$pic) {
                        throw new NotFoundException('Pic file not found');
                    }
                    $this->deleteOriginFile($data['pic_id'], $shop->id, FileConstants::FILEABLE_TYPE_STORE_PICS);
                    $pic->update(['fileable_id' => $shop->id]);
                }
            });

            return Response::ok('Shop updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update shop', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update shop: ' . $e->getMessage());
        }
    }

    public function deleteShop(string $id): JsonResponse
    {
        $shop = $this->findRecordById(Shop::class, $id);

        $shop->delete();

        return Response::ok('Shop deleted successfully.');
    }

    public function archiveShop(array $data, string $id): JsonResponse
    {
        $shop = $this->findRecordById(Shop::class, $id);
        $data['status'] = ShopConstants::STATUS[$data['status']];

        $shop->update($data);

        return Response::ok('Shop archived successfully.');
    }
}
