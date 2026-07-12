@extends('layouts.frontend')

@section('title', 'Detail Pesanan - E-Commerce')

@section('content')
<div class="container-xxl my-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="fw-bold mb-0">Detail Pesanan #{{ $order->order_number }}</h4>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bx bx-arrow-back"></i> Kembali</a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="fw-bold mb-0">Daftar Produk</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Kuantitas</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $item->product->image ? (str_starts_with($item->product->image, 'assets/') ? asset($item->product->image) : Storage::url($item->product->image)) : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100&h=100&fit=crop' }}" class="rounded me-3" alt="{{ $item->product->name }}" style="width: 60px; height: 60px; object-fit: cover;">
                                            <div>
                                                <h6 class="mb-0 fw-bold">{{ $item->product->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="fw-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="fw-bold mb-0">Informasi Pesanan</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1 text-muted">Status Pesanan:</p>
                    <div class="mb-3">
                        @if($order->status === 'paid')
                            <span class="badge bg-label-success">Lunas (Paid)</span>
                        @elseif($order->status === 'unpaid')
                            <span class="badge bg-label-warning">Belum Dibayar</span>
                        @elseif($order->status === 'shipped')
                            <span class="badge bg-label-info">Dikirim</span>
                        @elseif($order->status === 'completed')
                            <span class="badge bg-label-primary">Selesai</span>
                        @else
                            <span class="badge bg-label-danger">Dibatalkan</span>
                        @endif
                    </div>
                    
                    <p class="mb-1 text-muted">Tanggal Pembelian:</p>
                    <p class="fw-semibold mb-3">{{ $order->created_at->format('d M Y H:i') }}</p>
                    
                    <p class="mb-1 text-muted">Alamat Pengiriman:</p>
                    <p class="fw-semibold mb-3">{{ $order->shipping_address ?? '-' }}</p>
                    
                    <p class="mb-1 text-muted">Nomor WhatsApp:</p>
                    <p class="fw-semibold mb-3">{{ $order->whatsapp_number ?? '-' }}</p>
                    
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Total Belanja</span>
                        <h5 class="fw-bold text-primary mb-0">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                    </div>
                    
                    @if($order->status === 'unpaid')
                    <div class="mt-4">
                        <a href="{{ route('orders.pay', $order->id) }}" class="btn btn-primary w-100">Bayar Sekarang</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
