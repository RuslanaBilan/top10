@props(['category'])

<div {{ $attributes->merge(['class' => 'group relative bg-white rounded-2xl shadow p-6 hover:shadow-lg transition']) }}>
    <div class="flex items-center space-x-4">
        <div class="flex-shrink-0 w-12 h-12 bg-pink-100 rounded flex items-center justify-center">
            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <div>
            <div class="text-lg font-medium">{{ $category->name }}</div>
        </div>
    </div>

    @if($category->children->isNotEmpty())
        <div class="mt-4 hidden group-hover:block absolute left-0 right-0 bg-white border rounded-lg shadow-lg p-4 z-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($category->children as $sub)
                    <a href="{{ route('compare.subcategory', ['subcategory' => $sub->slug]) }}"
                       class="block p-3 rounded hover:bg-gray-100 transition">
                        <div class="font-semibold">{{ $sub->name }}</div>
                        <div class="text-sm text-gray-500 truncate">{{ $sub->description }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
