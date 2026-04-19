<?php

namespace App\Http\Controllers\App;

use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\ForgotPasswordRequest;
use App\Services\Web\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
        $this->middleware('auth:api', ['except' => ['login', 'register', 'sendResetCode', 'verifyResetCode']]);
    }

    /**
     * @unauthenticated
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

    public function logout()
    {
        auth()->logout();
        return Response::ok([], 200, ['message' => 'Successfully logged out']);
    }

    public function refresh()
    {
        $token = auth()->refresh();

        return Response::ok($this->authService->respondWithToken($token), 200, ['message' => 'Success']);
    }

    public function getUserInfo(): JsonResponse
    {
        return $this->authService->getUserInfo();
    }

    protected function respondWithToken($token)
    {
        return Response::ok([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => Auth::guard()->factory()->getTTL() * 60
        ]);
    }

    /**
     * Send reset code.
     *
     * @param ForgotPasswordRequest $request
     * @return JsonResponse
     */
    public function sendResetCode(ForgotPasswordRequest $request): JsonResponse
    {
        return $this->authService->sendResetCode($request->validated());
    }

    /**
     * Verify reset code.
     *
     * @param ForgotPasswordRequest $request
     * @return JsonResponse
     */
    public function verifyResetCode(ForgotPasswordRequest $request): JsonResponse
    {
        return $this->authService->verifyResetCode($request->validated());
    }

    /**
     * Reset password.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $user = auth()->user();

        $data = $request->validate([
            'new_password' => 'required|string|between:6,60',
        ]);

        $update_data['password'] = $data['new_password'];

        return Response::ok($user->update($update_data));
    }
}
