<?php

namespace App\Services\App;

use App\Constants\Approval;
use App\Constants\ShiftRule;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\DraftShiftCustomTime;
use App\Models\DraftShiftEmployee;
use App\Models\DraftShiftSubmissionEmployee;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftSubmissionService
{
    public function getShiftSubmissionsApplications(array $data): JsonResponse
    {
        $perPage = $data['per_page'] ?? 10;
        $page = $data['page'] ?? 1;

        $employee = DB::table('users')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->where([
                ['users.id', Auth::user()->id],
                ['employee_work_locations.is_primary', 1]
            ])
            ->select(
                'employees.id',
                'employee_work_locations.shop_id'
            )
            ->first();

        $records = DB::table('draft_shift_submissions')
            ->join('draft_shift_submission_employees', 'draft_shift_submission_employees.draft_shift_submission_id', '=', 'draft_shift_submissions.id')
            ->where([
                ['draft_shift_submissions.shop_id', $employee->shop_id],
                ['draft_shift_submission_employees.employee_id', $employee->id]
            ])
            ->select(
                'draft_shift_submission_employees.id',
                'draft_shift_submissions.status',
                'draft_shift_submissions.year',
                'draft_shift_submissions.month',
                'draft_shift_submission_employees.apply_date',
                'draft_shift_submission_employees.shift_days'
            )
            ->get()
            ->toArray();

        foreach ($records as $record) {
            $record->status  = Approval::STATUS_TEXT[$record->status];
            $record->updates = 0;
        }

        $total = count($records);
        $totalPages = ceil($total / $perPage);

        $offset = ($page - 1) * $perPage;
        $pagedData = array_slice($records, $offset, $perPage);

        return Response::ok([
            'list'       => $pagedData,
            'pagination' => [
                'page'        => $page,
                'per_page'    => $perPage,
                'total'       => $total,
                'total_pages' => $totalPages
            ]
        ]);

        return Response::ok($applications);
    }

    public function getShiftSubmissionsApplication(string $id): JsonResponse
    {
        $employee = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->where([
                ['companies.id', app('company_id')],
                ['users.id', Auth::user()->id],
                ['employee_work_locations.is_primary', 1]
            ])
            ->select(
                'employees.id',
                'employee_work_details.shift_mode',
                'employee_work_locations.shop_id'
            )
            ->first();

        if (!$employee) {
            throw new NotFoundException('Employee not found');
        }

        $application = DB::table('draft_shift_submissions')
            ->join('draft_shift_submission_employees', 'draft_shift_submission_employees.draft_shift_submission_id', '=', 'draft_shift_submissions.id')
            ->where([
                ['draft_shift_submission_employees.id', $id],
                ['draft_shift_submission_employees.employee_id', Auth::user()->id]
            ])
            ->select(
                'draft_shift_submission_employees.id',
                'draft_shift_submissions.year',
                'draft_shift_submissions.month',
                'draft_shift_submission_employees.remarks'
            )
            ->first();

        if (!$application) {
            throw new NotFoundException('Application not found');
        }

        $startDate = Carbon::createFromDate($application->year, $application->month, 1)->startOfMonth()->toDateString();
        $endDate = Carbon::createFromDate($application->year, $application->month, 1)->endOfMonth()->toDateString();

        if ($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM) {
            $shifts = DB::table('draft_shift_custom_times')
                ->where([
                    ['draft_shift_custom_times.shop_id', $employee->shop_id],
                    ['draft_shift_custom_times.employee_id', $employee->id]
                ])
                ->whereBetween('draft_shift_custom_times.date', [$startDate, $endDate])
                ->select(
                    'draft_shift_custom_times.id',
                    'draft_shift_custom_times.date',
                    'draft_shift_custom_times.start_time',
                    'draft_shift_custom_times.end_time'
                )
                ->get()
                ->groupBy('date')
                ->map(function ($shifts) {
                    return $shifts->map(function ($shift) {
                        return [
                            'id'         => $shift->id,
                            'start_time' => Carbon::parse($shift->start_time)->format('H:i'),
                            'end_time'   => Carbon::parse($shift->end_time)->format('H:i'),
                        ];
                    })->toArray();
                });
        } else {
            $shifts = DB::table('draft_shifts')
                ->join('draft_shift_employees', 'draft_shift_employees.draft_shift_id', '=', 'draft_shifts.id')
                ->where([
                    ['draft_shift_employees.employee_id', $employee->id]
                ])
                ->whereBetween('draft_shifts.date', [$startDate, $endDate])
                ->select(
                    'draft_shifts.id',
                    'draft_shifts.date',
                    'draft_shifts.name',
                )
                ->get()
                ->groupBy('date')
                ->map(function ($shifts) {
                    return $shifts->map(function ($shift) {
                        return [
                            'id'   => $shift->id,
                            'name' => $shift->name
                        ];
                    })->toArray();
                });
        }

        $application->shift_mode = ShiftRule::SHIFT_MODE_TEXT[$employee->shift_mode];
        $application->shifts = $shifts;
        $application->logs = [];

        return Response::ok($application);
    }

    public function getCalendar(): JsonResponse
    {
        $employee = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->where([
                ['companies.id', app('company_id')],
                ['users.id', Auth::user()->id],
                ['employee_work_locations.is_primary', 1]
            ])
            ->select(
                'employees.id',
                'employee_work_details.shift_mode',
                'employee_work_locations.shop_id'
            )
            ->first();

        if (!$employee) {
            throw new NotFoundException('Employee not found');
        }

        $startOfNextMonth = now()->addMonthNoOverflow()->startOfMonth();
        $endOfNextMonth = now()->addMonthNoOverflow()->endOfMonth();

        if ($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM) {
            $draftShifts = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('draft_shifts', 'draft_shifts.shop_id', '=', 'shops.id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['draft_shifts.shop_id', $employee->shop_id]
                ])
                ->whereBetween('draft_shifts.date', [$startOfNextMonth, $endOfNextMonth])
                ->select(
                    'draft_shifts.id',
                    'draft_shifts.date'
                )
                ->get();

            $availableDates = collect($draftShifts)
                ->groupBy('date')
                ->keys()
                ->toArray();

            return Response::ok($availableDates);
        }

        $shiftTimeIds = DB::table('companies')
            ->join('shift_times', 'shift_times.company_id', '=', 'companies.id')
            ->join('employee_shift_times', 'employee_shift_times.shift_time_id', '=', 'shift_times.id')
            ->where([
                ['companies.id', app('company_id')],
                ['employee_shift_times.employee_id', $employee->id]
            ])
            ->pluck('shift_times.id')
            ->toArray();

        $draftShifts = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('draft_shifts', 'draft_shifts.shop_id', '=', 'shops.id')
            ->where([
                ['companies.id', app('company_id')],
                ['draft_shifts.shop_id', $employee->shop_id]
            ])
            ->whereIn('draft_shifts.shift_time_id', $shiftTimeIds)
            ->whereBetween('draft_shifts.date', [$startOfNextMonth, $endOfNextMonth])
            ->select(
                'draft_shifts.id',
                'draft_shifts.date',
                'draft_shifts.name',
                'draft_shifts.start_time',
                'draft_shifts.end_time'
            )
            ->get();

        $groupedDraftShifts = $draftShifts->groupBy('date')->map(function ($shifts) {
            return $shifts->map(function ($shift) {
                return [
                    'id'         => $shift->id,
                    'name'       => $shift->name,
                    'start_time' => Carbon::parse($shift->start_time)->format('H:i'),
                    'end_time'   => Carbon::parse($shift->end_time)->format('H:i'),
                ];
            });
        });

        return Response::ok($groupedDraftShifts);
    }

    public function submitDraftShifts(array $data): JsonResponse
    {
        $employee = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->where([
                ['companies.id', app('company_id')],
                ['users.id', Auth::user()->id],
                ['employee_work_locations.is_primary', 1]
            ])
            ->select(
                'employees.id',
                'employee_work_details.shift_mode',
                'employee_work_locations.shop_id'
            )
            ->first();

        if (!$employee) {
            throw new NotFoundException('Employee not found');
        }

        $nextMonth = now()->addMonthNoOverflow();
        $year = $nextMonth->year;
        $month = $nextMonth->month;

        $submission = DB::table('draft_shift_submissions')
            ->where([
                ['year', $year],
                ['month', $month],
                ['shop_id', $employee->shop_id]
            ])
            ->select('id')
            ->first();

        if (!$submission) {
            throw new NotFoundException('Submission not found');
        }

        $submissionEmployee = DB::table('draft_shift_submission_employees')
            ->where([
                ['draft_shift_submission_id', $submission->id],
                ['employee_id', $employee->id]
            ])
            ->select('id')
            ->first();

        if ($submissionEmployee) {
            return Response::fail('Duplicate submission', JsonResponse::HTTP_BAD_REQUEST);
        }

        DB::beginTransaction();

        try {
            if ($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM) {
                $records = [];
                $timesByDate = [];

                foreach ($data['custom_times'] as $time) {
                    $date = $time['date'];
                    $startTime = strtotime($time['start_time']);
                    $endTime = strtotime($time['end_time']);

                    if (!empty($timesByDate[$date])) {
                        foreach ($timesByDate[$date] as $existingTime) {
                            $existingStart = strtotime($existingTime['start_time']);
                            $existingEnd = strtotime($existingTime['end_time']);

                            if (
                                ($startTime < $existingEnd && $endTime > $existingStart) ||
                                ($startTime == $existingStart && $endTime == $existingEnd)
                            ) {
                                return Response::fail("Time overlap detected on {$date}: {$time['start_time']} - {$time['end_time']}", JsonResponse::HTTP_BAD_REQUEST);
                            }
                        }
                    }

                    $timesByDate[$date][] = $time;

                    $records[] = [
                        'shop_id'     => $employee->shop_id,
                        'employee_id' => $employee->id,
                        'date'        => $date,
                        'start_time'  => $time['start_time'],
                        'end_time'    => $time['end_time'],
                    ];
                }

                DraftShiftCustomTime::insert($records);

                $uniqueDates = array_unique(array_column($data['custom_times'], 'date'));

                $shift_days = count($uniqueDates);

                DraftShiftSubmissionEmployee::insert([
                    'draft_shift_submission_id' => $submission->id,
                    'employee_id' => $employee->id,
                    'apply_date'  => now(),
                    'shift_days'  => $shift_days,
                ]);

                DB::commit();
            } else {
                $shiftEmployees = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('draft_shifts', 'draft_shifts.shop_id', '=', 'shops.id')
                    ->join('draft_shift_employees', 'draft_shift_employees.draft_shift_id', '=', 'draft_shifts.id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['draft_shifts.shop_id', $employee->shop_id]
                    ])
                    ->whereIn('draft_shifts.id', $data['shift_ids'])
                    ->pluck('draft_shifts.id');

                if (!$shiftEmployees->empty()) {
                    return Response::fail('Employee already in shifts', JsonResponse::HTTP_BAD_REQUEST);
                }

                $startOfNextMonth = now()->addMonthNoOverflow()->startOfMonth();
                $endOfNextMonth = now()->addMonthNoOverflow()->endOfMonth();

                $validDraftShiftIds = DB::table('companies')
                    ->join('shops', 'shops.company_id', '=', 'companies.id')
                    ->join('draft_shifts', 'draft_shifts.shop_id', '=', 'shops.id')
                    ->where([
                        ['companies.id', app('company_id')],
                        ['draft_shifts.shop_id', $employee->shop_id]
                    ])
                    ->whereBetween('draft_shifts.date', [$startOfNextMonth, $endOfNextMonth])
                    ->pluck('draft_shifts.id')
                    ->toArray();

                $invalidShiftIds = array_diff($data['shift_ids'], $validDraftShiftIds);

                if (!empty($invalidShiftIds)) {
                    return Response::fail('Some shift IDs are invalid: ' . implode(', ', $invalidShiftIds), JsonResponse::HTTP_BAD_REQUEST);
                }

                $records = [];

                foreach ($data['shift_ids'] as $draftShiftId) {
                    $records[] = ['draft_shift_id' => $draftShiftId, 'employee_id' => $employee->id];
                }

                DraftShiftEmployee::insert($records);

                $shiftDates = DB::table('draft_shifts')
                    ->whereIn('id', $data['shift_ids'])
                    ->pluck('date')
                    ->toArray();

                $shiftDays = count(array_unique($shiftDates));

                DraftShiftSubmissionEmployee::insert([
                    'draft_shift_submission_id' => $submission->id,
                    'employee_id'               => $employee->id,
                    'apply_date'                => now(),
                    'shift_days'                => $shiftDays
                ]);

                DB::commit();
            }

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shifts submit successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to submit shifts', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to submit shifts');
        }
    }
}
