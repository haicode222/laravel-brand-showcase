<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $name = Str::title(fake()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
            'reference_code' => strtoupper(fake()->bothify('HV-??###')),
            'price' => fake()->numberBetween(15, 450) * 100000,
            'thumbnail' => 'products/sample-watch.svg',
            'summary' => fake()->sentence(10),
            'description' => fake()->paragraph(3),
            'is_featured' => false,
        ];
    }

    /**
     * Mark the product as featured on the homepage.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
        ]);
    }
}
