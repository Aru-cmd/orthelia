<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tag>
 */
class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tags = [
            'Popular', 'New Arrival', 'Best Seller', 'Limited Edition', 'Premium',
            'Casual', 'Formal', 'Sport', 'Vintage', 'Modern', 'Trending', 'Sale',
            'Eco Friendly', 'Handmade', 'Designer', 'Classic', 'Summer', 'Winter'
        ];

        return [
            'name' => fake()->unique()->randomElement($tags),
        ];
    }
}
