<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\DepartmentRequest;
use App\Services\Web\DepartmentService;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    protected DepartmentService $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    /**
     * Get departments
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->departmentService->getAllDepartments();
    }

    /**
     * Create department
     *
     * @param DepartmentRequest $request
     * @return JsonResponse
     */
    public function store(DepartmentRequest $request): JsonResponse
    {
        return $this->departmentService->createDepartment($request->validated());
    }

    /**
     * Get the specific department
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->departmentService->getDepartmentById($id);
    }

    /**
     * Update the specific department
     *
     * @param DepartmentRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(DepartmentRequest $request, string $id): JsonResponse
    {
        return $this->departmentService->updateDepartmentById($request->validated(), $id);
    }

    /**
     * Delete the specific department
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->departmentService->deleteDepartment($id);
    }

    /**
     * Archive the specific department
     *
     * @param DepartmentRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function archive(DepartmentRequest $request, string $id): JsonResponse
    {
        return $this->departmentService->archiveDepartment($request->validated(), $id);
    }


    /**
     * Get department brief
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showBrief(string $id): JsonResponse
    {
        return $this->departmentService->getDepartmentBrief($id);
    }

    /**
     * Get department organization chart
     *
     * @param string $id
     * @return JsonResponse
     */
    public function structure(string $id): JsonResponse
    {
        return $this->departmentService->getStructure($id);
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

    /**
     * Get the department positions
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showPositions(string $id): JsonResponse
    {
        return $this->departmentService->getDepartmentPositions($id);
    }
}
