<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Category;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $features = [
            ['label' => 'Battery', 'value' => $this->faker->numberBetween(5, 20) . 'h'],
            ['label' => 'Weight', 'value' => $this->faker->randomFloat(1, 0.5, 3) . 'kg'],
            ['label' => 'Warranty', 'value' => $this->faker->numberBetween(1, 3) . ' years'],
        ];

        return [
            'category_id' => Category::factory(),
            'name' => ucfirst($this->faker->unique()->words(mt_rand(2, 4), true)),
            'slug' => null,
            'short_description' => $this->faker->sentence(12),
            'description' => $this->faker->paragraphs(3, true),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'rating' => $this->faker->optional(0.8)->randomFloat(2, 3, 5),
            'rating_count' => $this->faker->numberBetween(0, 500),
            'pros' => [
                $this->faker->word(),
                $this->faker->word(),
                $this->faker->word(),
            ],
            'cons' => [
                $this->faker->word(),
                $this->faker->word(),
            ],
            'key_features' => $features,
            'trending_rank' => $this->faker->optional(0.15)->numberBetween(1, 10),
            'is_featured' => $this->faker->boolean(20),
        ];
    }
}
