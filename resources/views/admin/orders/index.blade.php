@extends('layouts.dashboard')

@section('title', 'Data Pesanan Masuk - Admin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pesanan /</span> Daftar Pesanan Masuk</h4>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tabel Pesanan Customer</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>WhatsApp / Alamat</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold text-primary">{{ $order->order_number }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>
                            <small class="d-block"><i class="bx bxl-whatsapp text-success"></i> {{ $order->whatsapp_number }}</small>
                            <small class="text-muted text-wrap" style="max-width: 250px;">{{ Str::limit($order->shipping_address, 40) }}</small>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <x-order-status-badge :status="$order->status" />
                        </td>
                        <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#adminOrderModal{{ $order->id }}">
                                Lihat Detail
                            </button>
                        </td>
                    </tr>

                    {{-- Modal Detail Order Admin --}}
                    <div class="modal fade" id="adminOrderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Detail Pesanan #{{ $order->order_number }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <p class="mb-1 fw-semibold">Pelanggan:</p>
                                        <p class="mb-0 text-muted">{{ $order->user->name }}</p>
                                    </div>
                                    <ul class="list-group list-group-flush mb-3">
                                        @foreach($order->items as $item)
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                <div class="d-flex align-items-center">
                                                    <x-product-image
                                                        :image="$item->product->image"
                                                        :alt="$item->product->name"
                                                        class="me-3"
                                                    />
                                                    <div>
                                                        <h6 class="my-0">{{ $item->product->name }}</h6>
                                                        <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                                                    </div>
                                                </div>
                                                <span class="text-dark fw-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="d-flex justify-content-between bg-light p-3 rounded mb-3">
                                        <span class="fw-bold">Total Tagihan:</span>
                                        <span class="fw-bold text-primary fs-5">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                    </div>
                                    <div>
                                        <p class="mb-1 fw-semibold">Informasi Pengiriman:</p>
                                        <p class="small text-muted mb-1"><i class="bx bxl-whatsapp text-success"></i> {{ $order->whatsapp_number }}</p>
                                        <p class="small text-muted mb-0">{{ $order->shipping_address }}</p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Belum ada pesanan masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
