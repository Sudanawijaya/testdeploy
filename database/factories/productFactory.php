<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\product>
 */
class productFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'name' => fake()->words(2, true),
        'category_id' => Category::inRandomOrder()->first()->id ?? 1,
        'price' => fake()->randomFloat(2, 10000, 200000),
        'stock' => fake()->numberBetween(1, 200),
    ];
}

}
