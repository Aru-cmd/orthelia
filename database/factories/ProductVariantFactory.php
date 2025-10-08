<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $materials = ['Cotton', 'Polyester', 'Wool', 'Silk', 'Linen', 'Bamboo', 'Denim'];

        return [
            'product_id' => Product::factory(),
            'size' => fake()->randomElement($sizes),
            'material' => fake()->randomElement($materials),
            'additional_price' => fake()->randomFloat(2, 0, 50000), // 0 - 50k additional
            'stock' => fake()->numberBetween(0, 50),
            'sku' => fake()->unique()->regexify('[A-Z]{3}[0-9]{6}'), // SKU format
        ];
    }

    /**
     * Variant with no additional price
     */
    public function basePrice(): static
    {
        return $this->state(fn (array $attributes) => [
            'additional_price' => 0,
        ]);
    }

    /**
     * Premium variant with higher price
     */
    public function premium(): static
    {
        return $this->state(fn (array $attributes) => [
            'additional_price' => fake()->randomFloat(2, 25000, 100000),
            'material' => fake()->randomElement(['Silk', 'Wool', 'Premium Cotton']),
        ]);
    }
}
