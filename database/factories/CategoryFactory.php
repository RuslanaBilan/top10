<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Category;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition()
    {
        $name = $this->faker->unique()->words(mt_rand(1, 3), true);
        return [
            'name' => ucfirst($name),
            'slug' => null,
            'description' => $this->faker->sentence(10),
            'parent_id' => null,
            'order' => $this->faker->numberBetween(0, 100),
            'is_active' => true,
            'icon' => null,
        ];
    }

    public function subcategory()
    {
        return $this->state(fn() => [
            'parent_id' => Category::factory(),
        ]);
    }
}
