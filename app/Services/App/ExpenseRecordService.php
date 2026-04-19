<?php

namespace App\Services\App;

use App\Constants\Approval as ApprovalConstant;
use App\Constants\File as FileConstants;
use App\Helps\Response;
use App\Models\Approval;
use App\Models\Employee;
use App\Models\ExpenseRecord;
use App\Traits\FileTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExpenseRecordService
{
    use FileTrait;

    public function getAllRecords(array $data): JsonResponse
    {
        // 獲取當前公司 ID
        $company_id = app('company_id');

        // 驗證這些員工 ID 是否都屬於當前公司
        if (!empty($data['employee_ids'])) {
            foreach ($data['employee_ids'] as $employee_id) {
                $employee_exists = Employee::where([
                    'id'         => $employee_id,
                    'company_id' => $company_id
                ])
                    ->count();
                if (!$employee_exists) {
                    return Response::fail('One or more employees do not belong to the current company.', 422);
                }
            }
        }

        $locale = app('locale');

        // 預設抓取當前年月
        $start_time = !empty($data['start_time']) ? $data['start_time'] : now()->format('Y-m');
        $end_time = !empty($data['end_time']) ? $data['end_time'] : now()->format('Y-m');

        // 驗證並解析傳入的 start_time 和 end_time
        try {
            [$start_year, $start_month] = explode('-', $start_time);
            $start_year = intval($start_year);
            $start_month = intval($start_month);

            [$end_year, $end_month] = explode('-', $end_time);
            $end_year = intval($end_year);
            $end_month = intval($end_month);

            // 確保 start_time 和 end_time 是有效的日期
            if ($start_month < 1 || $start_month > 12 || $start_year < 1900 || $start_year > now()->year) {
                throw new Exception('Invalid start_time format. Expected format: YYYY-MM');
            }
            if ($end_month < 1 || $end_month > 12 || $end_year < 1900 || $end_year > now()->year) {
                throw new Exception('Invalid end_time format. Expected format: YYYY-MM');
            }

            // 確保 end_time 不小於 start_time
            if ($end_year < $start_year || ($end_year == $start_year && $end_month < $start_month)) {
                throw new Exception('End time cannot be less than start time.');
            }
        } catch (Exception $e) {
            return Response::fail($e->getMessage(), 422);
        }

        $query = ExpenseRecord::with([
            'approval',
            'employee',
            'employee.position'
        ]);

        // 根據 start_time 和 end_time 設置查詢條件
        $query->whereBetween('application_date', [
            Carbon::create($start_year, $start_month, 1)->startOfMonth(),
            Carbon::create($end_year, $end_month, 1)->endOfMonth()
        ]);

        // 添加 types 篩選條件
        if (!empty($data['types'])) {
            $query->whereIn('type', $data['types']);
        }

        // 添加 employee_ids 篩選條件
        if (!empty($data['employee_ids'])) {
            $query->whereIn('employee_id', $data['employee_ids']);
        }

        $results = $query->where('company_id', $company_id)->get()
            ->map(function ($record) use ($locale) {
                return [
                    'id'                     => $record->id,
                    'type'                   => $record->expenseType->id,
                    'type_text'              => $record->expenseType->name,
                    'status'                 => $record->approval->status,
                    'status_text'            => $record->approval->status_text,
                    'employee_name_position' => $locale === 'zh'
                        ? "{$record->employee->last_name_zh}{$record->employee->first_name_zh} {$record->employee->position->name_zh}"
                        : "{$record->employee->first_name_en} {$record->employee->last_name_en} {$record->employee->position->name_en}",
                    'payment_date'           => date_format($record->payment_date, 'Y-m-d') . ' ' . $record->payment_date->locale($locale)->dayName,
                    'name'                   => $record->name,
                    'expense_amount'         => $record->expense_amount ?: null,
                ];
            })
            ->values();

        return Response::ok($results);
    }

    public function createRecord(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                $data['employee_id'] = Auth::id();

                $data['application_date'] = now();
                $expense_record = ExpenseRecord::create($data);

                if (isset($data['expense_receipt_files'])) {
                    $this->updateExtraFile($data['expense_receipt_files'], FileConstants::FILEABLE_TYPE_EXPENSE_RECEIPT_FILE, $expense_record['id']);
                }

                // 新增一筆審核狀態
                Approval::create([
                    'type'       => ApprovalConstant::TYPE_EXPENSE,
                    'related_id' => $expense_record['id'],
                    'status'     => ApprovalConstant::STATUS_PENDING,
                    'levels'     => [],
                    'comments'   => ''
                ]);
            });

            return Response::ok('Expense record created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create expense record', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create expense record: ' . $e->getMessage());
        }
    }

    public function getRecordById(string $id): JsonResponse
    {
        $locale = app('locale');

        $expense_record = ExpenseRecord::find($id)
            ->load([
                'approval',
                'approval.approvedByEmployee',
                'expenseReceiptFiles'
            ]);
        $result = collect([$expense_record])->map(function ($record) use ($locale) {
            return [
                'id'                    => $record->id,
                'type'                  => $record->expenseType->id,
                'type_text'             => $record->expenseType->name,
                'status'                => $record->approval->status,
                'status_text'           => $record->approval->status_text,
                'name'                  => $record->name,
                'expense_amount'        => $record->expense_amount ?: null,
                'payment_date'          => $record->payment_date->format('Y-m-d') . ' ' . $record->payment_date->locale($locale)->dayName,
                'reason'                => $record->reason,
                'expense_receipt_files' => $record->expenseReceiptFiles,
                'actual_amount_paid'    => $record->actual_amount_paid ?: null,
                'comments'              => $record->approval->comments,
                'application_date'      => $record->application_date->format('Y-m-d h:i'),
                'approved_at'           => $record->approval->approved_at ? $record->approval->approved_at->format('Y-m-d h:i') : null,
                'approved_by'           => $record->approval->approved_by,
                'approved_by_name'      => $record->approval->approvedByEmployee
                    ? $locale === 'zh'
                        ? "{$record->approval->approvedByEmployee->last_name_zh}{$record->approval->approvedByEmployee->first_name_zh}"
                        : "{$record->approval->approvedByEmployee->first_name_en} {$record->approval->approvedByEmployee->last_name_en}"
                    : null,
            ];
        });

        return Response::ok($result[0]);
    }

    public function approveRecordById(array $data, string $id): JsonResponse
    {
        $result = ExpenseRecord::find($id);

        if (!$result) {
            return Response::fail('Expense record not found.');
        }

        $approval_result = Approval::where([
            'type'       => ApprovalConstant::TYPE_EXPENSE,
            'related_id' => $result['id'],
        ])->first();

        if (!$approval_result) {
            return Response::fail('Expense approval record not found.');
        }

        try {
            DB::transaction(function () use ($data, $result, $approval_result) {
                if (empty($data['actual_amount_paid'])) {
                    $data['actual_amount_paid'] = $data['status'] == ApprovalConstant::STATUS_TEXT[ApprovalConstant::STATUS_APPROVED]
                        ? $result['expense_amount']
                        : null;
                }

                $approval_data['status'] = ApprovalConstant::STATUS[$data['status']];
                $approval_data['approved_at'] = now();
                $approval_data['approved_by'] = Auth::id();
                $approval_data['comments'] = $data['comments'] ?? '';
                $approval_data['levels'] = [];

                $result->update($data);

                // 更新審核狀態
                $approval_result->update($approval_data);
            });

            return Response::ok('Expense record updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update expense record', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update expense record: ' . $e->getMessage());
        }
    }

    public function updateRecordById(array $data, string $id): JsonResponse
    {
        $result = ExpenseRecord::find($id);

        if (!$result) {
            return Response::fail('Expense record not found.');
        }

        try {
            DB::transaction(function () use ($data, $result, $id) {
                if (isset($data['expense_receipt_files'])) {
                    $this->updateExtraFile($data['expense_receipt_files'], FileConstants::FILEABLE_TYPE_EXPENSE_RECEIPT_FILE, $id);
                }

                $result->update($data);
            });

            return Response::ok('Expense record updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update expense record', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update expense record: ' . $e->getMessage());
        }
    }

    public function batchApproveExpenseRecords(array $data): JsonResponse
    {
        DB::beginTransaction();
        try {
            foreach ($data['ids'] as $id) {
                $result = ExpenseRecord::find($id);

                if (!$result) {
                    return Response::fail('Expense record ' . $id . ' not found.');
                }

                $approval_result = Approval::where([
                    'type'       => ApprovalConstant::TYPE_EXPENSE,
                    'related_id' => $result['id'],
                ])->first();

                if (!$approval_result) {
                    return Response::fail('Expense approval record not found.');
                }

                $data['actual_amount_paid'] = $data['status'] == ApprovalConstant::STATUS_TEXT[ApprovalConstant::STATUS_APPROVED]
                    ? $result['expense_amount']
                    : null;

                $approval_data['status'] = ApprovalConstant::STATUS[$data['status']];
                $approval_data['approved_at'] = now();
                $approval_data['approved_by'] = Auth::id();
                $approval_data['comments'] = $data['comments'] ?? '';
                $approval_data['levels'] = [];

                $result->update($data);

                // 更新審核狀態
                $approval_result->update($approval_data);
            }

            DB::commit();
            return Response::ok();
        } catch (Exception $e) {
            DB::rollBack();
            return Response::fail('批次操作失敗: ' . $e->getMessage());
        }
    }

    public function deleteRecordById(string $id): JsonResponse
    {
        $result = ExpenseRecord::find($id);

        if (!$result) {
            return Response::fail('Expense record not found.');
        }

        $approval_result = Approval::where([
            'type'       => ApprovalConstant::TYPE_EXPENSE,
            'related_id' => $result['id'],
        ])->first();

        if (!$approval_result) {
            return Response::fail('Expense approval record not found.');
        }

        $result->delete();
        $approval_result->delete();

        return Response::ok('Expense record deleted successfully.');
    }
}
