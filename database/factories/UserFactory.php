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
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::Verifier,
            'agency' => 'Tim Verifikasi Intelijen JagaRuang',
            'badge_number' => 'VR-'.fake()->numerify('###'),
            'remember_token' => Str::random(10),
        ];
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
     * Configure the user as an authority officer (defaults to Komdigi RI).
     */
    public function authorityOfficer(UserRole $role = UserRole::Komdigi): static
    {
        return match ($role) {
            UserRole::Polri => $this->polri(),
            UserRole::Ppatk => $this->ppatk(),
            default => $this->komdigi(),
        };
    }

    /**
     * Configure the user as a Komdigi RI authority officer.
     */
    public function komdigi(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Komdigi,
            'agency' => 'Ditjen Aptika Komdigi RI',
            'badge_number' => 'KDG-'.fake()->numerify('###'),
        ]);
    }

    /**
     * Configure the user as a Dittipidsiber Polri officer.
     */
    public function polri(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Polri,
            'agency' => 'Dittipidsiber Bareskrim Polri',
            'badge_number' => 'POL-'.fake()->numerify('###'),
        ]);
    }

    /**
     * Configure the user as a PPATK financial intelligence analyst.
     */
    public function ppatk(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Ppatk,
            'agency' => 'Pusat Pelaporan dan Analisis Transaksi Keuangan (PPATK)',
            'badge_number' => 'PPK-'.fake()->numerify('###'),
        ]);
    }
}
