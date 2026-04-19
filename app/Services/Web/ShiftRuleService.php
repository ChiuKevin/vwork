<?php

namespace App\Services\Web;

use App\Constants\ShiftRule as ShiftRuleConstants;
use App\Helps\Response;
use App\Models\ShiftRule;
use App\Models\ShiftRuleShiftTime;
use App\Traits\FindRecordTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftRuleService
{
    use FindRecordTrait;

    public function getShiftRules(): JsonResponse
    {
        $shiftRules = ShiftRule::where('company_id', app('company_id'))->get()->makeHidden(['company_id']);

        return Response::ok($shiftRules);
    }

    public function createShiftRule(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data['status'] = ShiftRuleConstants::STATUS['enabled'];
            $data['type'] = ShiftRuleConstants::TYPE[$data['type']];
            $data['employment_mode'] = json_encode(array_map(fn($mode) => ShiftRuleConstants::EMPLOYMENT_MODE[$mode], $data['employment_mode']));
            $data['shift_mode'] = json_encode(array_map(fn($mode) => ShiftRuleConstants::SHIFT_MODE[$mode], $data['shift_mode']));

            $shiftRule = ShiftRule::create($data);

            $shift_rule_shift_times = array_map(fn($shiftTimeId) => [
                'shift_rule_id' => $shiftRule->id,
                'shift_time_id' => $shiftTimeId,
            ], $data['shift_time_ids']);

            ShiftRuleShiftTime::insert($shift_rule_shift_times);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => 'Shift rule created successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to create shift rule', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create shift rule');
        }
    }

    public function getShiftRule(string $id): JsonResponse
    {
        $shiftRule = $this->findRecordById(ShiftRule::class, $id, false);

        $result = [
            'id'                   => $shiftRule->id,
            'status'               => $shiftRule->status,
            'type'                 => $shiftRule->type,
            'employment_mode'      => $shiftRule->employment_mode,
            'shift_mode'           => $shiftRule->shift_mode,
            'public_holiday_bonus' => $shiftRule->public_holiday_bonus,
            'shift_times'          => $shiftRule->shiftTimes->map(function ($shiftTime) {
                return [
                    'id'               => $shiftTime->id,
                    'name'             => $shiftTime->name,
                    'start_time'       => Carbon::createFromFormat('H:i:s', $shiftTime->start_time)->format('H:i'),
                    'end_time'         => Carbon::createFromFormat('H:i:s', $shiftTime->end_time)->format('H:i'),
                    'suggested_people' => $shiftTime->suggested_people,
                    'bonus'            => $shiftTime->bonus,
                ];
            }),
        ];

        return Response::ok($result);
    }

    public function updateShiftRule(array $data, string $id): JsonResponse
    {
        $shiftRule = $this->findRecordById(ShiftRule::class, $id, false);

        DB::beginTransaction();

        try {
            $data['status'] = ShiftRuleConstants::STATUS[$data['status']];
            $data['type'] = ShiftRuleConstants::TYPE[$data['type']];
            $data['employment_mode'] = json_encode(array_map(fn($mode) => ShiftRuleConstants::EMPLOYMENT_MODE[$mode], $data['employment_mode']));
            $data['shift_mode'] = json_encode(array_map(fn($mode) => ShiftRuleConstants::SHIFT_MODE[$mode], $data['shift_mode']));

            $shiftRule->update($data);

            ShiftRuleShiftTime::where('shift_rule_id', $id)->delete();

            $shift_rule_shift_times = array_map(fn($shiftTimeId) => [
                'shift_rule_id' => $shiftRule->id,
                'shift_time_id' => $shiftTimeId,
            ], $data['shift_time_ids']);

            ShiftRuleShiftTime::insert($shift_rule_shift_times);

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift rule updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to update shift rule', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update shift rule');
        }
    }

    public function deleteShiftRule(string $id): JsonResponse
    {
        $shiftRule = $this->findRecordById(ShiftRule::class, $id);
        $shiftRule->delete();

        return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Shift rule deleted successfully']);
    }

    public function getShiftRuleTimes(): JsonResponse
    {
        $shiftRuleTimes = DB::table('companies')
            ->join('shift_rules', 'shift_rules.company_id', '=', 'companies.id')
            ->join('shift_rule_shift_times', 'shift_rule_shift_times.shift_rule_id', '=', 'shift_rules.id')
            ->join('shift_times', 'shift_times.id', '=', 'shift_rule_shift_times.shift_time_id')
            ->select(
                'shift_rules.type',
                'shift_rules.employment_mode',
                'shift_times.name',
                'shift_times.start_time',
                'shift_times.end_time'
            )
            ->where('companies.id', app('company_id'))
            ->get()
            ->map(function ($shiftRuleTime) {
                $shiftRuleTime->type = __('translations.shift_rule.type.' . ShiftRuleConstants::TYPE_TEXT[$shiftRuleTime->type]);

                $employmentModes = json_decode($shiftRuleTime->employment_mode, true);
                $shiftRuleTime->employment_mode = array_map(function ($mode) {
                    return __('translations.shift_rule.employment_mode.' . ShiftRuleConstants::EMPLOYMENT_MODE_TEXT[$mode]);
                }, $employmentModes);

                $startTime = Carbon::parse($shiftRuleTime->start_time)->format('h:i a');
                $endTime = Carbon::parse($shiftRuleTime->end_time)->format('h:i a');
                $shiftRuleTime->time = "{$startTime} - {$endTime}";

                unset($shiftRuleTime->start_time, $shiftRuleTime->end_time);

                return $shiftRuleTime;
            });

        return Response::ok($shiftRuleTimes);
    }
}
