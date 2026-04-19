<?php

namespace App\Services\Web;

use App\Constants\File;
use App\Constants\ShiftRule;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\DraftShift;
use App\Models\DraftShiftEmployee;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DraftShiftService
{
    public function generateShopDraftShifts(string $shopId)
    {
        DB::beginTransaction();

        try {
            $currentDate = Carbon::now();
            $nextMonth = $currentDate->copy()->addMonth();
            $startOfMonth = $nextMonth->copy()->startOfMonth();
            $endOfMonth = $nextMonth->copy()->endOfMonth();

            $times = DB::table('companies')
                ->join('shift_rules', 'shift_rules.company_id', '=', 'companies.id')
                ->join('shift_rule_shift_times', 'shift_rule_shift_times.shift_rule_id', '=', 'shift_rules.id')
                ->join('shift_times', 'shift_times.id', '=', 'shift_rule_shift_times.shift_time_id')
                ->where('companies.id', app('company_id'))
                ->select(
                    'shift_rules.id as shift_rule_id',
                    'shift_rules.type',
                    'shift_times.id as shift_time_id',
                    'shift_times.name',
                    'shift_times.start_time',
                    'shift_times.end_time',
                    'shift_times.suggested_people',
                    'shift_times.bonus'
                )
                ->get();

            $draftShifts = [];

            for ($date = $startOfMonth; $date->lte($endOfMonth); $date->addDay()) {
                $type = Carbon::parse($date)->isWeekday() ? ShiftRule::TYPE_WEEKDAY : ShiftRule::TYPE_WEEKEND;

                foreach ($times as $time) {
                    if ($time->type != $type) continue;
                    $draftShifts[] = [
                        'shop_id'          => $shopId,
                        'shift_rule_id'    => $time->shift_rule_id,
                        'shift_time_id'    => $time->shift_time_id,
                        'date'             => $date->toDateString(),
                        'name'             => $time->name,
                        'start_time'       => $time->start_time,
                        'end_time'         => $time->end_time,
                        'suggested_people' => $time->suggested_people,
                        'bonus'            => $time->bonus
                    ];
                }
            }

            DB::table('draft_shifts')->insert($draftShifts);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => 'Shop draft shift generated successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to generate shop draft shift', ['exception' => $e]);

            return Response::fail('Failed to generate shop draft shift');
        }
    }

    public function getShopDraftShifts(array $data, string $shopId): JsonResponse
    {
        $type = $data['type'];

        $query = DB::table('draft_shifts')
            ->leftJoin('draft_shift_employees', 'draft_shift_employees.draft_shift_id', '=', 'draft_shifts.id')
            ->where('draft_shifts.shop_id', $shopId)
            ->whereBetween('draft_shifts.date', [
                Carbon::parse($data['start_time'])->toDateString(),
                Carbon::parse($data['end_time'])->toDateString()
            ])
            ->select(
                'draft_shifts.id',
                'draft_shifts.shift_time_id',
                'draft_shifts.date',
                'draft_shifts.name',
                'draft_shifts.start_time',
                'draft_shifts.end_time',
                'draft_shifts.suggested_people',
                DB::raw('COUNT(draft_shift_employees.id) AS employee_count')
            )
            ->groupBy('draft_shifts.id');

        if (in_array($type, ['week', 'day'])) {
            $query->leftJoin('employees', 'draft_shift_employees.employee_id', '=', 'employees.id')
                ->leftJoin('files', function ($join) {
                    $join->on('files.fileable_id', '=', 'employees.id')
                        ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
                })
                ->addSelect(DB::raw("GROUP_CONCAT(
                JSON_OBJECT(
                    'id', employees.id,
                    'name', CONCAT(employees.first_name_zh, ' ', employees.last_name_zh),
                    'avatar', files.file_path
                )
            ) AS employees"));
        }

        $shifts = $query->get();

        $result = $shifts->map(function ($shift) use ($type) {
            $status = $shift->employee_count < $shift->suggested_people ? 'short' : ($shift->employee_count == $shift->suggested_people ? 'ok' : 'over');

            $response = [
                'id'            => $shift->id,
                'shift_time_id' => $shift->shift_time_id,
                'start'         => Carbon::parse("{$shift->date} {$shift->start_time}")->toDateTimeString(),
                'end'           => Carbon::parse("{$shift->date} {$shift->end_time}")->toDateTimeString(),
                'title'         => "{$shift->name}-{$shift->employee_count}/{$shift->suggested_people}",
                'status'        => $status,
            ];

            if (in_array($type, ['week', 'day'])) {
                $response['employees'] = !empty($shift->employees)
                    ? collect(json_decode("[{$shift->employees}]", true))
                    ->filter(fn($employee) => $employee['id'] && $employee['name'] && $employee['avatar'])
                    ->map(fn($employee) => [
                        'id' => $employee['id'],
                        'name' => $employee['name'],
                        'avatar' => url('storage/' . $employee['avatar']),
                    ])
                    ->values()
                    ->all()
                    : [];
            }

            return $response;
        });

        return Response::ok($result);
    }

    public function createShopDraftShifts(array $data, string $shopId): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data['shop_id'] = $shopId;

            $exists = DraftShift::where('date', $data['date'])
                ->where('shop_id', $data['shop_id'])
                ->where('shift_rule_time_id', $data['shift_rule_time_id'])
                ->exists();

            if ($exists) {
                return Response::fail('Duplicate shift rule time for the same date and shop.', JsonResponse::HTTP_CONFLICT);
            }

            DraftShift::create($data);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => 'Shop draft shift created successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to create shop draft shift', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create shop draft shift');
        }
    }

    public function getShopDraftShift(array $data, string $shopId): JsonResponse
    {
        $shiftTime = DB::table('shift_times')->find($data['shift_time_id']);

        if (!$shiftTime) {
            throw new NotFoundException('Shift time not found');
        }

        $monthStart = Carbon::parse($data['date'])->startOfMonth()->toDateString();
        $monthEnd = Carbon::parse($data['date'])->endOfMonth()->toDateString();

        $employeeShiftCounts = DB::table('draft_shift_employees')
            ->join('draft_shifts', 'draft_shifts.id', '=', 'draft_shift_employees.draft_shift_id')
            ->whereBetween('draft_shifts.date', [$monthStart, $monthEnd])
            ->select(
                'draft_shift_employees.employee_id',
                DB::raw('COUNT(draft_shift_employees.id) as shift_count')
            )
            ->groupBy('draft_shift_employees.employee_id')
            ->pluck('shift_count', 'draft_shift_employees.employee_id');

        $assignedEmployeeIds = DB::table('draft_shift_employees')
            ->join('draft_shifts', 'draft_shifts.id', '=', 'draft_shift_employees.draft_shift_id')
            ->where([
                ['draft_shifts.date', '=', $data['date']],
                ['draft_shifts.start_time', '=', $shiftTime->start_time],
                ['draft_shifts.end_time', '=', $shiftTime->end_time],
            ])
            ->pluck('draft_shift_employees.employee_id');

        $availableEmployees = DB::table('employees')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
            ->leftJoin('files', function ($join) {
                $join->on('files.fileable_id', '=', 'employees.id')
                    ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->where([
                ['employees.company_id', '=', app('company_id')],
                ['employee_shift_times.shift_time_id', '=', $shiftTime->id]
            ])
            ->whereNotIn('employees.id', $assignedEmployeeIds)
            ->select(
                'employees.id',
                'employees.code',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en"),
                'employee_work_details.employment_mode',
                'positions.name_' . app('locale') . ' as position',
                'files.file_path as avatar'
            )
            ->get();

        foreach ($availableEmployees as $employee) {
            $employee->shift_count = $employeeShiftCounts[$employee->id] ?? 0;
            $employee->employment_mode = __('translations.shift_rule.employment_mode.' . ShiftRule::EMPLOYMENT_MODE_TEXT[$employee->employment_mode]);
            $employee->avatar = $employee->avatar ? url('storage/' . $employee->avatar) : null;
        }

        $draftShift = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('draft_shifts', 'draft_shifts.shop_id', '=', 'shops.id')
            ->join('shift_rules', 'shift_rules.id', '=', 'draft_shifts.shift_rule_id')
            ->leftJoin('draft_shift_employees', 'draft_shift_employees.draft_shift_id', '=', 'draft_shifts.id')
            ->leftJoin('employees', 'employees.id', '=', 'draft_shift_employees.employee_id')
            ->leftJoin('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->leftJoin('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->leftJoin('files', function ($join) {
                $join->on('files.fileable_id', '=', 'employees.id')
                    ->where('files.fileable_type', '=', File::FILEABLE_TYPE_EMPLOYEE_PICS);
            })
            ->where([
                ['companies.id', '=', app('company_id')],
                ['shops.id', '=', $shopId],
                ['draft_shifts.date', '=', $data['date']],
                ['draft_shifts.start_time', '=', $shiftTime->start_time],
                ['draft_shifts.end_time', '=', $shiftTime->end_time],
            ])
            ->select(
                'draft_shifts.id as shift_id',
                'draft_shifts.shift_time_id',
                'draft_shifts.date',
                'draft_shifts.suggested_people',
                'shift_rules.type',
                'shift_rules.employment_mode as shift_rule_employment_mode',
                'shift_rules.shift_mode',
                'employees.id AS employee_id',
                'employees.code',
                'employees.remarks',
                'employee_work_details.position_id',
                'employee_work_details.employment_mode as employee_employment_mode',
                'positions.name_' . app('locale') . ' as position',
                'files.file_path as avatar',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) AS name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) AS name_en")
            )
            ->get();

        if ($draftShift->isEmpty()) {
            throw new NotFoundException('Draft shift not found');
        }

        $baseShift = $draftShift->first();

        $employees = $draftShift->map(function ($record) {
            if (!$record->employee_id) {
                return null;
            }

            return [
                'id'              => $record->employee_id,
                'code'            => $record->code,
                'name_zh'         => $record->name_zh,
                'name_en'         => $record->name_en,
                'avatar'          => $record->avatar ? url('storage/' . $record->avatar) : null,
                'position'        => $record->position,
                'employment_mode' => __('translations.shift_rule.employment_mode.' . ShiftRule::EMPLOYMENT_MODE_TEXT[$record->employee_employment_mode]),
                'remarks'         => $record->remarks
            ];
        })->filter()->values()->toArray();

        $type = ShiftRule::TYPE_TEXT[$baseShift->type];

        $employment_mode = collect(json_decode($baseShift->shift_rule_employment_mode ?? '', true))
            ->map(fn($mode) => ShiftRule::EMPLOYMENT_MODE_TEXT[$mode] ?? null)
            ->filter()
            ->all() ?: null;

        $shift_mode = collect(json_decode($baseShift->shift_mode ?? '', true))
            ->map(fn($mode) => ShiftRule::SHIFT_MODE_TEXT[$mode] ?? null)
            ->filter()
            ->all() ?: null;

        $data = [
            'id'                  => $baseShift->shift_id,
            'shift_time_id'       => $baseShift->shift_time_id,
            'date'                => $baseShift->date,
            'type'                => $type,
            'employment_mode'     => $employment_mode,
            'shift_mode'          => $shift_mode,
            'suggested_people'    => $baseShift->suggested_people,
            'available_employees' => $availableEmployees,
            'employees'           => $employees ?: [],
        ];

        return Response::ok($data);
    }

    public function updateShopDraftShiftEmployee(array $data, string $shopId, string $draftShiftId): JsonResponse
    {
        DB::beginTransaction();

        try {
            $validEmployees = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('draft_shifts', 'draft_shifts.shop_id', '=', 'shops.id')
                ->join('employee_work_locations', 'employee_work_locations.shop_id', '=', 'shops.id')
                ->join('employees', 'employees.id', '=', 'employee_work_locations.employee_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shops.id', $shopId],
                    ['draft_shifts.id', $draftShiftId],
                ])
                ->whereIn('employees.id', $data['employee_ids'])
                ->pluck('employees.id')
                ->toArray();

            if (count($validEmployees) != count($data['employee_ids'])) {
                return Response::fail('Invalid employees', 422);
            }

            $existingEmployees = DraftShiftEmployee::where('draft_shift_id', $draftShiftId)
                ->pluck('employee_id')
                ->toArray();

            $newEmployeeIds = array_diff($validEmployees, $existingEmployees);

            if (!empty($newEmployeeIds)) {
                $insertData = collect($newEmployeeIds)->map(function ($employeeId) use ($draftShiftId) {
                    return [
                        'draft_shift_id' => $draftShiftId,
                        'employee_id'    => $employeeId,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ];
                })->toArray();

                DraftShiftEmployee::insert($insertData);
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shop draft shift employees updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to update shop draft shift employees', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update shop draft shift employees');
        }
    }

    public function deleteShopDraftShiftEmployee(array $data, string $shopId, string $draftShiftId): JsonResponse
    {
        DB::beginTransaction();

        try {
            $employee = DB::table('companies')
                ->join('shops', 'shops.company_id', '=', 'companies.id')
                ->join('draft_shifts', 'draft_shifts.shop_id', '=', 'shops.id')
                ->join('draft_shift_employees', 'draft_shift_employees.draft_shift_id', '=', 'draft_shifts.id')
                ->join('employees', 'employees.id', '=', 'draft_shift_employees.employee_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['shops.id', $shopId],
                    ['draft_shifts.id', $draftShiftId],
                    ['employees.id', $data['employee_id']]
                ])
                ->get();

            if ($employee->isEmpty()) {
                return Response::fail('Invalid employee', 422);
            }

            DraftShiftEmployee::where('employee_id', $data['employee_id'])->delete();

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shop draft shift employees deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete shop draft shift employees', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to delete shop draft shift employees');
        }
    }
}
