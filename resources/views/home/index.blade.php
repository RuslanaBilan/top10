@extends('layouts.app')

@section('title', 'Home — AppFlame Test')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <section class="pt-12 pb-16 text-center relative overflow-hidden">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                    Compare and choose the <span class="text-pink-600">Top</span> products for you
                </h1>
                <p class="mt-4 text-lg text-gray-600">
                    Browse categories, trending subcategories, and proceed to product comparisons.
                </p>
            </div>
        </section>

        <section class="mt-8">
            <h2 class="text-2xl font-semibold mb-4">Categories</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($categories as $category)
                    <x-category-card :category="$category" />
                @endforeach
            </div>
        </section>

        <section class="mt-16 mb-12">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-semibold">Top 10 Trending</h2>
                <button id="collapse-all" class="text-sm text-blue-600 hover:underline">Collapse all &rarr;</button>
            </div>

            <div class="mt-6 space-y-4">
                @forelse($trendingSubcategories as $sub)
                    <x-trending-item :subcategory="$sub" />
                @empty
                    <div class="bg-white rounded p-6 text-center text-gray-500">
                        No trending subcategories to display.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection





