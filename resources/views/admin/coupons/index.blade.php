@extends('layouts.dashboard')

@section('title', 'Data Kupon Diskon - Admin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Kupon /</span> Daftar Kupon Diskon</h4>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tabel Kupon Diskon</h5>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Kupon
            </a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode Kupon</th>
                        <th>Nilai</th>
                        <th>Min. Belanja</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($coupons as $coupon)
                    <tr>
                        <td class="fw-bold text-primary">{{ $coupon->code }}</td>
                        <td>
                            @if($coupon->type === 'percent')
                                {{ $coupon->value }}%
                            @else
                                Rp {{ number_format($coupon->value, 0, ',', '.') }}
                            @endif
                        </td>
                        <td>Rp {{ number_format($coupon->min_order_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($coupon->is_active)
                                <span class="badge bg-label-success">Aktif</span>
                            @else
                                <span class="badge bg-label-danger">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('admin.coupons.edit', $coupon->id) }}">
                                        <i class="bx bx-edit-alt me-1 text-info"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kupon ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bx bx-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data kupon diskon.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($coupons->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $coupons->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
