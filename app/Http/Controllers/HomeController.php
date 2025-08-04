<?php

namespace App\Http\Controllers;

use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::topLevel()
            ->active()
            ->with(['children' => function ($q) {
                $q->active()->orderBy('order');
            }])
            ->orderBy('order')
            ->get();

        $trendingSubcategories = Category::subcategories()
            ->trending(10)
            ->get();

        return view('home.index', compact('categories', 'trendingSubcategories'));
    }
}
