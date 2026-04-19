<?php

namespace App\Http\Controllers\Web;

use App\Constants\Constants;
use App\Constants\SalaryType as SalaryTypeConstant;
use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRule;
use App\Models\Department;
use App\Models\ExpenseType;
use App\Models\Grade;
use App\Models\LeaveRule;
use App\Models\Position;
use App\Models\SalaryRule;
use App\Models\SalaryType;
use App\Models\ShiftTime;
use App\Models\Shop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SystemController extends Controller
{

    public function constants()
    {
        return Response::ok([
            'message' => 'Welcome to the system controller'
        ]);
    }

    /**
     * 取得 Constants 目前的版本號
     *
     * @return string
     */
    public function getVersion()
    {
        return Response::ok(Constants::version);
    }

    /**
     * 取得目前 App 的版本號
     *
     * @param $platform
     *
     * @return string
     */
    public function getAppVersion($platform = 'ios')
    {
        //todo
        if ($platform !== 'ios') {
            $platform = 'android';
        }

        return Response::ok(Constants::appVersion[$platform]);
    }

    /**
     * 取得目前是否為維護模式
     *
     * @return string
     */
    public function getMaintainStatus()
    {
        return $this->success(['maintain' => 'no', 'content' => '2021/11/10 16:50']);
    }

    /**
     * 取得目前 App 的版本號
     *
     * @return string
     */
    public function getAppMarketInfo()
    {
        return $this->success(Constants::appMarketInfo);
    }

    /**
     * getBackendSchema
     * 取得 Backend 的 Constants
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getBackendSchema(Request $request): JsonResponse
    {
        $version = (isset($request->version)) ? $request->version : 0;

        $name_field = app('locale') === 'zh' ? 'name_zh' : 'name_en';

        $schemas['option'] = Constants::getWebConstants();

        $schemas['option']['allowance']['type'] = SalaryType::where([
            'category'           => \App\Constants\SalaryType::CATEGORY_BASIC,
            'calculation_method' => \App\Constants\SalaryType::CALCULATION_METHOD_WITH_LIMIT
        ])
            ->where('company_id', app('company_id'))
            ->pluck('name', 'id')
            ->toArray();

        $schemas['option']['employee_work_detail']['grade'] = Grade::where('company_id', app('company_id'))
            ->pluck('name', 'id')
            ->toArray();

        $schemas['option']['employee_work_detail']['department'] = Department::where([
            'company_id' => app('company_id'),
            'status'     => 1
        ])
            ->pluck($name_field, 'id')
            ->toArray();

        $schemas['option']['employee_work_detail']['position'] = Position::where('company_id', app('company_id'))
            ->pluck($name_field, 'id')
            ->toArray();

        $schemas['option']['salary_rule'] = SalaryRule::where([
            'company_id' => app('company_id')
        ])
            ->pluck('name', 'id')
            ->toArray();

        $schemas['option']['attendance_rule']['rule'] = AttendanceRule::where([
            'company_id' => app('company_id'),
            'status'     => 1
        ])
            ->pluck('rule_name', 'id')
            ->toArray();

        $schemas['option']['leave_rule'] = LeaveRule::where([
            'company_id' => app('company_id'),
        ])
            ->pluck('rule_name', 'id')
            ->toArray();

        $schemas['option']['shop'] = Shop::where([
            'company_id' => app('company_id'),
            'status'     => 1
        ])
            ->pluck($name_field, 'id')
            ->toArray();

        $schemas['option']['shift_time'] = ShiftTime::where([
            'company_id' => app('company_id')
        ])
            ->pluck('name', 'id')
            ->toArray();

        $salary_types_raw = SalaryType::where([
            'company_id' => app('company_id'),
        ])->get();

        $valid_categories = ['basic', 'bonus', 'deduct'];
        $valid_natures = ['statutory', 'custom'];

        foreach ($salary_types_raw as $salary_type_raw) {
            $nature = $salary_type_raw->nature;
            $category = $salary_type_raw->category;

            if (in_array($nature, $valid_natures) && in_array($category, $valid_categories)) {
                $schemas['option']['salary_type']["{$nature}_salary_types"][$category][$salary_type_raw->id] = $salary_type_raw->name;
            }
        }

        $schemas['option']['expense']['type'] = ExpenseType::where([
            'company_id' => app('company_id')
        ])
            ->pluck('name', 'id')
            ->toArray();

        $schemas['option']['salary_adjustment']['type'] = [
            'basic_salary_add'    => '基本薪金(增加)',
            'basic_salary_deduct' => '基本薪金(減少)'
        ];

        $salary_adjustment_types = SalaryType::where([
            'company_id' => app('company_id'),
        ])
            ->whereNot(function ($query) {
                $query->where('category', SalaryTypeConstant::CATEGORY['basic'])
                    ->where('calculation_method', SalaryTypeConstant::CALCULATION_METHOD['with_limit'])
                    ->orWhere('code', 'basic_salary');
            })
            ->where('additional_qualification', '!=', SalaryTypeConstant::ADDITIONAL_QUALIFICATION['attendance_performance'])
            ->where('calculation_method', '!=', SalaryTypeConstant::CALCULATION_METHOD['income_related'])
            ->get();

        foreach ($salary_adjustment_types as $type) {
            $schemas['option']['salary_adjustment']['type'][$type->code] = $type->name;
        }

        $schemas['version'] = Constants::version;
        // todo 測試階段暫時關掉 constants 的版本判斷
        //        $data               = ($schemas['version'] > $version) ? $schemas : [];
        $data = $schemas;

        return Response::ok($data);
    }
}
