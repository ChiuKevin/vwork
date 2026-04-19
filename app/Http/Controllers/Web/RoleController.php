<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\RoleRequest;
use App\Services\Web\RoleService;
use Illuminate\Http\JsonResponse;

class RoleController extends Controller
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Get Roles
     */
    public function index(): JsonResponse
    {
        return $this->roleService->getRoles();
    }

    /**
     * Create Role
     */
    public function store(RoleRequest $request): JsonResponse
    {
        return $this->roleService->createRole($request->validated());
    }

    /**
     * Get Role
     */
    public function show(string $id): JsonResponse
    {
        return $this->roleService->getRole($id);
    }

    /**
     * Update Role
     */
    public function update(RoleRequest $request, string $id): JsonResponse
    {
        return $this->roleService->updateRole($request->validated(), $id);
    }

    /**
     * Delete Role
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->roleService->deleteRole($id);
    }
}
