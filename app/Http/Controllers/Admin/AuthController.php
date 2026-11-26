<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChangePasswordRequest;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Requests\Admin\ProfileRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * Display the admin login screen.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Authenticate an admin user and establish a secure session.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);
        $remember = $request->boolean('remember');

        if (! $this->authService->attemptLogin($credentials, $remember)) {
            return back()
                ->withInput($request->only(['email', 'remember']))
                ->withErrors([
                    'email' => 'Tài khoản hoặc mật khẩu không chính xác.',
                ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Terminate the current admin session.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout($request);

        return redirect()->route('admin.login');
    }

    /**
     * Show the authenticated admin profile and password management screen.
     */
    public function editProfile(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $role = $user->role instanceof UserRole ? $user->role : UserRole::Admin;

        return view('admin.profile.edit', [
            'user' => $user,
            'role' => $role,
            'permissions' => $role->permissions(),
            'deviceLabel' => $this->describeDevice($request->userAgent()),
        ]);
    }

    /**
     * Update the authenticated admin's profile details and optional avatar.
     */
    public function updateProfile(ProfileRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->authService->updateProfile(
            $user,
            $request->safe()->only(['name', 'email', 'phone']),
            $request->file('avatar'),
        );

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Cập nhật thông tin tài khoản thành công.');
    }

    /**
     * Update the authenticated admin's password after verifying the current password.
     */
    public function changePassword(ChangePasswordRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->authService->changePassword($user, (string) $request->validated('password'));

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Cập nhật mật khẩu thành công.');
    }

    /**
     * Terminate all other active sessions belonging to the authenticated admin.
     */
    public function logoutOtherDevices(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->authService->logoutOtherDevices($user, $request->session()->getId());

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Đã đăng xuất khỏi các thiết bị khác.');
    }

    private function describeDevice(?string $userAgent): string
    {
        $ua = (string) $userAgent;

        $browser = match (true) {
            str_contains($ua, 'Edg') => 'Edge',
            str_contains($ua, 'Chrome') => 'Chrome',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Safari') => 'Safari',
            default => 'Trình duyệt Web',
        };

        $os = match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Mac') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone'), str_contains($ua, 'iPad') => 'iOS',
            default => 'Desktop',
        };

        return "{$browser} · {$os}";
    }
}
