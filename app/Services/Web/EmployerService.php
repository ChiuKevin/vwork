<?php

namespace App\Services\Web;

use App\Constants\Employee as EmployeeConstants;
use App\Constants\File as FileConstants;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\Employee;
use App\Models\EmployeeEmergencyContact;
use App\Models\File;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployerService
{
    use FileTrait;
    use FindRecordTrait;

    protected EmployeeService $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function getEmployers(): JsonResponse
    {
        $employers = Employee::where([
            'company_id' => app('company_id'),
            'type'       => EmployeeConstants::TYPE_EMPLOYER,
            'status'     => EmployeeConstants::STATUS_ACTIVE,
        ])->with([
            'employerAvatar',
            'employerIdentityFiles',
            'employerFiles',
            'emergencyContacts',
            'workDetail',
            'workDetail.salaryRule',
            'banks'
        ])->get()
            ->map(function ($employer) {
                $employer->avatar = $employer->employerAvatar;
                $employer->identity_files = $employer->employerIdentityFiles;
                $employer->files = $employer->employerFiles;
                return $employer;
            })
            ->makeHidden(['employerAvatar', 'employerIdentityFiles', 'employerFiles']);

        return Response::ok($employers);
    }

    public function createEmployer(array $data): JsonResponse
    {
        return Response::ok();
    }

    public function getEmployer(string $id): JsonResponse
    {
        $employer = $this->findRecordById(Employee::class, $id, true, ['type' => EmployeeConstants::TYPE_EMPLOYER]);

        return Response::ok($employer, JsonResponse::HTTP_OK, ['message' => 'Employer retrieved successfully.']);
    }

    public function updateEmployer(array $data, string $id)
    {
        $employer = $this->findRecordById(Employee::class, $id, true, ['type' => EmployeeConstants::TYPE_EMPLOYER]);

        if (isset($data['pic_id'])) {
            $pic = File::find($data['pic_id']);
            if (!$pic) {
                throw new NotFoundException('Pic not found');
            }
        }

        DB::beginTransaction();

        try {
            $data['gender'] = EmployeeConstants::GENDER[$data['gender']];
            $data['salutation'] = EmployeeConstants::SALUTATION[$data['salutation']];
            $data['birth_place'] = EmployeeConstants::BIRTH_PLACE[$data['birth_place']];
            $data['identity'] = EmployeeConstants::IDENTITY[$data['identity']];
            $data['marital_status'] = EmployeeConstants::MARITAL_STATUS[$data['marital_status']];
            if (isset($data['spouse_identity'])) {
                $data['spouse_identity'] = EmployeeConstants::IDENTITY[$data['spouse_identity']];
            }

            $employer->update($data);

            if (isset($data['identity_file_ids'])) {
                $this->updateExtraFile($data['identity_file_ids'], FileConstants::FILEABLE_TYPE_EMPLOYER_IDENTITY_FILE, $id);
            }

            if (isset($data['file_ids'])) {
                $this->updateExtraFile($data['file_ids'], FileConstants::FILEABLE_TYPE_EMPLOYER_FILE, $id);
            }

            $this->employeeService->updateExtraData([
                'model'        => new EmployeeEmergencyContact(),
                'targetName'   => 'emergencyContent',
                'data'         => $data['emergency_contacts'],
                'employeeType' => EmployeeConstants::TYPE_EMPLOYER,
                'employeeId'   => $id,
            ]);

            // 更新大頭照
            if (isset($data['pic_id'])) {
                $this->deleteOriginFile($data['pic_id'], $id, FileConstants::FILEABLE_TYPE_EMPLOYER_PICS);
                $pic->update([
                    'fileable_id' => $id
                ]);
            }

            DB::commit();

            return Response::ok('Employer updated successfully');
        } catch (Exception $e) {
            DB::rollback();

            Log::error('Failed to update employer', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update employer');
        }
    }

    public function deleteEmployer(string $id): JsonResponse
    {
        $employer = $this->findRecordById(Employee::class, $id, true, ['type' => EmployeeConstants::TYPE_EMPLOYER]);

        DB::beginTransaction();

        try {
            $employer->delete();

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Employer deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete employer', ['exception' => $e]);

            return Response::fail('Failed to delete employer');
        }
    }
}
