@props(['product', 'subcategorySlug'])

<div class="bg-white rounded-2xl shadow p-5 flex flex-col">
    <div class="relative">
        <div class="w-full h-40 bg-gray-100 rounded overflow-hidden flex items-center justify-center">
            @if($product->primaryImage)
                <img src="{{ $product->primaryImage->path }}"
                     alt="{{ $product->primaryImage->alt_text ?? $product->name }}"
                     class="object-contain h-full w-full" loading="lazy">
            @else
                <div class="text-gray-400 text-sm">No image</div>
            @endif
        </div>
        @if($product->trending_rank)
            <div class="absolute top-2 left-2 bg-pink-600 text-white rounded-md px-3 py-1 text-xs font-semibold uppercase shadow-sm">
                We Recommend
            </div>
        @endif
    </div>
    <div class="mt-4 flex-1 flex flex-col">
        <div class="font-semibold text-lg">{{ $product->name }}</div>
        <div class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $product->short_description }}</div>
        <div class="mt-2 flex items-center justify-between">
            <div class="text-xl font-bold">
                ${{ number_format($product->price, 2) }}
            </div>
            <div class="text-sm text-yellow-600">
                @if($product->rating)
                    Rating: {{ number_format($product->rating, 2) }} ({{ $product->rating_count }})
                @else
                    No rating
                @endif
            </div>
        </div>
    </div>
    <div class="mt-4 flex items-center gap-2">
        <button
            data-product-id="{{ $product->id }}"
            data-subcategory-slug="{{ $subcategorySlug }}"
            class="compare-toggle flex-1 px-4 py-2 rounded-full border font-medium transition
            {{ $product->in_comparison ? 'bg-gray-200 text-gray-700' : 'bg-pink-600 text-white hover:opacity-90' }}"
        >
            {{ $product->in_comparison ? 'Remove' : 'Add to comparison' }}
        </button>
    </div>
</div>
