<?php

namespace App\Http\Controllers\Web;

use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ApprovalShiftsMonthlyRequest;
use App\Http\Requests\Web\DepartmentApprovalShiftsRequest;
use App\Http\Requests\Web\DraftShiftsMonthlyRequest;
use App\Http\Requests\Web\ShiftRequest;
use App\Http\Requests\Web\UpdateShiftRequest;
use App\Services\Web\ShiftService;
use Illuminate\Http\JsonResponse;

class ShiftController extends Controller
{
    protected ShiftService $shiftService;

    public function __construct(ShiftService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    /**
     * Get Available Employees
     */
    public function getShopAvailableEmployees(string $id): JsonResponse
    {
        return $this->shiftService->getShopAvailableEmployees($id);
    }

    /**
     * Get Shop Shifts
     */
    public function getShopShifts(ShiftRequest $request, $id): JsonResponse
    {
        return $this->shiftService->getShopShifts($request->validated(), $id);
    }

    /**
     * Get Shop Shift
     */
    public function getShopShift(string $shop, string $shift): JsonResponse
    {
        return $this->shiftService->getShopShift($shop, $shift);
    }

    /**
     * Get Shop Shift Employee
     */
    public function getShopShiftEmployee(string $shop, string $shift, string $employee): JsonResponse
    {
        return $this->shiftService->getShopShiftEmployee($shop, $shift, $employee);
    }

    public function approvalDepartments(DepartmentApprovalShiftsRequest $request, $company_id)
    {
        $request->validated();
        $result = $this->shiftService->getApprovalByDepartments($request->all(), $company_id);
        return Response::ok(null, JsonResponse::HTTP_OK, ['data' => $result]);
    }

    public function updateShift(UpdateShiftRequest $request, $company_id)
    {
        $request->validated();
        $result = $this->shiftService->updateShift($request->all(), $company_id);
        return Response::ok(null, JsonResponse::HTTP_OK, ['message' => $result['message']]);
    }

    public function approvalMonthly(ApprovalShiftsMonthlyRequest $request, $company_id)
    {
        $request->validated();
        $result = $this->shiftService->saveApprovalMonthly($request->all(), $company_id);
        return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => $result['message']]);
    }

    public function draftMonthly(DraftShiftsMonthlyRequest $request, $company_id)
    {
        $request->validated();
        $result = $this->shiftService->saveDraftMonthly($request->all(), $company_id);
        return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => $result['message']]);
    }

    public function allYearly($company_id, $year)
    {
        $result = $this->shiftService->getAllYearly([
            'companyId' => $company_id,
            'year'      => $year
        ]);
        return Response::ok(null, JsonResponse::HTTP_OK, ['data' => $result]);
    }

    public function allMonthly($company_id, $year, $month)
    {
        $result = $this->shiftService->getAllMonthly([
            'companyId' => $company_id,
            'year'      => $year,
            'month'     => $month
        ]);
        return Response::ok(null, JsonResponse::HTTP_OK, ['data' => $result]);
    }
}
