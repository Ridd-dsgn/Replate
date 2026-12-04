@php
    $low = $product->stock <= 3;
    $foodPhotos = [
        'Roti Tawar Gandum' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80',
        'Croissant Cokelat' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=80',
        'Nasi Ayam Bakar Komplit' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?auto=format&fit=crop&w=900&q=80',
        'Es Teh Manis Botol 500 ml' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=900&q=80',
        'Keripik Singkong Pedas' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=900&q=80',
        'Salad Buah Segar' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80',
    ];
    $fallbackPhoto = $foodPhotos[$product->name] ?? 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=80';
@endphp
<a href="{{ route('products.show', $product) }}" class="product-card group">
    <div class="product-image">
        <img src="{{ $product->image ? asset('storage/'.$product->image) : $fallbackPhoto }}" alt="{{ $product->name }}" loading="lazy">
        <span class="discount-pill">Hemat {{ $product->discount_percent }}%</span>
        <span class="stock-pill">{{ $low ? 'Hampir habis' : 'Sisa '.$product->stock }}</span>
        <span class="product-image-arrow" aria-hidden="true">↗</span>
    </div>
    <div class="product-body">
        <p class="product-category">{{ $product->category->name }}</p>
        <h3 class="product-name">{{ $product->name }}</h3>
        <p class="product-merchant">{{ $product->merchant->name }}</p>
        <div class="product-price">
            <strong>{{ $product->surplus_price_formatted }}</strong>
            <del>{{ $product->normal_price_formatted }}</del>
        </div>
        <div class="product-meta flex items-center justify-between gap-2">
            <span>Pickup sebelum {{ $product->pickup_deadline_diff }}</span>
            <span class="font-semibold text-emerald-700 transition group-hover:translate-x-1">Lihat detail →</span>
        </div>
    </div>
</a>
