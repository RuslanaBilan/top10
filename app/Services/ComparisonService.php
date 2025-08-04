<?php

namespace App\Services;

use Illuminate\Session\Store;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Collection;

class ComparisonService
{
    public const MAX_PRODUCTS_FOR_COMPARISON = 3;

    public function __construct(private readonly Store $session)
    {
    }

    public function getProductIds(): array
    {
        return $this->session->get('comparison', []);
    }

    public function isProductInComparisonList(Product $product): bool
    {
        return in_array($product->id, $this->getProductIds(), true);
    }

    public function getAllProducts(array $with = ['images']): Collection
    {
        $ids = $this->getProductIds();

        return Product::with($with)
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(function (Product $product) use ($ids) {
                return array_search($product->id, $ids);
            });
    }

    public function addProduct(Product $product, Category $subcategory): array
    {
        if ($product->category_id !== $subcategory->id) {
            throw new \InvalidArgumentException('Product does not belong to the given subcategory.');
        }
        $comparison = $this->getProductIds();

        if ($this->isProductInComparisonList($product)) {
            return $comparison;
        }

        if (count($comparison) >= self::MAX_PRODUCTS_FOR_COMPARISON) {
            throw new \RuntimeException('You can compare up to ' . self::MAX_PRODUCTS_FOR_COMPARISON . ' products.');
        }

        $this->pushIdToSessionData((int)$product->id);

        return $comparison;
    }

    public function removeProduct(Product $product): array
    {
        $comparison = $this->getProductIds();
        $comparison = array_diff($comparison, [$product->id]);
        $this->setSessionData($comparison);

        return $comparison;
    }

    public function clearSessionData(): void
    {
        $this->session->forget('comparison');
    }

    private function setSessionData(array $ids): void
    {
        $this->session->put('comparison', $ids);
    }

    private function pushIdToSessionData(int $id): void
    {
        $this->session->push('comparison', $id);
    }
}
