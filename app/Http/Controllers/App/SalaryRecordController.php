<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Services\App\SalaryRecordService;

class SalaryRecordController extends Controller
{
    protected SalaryRecordService $salaryRecordService;

    public function __construct(SalaryRecordService $salaryRecordService)
    {
        $this->salaryRecordService = $salaryRecordService;
    }

    /**
     * Download the salary slip
     *
     * @param string $id
     * @return void
     */
    public function downloadSalarySlip(string $id): void
    {
        $this->salaryRecordService->downloadSalarySlip($id);
    }
}
