<?php

namespace App\Services\Web;

use App\Constants\File;
use App\Constants\LeaveRecord as LeaveRecordConstants;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\LeaveRecord;
use App\Traits\FileTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LeaveRecordService
{
    use FileTrait;

    public function getLeaveRecords(array $filters, string $employeeId): JsonResponse
    {
        $leaveRecords = LeaveRecord::where('employee_id', $employeeId)
            ->when(isset($filters['type']), fn($query) => $query->where('type', LeaveRecordConstants::TYPE[$filters['type']]))
            ->when(isset($filters['status']), fn($query) => $query->where('status', LeaveRecordConstants::STATUS[$filters['status']]))
            ->with(['approval', 'holidayRule'])
            ->paginate(10);

        return Response::ok($leaveRecords);
    }

    public function createLeaveRecord(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            if (isset($data['file_ids'])) {
                $this->updateExtraFile($data['file_ids'], File::FILEABLE_TYPE_EMPLOYER_IDENTITY_FILE, $data['employee_id']);
            }

            LeaveRecord::create($data);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => 'Leave cecord created successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to create leave record', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create leave record');
        }
    }

    public function getLeaveRecord(string $id): JsonResponse
    {
        $leaveRecord = LeaveRecord::find($id);

        if (!$leaveRecord) {
            throw new NotFoundException('Leave record not found');
        }

        return Response::ok($leaveRecord);
    }

    public function updateLeaveRecord(array $data, string $id): JsonResponse
    {
        $leaveRecord = LeaveRecord::find($id);

        if (!$leaveRecord) {
            throw new NotFoundException('Leave record not found');
        }

        if ($data['status'] === $leaveRecord->status) {
            throw new NotFoundException("Leave record already {$data['status']}");
        }

        if (in_array($leaveRecord->status, [
            LeaveRecordConstants::STATUS_TEXT[LeaveRecordConstants::STATUS_UNAPPROVED],
            LeaveRecordConstants::STATUS_TEXT[LeaveRecordConstants::STATUS_CANCELED]
        ])) {
            throw new NotFoundException('Leave record status cannot be changed');
        }

        if (
            $data['status'] !== LeaveRecordConstants::STATUS_TEXT[LeaveRecordConstants::STATUS_CANCELED] &&
            $leaveRecord->status === LeaveRecordConstants::STATUS_TEXT[LeaveRecordConstants::STATUS_APPROVED]
        ) {
            throw new NotFoundException('Leave record already approved');
        }

        DB::beginTransaction();

        try {
            if ($data['status'] === LeaveRecordConstants::STATUS_TEXT[LeaveRecordConstants::STATUS_APPROVED]) {
                $data['approver_id'] = auth()->user()->id;
                $data['approved_at'] = now();
            }

            $leaveRecord->update($data);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Leave record updated successfully']);
        } catch (Exception $e) {
            DB::rollback();

            Log::error('Failed to update leave record', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update leave record');
        }
    }

    public function deleteLeaveRecord(string $id): JsonResponse
    {
        $leaveRecord = LeaveRecord::find($id);

        if (!$leaveRecord) {
            throw new NotFoundException('Leave record not found');
        }

        DB::beginTransaction();

        try {
            $leaveRecord->delete();

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Leave record deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete leave record', ['exception' => $e]);

            return Response::fail('Failed to delete leave record');
        }
    }
}
