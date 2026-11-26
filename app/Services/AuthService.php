<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    public function __construct(
        private readonly MediaService $mediaService,
    ) {}

    /**
     * Attempt to authenticate an admin user and record the login timestamp.
     *
     * @param  array{email: string, password: string}  $credentials
     */
    public function attemptLogin(array $credentials, bool $remember = false): bool
    {
        if (! Auth::attempt($credentials, $remember)) {
            return false;
        }

        /** @var User|null $user */
        $user = Auth::user();

        if ($user !== null) {
            $user->forceFill(['last_login_at' => now()])->save();
        }

        return true;
    }

    /**
     * Authenticate an admin user via email/password and issue a Sanctum Bearer token.
     *
     * @return array{user: User, token: string}|null
     */
    public function issueApiToken(string $email, string $password, string $deviceName = 'api-client'): ?array
    {
        $user = User::query()->where('email', $email)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            return null;
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $token = $user->createToken($deviceName)->plainTextToken;

        return [
            'user' => $user->refresh(),
            'token' => $token,
        ];
    }

    /**
     * Revoke the current Sanctum personal access token for the given user.
     */
    public function revokeCurrentApiToken(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
    }

    /**
     * Log out the authenticated admin and invalidate the active session.
     */
    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * Update profile metadata and optional avatar for the authenticated admin.
     *
     * @param  array{name: string, email: string, phone?: ?string}  $data
     */
    public function updateProfile(User $user, array $data, ?UploadedFile $avatar = null): User
    {
        $oldAvatar = $user->avatar;

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
        ]);

        if ($avatar !== null) {
            $user->avatar = $this->mediaService->uploadImage($avatar, 'avatars');
        }

        $user->save();

        if ($avatar !== null && $oldAvatar !== null) {
            $this->mediaService->deleteImage($oldAvatar);
        }

        return $user->refresh();
    }

    /**
     * Update the admin user's password and record the change timestamp.
     */
    public function changePassword(User $user, string $newPassword): User
    {
        $user->forceFill([
            'password' => $newPassword,
            'password_changed_at' => now(),
        ])->save();

        return $user->refresh();
    }

    /**
     * Terminate all other database sessions belonging to the user.
     */
    public function logoutOtherDevices(User $user, string $currentSessionId): int
    {
        if (! Schema::hasTable('sessions')) {
            return 0;
        }

        return DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->delete();
    }
}
