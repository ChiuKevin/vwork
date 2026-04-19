<?php

use App\Http\Controllers\App\AttendanceRuleController;
use App\Http\Controllers\App\LeaveRuleController;
use App\Http\Controllers\Web\AttendanceRecordController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BankInfoController;
use App\Http\Controllers\Web\CompanyController;
use App\Http\Controllers\Web\DepartmentController;
use App\Http\Controllers\Web\DirectorFeeController;
use App\Http\Controllers\Web\GainShareOptionController;
use App\Http\Controllers\Web\DraftShiftController;
use App\Http\Controllers\Web\EmployeeController;
use App\Http\Controllers\Web\EmployerController;
use App\Http\Controllers\Web\ExpenseRecordController;
use App\Http\Controllers\Web\ExpenseTypeController;
use App\Http\Controllers\Web\FileController;
use App\Http\Controllers\Web\GradeController;
use App\Http\Controllers\Web\LeaveRecordController;
use App\Http\Controllers\Web\PositionController;
use App\Http\Controllers\Web\RoleController;
use App\Http\Controllers\Web\SalaryAdjustmentController;
use App\Http\Controllers\Web\SalaryRecordController;
use App\Http\Controllers\Web\SalaryRuleController;
use App\Http\Controllers\Web\SalaryTypeController;
use App\Http\Controllers\Web\ShiftAdditionController;
use App\Http\Controllers\Web\ShiftController;
use App\Http\Controllers\Web\ShiftDeletionController;
use App\Http\Controllers\Web\ShiftRuleController;
use App\Http\Controllers\Web\ShiftSettingController;
use App\Http\Controllers\Web\ShiftSwapController;
use App\Http\Controllers\Web\ShopController;
use App\Http\Controllers\Web\SystemController;
use App\Http\Controllers\Web\TaxFormController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:api');
    Route::put('admin/{admin}/permissions', [AuthController::class, 'updatePermissions'])->middleware('auth:api');
});

