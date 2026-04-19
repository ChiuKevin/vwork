<?php

namespace App\Services\Web;

use App\Constants\Department as DepartmentConstants;
use App\Helps\Response;
use App\Models\Department;
use App\Models\Employee;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class DepartmentService
{
    use FileTrait;
    use FindRecordTrait;

    public function getAllDepartments(): JsonResponse
    {
        $departments = Department::where([
            'company_id' => app('company_id'),
            'status'     => DepartmentConstants::STATUS_ACTIVE,
        ])->with([
            'parentDepartment',
            'childrenDepartments',
            'managerInfo',
            'employees',
        ])->get()
            ->map(function ($department) {
                return [
                    'id'                  => $department->id,
                    'status'              => $department->status,
                    'code'                => $department->code,
                    'is_independent'      => $department->is_independent,
                    'name'                => app('locale') === 'zh'
                        ? $department->name_zh
                        : $department->name_en,
                    'employees_count'     => $department->employees->count(),
                    'parent'              => $department->parentDepartment
                        ? (app('locale') === 'zh'
                            ? $department->parentDepartment->name_zh
                            : $department->parentDepartment->name_en)
                        : null,
                    'children'            => $department->childrenDepartments && $department->childrenDepartments->isNotEmpty()
                        ? $department->childrenDepartments->map(function ($child) {
                            return app('locale') === 'zh'
                                ? $child->name_zh
                                : $child->name_en;
                        })->all()
                        : null,
                    'manager'             => [
                        'id'     => $department->managerInfo ? $department->managerInfo->id : null,
                        'code'   => $department->managerInfo ? $department->managerInfo->code : null,
                        'name'   => $department->managerInfo ? app('locale') === 'zh'
                            ? "{$department->managerInfo->last_name_zh}{$department->managerInfo->first_name_zh}"
                            : "{$department->managerInfo->first_name_en} {$department->managerInfo->last_name_en}"
                            : null,
                        'avatar' => $department->managerInfo ? $department->managerInfo->employeeAvatar : null,
                    ],
                    'status_text'         => $department->status_text,
                    'is_independent_text' => $department->is_independent_text,
                ];
            });

        return Response::ok($departments);
    }

    public function createDepartment(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                $is_independent = DepartmentConstants::IS_INDEPENDENT[$data['is_independent']];

                if ($is_independent === 1) {
                    $data['parent_id'] = null;
                }

                if (!empty($data['parent_id'])) {
                    $parent_department = Department::find($data['parent_id']);

                    // 檢查父部門的 company_id 是否與當前一致
                    if ($parent_department->company_id != app('company_id')) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'The selected parent department must not be the same company.'
                        ]);
                    }

                    // 檢查父部門的 is_independent 屬性是否為 1
                    if ($parent_department->is_independent == DepartmentConstants::IS_INDEPENDENT_YES) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'The selected parent department must not be independent.'
                        ]);
                    }
                }

                $data['is_independent'] = DepartmentConstants::IS_INDEPENDENT[$data['is_independent']];

                Department::create($data);
            });

            return Response::ok('Department created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create department', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create department: ' . $e->getMessage());
        }
    }

    public function getDepartmentById(string $id): JsonResponse
    {
        $department = $this->findRecordById(Department::class, $id)
            ->load(['parentDepartment', 'managerInfo'])
            ->makeHidden(['parentDepartment', 'managerInfo']);

        $department['parent'] = $department->parentDepartment
            ? (app('locale') === 'zh'
                ? $department->parentDepartment->name_zh
                : $department->parentDepartment->name_en)
            : null;

        $department['manager'] = $department->managerInfo
            ? (app('locale') === 'zh'
                ? "{$department->managerInfo->last_name_zh}{$department->managerInfo->first_name_zh}"
                : "{$department->managerInfo->first_name_en} {$department->managerInfo->last_name_en}")
            : null;

        $department['available_managers'] = Employee::whereHas('workDetail', function ($query) use ($department) {
            $query->where(['department_id' => $department->id]);
        })->get()->map(function ($employee) {
            return [
                'id'   => $employee->id,
                'name' => app('locale') === 'zh'
                    ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                    : "{$employee->first_name_en} {$employee->last_name_en}",
            ];
        });

        $department['available_parents'] = Department::where([
            'company_id'     => app('company_id'),
            'is_independent' => DepartmentConstants::IS_INDEPENDENT_NO,
        ])->get()->map(function ($dept) {
            return [
                'id'   => $dept->id,
                'name' => app('locale') === 'zh' ? $dept->name_zh : $dept->name_en,
            ];
        });

        return Response::ok($department);
    }

    public function updateDepartmentById(array $data, string $id): JsonResponse
    {
        $department = $this->findRecordById(Department::class, $id);

        try {
            DB::transaction(function () use ($data, $department) {
                $is_independent = DepartmentConstants::IS_INDEPENDENT[$data['is_independent']];

                // 如果設置為獨立部門，檢查其他部門是否將此部門作為父部門
                if ($is_independent && $department->is_independent != $is_independent) {
                    // 查找所有將此部門作為 `parent_id` 的其他部門
                    $subordinate_departments = Department::where('parent_id', $department->id)->exists();

                    if ($subordinate_departments) {
                        throw new Exception("This department cannot be set as independent because other departments have it as their parent.");
                    }

                    // 如果成功設置為獨立部門，將 `parent_id` 設為 `null`
                    $data['parent_id'] = null;
                }

                if (!empty($data['parent_id'])) {
                    $parent_department = Department::find($data['parent_id']);

                    // 檢查父部門的 company_id 是否與當前一致
                    if ($parent_department->company_id != app('company_id')) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'The selected parent department must not be the same company.'
                        ]);
                    }

                    // 檢查父部門的 is_independent 屬性是否為 1
                    if ($parent_department->is_independent == DepartmentConstants::IS_INDEPENDENT_YES) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'The selected parent department must not be independent.'
                        ]);
                    }
                }

                $data['is_independent'] = DepartmentConstants::IS_INDEPENDENT[$data['is_independent']];

                $department->update($data);
            });

            return Response::ok('Department updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update department', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update department: ' . $e->getMessage());
        }
    }

    public function deleteDepartment(string $id): JsonResponse
    {
        $department = $this->findRecordById(Department::class, $id);

        try {
            // 檢查其他部門是否將此部門作為父部門
            if ($department->is_independent === DepartmentConstants::IS_INDEPENDENT_TEXT[DepartmentConstants::IS_INDEPENDENT_NO]) {
                // 查找所有將此部門作為 `parent_id` 的其他部門
                $subordinate_departments = Department::where('parent_id', $department->id)->exists();

                if ($subordinate_departments) {
                    throw new Exception("This department cannot be set as independent because other departments have it as their parent.");
                }
            }
            $department->delete();

            return Response::ok('Department deleted successfully.');
        } catch (Exception $e) {
            Log::error('Failed to delete department', ['exception' => $e]);

            return Response::fail('Failed to delete department: ' . $e->getMessage());
        }
    }

    public function archiveDepartment(array $data, string $id): JsonResponse
    {
        $department = $this->findRecordById(Department::class, $id);
        $data['status'] = DepartmentConstants::STATUS[$data['status']];

        try {
            // 檢查其他部門是否將此部門作為父部門
            if ($department->is_independent === DepartmentConstants::IS_INDEPENDENT_TEXT[DepartmentConstants::IS_INDEPENDENT_NO]) {
                // 查找所有將此部門作為 `parent_id` 的其他部門
                $subordinate_departments = Department::where('parent_id', $department->id)->exists();

                if ($subordinate_departments) {
                    throw new Exception("This department cannot be set as independent because other departments have it as their parent.");
                }
            }
            $department->update($data);

            return Response::ok('Department archived successfully.');
        } catch (Exception $e) {
            Log::error('Failed to archive department', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to archive department: ' . $e->getMessage());
        }
    }

    public function getDepartmentBrief($id): JsonResponse
    {
        $locale = app('locale');

        $department = $this->findRecordById(Department::class, $id);

        $manager_name = $department->managerInfo ? ($locale === 'zh'
            ? "{$department->managerInfo->last_name_zh}{$department->managerInfo->first_name_zh}"
            : "{$department->managerInfo->first_name_en} {$department->managerInfo->last_name_en}")
            : null;

        $shops = $department->employees->map(function ($employee) use ($locale) {
            if ($employee->primaryWorkLocation) {
                return $locale === 'zh' ? $employee->primaryWorkLocation->name_zh : $employee->primaryWorkLocation->name_en;
            }
            return null;
        })->filter()->unique()->values();

        $shop_names = $shops->implode(' ');

        $status_strings = $department->employeeWorkDetails->map(function ($work_detail) use ($locale) {
            return __("translations.shift_rule.employment_mode.{$work_detail->employment_mode}", [], $locale);
        })->unique()->implode(' ');

        $positions = $department->employees->groupBy(function ($employee) use ($locale) {
            return $employee->position ? ($locale === 'zh' ? $employee->position->name_zh : $employee->position->name_en) : null;
        })->map->count();

        $position_count = count($positions);

        $employee_count = $department->employees->count();

        return Response::ok([
            'id'               => $department->id,
            'code'             => $department->code,
            'name_zh'          => $department->name_zh,
            'name_en'          => $department->name_en,
            'shops'            => $shop_names,
            'business_day'     => $locale === 'zh' ? '星期一至日' : 'Monday to Sunday',
            'employment_modes' => $status_strings,
            'manager'          => $manager_name,
            'employee_count'   => $employee_count,
            'position_count'   => $position_count,
            'positions'        => $positions,
        ]);
    }

    public function getStructure($department_id): JsonResponse
    {
        // 取得語系
        $locale = app('locale');

        // 查找指定的部門並載入相關關聯
        $department = Department::with(['childrenDepartments', 'managerInfo.position', 'managerInfo.employeeAvatar', 'managerInfo.workDetail.grade'])
            ->findOrFail($department_id);

        // 將部門架構轉換為結構圖，不包含老闆層級
        $department_structure = $this->transformDepartmentData([$department], $locale);

        $top_level_structure = $department_structure[0] ?? [];

        return Response::ok($top_level_structure);
    }

    public function transformDepartmentData($departments, $locale = 'zh'): array
    {
        $result = [];

        foreach ($departments as $department) {
            $manager = $department->managerInfo;

            $result[] = [
                'id'       => $department->id,
                'name'     => $locale === 'zh' ? $department->name_zh : $department->name_en,
                'title'    => $manager && $manager->position
                    ? ($locale === 'zh' ? $manager->position->name_zh : $manager->position->name_en)
                    : null,
                'manager'  => $manager
                    ? ($locale === 'zh'
                        ? "{$manager->last_name_zh}{$manager->first_name_zh}"
                        : "{$manager->first_name_en} {$manager->last_name_en}")
                    : null,
                'grade'    => $manager && $manager->workDetail && $manager->workDetail->grade
                    ? $manager->workDetail->grade->name : null,
                'imageUrl' => $manager && $manager->employeeAvatar ? $manager->employeeAvatar->url : null,
                'children' => $department->childrenDepartments->isNotEmpty()
                    ? $this->transformDepartmentData($department->childrenDepartments, $locale)
                    : []
            ];
        }

        return $result;
    }

    public function getDepartmentEmployees(string $id): JsonResponse
    {
        $department = $this->findRecordById(Department::class, $id);

        $department_employees = $department->employees->map(function ($employee) {
            return [
                'id'                    => $employee->id,
                'name'                  => app('locale') === 'zh'
                    ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                    : "{$employee->first_name_en} {$employee->last_name_en}",
                'code'                  => $employee->code,
                'avatar'                => $employee->employeeAvatar,
                'position'              => app('locale') === 'zh'
                    ? $employee->position->name_zh
                    : $employee->position->name_en,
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

    public function getDepartmentPositions(string $id): JsonResponse
    {
        $locale = app('locale');

        // 取得部門資料並載入員工及其職位和主要工作地點
        $department = $this->findRecordById(Department::class, $id);

        $department->load([
            'employees.position',
            'employees.primaryWorkLocation' // 載入主要工作地點的關聯
        ]);

        // 提取部門下所有職位，並根據工作地點分組
        $positions = $department->employees
            ->groupBy('position.id') // 根據職位 ID 分組
            ->flatMap(function ($employees) use ($locale) {
                // 取得職位資訊
                $position = $employees->first()->position;
                $position_name = $locale === 'zh' ? $position->name_zh : $position->name_en;
                $position_code = $position->code;

                // 根據主要工作地點進行分組，並展開為單獨的項目
                return $employees
                    ->groupBy(function ($employee) use ($locale) {
                        // 確保 primaryWorkLocation 存在，並根據 locale 選擇名稱
                        $location = $employee->primaryWorkLocation;
                        return $location ? ($locale === 'zh' ? $location->name_zh : $location->name_en) : '未知地點';
                    })
                    ->map(function ($groupedEmployees, $location) use ($position_name, $position_code, $locale) {
                        // 確保每個位置返回完整的員工列表和計數
                        return [
                            'position_name'  => $position_name,
                            'position_code'  => $position_code,
                            'work_location'  => $location,
                            'employee_count' => $groupedEmployees->count(),
                            'employees'      => $groupedEmployees->map(function ($employee) use ($locale) {
                                $employee_name = $locale === 'zh'
                                    ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                                    : "{$employee->first_name_en} {$employee->last_name_en}";

                                return [
                                    'id'     => $employee->id,
                                    'name'   => $employee_name,
                                    'avatar' => $employee->employeeAvatar,
                                ];
                            })->values(),
                        ];
                    })->values();
            })
            ->values(); // 重置索引

        return Response::ok($positions);
    }
}
