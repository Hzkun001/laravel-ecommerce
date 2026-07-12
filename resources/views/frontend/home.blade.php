@extends('layouts.frontend')

@section('title', 'Toko Online - E-Commerce')

@section('content')
<!-- Hero Banner -->
<div class="container-xxl my-4">
    <div class="p-5 text-center bg-primary rounded-3 text-white shadow-sm" style="background: linear-gradient(135deg, #696cff, #8592ff);">
        <h1 class="text-white fw-bold mb-3">Selamat Datang di SimpleCart!</h1>
        <p class="lead mb-4">Temukan berbagai macam produk berkualitas dengan harga terbaik. Pengalaman belanja mudah dan aman.</p>
        <a href="#katalog" class="btn btn-light btn-lg text-primary fw-bold px-4 rounded-pill">Mulai Belanja</a>
    </div>
</div>

<div class="container-xxl my-5" id="katalog">
    <!-- Header Katalog -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold m-0 text-dark">Katalog Produk</h4>
            <p class="text-muted mb-0">Pilihan produk terbaik untuk Anda</p>
        </div>
        
        <form action="{{ route('home') }}" method="GET" class="d-flex" style="min-width: 300px;">
            <div class="input-group input-group-merge shadow-sm">
                <span class="input-group-text border-0" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                <input type="search" class="form-control border-0" name="search" placeholder="Cari produk impianmu..." aria-label="Search" value="{{ request('search') }}">
                <button class="btn btn-primary px-3" type="submit">Cari</button>
            </div>
        </form>
    </div>

    <style>
        .product-card {
            transition: all 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .product-card img {
            transition: transform 0.3s ease;
        }
        .product-card:hover img {
            transform: scale(1.05);
        }
        .img-wrapper {
            overflow: hidden;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }
    </style>

    <!-- Grid Produk -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5"> 
        @forelse($products as $product)
        <div class="col"> 
            <div class="card h-100 shadow-sm border-0 product-card rounded-3"> 
                <div class="img-wrapper bg-light">
                    <x-product-image :image="$product->image" :alt="$product->name" style="object-fit: cover; height: 220px; width: 100%;" />
                </div>
                <div class="card-body d-flex flex-column p-3"> 
                    <span class="badge bg-label-primary mb-2 align-self-start" style="font-size: 0.7rem;">{{ $product->category->name ?? 'Uncategorized' }}</span> 
                    <a href="{{ route('product.detail', $product->id) }}" class="text-dark">
                        <h6 class="card-title text-truncate mb-1 fw-bold" title="{{ $product->name }}">{{ $product->name }}</h6> 
                    </a>
                    <div class="mb-2">
                        @if($product->reviews_count > 0)
                            <span class="text-warning"><i class='bx bxs-star'></i> {{ number_format($product->reviews_avg_rating, 1) }}</span>
                            <small class="text-muted">({{ $product->reviews_count }})</small>
                        @else
                            <small class="text-muted fst-italic">Belum ada ulasan</small>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <p class="card-text fw-bold text-primary mb-0 fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</p> 
                        <small class="text-muted fw-semibold">Stok: {{ $product->stock }}</small>
                    </div>
                    <div class="mt-auto"> 
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <div class="d-flex gap-2">
                                <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-secondary btn-sm flex-fill"> Detail </a>
                                <button type="submit" class="btn btn-primary btn-sm flex-fill"> 
                                    <i class="bx bx-cart-add"></i> +Keranjang
                                </button>
                            </div>
                        </form>
                    </div> 
                </div> 
            </div> 
        </div> 
        @empty
        <div class="col-12 text-center py-5">
            <img src="{{ asset('assets/img/illustrations/page-misc-error-light.png') }}" alt="Empty" width="200" class="mb-4 opacity-50">
            <h5 class="text-muted">Oops, produk tidak ditemukan.</h5>
            <p class="text-muted mb-0">Coba gunakan kata kunci pencarian yang lain.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection