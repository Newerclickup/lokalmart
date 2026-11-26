<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        $query = Product::with('category');

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('kategori')) {
            $query->whereHas('category', function ($subQuery) use ($categorySlug) {
                $subQuery->where('slug', $categorySlug);
            });
        }

        $minPrice = $request->input('harga_min');
        if ($minPrice !== null && $minPrice !== '' && is_numeric($minPrice) && (int) $minPrice >= 0) {
            $query->where('price', '>=', (int) $minPrice);
        }

        $maxPrice = $request->input('harga_max');
        if ($maxPrice !== null && $maxPrice !== '' && is_numeric($maxPrice) && (int) $maxPrice >= 0) {
            $query->where('price', '<=', (int) $maxPrice);
        }

        $sort = $request->input('urut', 'terbaru');
        match ($sort) {
            'termurah' => $query->orderBy('price', 'asc'),
            'termahal' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'kategori' => $categorySlug,
                'harga_min' => $minPrice,
                'harga_max' => $maxPrice,
                'urut' => $sort,
            ],
        ]);
    }

    public function show(Product $product): View
    {
        $product->load('category');

        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
