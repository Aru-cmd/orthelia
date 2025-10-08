<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentTransaction>
 */
class PaymentTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $paymentMethods = ['BCAVA', 'BNIVA', 'BRIVA', 'MANDIRIVA', 'PERMATAVA', 'OVO', 'DANA', 'LINKAJA', 'GOPAY'];

        return [
            'order_id' => Order::factory(),
            'duitku_transaction_id' => 'DUITKU-' . fake()->unique()->numerify('##########'),
            'amount' => fake()->randomFloat(2, 50000, 1000000),
            'payment_method' => fake()->randomElement($paymentMethods),
            'status' => fake()->randomElement(['pending', 'success', 'failed', 'expired']),
            'response_data' => [
                'merchantOrderId' => fake()->uuid(),
                'reference' => fake()->numerify('##########'),
                'paymentUrl' => fake()->url(),
                'vaNumber' => fake()->numerify('############'),
                'qrString' => fake()->sha256(),
            ],
        ];
    }

    /**
     * Successful payment
     */
    public function success(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'success',
            'response_data' => array_merge($attributes['response_data'] ?? [], [
                'resultCode' => '00',
                'resultDesc' => 'SUCCESS',
            ]),
        ]);
    }

    /**
     * Pending payment
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Failed payment
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'response_data' => array_merge($attributes['response_data'] ?? [], [
                'resultCode' => '01',
                'resultDesc' => 'FAILED',
            ]),
        ]);
    }

    /**
     * Bank transfer payment
     */
    public function bankTransfer(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => fake()->randomElement(['BCAVA', 'BNIVA', 'BRIVA', 'MANDIRIVA', 'PERMATAVA']),
        ]);
    }

    /**
     * E-wallet payment
     */
    public function eWallet(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => fake()->randomElement(['OVO', 'DANA', 'LINKAJA', 'GOPAY']),
        ]);
    }
}
