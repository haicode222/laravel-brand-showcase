<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminAuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_protected_auth_and_admin_api_endpoints_require_bearer_token(): void
    {
        $this->getJson('/api/v1/auth/me')
            ->assertUnauthorized()
            ->assertJson(['success' => false, 'code' => 401]);

        $this->getJson('/api/v1/admin/categories')
            ->assertUnauthorized()
            ->assertJson(['success' => false, 'code' => 401]);

        $this->getJson('/api/v1/admin/products')
            ->assertUnauthorized()
            ->assertJson(['success' => false, 'code' => 401]);
    }

    public function test_admin_can_login_issue_bearer_token_and_logout_revoking_token(): void
    {
        $admin = User::factory()->create([
            'email' => 'apiadmin@hvl99.vn',
            'password' => Hash::make('Admin@123'),
            'last_login_at' => null,
        ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'apiadmin@hvl99.vn',
            'password' => 'Admin@123',
            'device_name' => 'postman-test',
        ]);

        $loginResponse->assertOk()
            ->assertJson([
                'success' => true,
                'code' => 200,
                'data' => [
                    'token_type' => 'Bearer',
                    'user' => [
                        'email' => 'apiadmin@hvl99.vn',
                    ],
                ],
            ]);

        $token = (string) $loginResponse->json('data.token');
        $this->assertNotSame('', $token);
        $this->assertNotNull($admin->fresh()->last_login_at);
        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'apiadmin@hvl99.vn');

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJson(['success' => true, 'code' => 200]);

        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Reset auth guards before reusing the revoked token in the same test process.
        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_api_login_rejects_invalid_credentials_and_validates_payload(): void
    {
        User::factory()->create([
            'email' => 'apiadmin@hvl99.vn',
            'password' => Hash::make('Admin@123'),
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'apiadmin@hvl99.vn',
            'password' => 'WrongPass123',
        ])->assertUnauthorized()
            ->assertJson(['success' => false, 'code' => 401]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'invalid-email',
            'password' => '',
        ])->assertUnprocessable()
            ->assertJson(['success' => false, 'code' => 422])
            ->assertJsonStructure(['errors' => ['email', 'password']]);
    }

    public function test_authenticated_admin_can_update_profile_and_avatar_via_api(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'name' => 'Old Admin',
            'email' => 'oldapi@hvl99.vn',
        ]);
        Sanctum::actingAs($admin);

        $avatar = UploadedFile::fake()->image('avatar.png', 200, 200);

        $response = $this->put('/api/v1/auth/profile', [
            'name' => 'Hoàng Lệnh API',
            'email' => 'newapi@hvl99.vn',
            'phone' => '0912345678',
            'avatar' => $avatar,
        ], ['Accept' => 'application/json']);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'code' => 200,
                'data' => [
                    'name' => 'Hoàng Lệnh API',
                    'email' => 'newapi@hvl99.vn',
                    'phone' => '0912345678',
                ],
            ]);

        $admin->refresh();
        $this->assertSame('Hoàng Lệnh API', $admin->name);
        Storage::disk('public')->assertExists($admin->avatar);
    }

    public function test_authenticated_admin_can_change_password_via_api(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('OldPass123'),
        ]);
        Sanctum::actingAs($admin);

        $this->putJson('/api/v1/auth/password', [
            'current_password' => 'WrongPass123',
            'password' => 'NewStrongPass123',
            'password_confirmation' => 'NewStrongPass123',
        ])->assertUnprocessable()
            ->assertJson(['success' => false, 'code' => 422])
            ->assertJsonStructure(['errors' => ['current_password']]);

        $this->putJson('/api/v1/auth/password', [
            'current_password' => 'OldPass123',
            'password' => 'NewStrongPass123',
            'password_confirmation' => 'NewStrongPass123',
        ])->assertOk()
            ->assertJson(['success' => true, 'code' => 200]);

        $this->assertTrue(Hash::check('NewStrongPass123', $admin->fresh()->password));
    }
}
