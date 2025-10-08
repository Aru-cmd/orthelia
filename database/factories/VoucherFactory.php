<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voucher>
 */
class VoucherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $discountType = fake()->randomElement(['percentage', 'fixed']);

        return [
            'code' => strtoupper(fake()->unique()->regexify('[A-Z]{4}[0-9]{4}')),
            'discount_type' => $discountType,
            'discount_value' => $discountType === 'percentage'
                ? fake()->numberBetween(5, 50)
                : fake()->randomFloat(2, 10000, 100000),
            'min_purchase' => fake()->randomFloat(2, 0, 200000),
            'stock' => fake()->numberBetween(10, 1000),
            'expires_at' => fake()->dateTimeBetween('now', '+6 months'),
            'is_active' => fake()->boolean(80), // 80% chance active
        ];
    }

    /**
     * Percentage discount voucher
     */
    public function percentage(): static
    {
        return $this->state(fn (array $attributes) => [
            'discount_type' => 'percentage',
            'discount_value' => fake()->numberBetween(5, 50),
        ]);
    }

    /**
     * Fixed amount discount voucher
     */
    public function fixed(): static
    {
        return $this->state(fn (array $attributes) => [
            'discount_type' => 'fixed',
            'discount_value' => fake()->randomFloat(2, 10000, 100000),
        ]);
    }

    /**
     * Active voucher
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
            'expires_at' => fake()->dateTimeBetween('now', '+3 months'),
        ]);
    }

    /**
     * Expired voucher
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expires_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ]);
    }
}
