<?php

namespace App\Services\Web;

use App\Constants\ShiftRule;
use App\Helps\Response;
use App\Models\Grade;
use App\Models\Position;
use App\Models\Shop;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PositionService
{
    use FileTrait;
    use FindRecordTrait;

    public function getAllPositions(): JsonResponse
    {
        $company_id = app('company_id');
        $locale = app('locale');

        // 獲取所有職位
        $positions = Position::with([
            'employees.primaryWorkLocation',
            'employees.workDetail'
        ])
            ->where('company_id', $company_id)
            ->get();

        // 獲取所有有效店鋪數量
        $total_shops = Shop::where([
            'company_id' => $company_id,
            'status'     => 1
        ])->count();

        // 遍歷職位並生成數據
        $result = $positions->flatMap(function ($position) use ($locale, $total_shops) {
            // 分組員工，基於 grade_id
            $grouped_employees = $position->employees->groupBy(function ($employee) {
                return $employee->workDetail->grade_id;
            });

            // 如果職位沒有員工，返回一筆默認數據
            if ($grouped_employees->isEmpty()) {
                return [[
                    'position_id'      => $position->id,
                    'position_name'    => $locale === 'zh' ? $position->name_zh : $position->name_en,
                    'position_code'    => $position->code,
                    'grade'            => null, // 無員工則無對應級別
                    'employment_modes' => [],   // 無員工則無受雇模式
                    'employee_count'   => 0,    // 員工數量為 0
                    'shop_count'       => '0 / ' . $total_shops // 無店鋪數據
                ]];
            }

            // 處理有員工的情況
            return $grouped_employees->map(function ($employees) use ($position, $locale, $total_shops) {
                $employee_count = $employees->count();

                $employment_modes = $employees->pluck('workDetail.employment_mode')
                    ->unique()
                    ->map(function ($mode) {
                        return __("translations.shift_rule.employment_mode.{$mode}");
                    })
                    ->values();

                $shop_ids = $employees->pluck('primaryWorkLocation.id')->unique()->filter();

                return [
                    'position_id'      => $position->id,
                    'position_name'    => $locale === 'zh' ? $position->name_zh : $position->name_en,
                    'position_code'    => $position->code,
                    'grade'            => $employees->first()->workDetail->grade->name ?? 'Unknown',
                    'employment_modes' => $employment_modes,
                    'employee_count'   => $employee_count,
                    'shop_count'       => $shop_ids->count() . ' / ' . $total_shops
                ];
            })->values();
        });

        return Response::ok($result);
    }

    public function createPosition(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                Position::create($data);
            });

            return Response::ok('Position created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create position', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create position: ' . $e->getMessage());
        }
    }

    public function getPositionById(string $id): JsonResponse
    {
        $position = $this->findRecordById(Position::class, $id, false)
            ->makeHidden(['company_id']);

        return Response::ok($position);
    }

    public function updatePositionById(array $data, string $id): JsonResponse
    {
        $position = $this->findRecordById(Position::class, $id, false);

        try {
            DB::transaction(function () use ($data, $position) {
                $position->update($data);
            });

            return Response::ok('Position updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update position', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update position: ' . $e->getMessage());
        }
    }

    public function deletePosition(string $id): JsonResponse
    {

    }

    public function getPositionBrief(string $id): JsonResponse
    {
        $locale = app('locale');
        $name_field = $locale === 'zh' ? 'name_zh' : 'name_en';

        $position = $this->findRecordById(Position::class, $id, false)
            ->load([
                'employees',
                'employees.primaryWorkLocation',
                'employees.workDetail',
            ]);

        $possible_work_locations = Shop::where([
            'company_id' => app('company_id'),
            'status'     => 1
        ])
            ->pluck($name_field)
            ->toArray();

        $possible_employment_modes = ShiftRule::getEmploymentModeOptions();

        $work_location_distribution = array_fill_keys($possible_work_locations, 0);
        $employment_mode_distribution = array_fill_keys($possible_employment_modes, 0);
        $total_employees = 0;

        foreach ($position->employees as $employee) {
            if ($employee->workDetail) {
                $location_name = $employee->primaryWorkLocation->{$name_field} ?? '未知地點';
                if (array_key_exists($location_name, $work_location_distribution)) {
                    $work_location_distribution[$location_name]++;
                }

                $employment_mode = $employee->workDetail->employment_mode_text ?? '未知模式';
                if (array_key_exists($employment_mode, $employment_mode_distribution)) {
                    $employment_mode_distribution[$employment_mode]++;
                }

                $total_employees++;
            }
        }

        $work_location_distribution = collect($work_location_distribution)->map(function ($count, $location) use ($total_employees) {
            return [
                'location' => $location,
                'count'    => $count
            ];
        })->values();

        $employment_mode_distribution = collect($employment_mode_distribution)->map(function ($count, $mode) use ($total_employees) {
            return [
                'mode'       => $mode,
                'count'      => $count,
                'percentage' => $total_employees ? round(($count / $total_employees) * 100, 2) . '%' : 0 . '%'
            ];
        })->values();

        return Response::ok([
            'position_id'           => $id,
            'employee_count'        => $total_employees,
            'work_locations'        => $work_location_distribution,
            'employment_mode_count' => $employment_mode_distribution->count(),
            'employment_modes'      => $employment_mode_distribution,
        ]);
    }

    public function getPositionEmployees(string $id): JsonResponse
    {
        $position = $this->findRecordById(Position::class, $id, false);

        $employees = $position->employees()
            ->with(['workDetail', 'primaryWorkLocation', 'department'])
            ->get();

        $department_employees = $employees->map(function ($employee) {
            return [
                'id'                    => $employee->id,
                'name'                  => app('locale') === 'zh'
                    ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                    : "{$employee->first_name_en} {$employee->last_name_en}",
                'code'                  => $employee->code,
                'avatar'                => $employee->employeeAvatar,
                'department'            => app('locale') === 'zh'
                    ? $employee->department->name_zh
                    : $employee->department->name_en,
                'employment_mode'       => __('translations.shift_rule.employment_mode.' . $employee->workDetail->employment_mode),
                'primary_work_location' => $employee->primaryWorkLocation ? (app('locale') === 'zh'
                    ? $employee->primaryWorkLocation->name_zh
                    : $employee->primaryWorkLocation->name_en)
                    : null,
                'grade'                 => $employee->grade->name,
                'phone'                 => $employee->phone,
                'personal_email'        => $employee->personal_email,
                'status'                => $employee->status,
                'status_text'           => $employee->status_text,
            ];
        });

        return Response::ok($department_employees);
    }
}
