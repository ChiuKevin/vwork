<?php

namespace App\Http\Controllers\Web;

use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\CompanyAttendancesRequest;
use App\Http\Requests\Web\CompanyEmployeeAttendancesRequest;
use App\Services\Web\AttendanceRecordService;
use Illuminate\Http\JsonResponse;

class AttendanceRecordController extends Controller
{

    protected $attendanceRecordService;

    public function __construct(AttendanceRecordService $attendanceRecordService)
    {
        $this->attendanceRecordService = $attendanceRecordService;
    }

    public function companyAttendances(CompanyAttendancesRequest $request, $company_id)
    {
        $request->validated();
        $date = $request->get('date') ?? date('Y-m-d');
        $departments = $request->get('departments') ?? '';
        $filterStatus = $request->get('filterStatus') ?? '';
        $result = $this->attendanceRecordService->getCompanyAttendances([
            'companyId'    => $company_id,
            'date'         => $date,
            'departments'  => $departments,
            'filterStatus' => $filterStatus
        ]);
        return Response::ok(null, JsonResponse::HTTP_OK, ['data' => $result]);
    }

    public function companyEmployeeAttendances(CompanyEmployeeAttendancesRequest $request, $company_id, $employees_id)
    {
        $request->validated();
        $date = $request->get('date') ?? date('Y-m-d');
        $result = $this->attendanceRecordService->getCompanyEmployeeAttendances([
            'companyId'   => $company_id,
            'employeesId' => $employees_id,
            'date'        => $date
        ]);
        return Response::ok(null, JsonResponse::HTTP_OK, ['data' => $result]);
    }
}
