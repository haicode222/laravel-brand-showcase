<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['/admin/dashboard'])]
    #[TestWith(['/admin/categories'])]
    #[TestWith(['/admin/products'])]
    #[TestWith(['/admin/products/create'])]
    #[TestWith(['/admin/profile'])]
    public function test_unauthenticated_requests_to_admin_routes_redirect_to_login(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertRedirect(route('admin.login'));
    }

    public function test_unauthenticated_json_request_returns_401(): void
    {
        $response = $this->getJson(route('admin.categories.index'));

        $response->assertUnauthorized()
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_login_screen_renders_brand_assets(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk()
            ->assertSee('Đăng nhập quản trị')
            ->assertSee('image/brand/admin-login.png')
            ->assertSee('image/brand/logo.png');
    }

    public function test_authenticated_admin_visiting_login_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.login'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_login_with_valid_credentials_and_records_timestamp(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@hvl99.vn',
            'password' => Hash::make('Admin@123'),
            'last_login_at' => null,
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@hvl99.vn',
            'password' => 'Admin@123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@hvl99.vn',
            'password' => Hash::make('Admin@123'),
        ]);

        $response = $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [
                'email' => 'admin@hvl99.vn',
                'password' => 'WrongPass123',
            ]);

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
        $this->assertSame(
            'Tài khoản hoặc mật khẩu không chính xác.',
            session('errors')->first('email'),
        );
        $this->assertGuest();
    }

    public function test_login_validates_required_fields(): void
    {
        $response = $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [
                'email' => '',
                'password' => '',
            ]);

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email', 'password']);
        $this->assertSame(
            'Vui lòng nhập đầy đủ thông tin email.',
            session('errors')->first('email'),
        );
        $this->assertSame(
            'Vui lòng nhập mật khẩu.',
            session('errors')->first('password'),
        );
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'ratelimit@hvl99.vn',
            'password' => Hash::make('Admin@123'),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.submit'), [
                'email' => 'ratelimit@hvl99.vn',
                'password' => 'WrongPass1',
            ])->assertRedirect();
        }

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'ratelimit@hvl99.vn',
            'password' => 'WrongPass1',
        ]);

        $response->assertTooManyRequests();
    }

    public function test_authenticated_admin_can_logout_and_invalidate_session(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
