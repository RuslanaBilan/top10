<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\ComparisonService;
use App\Http\Requests\AddToComparisonRequest;
use App\Http\Requests\RemoveFromComparisonRequest;

class ComparisonController extends Controller
{
    private const ALLOWED_PAGINATION = [12, 24, 48];

    public function showSubcategory(Category $subcategory, Request $request, ComparisonService $comparisonService)
    {
        if (is_null($subcategory->parent_id)) {
            abort(404);
        }

        $allowedSorts = [
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
        ];

        $sortKey = $request->query('sort');

        $perPage = (int)$request->query('per_page', 12);
        if (!in_array($perPage, self::ALLOWED_PAGINATION, true)) {
            $perPage = 12;
        }

        $productsQuery = Product::with('primaryImage')
            ->where('category_id', $subcategory->id);

        if (isset($allowedSorts[$sortKey])) {
            [$column, $direction] = $allowedSorts[$sortKey];
            $productsQuery->orderBy($column, $direction);
        }

        $products = $productsQuery
            ->paginate($perPage)
            ->withQueryString();

        $comparisonIds = $comparisonService->getProductIds();

        $products->getCollection()->transform(function ($product) use ($comparisonIds) {
            $product->setAttribute('in_comparison', in_array($product->id, $comparisonIds, true));

            return $product;
        });

        return view('comparison.subcategory', [
            'subcategory' => $subcategory,
            'products' => $products,
            'comparisonProducts' => $comparisonService->getAllProducts(),
            'allowedPagination' => self::ALLOWED_PAGINATION
        ]);
    }


    public function add(AddToComparisonRequest $request, ComparisonService $comparisonService): JsonResponse
    {
        $product = Product::findOrFail($request->productId());
        $subcategory = Category::where('slug', $request->subcategorySlug())->firstOrFail();

        try {
            $comparison = $comparisonService->addProduct($product, $subcategory);
        } catch (\InvalidArgumentException|\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'comparison' => $comparison,
        ]);
    }

    public function remove(RemoveFromComparisonRequest $request, ComparisonService $comparisonService): JsonResponse
    {
        $product = Product::findOrFail($request->productId());
        $comparison = $comparisonService->removeProduct($product);

        return response()->json([
            'comparison' => $comparison,
        ]);
    }

    public function clear(ComparisonService $comparisonService): JsonResponse
    {
        $comparisonService->clearSessionData();

        return response()->json([
            'comparison' => [],
        ]);
    }
}
