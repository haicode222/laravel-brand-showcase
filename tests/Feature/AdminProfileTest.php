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
            ->assertSee('Toàn quyền');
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

    public function test_logout_other_devices_deletes_other_database_sessions_for_user(): void
    {
        $admin = User::factory()->create();

        DB::table('sessions')->insert([
            [
                'id' => 'other-device-session-1',
                'user_id' => $admin->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Other Browser',
                'payload' => 'payload',
                'last_activity' => time(),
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

        $response = $this->actingAs($admin)
            ->post(route('admin.profile.logout-other-devices'));

        $response->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success', 'Đã đăng xuất khỏi các thiết bị khác.');

        $this->assertDatabaseMissing('sessions', ['id' => 'other-device-session-1']);
        $this->assertDatabaseHas('sessions', ['id' => 'other-user-session']);
    }
}
