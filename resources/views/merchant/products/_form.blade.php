@php
    $deadlineValue = old('pickup_deadline', isset($product) ? \Illuminate\Support\Carbon::parse($product->pickup_deadline)->format('Y-m-d\TH:i') : '');
    $input = 'mt-1 w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600';
@endphp

@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-stone-700">Nama produk</label>
        <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required class="{{ $input }}">
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-stone-700">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="{{ $input }}">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-stone-700">Kategori</label>
        <select id="category_id" name="category_id" required class="{{ $input }}">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="normal_price" class="block text-sm font-medium text-stone-700">Harga normal (Rp)</label>
            <input id="normal_price" name="normal_price" type="number" min="1" step="1" value="{{ old('normal_price', isset($product) ? (int) $product->normal_price : '') }}" required class="{{ $input }}">
        </div>
        <div>
            <label for="surplus_price" class="block text-sm font-medium text-stone-700">Harga surplus (Rp)</label>
            <input id="surplus_price" name="surplus_price" type="number" min="1" step="1" value="{{ old('surplus_price', isset($product) ? (int) $product->surplus_price : '') }}" required class="{{ $input }}">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="stock" class="block text-sm font-medium text-stone-700">Stok</label>
            <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock ?? 1) }}" required class="{{ $input }}">
        </div>
        <div>
            <label for="pickup_deadline" class="block text-sm font-medium text-stone-700">Batas pengambilan</label>
            <input id="pickup_deadline" name="pickup_deadline" type="datetime-local" value="{{ $deadlineValue }}" required class="{{ $input }}">
        </div>
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-stone-700">Status</label>
        <select id="status" name="status" required class="{{ $input }}">
            <option value="active" @selected(old('status', $product->status ?? 'active') === 'active')>Aktif (tampil di katalog)</option>
            <option value="inactive" @selected(old('status', $product->status ?? 'active') === 'inactive')>Nonaktif</option>
        </select>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-800">Simpan</button>
    <a href="{{ route('merchant.products.index') }}" class="rounded-xl px-5 py-2.5 text-sm font-medium text-stone-600 ring-1 ring-stone-300 hover:bg-stone-50">Batal</a>
</div>