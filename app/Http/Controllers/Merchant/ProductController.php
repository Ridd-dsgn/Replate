<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'merchant', 403);

        $products = Product::query()
            ->where('user_id', $request->user()->id)
            ->with('category')
            ->latest('id')
            ->paginate(10);

        return view('merchant.products.index', compact('products'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->role === 'merchant', 403);

        return view('merchant.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = new Product();
        $product->forceFill($this->payload($request) + [
            'user_id' => $request->user()->id,
            'image' => $request->hasFile('image')
                ? $request->file('image')->store('products', 'public')
                : null,
        ])->save();

        return redirect()->route('merchant.products.index')
            ->with('success', 'Produk "'.$product->name.'" berhasil ditambahkan.');
    }

    public function edit(Request $request, Product $product): View
    {
        Gate::authorize('update', $product);

        return view('merchant.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $attributes = $this->payload($request);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $attributes['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $attributes['image'] = null;
        }

        $product->forceFill($attributes)->save();

        return redirect()->route('merchant.products.index')
            ->with('success', 'Produk "'.$product->name.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        if (OrderItem::query()->where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk ini punya riwayat pesanan, jadi tidak bisa dihapus. Ubah statusnya menjadi nonaktif lewat Edit.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('merchant.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function payload(ProductRequest $request): array
    {
        $data = $request->validated();

        return [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'category_id' => (int) $data['category_id'],
            'normal_price' => $data['normal_price'],
            'surplus_price' => $data['surplus_price'],
            'stock' => (int) $data['stock'],
            'pickup_deadline' => $data['pickup_deadline'],
            'status' => $data['status'],
        ];
    }
}