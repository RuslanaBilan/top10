<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $subcategories = Category::whereNotNull('parent_id')->get();

        foreach ($subcategories as $subcategory) {
            $products = Product::factory()
                ->count(rand(5, 10))
                ->create([
                    'category_id' => $subcategory->id,
                ]);

            foreach ($products as $product) {
                ProductImage::factory()->create([
                    'product_id' => $product->id,
                    'is_primary' => true,
                    'order' => 0,
                ]);

                ProductImage::factory()
                    ->count(rand(1, 2))
                    ->create([
                        'product_id' => $product->id,
                        'is_primary' => false,
                    ]);
            }
        }
    }
}
