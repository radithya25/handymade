<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $products = Product::query()
            ->with(['category', 'images'])
            ->where('is_active', true)
            ->when($validated['category'] ?? null, fn ($query, $slug) =>
                $query->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($validated['q'] ?? null, fn ($query, $term) =>
                $query->where('name', 'like', '%' . $term . '%'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'activeCategory' => $validated['category'] ?? null,
            'search' => $validated['q'] ?? '',
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'images']);

        return view('products.show', ['product' => $product]);
    }
}