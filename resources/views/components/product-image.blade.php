@props([
    'image' => null,
    'alt'   => 'Gambar Produk',
    'class' => '',
    'style' => 'width: 50px; height: 50px; object-fit: cover;',
])

@php
    use Illuminate\Support\Facades\Storage;

    if ($image) {
        $src = str_starts_with($image, 'assets/')
            ? asset($image)
            : Storage::url($image);
    } else {
        $src = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100&h=100&fit=crop';
    }
@endphp

<img src="{{ $src }}" alt="{{ $alt }}" class="rounded {{ $class }}" style="{{ $style }}">
