<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Constants\Shop;

class ShopRequest extends FormRequest
{
    public function rules(): array
    {
        $shop_id = $this->route('shop');
        $company_id = app('company_id');

        // 如果是 archive 路由，只驗證 status
        if ($this->route()->getName() === 'shops.archive') {
            return [
                'status' => ['required', Rule::in(Shop::STATUS_TEXT)]
            ];
        }

        // 其他路由和方法的驗證規則
        $rules = [
            'status'              => ['required', Rule::in(Shop::STATUS_TEXT)],
            'code'                => [
                'required',
                'max:30',
                Rule::unique('shops', 'code')
                    ->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    })
                    ->ignore($shop_id)
            ],
            'is_primary'          => ['required', Rule::in(Shop::IS_PRIMARY_TEXT)],
            'name_zh'             => 'required|string|max:60',
            'name_en'             => 'required|string|max:60',
            'address_zh'          => 'required|string|max:255',
            'address_en'          => 'required|string|max:255',
            'phone_country_code'  => 'required|string|max:10',
            'phone'               => 'required|string|max:20',
            'email'               => 'required|email',
            'start_business_time' => 'required|date_format:H:i',
            'end_business_time'   => 'required|date_format:H:i',
            'employee_id'         => 'required|exists:employees,id,deleted_at,NULL',
            'remarks'             => 'present|nullable|string|max:255',
        ];

        if ($this->isMethod('PUT')) {
            $rules['pic_id'] = 'sometimes|required|int';
        }

        return $rules;
    }
}
