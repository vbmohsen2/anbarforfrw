<?php

namespace Database\Factories;

use App\Models\Kalatype;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kala>
 */
class KalaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->name(),
            'kalatype_id'=>Kalatype::factory(),
            'price'=>fake()->numberBetween(100000,100000000),
            'inventory' => fake()->randomFloat(2,0,500000),

        ];
    }
}
