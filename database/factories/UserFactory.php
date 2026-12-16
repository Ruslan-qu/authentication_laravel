<?php

namespace Database\Factories;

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
            'registration_index' => fake()->unique()->word(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role_id' => 2,
            'is_active' => false,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the model's email address should be verified.
     */
    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Регистрация админа
     */
    public function adminRegistration(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_index' => 333,
            'is_active' => true,
        ]);
    }

    /**
     * Регистрация пользователя is_active = false
     */
    public function userRegistrationFalse(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_index' => 333,
            'role_id' => 1,
            'is_active' => false,
        ]);
    }

    /**
     * Регистрация пользователя is_active = true
     */
    public function userRegistrationTrue(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_index' => 333,
            'role_id' => 1,
            'is_active' => true,
        ]);
    }

    /**
     * Состояние для задания конкретного индекса и роли и активности
     */
    public function withRegistrationGroup(string $inregistration_indexdex, int $role_id, bool $is_active): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_index' => $inregistration_indexdex,
            'password' => Hash::make('123456789'),
            'role_id' => $role_id,
            'is_active' => $is_active,
        ]);
    }
}
