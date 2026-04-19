<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\EmployerRequest;
use App\Services\Web\EmployerService;
use Illuminate\Http\JsonResponse;

class EmployerController extends Controller
{
    protected EmployerService $employerService;

    public function __construct(EmployerService $employerService)
    {
        $this->employerService = $employerService;
    }

    /**
     * Get employers
     */
    public function index()
    {
        return $this->employerService->getEmployers();
    }

    /**
     * Create employer
     */
    public function store(EmployerRequest $request): JsonResponse
    {
        return $this->employerService->createEmployer($request->validated());
    }

    /**
     * Get employer
     */
    public function show(string $id): JsonResponse
    {
        return $this->employerService->getEmployer($id);
    }

    /**
     * Update employer
     */
    public function update(EmployerRequest $request, string $id)
    {
        return $this->employerService->updateEmployer($request->validated(), $id);
    }

    /**
     * Delete employer
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->employerService->deleteEmployer($id);
    }
}
