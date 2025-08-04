<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductImage;

class ProductImageFactory extends Factory
{
    protected $model = ProductImage::class;

    public function definition()
    {
        return [
            'path' => $this->faker->imageUrl(640, 480, 'product', true),
            'alt_text' => $this->faker->sentence(3),
            'is_primary' => false,
            'order' => 0,
        ];
    }
}
