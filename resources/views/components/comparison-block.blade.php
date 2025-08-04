@props(['comparisonProducts'])

<div class="bg-white rounded-2xl shadow p-6 mb-8">
    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
        <div>
            <h2 class="text-xl font-semibold mb-1">Comparison</h2>
            <p class="text-sm text-gray-600">
                {{ $comparisonProducts->count() < 2
                    ? 'Add at least 2 products to compare.'
                    : ($comparisonProducts->count() . ' product' . ($comparisonProducts->count() > 1 ? 's' : '') . ' selected') }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2 items-center">
            @foreach($comparisonProducts as $prod)
                <div class="flex items-center gap-2 bg-gray-100 rounded-full px-3 py-1 text-sm">
                    <div class="truncate max-w-[120px] font-medium">{{ $prod->name }}</div>
                    <button data-remove-id="{{ $prod->id }}" aria-label="Remove {{ $prod->name }}" class="text-gray-600 hover:text-red-600">&times;</button>
                </div>
            @endforeach
            <button id="clear-comparison" class="ml-2 text-sm text-red-600 hover:underline">Clear</button>
        </div>
    </div>

    @if($comparisonProducts->count() >= 2)
        <div class="mt-6">
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full border border-gray-200 rounded text-sm">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 pr-4 text-left font-medium">Field</th>
                        @foreach($comparisonProducts as $prod)
                            <th class="py-2 px-3 text-left font-medium min-w-[160px]">
                                <div class="flex justify-between items-start">
                                    <div class="min-w-0">
                                        <div class="font-semibold truncate">{{ $prod->name }}</div>
                                        <div class="text-xs text-gray-500">${{ number_format($prod->price, 2) }}</div>
                                    </div>
                                    <button data-remove-id="{{ $prod->id }}" class="text-gray-500 hover:text-red-600 ml-2" aria-label="Remove">&times;</button>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody class="divide-y">
                    <tr>
                        <td class="py-2 font-medium">Image</td>
                        @foreach($comparisonProducts as $prod)
                            <td class="py-2">
                                @if($prod->primaryImage)
                                    <img src="{{ $prod->primaryImage->path }}" alt="{{ $prod->primaryImage->alt_text ?? $prod->name }}" class="h-16 object-contain" loading="lazy">
                                @else
                                    <div class="text-sm text-gray-400">No image</div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="py-2 font-medium">Rating</td>
                        @foreach($comparisonProducts as $prod)
                            <td class="py-2">
                                @if($prod->rating)
                                    {{ number_format($prod->rating, 2) }} ({{ $prod->rating_count }})
                                @else
                                    —
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="py-2 font-medium">Pros</td>
                        @foreach($comparisonProducts as $prod)
                            <td class="py-2 align-top">
                                @if($prod->pros)
                                    <ul class="list-disc ml-4 text-xs">
                                        @foreach($prod->pros as $p)
                                            <li>{{ $p }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    —
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="py-2 font-medium">Cons</td>
                        @foreach($comparisonProducts as $prod)
                            <td class="py-2 align-top">
                                @if($prod->cons)
                                    <ul class="list-disc ml-4 text-xs">
                                        @foreach($prod->cons as $c)
                                            <li>{{ $c }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    —
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="py-2 font-medium">Key features</td>
                        @foreach($comparisonProducts as $prod)
                            <td class="py-2 align-top">
                                @if($prod->key_features)
                                    <ul class="text-xs">
                                        @foreach($prod->key_features as $feat)
                                            <li><strong>{{ $feat['label'] ?? '' }}:</strong> {{ $feat['value'] ?? '' }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    —
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="space-y-6 lg:hidden mt-4">
                @foreach($comparisonProducts as $prod)
                    <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
                        <div class="flex justify-between items-start mb-2">
                            <div class="min-w-0">
                                <div class="font-semibold truncate">{{ $prod->name }}</div>
                                <div class="text-xs text-gray-500">${{ number_format($prod->price, 2) }}</div>
                            </div>
                            <button data-remove-id="{{ $prod->id }}" aria-label="Remove" class="text-gray-500 hover:text-red-600 ml-2">&times;</button>
                        </div>
                        <div class="flex gap-4 mb-2">
                            <div class="w-1/3 flex-shrink-0">
                                @if($prod->primaryImage)
                                    <img src="{{ $prod->primaryImage->path }}" alt="{{ $prod->primaryImage->alt_text ?? $prod->name }}" class="object-contain h-24 w-full" loading="lazy">
                                @else
                                    <div class="text-sm text-gray-400">No image</div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="text-sm mb-1"><strong>Rating:</strong>
                                    @if($prod->rating)
                                        {{ number_format($prod->rating,2) }} ({{ $prod->rating_count }})
                                    @else
                                        —
                                    @endif
                                </div>
                                <div class="text-sm mb-1"><strong>Pros:</strong>
                                    @if($prod->pros)
                                        <ul class="list-disc ml-4">
                                            @foreach($prod->pros as $p)
                                                <li>{{ $p }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        —
                                    @endif
                                </div>
                                <div class="text-sm mb-1"><strong>Cons:</strong>
                                    @if($prod->cons)
                                        <ul class="list-disc ml-4">
                                            @foreach($prod->cons as $c)
                                                <li>{{ $c }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        —
                                    @endif
                                </div>
                                <div class="text-sm"><strong>Features:</strong>
                                    @if($prod->key_features)
                                        <ul class="ml-4">
                                            @foreach($prod->key_features as $feat)
                                                <li><strong>{{ $feat['label'] ?? '' }}:</strong> {{ $feat['value'] ?? '' }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
