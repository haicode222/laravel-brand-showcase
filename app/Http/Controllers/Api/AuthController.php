<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChangePasswordRequest;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Requests\Admin\ProfileRequest;
use App\Http\Resources\AdminUserResource;
use App\Models\User;
use App\Services\AuthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * Authenticate an admin account and issue a Sanctum Bearer token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);
        $deviceName = trim((string) $request->input('device_name', 'api-client')) ?: 'api-client';

        $issued = $this->authService->issueApiToken(
            $credentials['email'],
            $credentials['password'],
            $deviceName,
        );

        if ($issued === null) {
            return ApiResponse::error(
                'Tài khoản hoặc mật khẩu không chính xác.',
                Response::HTTP_UNAUTHORIZED,
            );
        }

        return ApiResponse::success([
            'token' => $issued['token'],
            'token_type' => 'Bearer',
            'user' => (new AdminUserResource($issued['user']))->resolve(),
        ], 'Đăng nhập quản trị thành công');
    }

    /**
     * Revoke the current Sanctum Bearer token.
     */
    public function logout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->authService->revokeCurrentApiToken($user);

        return ApiResponse::success(null, 'Đăng xuất thành công');
    }

    /**
     * Return the currently authenticated admin user's profile.
     */
    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return ApiResponse::success(
            (new AdminUserResource($user))->resolve(),
            'Truy xuất thông tin tài khoản thành công',
        );
    }

    /**
     * Update the authenticated admin user's profile details and optional avatar.
     */
    public function updateProfile(ProfileRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $updated = $this->authService->updateProfile(
            $user,
            $request->safe()->only(['name', 'email', 'phone']),
            $request->file('avatar'),
        );

        return ApiResponse::success(
            (new AdminUserResource($updated))->resolve(),
            'Cập nhật thông tin tài khoản thành công.',
        );
    }

    /**
     * Change the authenticated admin user's password after verifying the current password.
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->authService->changePassword($user, (string) $request->validated('password'));

        return ApiResponse::success(null, 'Cập nhật mật khẩu thành công.');
    }
}
