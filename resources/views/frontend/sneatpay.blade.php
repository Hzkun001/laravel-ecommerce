@extends('layouts.frontend')

@section('title', 'SneatPay Simulator')

@section('content')
<div class="container-xxl my-5 d-flex justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0 text-center">
            <div class="card-header bg-primary text-white py-4">
                <h3 class="mb-0 text-white fw-bold">
                    <i class="bx bx-wallet-alt me-2"></i> SneatPay
                </h3>
                <p class="mb-0 opacity-75">Payment Gateway Simulator</p>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <span class="badge bg-label-warning mb-2 fs-6">Menunggu Pembayaran</span>
                    <h5 class="text-muted">Nomor Tagihan:</h5>
                    <h3 class="fw-bold text-dark">{{ $order->order_number }}</h3>
                </div>

                <div class="text-start mb-4">
                    <h6 class="fw-bold text-muted mb-3">Rincian Pembelian:</h6>
                    <ul class="list-group mb-3">
                        @foreach($order->items as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="my-0">{{ $item->product->name }}</h6>
                                <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                            </div>
                            <span class="text-muted">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="p-4 bg-light rounded mb-4 text-center">
                    <p class="text-muted mb-1">Total Tagihan Anda:</p>
                    <h1 class="text-primary fw-bolder mb-0">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h1>
                </div>

                <p class="text-muted mb-4">
                    Silakan klik tombol di bawah ini untuk mensimulasikan pembayaran yang berhasil untuk pesanan ini.
                </p>

                <form action="{{ route('orders.simulatePay', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                        <i class="bx bx-check-circle me-1"></i> Konfirmasi Simulasi Bayar Sukses
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
