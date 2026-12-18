<?php

namespace Modules\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Core\Http\Requests\LoginRequest;
use Modules\Core\Http\Requests\RegisterRequest;
use Modules\Core\Http\Resources\UserResource;
use Modules\Core\Services\AuthService;

class AuthController extends ApiController
{
    public function register(RegisterRequest $request, AuthService $auth): JsonResponse
    {
        $user = $auth->register($request->validated());

        return $this->success([
            'user' => UserResource::make($user),
            'token' => $user->createToken($request->input('device_name', 'mobile'))->plainTextToken,
        ], 'تم إنشاء الحساب', 201);
    }

    public function login(LoginRequest $request, AuthService $auth): JsonResponse
    {
        $user = $auth->attempt((string) $request->validated('email'), (string) $request->validated('password'));

        return $this->success([
            'user' => UserResource::make($user),
            'token' => $user->createToken($request->input('device_name', 'mobile'))->plainTextToken,
        ], 'تم تسجيل الدخول');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(null, 'تم تسجيل الخروج');
    }
}
