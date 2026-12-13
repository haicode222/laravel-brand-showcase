<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\AuthService;
use App\Services\MediaService;
use Illuminate\Http\UploadedFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class ServiceMockTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    public function test_update_profile_uploads_new_avatar_and_deletes_previous_avatar_with_mocks(): void
    {
        $mediaService = Mockery::mock(MediaService::class);
        $uploadedAvatar = Mockery::mock(UploadedFile::class);
        $user = Mockery::mock(User::class)->makePartial();

        $user->shouldReceive('getAttribute')
            ->once()
            ->with('avatar')
            ->andReturn('avatars/old-avatar.jpg');

        $user->shouldReceive('fill')
            ->once()
            ->with([
                'name' => 'Quản trị viên HVL99',
                'email' => 'admin@hvl99.vn',
                'phone' => '0909123456',
            ])
            ->andReturnSelf();

        $mediaService->shouldReceive('uploadImage')
            ->once()
            ->with($uploadedAvatar, 'avatars')
            ->andReturn('avatars/new-avatar.jpg');

        $user->shouldReceive('setAttribute')
            ->once()
            ->with('avatar', 'avatars/new-avatar.jpg')
            ->andReturnSelf();

        $user->shouldReceive('save')
            ->once()
            ->andReturn(true);

        $mediaService->shouldReceive('deleteImage')
            ->once()
            ->with('avatars/old-avatar.jpg')
            ->andReturn(true);

        $user->shouldReceive('refresh')
            ->once()
            ->andReturnSelf();

        $authService = new AuthService($mediaService);

        $result = $authService->updateProfile($user, [
            'name' => 'Quản trị viên HVL99',
            'email' => 'admin@hvl99.vn',
            'phone' => '0909123456',
        ], $uploadedAvatar);

        $this->assertSame($user, $result);
    }

    public function test_update_profile_without_avatar_never_invokes_media_service(): void
    {
        $mediaService = Mockery::mock(MediaService::class);
        $user = Mockery::mock(User::class)->makePartial();

        $user->shouldReceive('getAttribute')
            ->once()
            ->with('avatar')
            ->andReturn('avatars/existing-avatar.jpg');

        $user->shouldReceive('fill')
            ->once()
            ->with([
                'name' => 'Biên tập viên HVL99',
                'email' => 'editor@hvl99.vn',
                'phone' => null,
            ])
            ->andReturnSelf();

        $mediaService->shouldNotReceive('uploadImage');
        $mediaService->shouldNotReceive('deleteImage');

        $user->shouldReceive('save')
            ->once()
            ->andReturn(true);

        $user->shouldReceive('refresh')
            ->once()
            ->andReturnSelf();

        $authService = new AuthService($mediaService);

        $result = $authService->updateProfile($user, [
            'name' => 'Biên tập viên HVL99',
            'email' => 'editor@hvl99.vn',
        ], null);

        $this->assertSame($user, $result);
    }

    public function test_update_profile_keeps_previous_avatar_if_saving_user_throws_exception(): void
    {
        $mediaService = Mockery::mock(MediaService::class);
        $uploadedAvatar = Mockery::mock(UploadedFile::class);
        $user = Mockery::mock(User::class)->makePartial();

        $user->shouldReceive('getAttribute')
            ->once()
            ->with('avatar')
            ->andReturn('avatars/old-avatar.jpg');

        $user->shouldReceive('fill')->once()->andReturnSelf();

        $mediaService->shouldReceive('uploadImage')
            ->once()
            ->with($uploadedAvatar, 'avatars')
            ->andReturn('avatars/new-avatar.jpg');

        $user->shouldReceive('setAttribute')
            ->once()
            ->with('avatar', 'avatars/new-avatar.jpg')
            ->andReturnSelf();

        $user->shouldReceive('save')
            ->once()
            ->andThrow(new RuntimeException('Database write failure'));

        $mediaService->shouldNotReceive('deleteImage');

        $authService = new AuthService($mediaService);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Database write failure');

        $authService->updateProfile($user, [
            'name' => 'Test Admin',
            'email' => 'admin@hvl99.vn',
        ], $uploadedAvatar);
    }

    public function test_describe_user_agent_parses_browser_and_operating_system(): void
    {
        $mediaService = Mockery::mock(MediaService::class);
        $authService = new AuthService($mediaService);

        $this->assertSame(
            'Edge · Windows',
            $authService->describeUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0 Edg/120.0')
        );
        $this->assertSame(
            'Chrome · macOS',
            $authService->describeUserAgent('Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Chrome/120.0')
        );
        $this->assertSame(
            'API Client · Desktop',
            $authService->describeUserAgent('PostmanRuntime/7.40.0')
        );
        $this->assertSame(
            'Trình duyệt Web · Desktop',
            $authService->describeUserAgent(null)
        );
    }
}
