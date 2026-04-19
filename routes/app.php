<?php

use App\Http\Controllers\App\AuthController;
use App\Http\Controllers\App\CompanyController;
use App\Http\Controllers\App\DepartmentController;
use App\Http\Controllers\App\EmployeeController;
use App\Http\Controllers\App\ExpenseRecordController;
use App\Http\Controllers\App\FileController;
use App\Http\Controllers\App\SalaryRecordController;
use App\Http\Controllers\App\ShiftEditController;
use App\Http\Controllers\App\ShiftEditManagementController;
use App\Http\Controllers\App\ShiftSubmissionController;
use App\Http\Controllers\App\ShiftSwapController;
use App\Http\Controllers\App\ShiftSwapManagementController;
use App\Http\Controllers\App\SystemController;
use Illuminate\Support\Facades\Route;

Route::get('guest/constants', [SystemController::class, 'getGuestConstants']);
Route::get('maintenance', [SystemController::class, 'getMaintenanceStatus']);
Route::get('version', [SystemController::class, 'getAppVersions']);
Route::get('market', [SystemController::class, 'getAppMarketInfo']);

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'getUserInfo']);
    Route::post('forgot-password', [AuthController::class, 'sendResetCode']);
    Route::post('verify-reset-code', [AuthController::class, 'verifyResetCode'])->name('verify.reset.code');
    Route::put('password', [AuthController::class, 'resetPassword']);
});

Route::group(['middleware' => ['auth:api', 'set.company.id']], function () {
    Route::get('dashboard/{employeeId}', [SystemController::class, 'getDashboardInfos']);
    Route::get('departments/{department}/employees', [DepartmentController::class, 'showEmployees']);
    Route::get('company-structure', [CompanyController::class, 'structure']);
    Route::get('constants', [SystemController::class, 'getConstants']);
    Route::post('manual/attendance', [SystemController::class, 'manualAttendance']);
    Route::post('attachment', [FileController::class, 'store']);

    Route::get('employees/shift-mode/groups', [EmployeeController::class, 'getEmployeesGroupedByShiftMode']);

    Route::get('employees/{employee}/salary-records-list', [EmployeeController::class, 'getSalaryRecordsList']);
    Route::get('employees/{employee}/salary-records', [EmployeeController::class, 'getEmployeeSalaryRecords']);
    Route::get('employees/{employee}/expense-records', [EmployeeController::class, 'getEmployeeExpenseRecords']);
    Route::get('employees/{employee}/tax-form-years', [EmployeeController::class, 'showTaxFormYears']);
    Route::post('employees/{employee}/tax-forms/{tax_year}/download', [EmployeeController::class, 'downloadTaxForm']);
    Route::get('salary-records/{salary_record_id}/download', [SalaryRecordController::class, 'downloadSalarySlip']);

    Route::put('expense-records/{expense_record}/approve', [ExpenseRecordController::class, 'approve'])->name('expense-records.approve');
    Route::put('expense-records/batch-approve', [ExpenseRecordController::class, 'batchApprove'])->name('expense-records.batch-approve');
    Route::apiResource('expense-records', ExpenseRecordController::class);

    Route::get('shift-submissions/applications', [ShiftSubmissionController::class, 'getShiftSubmissionsApplications'])->name('shift-submissions.applications');
    Route::get('shift-submissions/applications/{application}', [ShiftSubmissionController::class, 'getShiftSubmissionsApplication'])->name('shift-submissions.application');
    Route::get('shift-submissions/calendar', [ShiftSubmissionController::class, 'getCalendar'])->name('shift-submissions.calendar');
    Route::post('shift-submissions/submit', [ShiftSubmissionController::class, 'submitDraftShifts'])->name('shift-submissions.submit');

    Route::get('shift-edits/applications', [ShiftEditController::class, 'getShiftEditsApplications'])->name('shift-edits.applications');
    Route::get('shift-edits/applications/detail', [ShiftEditController::class, 'getShiftEditsApplicationDetail'])->name('shift-edits.applications.detail');
    Route::get('shift-edits/calendar', [ShiftEditController::class, 'getShiftEditsCalendar'])->name('shift-edits.calendar');
    Route::post('shift-edits/shift-additions', [ShiftEditController::class, 'submitShiftAddition'])->name('shift-edits.shift-additions');
    Route::post('shift-edits/shift-deletions', [ShiftEditController::class, 'submitShiftDeletion'])->name('shift-edits.shift-deletions');
    Route::post('shift-edits/shift-changes', [ShiftEditController::class, 'submitShiftChange'])->name('shift-edits.shift-changes');

    Route::middleware('access:admin,approve_shift_edit')->group(function () {
        Route::get('shift-edits/management/applications', [ShiftEditManagementController::class, 'getShiftEditApplications'])->name('shift-edits.management.applications');
        Route::get('shift-edits/management/applications/detail', [ShiftEditManagementController::class, 'getShiftEditApplicationDetail'])->name('shift-edits.management.applications.detail');
        Route::get('shift-edits/management/applications/check', [ShiftEditManagementController::class, 'checkShiftEditApplication'])->name('shift-edits.management.applications.check');
        Route::post('shift-edits/management/applications/approve', [ShiftEditManagementController::class, 'approveShiftEditApplication'])->name('shift-edits.management.applications.approve');
    });

    Route::get('shift-swaps/applications', [ShiftSwapController::class, 'getShiftSwapApplications'])->name('shift-swaps.applications');
    Route::get('shift-swaps/applications/detail', [ShiftSwapController::class, 'getShiftSwapApplicationDetail'])->name('shift-swaps.applications.detail');
    Route::post('shift-swaps/applications/detail/respond', [ShiftSwapController::class, 'respondInvitation'])->name('shift-swaps.applications.detail.respond');
    Route::get('shift-swaps/current-shifts', [ShiftSwapController::class, 'getCurrentShifts'])->name('shift-swaps.current-shifts');
    Route::get('shift-swaps/target-shifts', [ShiftSwapController::class, 'getTargetShifts'])->name('shift-swaps.target-shifts');
    Route::post('shift-swaps/submit', [ShiftSwapController::class, 'submitShiftSwap'])->name('shift-swaps.submit');

    Route::middleware('access:admin,approve_shift_swap')->group(function () {
        Route::get('shift-swaps/management/applications', [ShiftSwapManagementController::class, 'getShiftSwapApplications'])->name('shift-swaps.management.applications');
        Route::get('shift-swaps/management/applications/{application}', [ShiftSwapManagementController::class, 'getShiftSwapApplicationDetail'])->name('shift-swaps.management.applications.detail');
        Route::post('shift-swaps/management/applications/approve', [ShiftSwapManagementController::class, 'approveShiftSwapApplication'])->name('shift-swaps.management.applications.approve');
    });
});
