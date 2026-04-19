<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class Access
{
    public function handle(Request $request, Closure $next, string ...$values)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            return response()->json(['status' => 401, 'message' => 'Unauthorized'], 401);
        }

        $companyId = app('company_id');

        $roles = Role::whereIn('name', $values)->where('company_id', $companyId)->pluck('name')->toArray();
        $permissions = Permission::whereIn('name', $values)->pluck('name')->toArray();

        if (empty($roles) && empty($permissions)) {
            return response()->json(['status' => 403, 'message' => 'Permission denied'], 403);
        }

        if ($user->hasAnyRole($roles) || $user->hasAnyPermission($permissions)) {
            return $next($request);
        }

        return response()->json(['status' => 403, 'message' => 'Permission denied'], 403);
    }
}
