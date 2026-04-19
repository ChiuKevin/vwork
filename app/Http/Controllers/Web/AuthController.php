<?php

namespace App\Http\Controllers\Web;

use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Admin login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $credentials = $request->only('email', 'password');

        if (!$token = Auth::guard()->attempt($credentials)) {
            return response::fail('Unauthorized', 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Admin logout
     */
    public function logout()
    {
        Auth::guard()->logout();

        return Response::ok(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token
     */
    public function refresh()
    {
        return $this->respondWithToken(Auth::guard()->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param string $token
     *
     */
    protected function respondWithToken($token)
    {
        return Response::ok([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => Auth::guard()->factory()->getTTL() * 60
        ]);
    }

    /**
     * Admin Profile
     */
    public function me()
    {
        $user = Auth::guard()->user();

        $user_employee = Employee::where([
            'user_id' => $user->id,
        ])->first();

        $user_company = $user_employee ? Company::with(['logo'])->find($user_employee->company_id) : null;

        if ($user_company) {
            $user_company->name = (app('locale') === 'zh') ? $user_company->name_zh : $user_company->name_en;
        }

        $permissions = $user->getAllPermissions()->pluck('name');

        return Response::ok([
            'id'          => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'companies'   => $user_company ? [
                'name'  => $user_company->name,
                'email' => $user_company->email,
                'logo'  => $user_company->logo,
            ] : null,
            'permissions' => $permissions,
        ]);
    }

    /**
     * Admin Update Permissions
     */
    public function updatePermissions(Request $request, $adminId)
    {
        // 驗證請求
        $validated = $request->validate([
            'permissions'   => 'required|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $admin = Admin::findOrFail($adminId);

        // 同步新的權限
        $admin->syncPermissions($validated['permissions']);

        return Response::ok([
            'message'     => 'Permissions updated successfully.',
            'permissions' => $admin->getAllPermissions()->pluck('name', 'title', 'category'),
        ]);
    }
}