Route::group(['middleware' => ['auth:api', 'set.company.id']], function () {
    Route::post('attachment', [FileController::class, 'store']);
    Route::apiResource('roles', RoleController::class)->middleware('access:admin');
    Route::get('constants', [SystemController::class, 'getBackendSchema']);

    Route::get('companies', [CompanyController::class, 'show']);
    Route::get('companies/brief', [CompanyController::class, 'showBrief']);
    Route::post('companies', [CompanyController::class, 'store']);
    Route::put('companies', [CompanyController::class, 'update']);
    Route::delete('companies', [CompanyController::class, 'destroy']);
    Route::get('company-structure', [CompanyController::class, 'structure']);

    Route::apiResource('employers', EmployerController::class); // 目前取 index 中有 is_primary=1 的作為僱主詳情頁顯示，show 暫時用不到

    Route::get('employees/brief', [EmployeeController::class, 'showBrief']);
    Route::get('employees/selectable', [EmployeeController::class, 'getSelectableEmployees'])->name('employees.selectable');
    Route::apiResource('employees', EmployeeController::class);

    Route::group(['prefix' => 'employees/{employee_id}'], function () {
        Route::get('profile', [EmployeeController::class, 'showProfile']); // 顯示僱員檔案下半部區域，相當於原本 employees 的 show
        Route::put('profile', [EmployeeController::class, 'updateProfile']); // 編輯僱員檔案下半部區域，相當於原本 employees 的 update
        Route::get('work-details', [EmployeeController::class, 'showWorkDetails']);
        Route::put('work-details', [EmployeeController::class, 'updateWorkDetails']);
        Route::get('shifts', [EmployeeController::class, 'showShifts']);
        Route::apiResource('leave-records', LeaveRecordController::class);
        Route::get('attendance-records', [EmployeeController::class, 'showAttendanceRecords']);
        Route::get('salary-records', [EmployeeController::class, 'showSalaryRecords']);
        Route::get('expense-records', [EmployeeController::class, 'showExpenseRecords']);
        Route::get('salary-adjustments', [EmployeeController::class, 'getSalaryAdjustments']);
        Route::get('tax-brief', [EmployeeController::class, 'showTaxBrief']);
        Route::get('tax-infos', [EmployeeController::class, 'showTaxInfoById']);
        Route::put('tax-infos', [EmployeeController::class, 'updateTaxInfoById']);
        Route::get('hong-kong-leaves', [EmployeeController::class, 'showHongKongLeaveById']);
        Route::put('hong-kong-leaves', [EmployeeController::class, 'updateHongKongLeaveById']);
        Route::get('tax-form-records', [EmployeeController::class, 'showTaxFormRecords']);
        Route::get('director-fees', [EmployeeController::class, 'showDirectorFees']);
        Route::get('gain-share-options', [EmployeeController::class, 'showGainShareOptions']);
    });

    Route::apiResource('bank-infos', BankInfoController::class);

    Route::apiResource('departments', DepartmentController::class);
    Route::patch('departments/{department}/archive', [DepartmentController::class, 'archive'])->name('departments.archive');
    Route::get('departments/{department}/structure', [DepartmentController::class, 'structure']);
    Route::get('departments/{department}/brief', [DepartmentController::class, 'showBrief']);
    Route::get('departments/{department}/employees', [DepartmentController::class, 'showEmployees']);
    Route::get('departments/{department}/positions', [DepartmentController::class, 'showPositions']);

    Route::apiResource('positions', PositionController::class);
    Route::get('positions/{position}/brief', [PositionController::class, 'showBrief']);
    Route::get('positions/{position}/employees', [PositionController::class, 'showEmployees']);

    Route::post('grades/filter-employees', [GradeController::class, 'filterEmployees'])->name('grades.filter-employees');
    Route::apiResource('grades', GradeController::class);
    Route::patch('grades/{grade}/toggle', [GradeController::class, 'toggle'])->name('grades.toggle');

    Route::get('shift-rules/times', [ShiftRuleController::class, 'getShiftRuleTimes']);
    Route::apiResource('shift-rules', ShiftRuleController::class);
    Route::get('shift-settings', [ShiftSettingController::class, 'getShiftSetting']);
    Route::put('shift-settings', [ShiftSettingController::class, 'updateShiftSetting']);

    Route::apiResource('shops', ShopController::class);
    Route::patch('shops/{shop}/archive', [ShopController::class, 'archive'])->name('shops.archive');
    Route::post('shops/{shop}/draft-shifts/generate', [DraftShiftController::class, 'generateShopDraftShifts'])->name('draft-shifts.generate');
    Route::apiResource('shops/{shop}/draft-shifts', DraftShiftController::class);
    Route::get('shops/{shop}/draft-shift', [DraftShiftController::class, 'getShopDraftShift'])->name('draft-shift.get');
    Route::put('shops/{shop}/draft-shifts/{draft_shift}/employees', [DraftShiftController::class, 'updateShopDraftShiftEmployee'])->name('draft-shifts.employee.update');
    Route::delete('shops/{shop}/draft-shifts/{draft_shift}/employees', [DraftShiftController::class, 'deleteShopDraftShiftEmployee'])->name('draft-shifts.employee.delete');
    Route::get('shops/{shop}/shifts', [ShiftController::class, 'getShopShifts']);
    Route::get('shops/{shop}/shifts/{shift}', [ShiftController::class, 'getShopShift']);
    Route::get('shops/{shop}/shifts/{shift}/employees/{employee}', [ShiftController::class, 'getShopShiftEmployee']);
    Route::get('shops/{shop}/employees/available', [ShiftController::class, 'getShopAvailableEmployees']);

    Route::get('shift-additions', [ShiftAdditionController::class, 'getShiftAdditions'])->name('shift-additions.index');
    Route::post('shift-additions', [ShiftAdditionController::class, 'createShiftAdditions'])->name('shift-additions.store');
    Route::get('shift-additions/{shift_addition}', [ShiftAdditionController::class, 'getShiftAddition'])->name('shift-additions.show');
    Route::put('shift-additions/{shift_addition}/approve', [ShiftAdditionController::class, 'approveShiftAddition'])->name('shift-additions.approve');

    Route::get('shift-deletions', [ShiftDeletionController::class, 'getShiftDeletions'])->name('shift-deletions.index');
    Route::post('shift-deletions', [ShiftDeletionController::class, 'createShiftDeletions'])->name('shift-deletions.store');
    Route::get('shift-deletions/{shift_deletion}', [ShiftDeletionController::class, 'getShiftDeletion'])->name('shift-deletions.show');
    Route::put('shift-deletions/{shift_deletion}/approve', [ShiftDeletionController::class, 'approveShiftDeletion'])->name('shift-deletions.approve');

    Route::get('shift-swaps', [ShiftSwapController::class, 'getShiftSwaps'])->name('shift-swaps.index');
    Route::get('shift-swaps/{shift_swap}', [ShiftSwapController::class, 'getShiftSwap'])->name('shift-swaps.show');
    Route::put('shift-swaps/{shift_swap}/approve', [ShiftSwapController::class, 'approveShiftSwap'])->name('shift-swaps.approve');

    Route::apiResource('attendance-rules', AttendanceRuleController::class);
    Route::apiResource('leave-rules', LeaveRuleController::class);
    Route::get('salary-records/brief', [SalaryRecordController::class, 'showBrief']);
    Route::get('salary-records', [SalaryRecordController::class, 'index']);
    Route::get('salary-records/{salary_record_id}/download', [SalaryRecordController::class, 'downloadSalarySlip']);
    Route::apiResource('salary-rules', SalaryRuleController::class);
    Route::patch('salary-rules/{salary_rule}/toggle', [SalaryRuleController::class, 'toggle'])->name('salary-rules.toggle');
    Route::apiResource('salary-types', SalaryTypeController::class);
    Route::post('salary-adjustments/filter-employees', [SalaryAdjustmentController::class, 'filterEmployees'])->name('salary-adjustments.filter-employees');
    Route::put('salary-adjustments/batch-update', [SalaryAdjustmentController::class, 'batchUpdate']);
    Route::apiResource('salary-adjustments', SalaryAdjustmentController::class);
    Route::put('expense-records/{expense_record}/approve', [ExpenseRecordController::class, 'approve'])->name('expense-records.approve');
    Route::apiResource('expense-records', ExpenseRecordController::class);
    Route::apiResource('expense-types', ExpenseTypeController::class);
    Route::post('tax-forms/generate', [TaxFormController::class, 'generateAndDownloadTaxForms']);
    Route::get('tax-forms/{tax_form}/download', [TaxFormController::class, 'downloadTaxForm']);
    Route::get('tax-forms/templates/{tax_form_category}/download', [TaxFormController::class, 'downloadTaxFormsTemplate']);
    Route::get('tax-forms', [TaxFormController::class, 'index'])->name('tax-forms.index');
    Route::get('tax-forms/{tax_form}', [TaxFormController::class, 'show']);
    Route::apiResource('director-fees', DirectorFeeController::class)->only(['show', 'update']);
    Route::patch('director-fees/{director_fee}/toggle', [DirectorFeeController::class, 'toggle'])->name('director-fees.toggle');
    Route::apiResource('gain-share-options', GainShareOptionController::class)->only(['show', 'update']);
    Route::patch('gain-share-options/{gain_share_option}/toggle', [GainShareOptionController::class, 'toggle'])->name('gain-share-options.toggle');

    Route::prefix('attendances')->group(function () {
        Route::get('', [AttendanceRecordController::class, 'companyAttendances']);
        Route::get('employee/{employees_id}', [AttendanceRecordController::class, 'companyEmployeeAttendances']);
    });
});
