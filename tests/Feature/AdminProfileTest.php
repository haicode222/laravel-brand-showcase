<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_screen_displays_admin_info_and_permissions(): void
    {
        $admin = User::factory()->create([
            'name' => 'Hoàng Lệnh',
            'email' => 'admin@hvl99.vn',
            'phone' => '0912 345 678',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.profile.edit'));

        $response->assertOk()
            ->assertSee('Hoàng Lệnh')
            ->assertSee('admin@hvl99.vn')
            ->assertSee('Quản trị viên')
            ->assertSee('Toàn quyền')
            ->assertDontSee('>Hủy<', false);
    }

    public function test_profile_hides_initial_badge_without_inline_flex_conflict_when_avatar_is_present(): void
    {
        $adminWithAvatar = User::factory()->create([
            'name' => 'Hoàng Lệnh',
            'avatar' => 'avatars/sample-avatar.jpg',
        ]);

        $response = $this->actingAs($adminWithAvatar)->get(route('admin.profile.edit'));

        $response->assertOk();
        $html = $response->getContent();
        $this->assertMatchesRegularExpression('/id="profile-avatar-initial"[^>]*class="[^"]*\bhidden\b[^"]*"/', $html);
        $this->assertDoesNotMatchRegularExpression('/id="profile-avatar-initial"[^>]*class="[^"]*\binline-flex\b[^"]*"/', $html);
    }

    public function test_admin_can_update_profile_details_and_avatar(): void
    {
        Storage::fake('public');

        $oldAvatar = UploadedFile::fake()->image('old.jpg')->store('avatars', 'public');
        $admin = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@hvl99.vn',
            'avatar' => $oldAvatar,
        ]);

        $newAvatar = UploadedFile::fake()->image('new-avatar.png', 200, 200);

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => 'Hoàng Văn Lệnh',
            'email' => 'lenh@hvl99.vn',
            'phone' => '0866 545 789',
            'avatar' => $newAvatar,
        ]);

        $response->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success', 'Cập nhật thông tin tài khoản thành công.');

        $admin->refresh();
        $this->assertSame('Hoàng Văn Lệnh', $admin->name);
        $this->assertSame('lenh@hvl99.vn', $admin->email);
        $this->assertSame('0866 545 789', $admin->phone);
        $this->assertNotNull($admin->avatar);
        Storage::disk('public')->assertMissing($oldAvatar);
        Storage::disk('public')->assertExists($admin->avatar);
    }

    public function test_admin_avatar_upload_succeeds_even_when_uploaded_file_realpath_returns_false(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'name' => 'Hoàng Văn Lệnh',
            'email' => 'avatar-test@hvl99.vn',
        ]);

        $tempPath = tempnam(sys_get_temp_dir(), 'hvl99-avatar-');
        $this->assertNotFalse($tempPath);

        $imageResource = imagecreatetruecolor(40, 40);
        imagepng($imageResource, $tempPath);
        imagedestroy($imageResource);

        $avatarWithFalseRealPath = new class($tempPath, 'avatar.png', 'image/png', UPLOAD_ERR_OK, true) extends UploadedFile
        {
            public function getRealPath(): string|false
            {
                return false;
            }
        };

        try {
            $response = $this->actingAs($admin)->put(route('admin.profile.update'), [
                'name' => 'Hoàng Văn Lệnh',
                'email' => 'avatar-test@hvl99.vn',
                'phone' => '0912345678',
                'avatar' => $avatarWithFalseRealPath,
            ]);

            $response->assertRedirect(route('admin.profile.edit'))
                ->assertSessionHas('success', 'Cập nhật thông tin tài khoản thành công.');

            $admin->refresh();
            $this->assertNotNull($admin->avatar);
            $this->assertStringStartsWith('avatars/', $admin->avatar);
            Storage::disk('public')->assertExists($admin->avatar);
        } finally {
            @unlink($tempPath);
        }
    }

    public function test_profile_update_rejects_duplicate_email_of_another_user(): void
    {
        User::factory()->create(['email' => 'taken@hvl99.vn']);
        $admin = User::factory()->create(['email' => 'admin@hvl99.vn']);

        $response = $this->actingAs($admin)
            ->from(route('admin.profile.edit'))
            ->put(route('admin.profile.update'), [
                'name' => 'Hoàng Lệnh',
                'email' => 'taken@hvl99.vn',
            ]);

        $response->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHasErrors('email');
        $this->assertSame(
            'Địa chỉ email này đã được sử dụng bởi tài khoản khác.',
            session('errors')->first('email'),
        );
    }

    public function test_admin_can_change_password_with_valid_current_password(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('OldPass123'),
            'password_changed_at' => now()->subMonth(),
        ]);

        $response = $this->actingAs($admin)->put(route('admin.profile.password'), [
            'current_password' => 'OldPass123',
            'password' => 'NewStrongPass123',
            'password_confirmation' => 'NewStrongPass123',
        ]);

        $response->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success', 'Cập nhật mật khẩu thành công.');

        $admin->refresh();
        $this->assertTrue(Hash::check('NewStrongPass123', $admin->password));
        $this->assertTrue($admin->password_changed_at->isToday());
    }

    public function test_change_password_rejects_incorrect_current_password_and_weak_passwords(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('OldPass123'),
        ]);

        $wrongCurrent = $this->actingAs($admin)
            ->from(route('admin.profile.edit'))
            ->put(route('admin.profile.password'), [
                'current_password' => 'WrongOldPass1',
                'password' => 'NewStrongPass123',
                'password_confirmation' => 'NewStrongPass123',
            ]);

        $wrongCurrent->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHasErrors('current_password');
        $this->assertSame(
            'Mật khẩu hiện tại không chính xác.',
            session('errors')->first('current_password'),
        );

        $weakPassword = $this->actingAs($admin)
            ->from(route('admin.profile.edit'))
            ->put(route('admin.profile.password'), [
                'current_password' => 'OldPass123',
                'password' => 'weakpass',
                'password_confirmation' => 'mismatch',
            ]);

        $weakPassword->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('OldPass123', $admin->fresh()->password));
    }

    public function test_logout_other_devices_deletes_other_database_sessions_tokens_and_rotates_remember_token(): void
    {
        $admin = User::factory()->create([
            'remember_token' => 'old-remember-token-123',
        ]);
        $admin->createToken('postman-device');

        DB::table('sessions')->insert([
            [
                'id' => 'other-device-session-1',
                'user_id' => $admin->id,
                'ip_address' => '192.168.1.25',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0) Chrome/130.0',
                'payload' => 'payload',
                'last_activity' => time() - 300,
            ],
            [
                'id' => 'other-user-session',
                'user_id' => $admin->id + 999,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Other User Browser',
                'payload' => 'payload',
                'last_activity' => time(),
            ],
        ]);

        $profileResponse = $this->actingAs($admin)->get(route('admin.profile.edit'));
        $profileResponse->assertOk()
            ->assertSee('2 phiên')
            ->assertSee('192.168.1.25')
            ->assertSee('1 token');

        $response = $this->actingAs($admin)
            ->post(route('admin.profile.logout-other-devices'));

        $response->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success', 'Đã đăng xuất khỏi 1 phiên trình duyệt khác và 1 token API.');

        $this->assertDatabaseMissing('sessions', ['id' => 'other-device-session-1']);
        $this->assertDatabaseHas('sessions', ['id' => 'other-user-session']);
        $this->assertSame(0, $admin->tokens()->count());
        $this->assertNotSame('old-remember-token-123', $admin->fresh()->remember_token);
    }

    public function test_admin_can_revoke_single_other_session_from_profile(): void
    {
        $admin = User::factory()->create([
            'remember_token' => 'initial-token',
        ]);

        DB::table('sessions')->insert([
            'id' => 'remote-edge-session',
            'user_id' => $admin->id,
            'ip_address' => '10.0.0.88',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0) Edg/130.0',
            'payload' => 'payload',
            'last_activity' => time() - 120,
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('admin.profile.sessions.destroy', 'remote-edge-session'));

        $response->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success', 'Đã đăng xuất phiên đăng nhập đã chọn.');

        $this->assertDatabaseMissing('sessions', ['id' => 'remote-edge-session']);
        $this->assertNotSame('initial-token', $admin->fresh()->remember_token);
    }

    public function test_logout_other_devices_reports_info_when_no_other_sessions_exist(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.profile.logout-other-devices'));

        $response->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('info', 'Hiện chỉ có phiên hiện tại đang hoạt động — không có thiết bị hay token API khác.');
    }
}
