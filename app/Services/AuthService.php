<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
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
     * Build a readable device label from a raw HTTP User-Agent string.
     */
    public function describeUserAgent(?string $userAgent): string
    {
        $ua = (string) $userAgent;

        $browser = match (true) {
            str_contains($ua, 'Edg') => 'Edge',
            str_contains($ua, 'Chrome') => 'Chrome',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Safari') => 'Safari',
            $ua !== '' && (str_contains($ua, 'curl') || str_contains($ua, 'Postman')) => 'API Client',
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

    /**
     * Retrieve active database sessions and API token count for the admin user.
     *
     * @return array{
     *     driver: string,
     *     supports_tracking: bool,
     *     sessions: list<array{
     *         id: string,
     *         device: string,
     *         ip_address: string,
     *         last_active_at: string,
     *         last_active_human: string,
     *         is_current: bool
     *     }>,
     *     other_sessions_count: int,
     *     api_tokens_count: int
     * }
     */
    public function getActiveSessions(
        User $user,
        string $currentSessionId,
        ?string $currentIp = null,
        ?string $currentUserAgent = null,
    ): array {
        $sessions = [];
        $hasCurrentRow = false;

        if (Schema::hasTable('sessions')) {
            $rows = DB::table('sessions')
                ->where('user_id', $user->id)
                ->orderByDesc('last_activity')
                ->get(['id', 'ip_address', 'user_agent', 'last_activity']);

            foreach ($rows as $row) {
                $isCurrent = $row->id === $currentSessionId;
                if ($isCurrent) {
                    $hasCurrentRow = true;
                }

                $timestamp = Carbon::createFromTimestamp((int) $row->last_activity);

                $sessions[] = [
                    'id' => (string) $row->id,
                    'device' => $this->describeUserAgent($row->user_agent),
                    'ip_address' => (string) ($row->ip_address ?: 'Không rõ IP'),
                    'last_active_at' => $timestamp->format('d/m/Y · H:i'),
                    'last_active_human' => $isCurrent
                        ? 'Đang hoạt động'
                        : $timestamp->copy()->locale('vi')->diffForHumans(),
                    'is_current' => $isCurrent,
                ];
            }
        }

        if ($currentSessionId !== '' && ! $hasCurrentRow) {
            array_unshift($sessions, [
                'id' => $currentSessionId,
                'device' => $this->describeUserAgent($currentUserAgent),
                'ip_address' => (string) ($currentIp ?: '127.0.0.1'),
                'last_active_at' => now()->format('d/m/Y · H:i'),
                'last_active_human' => 'Đang hoạt động',
                'is_current' => true,
            ]);
        }

        usort($sessions, static function (array $left, array $right): int {
            if ($left['is_current'] !== $right['is_current']) {
                return $left['is_current'] ? -1 : 1;
            }

            return 0;
        });

        $otherSessionsCount = count(array_filter(
            $sessions,
            static fn (array $session): bool => ! $session['is_current'],
        ));

        $apiTokensCount = Schema::hasTable('personal_access_tokens')
            ? $user->tokens()->count()
            : 0;

        return [
            'driver' => (string) config('session.driver'),
            'supports_tracking' => Schema::hasTable('sessions'),
            'sessions' => $sessions,
            'other_sessions_count' => $otherSessionsCount,
            'api_tokens_count' => $apiTokensCount,
        ];
    }

    /**
     * Revoke a single non-current database session and rotate remember token.
     */
    public function revokeSession(User $user, string $sessionId, string $currentSessionId): bool
    {
        if ($sessionId === '' || $sessionId === $currentSessionId || ! Schema::hasTable('sessions')) {
            return false;
        }

        $deleted = DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', $sessionId)
            ->delete();

        if ($deleted > 0) {
            $this->rotateRememberToken($user);

            return true;
        }

        return false;
    }

    /**
     * Terminate all other database sessions, Sanctum API tokens, and remember tokens for the user.
     *
     * @return array{sessions_revoked: int, tokens_revoked: int}
     */
    public function logoutOtherDevices(User $user, string $currentSessionId): array
    {
        $sessionsRevoked = Schema::hasTable('sessions')
            ? DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', $currentSessionId)
                ->delete()
            : 0;

        $tokensRevoked = Schema::hasTable('personal_access_tokens')
            ? $user->tokens()->delete()
            : 0;

        if ($sessionsRevoked > 0 || $user->remember_token !== null) {
            $this->rotateRememberToken($user);
        }

        return [
            'sessions_revoked' => $sessionsRevoked,
            'tokens_revoked' => $tokensRevoked,
        ];
    }

    private function rotateRememberToken(User $user): void
    {
        $user->forceFill([
            'remember_token' => Str::random(60),
        ])->save();
    }
}
