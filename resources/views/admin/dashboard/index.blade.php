@extends('layouts.dashboard')

@section('title', 'Dashboard - E-Commerce')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat Datang, {{ auth()->user()->name }}! 🎉</h5>
                            <p class="mb-4">
                                Anda telah mencapai <span class="fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span> penjualan keseluruhan.
                                Terus perbarui produk untuk meningkatkan penjualan Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Statistik Kunci -->
        <div class="col-md-3 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Total Omset</span>
                    <h3 class="card-title mb-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Total Pesanan</span>
                    <h3 class="card-title mb-2">{{ number_format($totalPesanan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Total Produk</span>
                    <h3 class="card-title mb-2">{{ number_format($totalProduk, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Total Pelanggan</span>
                    <h3 class="card-title mb-2">{{ number_format($totalPelanggan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
