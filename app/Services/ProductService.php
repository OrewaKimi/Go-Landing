<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function getPopularProducts(int $limit = 4)
    {
        return Product::active()
            ->where('is_popular', true)
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getNewProducts(int $limit = 12)
    {
        return Product::active()
            ->where('is_new', true)
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getAllProducts(int $perPage = 12)
    {
        return Product::active()
            ->latest()
            ->paginate($perPage);
    }

    public function searchProducts(string $query = '', string $category = '', int $perPage = 12)
    {
        $productsQuery = Product::active();

        if (!empty($query)) {
            $productsQuery->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('category', 'LIKE', "%{$query}%");
            });
        }

        if (!empty($category)) {
            $productsQuery->where('category', $category);
        }

        return $productsQuery->latest()->paginate($perPage);
    }

    public function getProductBySlug(string $slug): ?Product
    {
        return Product::active()->where('slug', $slug)->first();
    }

    public function getRelatedProducts(Product $product, int $limit = 4)
    {
        return Product::active()
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getCategories()
    {
        return Product::active()
            ->distinct()
            ->pluck('category')
            ->filter(fn($cat) => !empty($cat))
            ->sort()
            ->values();
    }

    public function getProductStats(): array
    {
        $products = Product::active()->get();

        return [
            'total_products' => $products->count(),
            'popular_count' => $products->where('is_popular', true)->count(),
            'new_count' => $products->where('is_new', true)->count(),
            'average_price' => $products->avg('price'),
            'total_revenue' => $products->sum('sold'),
        ];
    }
}
