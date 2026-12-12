<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('09## ### ###'),
            'avatar' => null,
            'role' => UserRole::Admin,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('Password123'),
            'remember_token' => Str::random(10),
            'last_login_at' => now(),
            'password_changed_at' => now(),
        ];
    }

    /**
     * Configure the model factory to sync DB role records when RBAC tables exist.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (User $user): void {
            $roleEnum = $user->role instanceof UserRole ? $user->role : UserRole::Admin;
            $user->syncRoleRecord($roleEnum);
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user has the Editor role.
     */
    public function editor(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Editor,
        ]);
    }
}
