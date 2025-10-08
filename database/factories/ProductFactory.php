<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->paragraph(3),
            'base_price' => fake()->randomFloat(2, 10000, 500000), // 10k - 500k
            'category_id' => Category::factory(),
            'image' => fake()->imageUrl(400, 400, 'products'),
            'stock_total' => fake()->numberBetween(0, 100),
        ];
    }

    /**
     * Product with high stock
     */
    public function withStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_total' => fake()->numberBetween(50, 200),
        ]);
    }

    /**
     * Out of stock product
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_total' => 0,
        ]);
    }
}
