@extends('customer.layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="container py-5">
    
    {{-- Notifikasi Sukses/Gagal --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="title-brand m-0">Pesanan Saya</h2>
            <p class="text-muted">Kelola dan pantau semua pesanan Anda</p>
        </div>
        <a href="{{ route('customer.menu.index') }}" class="btn btn-brand-primary">
            <i class="fas fa-plus me-2"></i>Pesan Baru
        </a>
    </div>

    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 20px;">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('customer.pesanan.index') }}" class="btn-filter {{ !request('status') ? 'active' : '' }}">
                    Semua ({{ $totalPesanan }})
                </a>
                @foreach($statusCounts as $status => $count)
                    <a href="{{ route('customer.pesanan.index', ['status' => $status]) }}" 
                       class="btn-filter {{ request('status') == $status ? 'active' : '' }}">
                        {{ ucfirst($status) }} ({{ $count }})
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if($pesanan->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 25px;">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-4x mb-4" style="color: #eee;"></i>
                <h4 class="fw-bold">Belum ada pesanan</h4>
                <p class="text-muted mb-4">Mulai pesan menu favorit Anda sekarang</p>
                <a href="{{ route('customer.menu.index') }}" class="btn btn-brand-primary px-5">
                    Buat Pesanan
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($pesanan as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge rounded-pill status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                                <small class="text-muted">{{ $item->kode_pesanan }}</small>
                            </div>
                            
                            {{-- TAMPILKAN NAMA MENU (Fix) --}}
                            <h5 class="fw-bold mb-1">{{ $item->menu->nama_menu ?? 'Menu Tidak Ditemukan' }}</h5>
                            <p class="text-muted mb-3 small">
                                {{ $item->jumlah }} Porsi x Rp {{ number_format($item->menu->harga ?? 0, 0, ',', '.') }}
                            </p>

                            <h5 class="fw-bold mb-3 text-danger">Total: Rp {{ number_format($item->total_harga, 0, ',', '.') }}</h5>
                            
                            <div class="d-grid gap-2">
                                <a href="{{ route('customer.pesanan.show', $item->id) }}" class="btn btn-outline-brand">
                                    Detail Pesanan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">
            {{ $pesanan->links() }}
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    body { background-color: #fcfcfc; }
    .title-brand { color: #cc2a2e !important; font-weight: 800; }
    
    .btn-brand-primary {
        background-color: #cc2a2e !important;
        color: white !important;
        border-radius: 50px !important;
        padding: 10px 25px;
        font-weight: 600;
        border: none;
        box-shadow: 0 4px 15px rgba(204, 42, 46, 0.2);
    }

    .btn-outline-brand {
        border: 2px solid #cc2a2e !important;
        color: #cc2a2e !important;
        border-radius: 50px !important;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-outline-brand:hover {
        background-color: #cc2a2e;
        color: white !important;
    }

    .btn-filter {
        border-radius: 50px !important;
        padding: 6px 20px;
        background: #f8f9fa;
        color: #6c757d;
        border: 1px solid #eee;
        text-decoration: none;
    }

    .btn-filter.active {
        background: #cc2a2e !important;
        color: white !important;
        border-color: #cc2a2e !important;
    }

    /* Warna Status */
    .status-pending { background: #fff3cd; color: #856404; }
    .status-diproses { background: #cce5ff; color: #004085; }
    .status-dikirim { background: #d1ecf1; color: #0c5460; }
    .status-selesai { background: #d4edda; color: #155724; }
    .status-dibatalkan { background: #f8d7da; color: #721c24; }
</style>
@endpush