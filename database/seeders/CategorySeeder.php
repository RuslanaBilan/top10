<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $topLevelNames = [
            'Electronics',
            'Home & Garden',
            'Fitness',
            'Beauty',
        ];

        $allSubcategories = collect();

        foreach ($topLevelNames as $name) {
            $parent = Category::create([
                'name' => $name,
                'slug' => null,
                'description' => "Top level category for {$name}",
                'order' => rand(1, 50),
            ]);

            $subs = Category::factory()
                ->count(rand(3, 5))
                ->for($parent, 'parent')
                ->create();

            $allSubcategories = $allSubcategories->merge($subs);
        }

        $trending = $allSubcategories->shuffle()->take(10)->values();

        foreach ($trending as $i => $subcategory) {
            $subcategory->update([
                'trending_rank' => $i + 1,
            ]);
        }
    }
}
