<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'type'=>fake()->randomElement(['free', 'premium', 'gold']),
           'star_date'=>fake()->date(),
           'end_date'=>fake()->dateTimeBetween('+1 month', '+6 months'),
           'user_id' =>  User::factory(),        ];
    }
}
