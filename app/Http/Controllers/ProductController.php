<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'category' => 'nullable|integer|exists:categories,id',
            'sort' => 'nullable|in:price_asc,price_desc,newest',
        ]);

        $products = Product::with('category')
            ->when($validated['search'] ?? null, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($validated['category'] ?? null, fn($q, $c) => $q->where('category_id', $c))
            ->when($validated['sort'] ?? null, function($q, $sort) {
                match($sort) {
                    'price_asc' => $q->orderBy('price', 'asc'),
                    'price_desc' => $q->orderBy('price', 'desc'),
                    'newest' => $q->latest(),
                    default => $q
                };
            })
            ->paginate(12);

        $categories = Category::all();
        return view('catalog', compact('products', 'categories'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('product.show', compact('product'));
    }
}