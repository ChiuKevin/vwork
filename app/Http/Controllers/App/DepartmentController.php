<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Services\App\DepartmentService;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    protected DepartmentService $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    /**
     * Get the department employees
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showEmployees(string $id): JsonResponse
    {
        return $this->departmentService->getDepartmentEmployees($id);
    }
}
