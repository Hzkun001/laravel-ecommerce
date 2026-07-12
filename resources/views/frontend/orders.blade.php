@extends('layouts.frontend')

@section('title', 'Pesanan Saya - E-Commerce')

@section('content')
<div class="container-xxl my-5">
    <h4 class="fw-bold mb-4">Daftar Pesanan Saya</h4>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>No Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-bold">{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                <x-order-status-badge :status="$order->status" />
                            </td>
                            <td>
                                @if($order->status === 'unpaid')
                                    <a href="{{ route('orders.pay', $order->id) }}" class="btn btn-sm btn-primary">Bayar Sekarang</a>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}">
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>

                        {{-- Modal Detail Order --}}
                        <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Detail Pesanan #{{ $order->order_number }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        
                                        <!-- Timeline Status -->
                                        <x-order-timeline :status="$order->status" />
                                        
                                        <h6 class="fw-bold mb-3">Daftar Produk:</h6>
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
                                                    <div class="text-end">
                                                        <span class="text-dark fw-semibold d-block mb-1">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                                        @if($order->status === 'completed')
                                                            @php
                                                                $hasReviewed = $order->reviews->where('product_id', $item->product_id)->first();
                                                            @endphp
                                                            @if($hasReviewed)
                                                                <span class="badge bg-label-success"><i class='bx bxs-star'></i> Diulas</span>
                                                            @else
                                                                <button type="button" class="btn btn-xs btn-outline-warning" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $item->id }}" data-bs-dismiss="modal">
                                                                    Beri Ulasan
                                                                </button>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="d-flex justify-content-between bg-light p-3 rounded">
                                            <span class="fw-bold">Total Pembayaran:</span>
                                            <span class="fw-bold text-primary fs-5">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="mt-3">
                                            <p class="mb-1 fw-semibold">Alamat Pengiriman:</p>
                                            <p class="small text-muted mb-0">{{ $order->shipping_address }}</p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Review Modals -->
                        @if($order->status === 'completed')
                            @foreach($order->items as $item)
                                @php
                                    $hasReviewed = $order->reviews->where('product_id', $item->product_id)->first();
                                @endphp
                                @if(!$hasReviewed)
                                <div class="modal fade" id="reviewModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Beri Ulasan: {{ $item->product->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('reviews.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                                
                                                <div class="modal-body">
                                                    <div class="mb-3 text-center">
                                                        <label class="form-label d-block fw-bold">Rating</label>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            @for($i = 1; $i <= 5; $i++)
                                                            <div class="form-check form-check-inline m-0">
                                                                <input class="form-check-input" type="radio" name="rating" id="rating{{ $i }}_{{ $item->id }}" value="{{ $i }}" required {{ $i == 5 ? 'checked' : '' }}>
                                                                <label class="form-check-label text-warning fs-5" for="rating{{ $i }}_{{ $item->id }}">
                                                                    {{ $i }} <i class='bx bxs-star'></i>
                                                                </label>
                                                            </div>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold" for="comment">Ulasan (Opsional)</label>
                                                        <textarea class="form-control" name="comment" rows="3" placeholder="Bagaimana kualitas produk ini?"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}" data-bs-dismiss="modal">Kembali</button>
                                                    <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        @endif
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Anda belum memiliki riwayat pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
