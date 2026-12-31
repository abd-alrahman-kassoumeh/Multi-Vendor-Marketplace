<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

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
        return [
            'title' => fake()->words(3 , true),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2 , 10 , 1000),
            'stock' => random_int(0 , 100),
            'category_id' => random_int(1 , 5),
            'vendor_id' => Vendor::factory()
        ];
    }

    #[Override]
    public function configure(): static
    {
        return $this->afterCreating(function (Product $product) {
            $tags = Tag::all();

            $product->tags()->attach(fake()->randomElement($tags));
            $product->tags()->attach(fake()->randomElement($tags));
            $product->tags()->attach(fake()->randomElement($tags));
        });
    }
}
