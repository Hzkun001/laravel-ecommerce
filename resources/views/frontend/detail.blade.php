@extends('layouts.frontend')

@section('title', 'Detail Produk - E-Commerce')

@section('content')
<div class="container-xxl my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Gambar Produk -->
        <div class="col-md-5 mb-4 mb-md-0">
            <div class="card shadow-sm border-0">
                <div class="card-body p-3">
                    <x-product-image :image="$product->image" :alt="$product->name" style="width: 100%; object-fit: cover; height: auto; max-height: 500px;" />
                </div>
            </div>
        </div>

        <!-- Detail Informasi Produk -->
        <div class="col-md-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <!-- Category ID -->
                    <span class="badge bg-label-primary mb-2">{{ $product->category->name ?? 'Uncategorized' }}</span>
                    
                    <!-- Name -->
                    <h2 class="fw-bold mb-2">{{ $product->name }}</h2>
                    
                    <div class="mb-3">
                        @if($product->reviews_count > 0)
                            <span class="text-warning fs-5"><i class='bx bxs-star'></i> {{ number_format($product->reviews_avg_rating, 1) }}</span>
                            <span class="text-muted ms-2">({{ $product->reviews_count }} Ulasan)</span>
                        @else
                            <span class="text-muted fst-italic">Belum ada ulasan</span>
                        @endif
                    </div>

                    <!-- Price -->
                    <h3 class="fw-bold text-primary mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>

                    <!-- Stock -->
                    <p class="mb-4">
                        <span class="text-muted">Stok Tersedia: <strong class="text-dark">{{ $product->stock }}</strong></span>
                    </p>

                    <!-- Description -->
                    <h5 class="fw-bold">Deskripsi Produk:</h5>
                    <p class="text-muted mb-4" style="white-space: pre-line;">
                        {{ $product->description }}
                    </p>

                    <hr class="my-4">

                    <!-- Jumlah & Tombol Aksi -->
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <div class="d-flex align-items-end gap-3">
                            <div>
                                <label class="form-label fw-bold">Jumlah</label>
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}" style="width: 100px;">
                            </div>
                            <div class="flex-grow-1">
                                <button type="submit" class="btn btn-primary w-100 mb-2">
                                    <i class="bx bx-cart-add me-1"></i> Masukkan Keranjang
                                </button>
                                <a href="{{ route('cart.index') }}" class="btn btn-outline-success w-100">
                                    Buka Keranjang
                                </a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Ulasan -->
    <div class="card shadow-sm border-0 mt-5">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-bold">Ulasan Produk ({{ $product->reviews_count }})</h5>
        </div>
        <div class="card-body p-0">
            @if($product->reviews->isEmpty())
                <div class="p-5 text-center text-muted">
                    <i class='bx bx-message-rounded-dots fs-1 mb-2'></i>
                    <p class="mb-0">Belum ada ulasan untuk produk ini.</p>
                </div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($product->reviews as $review)
                    <li class="list-group-item p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="fw-bold mb-0">{{ $review->user->name }}</h6>
                            <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="text-warning mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class='bx {{ $i <= $review->rating ? 'bxs-star' : 'bx-star' }}'></i>
                            @endfor
                        </div>
                        <p class="mb-0 text-dark">{{ $review->comment ?? 'Tidak ada komentar.' }}</p>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection