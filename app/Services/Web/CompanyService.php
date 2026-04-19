<?php

namespace App\Services\Web;

use App\Constants\Employee as EmployeeConstant;
use App\Models\Company;
use App\Models\Department;
use App\Models\File;
use App\Constants\File as FileConstants;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Traits\FileTrait;
use Illuminate\Support\Collection;

class CompanyService
{
    use FileTrait;

    public function getCompanies(): JsonResponse
    {
        $companies = Company::all();
        return Response::ok($companies);
    }

    public function createCompany(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $company = Company::create($data);

            DB::commit();

            return Response::ok($company, JsonResponse::HTTP_CREATED, ['message' => 'Company created successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to create company', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create company');
        }
    }

    public function getCompany(string $id): JsonResponse
    {
        $company = Company::with([
//            'employees.banks',
//            'employees.emergencyContacts',
//            'employees.workDetail',
//            'employees.workLocations',
//            'employers.banks',
//            'employers.emergencyContacts',
//            'employers.workDetail',
//            'employers.workDetail.salaryRule',
//            'employers.employerAvatar',
//            'employees.employeeAvatar',
//            'employers.employerIdentityFiles',
//            'employees.employeeIdentityFiles',
//            'employers.employerFiles',
//            'employees.employeeFiles',
//            'departments',
//            'grades',
//            'positions',
//            'shops',
//            'shops.employee',
//            'banks',
//            'banks.bankFile',
            'logo',
            'stamp',
            'signature',
        ])->find($id);

        if (!$company) {
            throw new NotFoundException('Company not found');
        }

//        $company->employers = $this->mapAttributes($company->employers, 'employer');
//        $company->employees = $this->mapAttributes($company->employees, 'employee');

        return Response::ok($company);
    }

    private function mapAttributes(Collection $people, string $type): Collection
    {
        return $people->map(function ($person) use ($type) {
            $avatarKey = "{$type}Avatar";
            $identityFilesKey = "{$type}IdentityFiles";
            $filesKey = "{$type}Files";

            $person->avatar = $person->$avatarKey;
            $person->identity_files = $person->$identityFilesKey;
            $person->files = $person->$filesKey;

            unset($person->$avatarKey, $person->$identityFilesKey, $person->$filesKey);

            return $person;
        });
    }

    public function updateCompany(array $data, string $id): JsonResponse
    {
        $company = Company::find($id);

        if (!$company) {
            throw new NotFoundException('Company not found');
        }

        if (isset($data['logo_id'])) {
            $logo = File::find($data['logo_id']);
            if (!$logo) {
                throw new NotFoundException('logo file not found');
            }
        }

        if (isset($data['stamp_id'])) {
            $stamp = File::find($data['stamp_id']);
            if (!$stamp) {
                throw new NotFoundException('Stamp file not found');
            }
        }

        if (isset($data['signature_id'])) {
            $signature = File::find($data['signature_id']);
            if (!$signature) {
                throw new NotFoundException('Signature file not found');
            }
        }

        DB::beginTransaction();

        try {
            $company->update($data);

            if (isset($data['logo_id'])) {
                $this->deleteOriginFile($data['logo_id'], $id, FileConstants::FILEABLE_TYPE_COMPANY_LOGO);
                $logo->update([
                    'fileable_id' => $id
                ]);
            }

            if (isset($data['stamp_id'])) {
                $this->deleteOriginFile($data['stamp_id'], $id, FileConstants::FILEABLE_TYPE_COMPANY_STAMP);
                $stamp->update([
                    'fileable_id' => $id
                ]);
            }

            if (isset($data['signature_id'])) {
                $this->deleteOriginFile($data['signature_id'], $id, FileConstants::FILEABLE_TYPE_COMPANY_SIGNATURE);
                $signature->update([
                    'fileable_id' => $id
                ]);
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Company updated successfully']);
        } catch (Exception $e) {
            DB::rollback();

            Log::error('Failed to update company', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update company');
        }
    }

    public function deleteCompany(string $id): JsonResponse
    {
        $company = Company::find($id);

        if (!$company) {
            throw new NotFoundException('Company not found');
        }

        DB::beginTransaction();

        try {
            $company->delete();

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Company deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete company', ['exception' => $e]);

            return Response::fail('Failed to delete company');
        }
    }

    public function getCompanyBrief(string $id): JsonResponse
    {
        $company = Company::with(['logo',])->find($id);

        if (!$company) {
            throw new NotFoundException('Company not found');
        }

        $company_address = (app('locale') === 'zh') ? $company->address_zh : $company->address_en;

        $employer = $company->employers()->where('is_primary_employer', 1)->first();
        if ($employer) {
            $employer_name = (app('locale') === 'zh')
                ? "{$employer->last_name_zh}{$employer->first_name_zh}"
                : "{$employer->first_name_en} {$employer->last_name_en}";
        } else {
            $employer_name = null;
        }

        $employees_count = $company->employees()->count();

        return Response::ok([
            'logo'            => $company->logo,
            'name_zh'         => $company->name_zh,
            'name_en'         => $company->name_en,
            'address'         => $company_address,
            'employees_count' => $employees_count,
            'employer'        => [
                'id'   => $employer?->id,
                'name' => $employer_name,
            ],
        ]);
    }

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
                'title'    => $manager && $manager->position
                    ? ($locale === 'zh' ? $manager->position->name_zh : $manager->position->name_en)
                    : null,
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
