@extends('layouts.frontend')

@section('title', 'Keranjang Belanja - E-Commerce')

@section('content')
<div class="container-xxl my-5">
    <h4 class="fw-bold mb-4">Keranjang Belanja</h4>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(empty($cart))
        <div class="card shadow-sm border-0 text-center py-5">
            <div class="card-body">
                <i class="bx bx-cart text-muted mb-3" style="font-size: 4rem;"></i>
                <h5 class="text-muted">Keranjang belanja Anda masih kosong.</h5>
                <a href="{{ route('home') }}" class="btn btn-primary mt-3">Mulai Belanja</a>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Kuantitas</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($cart as $id => $details)
                                    @php $subtotal = $details['price'] * $details['quantity']; $total += $subtotal; @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <x-product-image
                                                    :image="$details['image']"
                                                    :alt="$details['name']"
                                                    style="width: 60px; height: 60px; object-fit: cover;"
                                                    class="me-3"
                                                />
                                                <div>
                                                    <h6 class="mb-0 fw-bold">{{ $details['name'] }}</h6>
                                                    <small class="text-muted">{{ $details['category'] ?? 'Tanpa Kategori' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center justify-content-center m-0">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="form-control form-control-sm text-center" style="width: 70px;" onchange="this.form.submit();">
                                            </form>
                                        </td>
                                        <td class="fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-outline-danger">
                                                <i class="bx bx-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">Ringkasan Belanja</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Harga</span>
                            <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <!-- Form Kupon -->
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="mb-3">
                            @csrf
                            <label class="form-label text-muted small mb-1">Punya Kode Promo?</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="coupon_code" class="form-control" placeholder="Masukkan kode..." value="{{ session('coupon')['code'] ?? '' }}" {{ session('coupon') ? 'disabled' : '' }}>
                                @if(session('coupon'))
                                    <a href="{{ route('cart.coupon.remove') }}" class="btn btn-outline-danger">Batal</a>
                                @else
                                    <button class="btn btn-outline-primary" type="submit">Gunakan</button>
                                @endif
                            </div>
                        </form>
                        
                        @php
                            $discountAmount = 0;
                            if (session('coupon')) {
                                $coupon = session('coupon');
                                // Validasi min order lagi buat safety
                                if ($total >= $coupon['min_order_amount']) {
                                    if ($coupon['type'] === 'percent') {
                                        $discountAmount = $total * ($coupon['value'] / 100);
                                    } else {
                                        $discountAmount = $coupon['value'];
                                    }
                                }
                            }
                            $grandTotal = max(0, $total - $discountAmount);
                        @endphp

                        @if($discountAmount > 0)
                        <div class="d-flex justify-content-between mb-3 text-success">
                            <span>Diskon ({{ session('coupon')['code'] }})</span>
                            <span class="fw-bold">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        @endif

                        @auth
                        <form action="{{ route('checkout.store') }}" method="POST">
                            @csrf
                            <div class="mb-3 text-start">
                                <label class="form-label text-muted small mb-1">Nomor WhatsApp</label>
                                <input type="text" name="whatsapp_number" class="form-control form-control-sm" required placeholder="Contoh: 081234567890" value="{{ auth()->user()->whatsapp_number ?? '' }}">
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label text-muted small mb-1">Alamat Pengiriman</label>
                                <textarea name="shipping_address" class="form-control form-control-sm" rows="2" required placeholder="Alamat lengkap..."></textarea>
                            </div>
                            <div class="d-flex justify-content-between mb-4 mt-2">
                                <span class="fw-bold">Total Pembayaran</span>
                                <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h4>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mb-2 fw-bold">Checkout & Bayar</button>
                        </form>
                        @else
                        <div class="d-flex justify-content-between mb-4 mt-2">
                            <span class="fw-bold">Total Pembayaran</span>
                            <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h4>
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2 fw-bold">Login untuk Checkout</a>
                        @endauth
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">Lanjutkan Belanja</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
