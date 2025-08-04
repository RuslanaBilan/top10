@extends('layouts.app')

@section('title', $subcategory->name . ' — Product Comparison')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-8">
        <nav class="mb-4 text-sm" aria-label="Breadcrumb">
            <ol class="flex gap-2">
                <li><a href="{{ route('home') }}" class="text-blue-600 hover:underline">Home</a></li>
                <li class="text-gray-400">/</li>
                <li class="font-semibold" aria-current="page">{{ $subcategory->name }}</li>
            </ol>
        </nav>

        <div class="mb-8">
            <x-comparison-block :comparison-products="$comparisonProducts" />
        </div>

        <div>
            <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold">Products in "{{ $subcategory->name }}"</h2>
                    @if($products->total() > 0)
                        <div class="text-sm text-gray-600 mt-1">
                            {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} items shown.
                        </div>
                    @endif
                </div>

                <form method="GET" class="flex flex-wrap gap-4 items-center">
                    <label for="sort" class="text-sm">Sort:</label>
                    <select name="sort" id="sort" onchange="this.form.submit()" class="rounded border px-3 py-2 text-sm">
                        <option value="" @selected(!in_array(request('sort'), ['price_asc', 'price_desc']))>Default</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                    </select>

                    <label for="per_page" class="text-sm">Per page:</label>
                    <select name="per_page" id="per_page" onchange="this.form.submit()" class="rounded border px-3 py-2 text-sm">
                        @foreach($allowedPagination as $size)
                            <option value="{{ $size }}" @selected((int) request('per_page', $products->perPage()) === $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </form>
            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <x-product-card :product="$product" :subcategory-slug="$subcategory->slug" />
                @endforeach
            </div>

            <div class="mt-6">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection




