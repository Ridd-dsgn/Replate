@props(['status'])

@php
    $map = [
        'pending' => ['Menunggu konfirmasi', 'bg-amber-50 text-amber-800 ring-amber-200'],
        'confirmed' => ['Dikonfirmasi', 'bg-sky-50 text-sky-800 ring-sky-200'],
        'completed' => ['Selesai', 'bg-emerald-50 text-emerald-800 ring-emerald-200'],
        'cancelled' => ['Dibatalkan', 'bg-stone-100 text-stone-600 ring-stone-200'],
    ];
    [$label, $classes] = $map[$status] ?? [$status, 'bg-stone-100 text-stone-600 ring-stone-200'];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 {{ $classes }}">{{ $label }}</span>