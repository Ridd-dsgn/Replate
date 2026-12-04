@php
    $deadlineValue = old('pickup_deadline', isset($product) ? \Illuminate\Support\Carbon::parse($product->pickup_deadline)->format('Y-m-d\TH:i') : '');
    $input = 'form-control';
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
        <label for="name" class="form-label">Nama produk</label>
        <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required class="{{ $input }}">
    </div>

    <div>
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="{{ $input }}">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="category_id" class="form-label">Kategori</label>
        <select id="category_id" name="category_id" required class="{{ $input }}">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="normal_price" class="form-label">Harga normal (Rp)</label>
            <input id="normal_price" name="normal_price" type="number" min="1" step="1" value="{{ old('normal_price', isset($product) ? (int) $product->normal_price : '') }}" required class="{{ $input }}">
        </div>
        <div>
            <label for="surplus_price" class="form-label">Harga surplus (Rp)</label>
            <input id="surplus_price" name="surplus_price" type="number" min="1" step="1" value="{{ old('surplus_price', isset($product) ? (int) $product->surplus_price : '') }}" required class="{{ $input }}">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="stock" class="form-label">Stok</label>
            <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock ?? 1) }}" required class="{{ $input }}">
        </div>
        <div>
            <label for="pickup_deadline" class="form-label">Batas pengambilan</label>
            <input id="pickup_deadline" name="pickup_deadline" type="datetime-local" value="{{ $deadlineValue }}" required class="{{ $input }}">
        </div>
    </div>

            <div>
            <label for="image" class="form-label">Foto produk (opsional)</label>

            @if (isset($product) && $product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="mt-2 h-32 w-32 rounded-xl object-cover ring-1 ring-stone-200">
                <label class="mt-2 flex items-center gap-2 text-sm text-stone-600">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-stone-300 text-emerald-700 focus:ring-emerald-600">
                    Hapus foto saat ini
                </label>
            @endif

            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                   class="mt-2 block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-700 hover:file:bg-emerald-100">
            <p class="mt-1 text-xs text-stone-500">JPG, PNG, atau WEBP, maksimal 2 MB. Memilih file baru akan mengganti foto lama.</p>
            @error('image')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

    <div>
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" required class="{{ $input }}">
            <option value="active" @selected(old('status', $product->status ?? 'active') === 'active')>Aktif (tampil di katalog)</option>
            <option value="inactive" @selected(old('status', $product->status ?? 'active') === 'inactive')>Nonaktif</option>
        </select>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="btn-primary">Simpan</button>
    <a href="{{ route('merchant.products.index') }}" class="btn-secondary">Batal</a>
</div>