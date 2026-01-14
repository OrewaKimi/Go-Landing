<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $popularProducts = Cache::remember('home.popular_products', 3600, function () {
            return Product::active()
                ->where('is_popular', true)
                ->latest()
                ->take(4)
                ->get();
        });

        $newProducts = Cache::remember('home.new_products', 3600, function () {
            return Product::active()
                ->where('is_new', true)
                ->latest()
                ->take(12)
                ->get();
        });

        $allProducts = Product::active()->latest()->paginate(12);

        $categories = Cache::remember('home.categories', 7200, function () {
            return Product::active()
                ->distinct()
                ->pluck('category')
                ->filter(fn($cat) => !empty($cat))
                ->sort()
                ->values();
        });

        return view('index', compact('popularProducts', 'newProducts', 'allProducts', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::active()->where('slug', $slug)->firstOrFail();

        $relatedProducts = Product::active()
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('product-detail', compact('product', 'relatedProducts'));
    }

    public function search(SearchRequest $request)
    {
        $query = $request->input('q', '');
        $category = $request->input('category', '');

        $categories = Cache::remember('home.categories', 7200, function () {
            return Product::active()
                ->distinct()
                ->pluck('category')
                ->filter(fn($cat) => !empty($cat))
                ->sort()
                ->values();
        });

        $productsQuery = Product::active()->where(function($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
              ->orWhere('description', 'LIKE', "%{$query}%")
              ->orWhere('category', 'LIKE', "%{$query}%");
        });

        if (!empty($category)) {
            $productsQuery->where('category', $category);
        }

        $products = $productsQuery->latest()->paginate(12);

        return view('search', compact('products', 'query', 'categories'));
    }

    public function allProducts()
    {
        $products = Product::active()->latest()->paginate(24);

        return view('products', compact('products'));
    }

    public function about()
    {
        return view('about');
    }

    public function help()
    {
        return view('help');
    }

    public function chat()
    {
        return view('chat');
    }
}