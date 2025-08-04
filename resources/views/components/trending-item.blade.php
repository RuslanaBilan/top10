@props(['subcategory'])

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="flex items-center px-6 py-4">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 rounded-full bg-pink-600 flex items-center justify-center text-white font-bold">
                {{ $subcategory->trending_rank }}
            </div>
        </div>
        <div class="ml-4 flex-1">
            <div class="text-lg font-semibold">{{ $subcategory->name }}</div>
        </div>
        <div>
            <button
                data-accordion-toggle="panel-{{ $subcategory->id }}"
                aria-expanded="false"
                class="flex items-center space-x-1 text-gray-600 hover:text-gray-800 focus:outline-none"
            >
                <span class="sr-only">Toggle details</span>
                <svg class="w-5 h-5 transform transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>
    </div>
    <div id="panel-{{ $subcategory->id }}"
         class="px-6 overflow-hidden transition-all"
         style="height: 0; display: none;">
        <div class="pt-2 pb-6">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                <p class="text-gray-700">{{ $subcategory->description }}</p>
                <div class="mt-3 sm:mt-0 flex gap-4">
                    <a href="{{ route('compare.subcategory', ['subcategory' => $subcategory->slug]) }}"
                       class="inline-flex items-center px-4 py-2 bg-pink-600 text-white rounded hover:opacity-90 text-sm font-medium">
                        Compare
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
