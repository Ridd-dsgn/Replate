<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::available()
            ->with(['merchant:id,name', 'category:id,name'])
            ->when(
                $request->filled('category'),
                fn ($query) => $query->where('category_id', $request->integer('category'))
            )
            ->orderBy('pickup_deadline')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('catalog.index', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $request->integer('category') ?: null,
        ]);
    }

    public function show(Product $product): View
    {
        // Produk nonaktif tidak boleh terlihat publik.
        abort_unless($product->status === Product::STATUS_ACTIVE, 404);

        $product->load(['merchant', 'category']);

        return view('catalog.show', ['product' => $product]);
    }
}