<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        $name = ucfirst(fake()->unique()->words(3, true));

        return [
            'name' => $name,
            'slug' => str($name)->slug()->toString(),
            'sku' => strtoupper(fake()->unique()->bothify('??-#####')),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(500, 50000),
            'stock_quantity' => fake()->numberBetween(0, 100),
            'image_path' => null,
            'is_active' => true,
            'is_featured' => fake()->boolean(25),
        ];
    }
}
