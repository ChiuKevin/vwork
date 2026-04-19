<?php

namespace App\Http\Controllers\App;

use App\Constants\Constants;
use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\ManualAttendanceRequest;
use App\Models\Department;
use App\Models\ExpenseType;
use App\Models\SalaryType;
use App\Models\Shop;
use App\Services\Web\UserService;
use Illuminate\Http\JsonResponse;

class SystemController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function manualAttendance(ManualAttendanceRequest $request): JsonResponse
    {
        $request->validated();
        $result = $this->userService->saveManualAttendance($request->all());
        return Response::ok(null, JsonResponse::HTTP_OK, ['data' => $result['message']]);
    }

    public function getDashboardInfos($employeeId)
    {
        $result = $this->userService->getTodayShiftsBySelf($employeeId);
        return Response::ok(null, JsonResponse::HTTP_OK, ['data' => $result]);
    }

    public function getConstants(): JsonResponse
    {

        $name_field = app('locale') === 'zh' ? 'name_zh' : 'name_en';

        $schemas['option'] = Constants::getAppConstants();

        $schemas['option']['department'] = Department::where([
            'company_id' => app('company_id'),
            'status'     => 1
        ])
            ->pluck($name_field, 'id')
            ->toArray();

        $schemas['option']['shop'] = Shop::where([
            'company_id' => app('company_id'),
            'status'     => 1
        ])
            ->pluck($name_field, 'id')
            ->toArray();

        $schemas['option']['expense']['type'] = ExpenseType::where([
            'company_id' => app('company_id')
        ])
            ->pluck('name', 'id')
            ->toArray();

        $salary_adjustment_types = SalaryType::where([
            'company_id' => app('company_id'),
        ])->get();

        foreach ($salary_adjustment_types as $type) {
            $schemas['option']['salary']['type'][$type->code] = $type->name;
        }

        return Response::ok($schemas);
    }

    public function getGuestConstants()
    {
        try {
            $constants = [
                'key1' => 'value1',
                'key2' => 'value2',
            ];

            return Response::ok($constants, 200, ['message' => 'Constants retrieved successfully']);
        } catch (\Exception $e) {
            return Response::fail(null, 500, ['message' => 'An error occurred while retrieving the constants']);
        }
    }

    public function getMaintenanceStatus()
    {
        try {
            $data = [
                'is_maintenance' => false, // 這裡應該是從某個設定或數據庫中獲取的值
            ];

            return Response::ok($data, 200, ['message' => 'Maintenance status retrieved successfully']);
        } catch (\Exception $e) {
            return Response::fail(null, 500, ['message' => 'An error occurred while retrieving the maintenance status']);
        }
    }

    public function getAppVersions()
    {
        try {
            $data = [
                'ios'     => '1.0.0',
                'android' => '1.0.0',
            ];

            return Response::ok($data, 200, ['message' => 'App versions retrieved successfully']);
        } catch (\Exception $e) {
            return Response::fail(null, 500, ['message' => 'An error occurred while retrieving the app versions']);
        }
    }

    public function getAppMarketInfo()
    {
        try {
            $data = [
                'ios'     => 'https://appstore.com/appid',
                'android' => 'https://playstore.com/appid',
            ];

            return Response::ok($data, 200, ['message' => 'App market info retrieved successfully']);
        } catch (\Exception $e) {
            return Response::fail(null, 500, ['message' => 'An error occurred while retrieving the app market info']);
        }
    }
}
