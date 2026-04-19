<?php

namespace App\Services\Web;

use App\Constants\Approval as ApprovalConstant;
use App\Constants\File as FileConstants;
use App\Helps\Response;
use App\Models\Approval;
use App\Models\ExpenseRecord;
use App\Traits\FileTrait;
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
        $company_id = app('company_id');
        $locale = app('locale');

        // 預設抓取當前年月
        $period = !empty($data['period']) ? $data['period'] : now()->format('Y-m');

        // 驗證並解析傳入的 period
        try {
            [$year, $month] = explode('-', $period);
            $year = intval($year);
            $month = intval($month);

            // 確保 year 和 month 是有效的日期
            if ($month < 1 || $month > 12 || $year < 1900 || $year > now()->year) {
                throw new Exception('Invalid period format.');
            }

        } catch (Exception $e) {
            return Response::fail('Invalid period format. Expected format: YYYY-MM', 422);
        }

        $results = ExpenseRecord::with([
            'employee',
            'employee.employeeAvatar',
            'approval',
            'expenseReceiptFiles'
        ])
            ->whereHas('employee', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->whereYear('application_date', $year)
            ->whereMonth('application_date', $month)
            ->get()
            ->map(function ($record) use ($locale) {
                return [
                    'id'                    => $record->id,
                    'employee'              => [
                        'id'     => $record->employee->id,
                        'code'   => $record->employee->code,
                        'name'   => $locale === 'zh'
                            ? "{$record->employee->last_name_zh}{$record->employee->first_name_zh}"
                            : "{$record->employee->first_name_en} {$record->employee->last_name_en}",
                        'avatar' => $record->employee->employeeAvatar->url ?? null,
                    ],
                    'payment_date'          => date_format($record->payment_date, 'Y-m-d'),
                    'type'                  => $record->expenseType->id,
                    'type_text'             => $record->expenseType->name,
                    'name'                  => $record->name,
                    'expense_amount'        => $record->expense_amount ?: null,
                    'actual_amount_paid'    => $record->actual_amount_paid ?: null,
                    'reason'                => $record->reason,
                    'status'                => $record->approval->status,
                    'status_text'           => $record->approval->status_text,
                    'application_date'      => date_format($record->application_date, 'Y-m-d'),
                    'expense_receipt_files' => $record->expenseReceiptFiles->pluck('url')->all()
                ];
            })
            ->values();

        return Response::ok($results);
    }

    public function createRecord(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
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
                'employee',
                'employee.employeeAvatar',
                'employee.department',
                'employee.position',
                'employee.workDetail',
                'approval',
                'approval.approvedByEmployee',
                'expenseReceiptFiles'
            ]);
        $result = collect([$expense_record])->map(function ($record) use ($locale) {
            return [
                'id'                    => $record->id,
                'employee'              => [
                    'id'                  => $record->employee->id,
                    'code'                => $record->employee->code,
                    'name'                => $locale === 'zh'
                        ? "{$record->employee->last_name_zh}{$record->employee->first_name_zh}"
                        : "{$record->employee->first_name_en} {$record->employee->last_name_en}",
                    'avatar'              => $record->employee->employeeAvatar->url ?? null,
                    'department_position' => $locale === 'zh'
                        ? $record->employee->department->name_zh . '-' . $record->employee->position->name_zh
                        : $record->employee->department->name_en . '-' . $record->employee->position->name_en,
                    'employment_mode'     => $record->employee->workDetail->employment_mode_text,
                ],
                'payment_date'          => $record->payment_date->format('Y-m-d'),
                'type'                  => $record->expenseType->id,
                'type_text'             => $record->expenseType->name,
                'name'                  => $record->name,
                'expense_amount'        => $record->expense_amount ?: null,
                'reason'                => $record->reason,
                'expense_receipt_files' => $record->expenseReceiptFiles,

                'status'             => $record->approval->status,
                'status_text'        => $record->approval->status_text,
                'application_date'   => $record->application_date->format('Y-m-d'),
                'actual_amount_paid' => $record->actual_amount_paid ?: null,
                'approved_at'        => $record->approval->approved_at ? $record->approval->approved_at->format('Y-m-d') : null,
                'approved_by'        => $record->approval->approved_by,
                'approved_by_name'   => $record->approval->approvedByEmployee
                    ? $locale === 'zh'
                        ? "{$record->approval->approvedByEmployee->last_name_zh}{$record->approval->approvedByEmployee->first_name_zh}"
                        : "{$record->approval->approvedByEmployee->first_name_en} {$record->approval->approvedByEmployee->last_name_en}"
                    : null,
                'comments'           => $record->approval->comments,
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
                $approval_data['status'] = ApprovalConstant::STATUS[$data['status']];
                $approval_data['approved_at'] = now();
                $approval_data['approved_by'] = Auth::id();
                $approval_data['comments'] = $data['comments'];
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
}
