<?php

namespace App\Services\App;

use App\Constants\Employee as EmployeeConstant;
use App\Models\Company;
use App\Models\Department;
use App\Helps\Response;
use Illuminate\Http\JsonResponse;

class CompanyService
{
    public function getStructure(): JsonResponse
    {
        // 取得語系
        $locale = app('locale');

        // 取得當前的 company_id
        $company_id = app('company_id');

        $company = Company::with(['employers' => function ($query) {
            $query->where('type', EmployeeConstant::TYPE_EMPLOYER)
                ->where('is_primary_employer', 1);
        }])->findOrFail($company_id);

        $primary_employer = $company->employers->first();

        // 取得當前公司的所有一級部門（parent_id 為 null 的部門）
        $departments = Department::with(['childrenDepartments', 'managerInfo.position', 'managerInfo.employeeAvatar'])
            ->where('company_id', $company_id)
            ->whereNull('parent_id')
            ->get();

        // 構建老闆層級結構
        $boss_structure = $this->transformBossData($primary_employer, $departments, $locale);

        return Response::ok($boss_structure);
    }

    private function transformBossData($employer, $departments, $locale = 'zh'): array
    {
        return [
            'id'       => $employer ? $employer->id : null,
            'name'     => null,
            'title'    => $locale === 'zh' ? '老闆' : 'Boss',
            'manager'  => $employer ? $locale === 'zh'
                ? "{$employer->last_name_zh}{$employer->first_name_zh}"
                : "{$employer->first_name_en} {$employer->last_name_en}" : null,
            'imageUrl' => $employer && $employer->employerAvatar ? $employer->employerAvatar->url : null,
            'children' => $this->transformDepartmentData($departments, $locale)
        ];
    }

    public function transformDepartmentData($departments, $locale = 'zh'): array
    {
        $result = [];

        foreach ($departments as $department) {
            $manager = $department->managerInfo;

            $result[] = [
                'id'       => $department->id,
                'name'     => $locale === 'zh' ? $department->name_zh : $department->name_en,
                'manager'  => $manager
                    ? ($locale === 'zh'
                        ? "{$manager->last_name_zh}{$manager->first_name_zh}"
                        : "{$manager->first_name_en} {$manager->last_name_en}")
                    : null,
                'imageUrl' => $manager && $manager->employeeAvatar ? $manager->employeeAvatar->url : null,
                'children' => $department->childrenDepartments->isNotEmpty()
                    ? $this->transformDepartmentData($department->childrenDepartments, $locale)
                    : []
            ];
        }

        return $result;
    }
}
