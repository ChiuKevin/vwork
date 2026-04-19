<?php

namespace App\Services\Web;

use App\Constants\General;
use App\Helps\Response;
use App\Models\Employee;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RoleService
{
    public function getRoles(): JsonResponse
    {
        $roles = Role::where('company_id', app('company_id'))
            ->select('id', 'status', 'code', 'name')
            ->get();

        foreach ($roles as $role) {
            $role->status = General::STATUS_TEXT[$role->status];
        }

        return Response::ok($roles);
    }

    public function createRole(array $data): JsonResponse
    {
        DB::beginTransaction();

        try {
            $companyId = app('company_id');

            $role = Role::create([
                'company_id' => $companyId,
                'code'       => $data['code'],
                'name'       => $data['name'],
                'guard_name' => 'api',
            ]);

            if (!empty($data['permission_ids'])) {
                $role->syncPermissions($data['permission_ids']);
            }

            $employeeQuery = Employee::query()
                ->where('employees.company_id', $companyId);

            match ($data['type']) {
                'department' =>
                $employeeQuery->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                    ->whereIn('employee_work_details.department_id', $data['target_ids']),
                'position' =>
                $employeeQuery->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                    ->whereIn('employee_work_details.position_id', $data['target_ids']),
                'employee' =>
                $employeeQuery->whereIn('employees.id', $data['target_ids']),
                default => throw new Exception('Invalid type'),
            };

            $userIds = $employeeQuery->pluck('employees.user_id')->toArray();

            if (!empty($userIds)) {
                $insert = [];

                foreach ($userIds as $userId) {
                    $insert[] = [
                        'role_id'    => $role->id,
                        'model_type' => User::class,
                        'model_id'   => $userId,
                    ];
                }

                DB::table('model_has_roles')->insert($insert);
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_CREATED, ['message' => 'Role created successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to create role', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create role');
        }
    }

    public function getRole(string $id): JsonResponse
    {
        $role = Role::where([['id', $id], ['company_id', app('company_id')]])
            ->select('id', 'code', 'name')
            ->first();

        if (!$role) {
            return Response::fail('Role not found', 404);
        }

        $employees = User::join('employees', 'users.id', '=', 'employees.user_id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('positions', 'positions.id', '=', 'employee_work_details.position_id')
            ->where('employees.company_id', app('company_id'))
            ->whereIn('users.id', function ($query) use ($id) {
                $query->select('model_id')
                    ->from('model_has_roles')
                    ->where('role_id', $id)
                    ->where('model_type', User::class);
            })
            ->select(
                'employees.id',
                DB::raw("CONCAT(employees.first_name_zh, ' ', employees.last_name_zh) as name_zh"),
                DB::raw("CONCAT(employees.first_name_en, ' ', employees.last_name_en) as name_en"),
                'positions.name_' . app('locale') . ' as position'
            )
            ->get();

        $permissions = Role::find($id)->permissions;

        $data = [
            'id'          => $role->id,
            'code'        => $role->code,
            'name'        => $role->name,
            'employees'   => $employees,
            'permissions' => $permissions,
        ];

        return Response::ok($data);
    }

    public function updateRole(array $data, string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $role = Role::where([['id', $id], ['company_id', app('company_id')]])->first();

            if (!$role) {
                return Response::fail('Role not found', 404);
            }

            $role->update([
                'code' => $data['code'],
                'name' => $data['name'],
            ]);

            if (!empty($data['permission_ids'])) {
                $role->syncPermissions($data['permission_ids']);
            }

            $employeeQuery = Employee::query()->where('company_id', app('company_id'));

            match ($data['type']) {
                'department' =>
                $employeeQuery->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                    ->whereIn('employee_work_details.department_id', $data['target_ids']),
                'position' =>
                $employeeQuery->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                    ->whereIn('employee_work_details.position_id', $data['target_ids']),
                'employee' =>
                $employeeQuery->whereIn('employees.id', $data['target_ids']),
                default => throw new Exception('Invalid type'),
            };

            $userIds = $employeeQuery->pluck('employees.user_id')->toArray();

            DB::table('model_has_roles')
                ->where('role_id', $role->id)
                ->where('model_type', User::class)
                ->delete();

            if (!empty($userIds)) {
                $insert = [];

                foreach ($userIds as $userId) {
                    $insert[] = [
                        'role_id'    => $role->id,
                        'model_type' => User::class,
                        'model_id'   => $userId,
                    ];
                }

                DB::table('model_has_roles')->insert($insert);
            }

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Role updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to update role', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update role');
        }
    }

    public function deleteRole(string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $role = Role::where([['id', $id], ['company_id', app('company_id')]])->first();

            if (!$role) {
                return Response::fail('Role not found', 404);
            }

            DB::table('model_has_roles')->where('role_id', $role->id)->delete();

            DB::table('role_has_permissions')->where('role_id', $role->id)->delete();

            $role->delete();

            DB::commit();

            return Response::ok(null, JsonResponse::HTTP_OK, ['message' => 'Role deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete role', ['exception' => $e]);

            return Response::fail('Failed to delete role');
        }
    }
}
