@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('page-heading', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <!-- Statistik Cards -->
    <div class="row">
        <!-- Total Pesanan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                TOTAL PESANAN
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">1</div>
                            <div class="mt-2">
                                <span class="badge bg-primary">Hari ini</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                PENDAPATAN HARI INI
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp 16.000</div>
                            <div class="mt-2">
                                <span class="badge bg-success">+0% dari kemarin</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Menu -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                MENU TERSEDIA
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">1</div>
                            <div class="mt-2">
                                <span class="badge bg-info">Aktif</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-utensils fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                ADMIN ONLINE
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">1</div>
                            <div class="mt-2">
                                <span class="badge bg-warning text-dark">Anda</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-shield fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pesanan Terbaru dan Statistik -->
    <div class="row">
        <!-- Pesanan Terbaru -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-shopping-cart me-2"></i>PESANAN TERBARU
                    </h6>
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID PESANAN</th>
                                    <th>WAKTU</th>
                                    <th>STATUS</th>
                                    <th>TOTAL</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <strong>ORD-001</strong>
                                    </td>
                                    <td>11:45 AM</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    </td>
                                    <td>
                                        <strong>Rp 16.000</strong>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Pesanan -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie me-2"></i>STATUS PESANAN
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Menunggu</span>
                            <span class="font-weight-bold">1</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 100%" 
                                 aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                                100%
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Diproses</span>
                            <span class="font-weight-bold">0</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-info" role="progressbar" style="width: 0%" 
                                 aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                0%
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Selesai</span>
                            <span class="font-weight-bold">0</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 0%" 
                                 aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                0%
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <div class="row">
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <div class="text-warning font-weight-bold">1</div>
                                    <small class="text-muted">Menunggu</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <div class="text-info font-weight-bold">0</div>
                                    <small class="text-muted">Diproses</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <div class="text-success font-weight-bold">0</div>
                                    <small class="text-muted">Selesai</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan dan Notifikasi -->
    <div class="row">
        <!-- Detail Pesanan Terbaru -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-receipt me-2"></i>DETAIL PESANAN TERBARU
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3 border-left-primary">
                                <div class="card-body">
                                    <h6 class="card-title text-primary">
                                        <i class="fas fa-hashtag me-2"></i>Kode Pesanan
                                    </h6>
                                    <h4 class="font-weight-bold">ORD-001-2025</h4>
                                    <p class="text-muted mb-0">Tanggal: 14 Nov 2025</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card mb-3 border-left-success">
                                <div class="card-body">
                                    <h6 class="card-title text-success">
                                        <i class="fas fa-money-bill-wave me-2"></i>Total Pembayaran
                                    </h6>
                                    <h4 class="font-weight-bold">Rp 16.000</h4>
                                    <p class="text-muted mb-0">Metode: Transfer Bank</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="bg-light">
                                    <th>ITEM</th>
                                    <th>JUMLAH</th>
                                    <th>HARGA</th>
                                    <th>SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Nasi Goreng Spesial</td>
                                    <td>2</td>
                                    <td>Rp 8.000</td>
                                    <td>Rp 16.000</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right font-weight-bold">TOTAL</td>
                                    <td class="font-weight-bold text-primary">Rp 16.000</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Info -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt me-2"></i>AKSI CEPAT
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-block">
                            <i class="fas fa-plus me-2"></i>Tambah Menu Baru
                        </a>
                        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-success btn-block">
                            <i class="fas fa-list me-2"></i>Lihat Semua Pesanan
                        </a>
                        <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-info btn-block">
                            <i class="fas fa-credit-card me-2"></i>Verifikasi Pembayaran
                        </a>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-3">
                        <h6 class="font-weight-bold mb-3">
                            <i class="fas fa-info-circle me-2 text-primary"></i>INFORMASI SISTEM
                        </h6>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span>Nama Catering</span>
                                <strong>Catering Makmur</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span>Admin Online</span>
                                <span class="badge bg-success">1 User</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span>Waktu Server</span>
                                <strong>{{ date('H:i:s') }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span>Tanggal</span>
                                <strong>{{ date('d/m/Y') }}</strong>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-3">
                        <h6 class="font-weight-bold mb-3">
                            <i class="fas fa-bell me-2 text-warning"></i>NOTIFIKASI
                        </h6>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>1 pesanan</strong> menunggu verifikasi
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Sistem berjalan dengan normal
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        transition: transform 0.3s;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }
    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }
    .progress {
        border-radius: 10px;
        overflow: hidden;
    }
    .list-group-item {
        padding: 0.75rem 0;
    }
</style>
@endpush

@push('scripts')
<script>
    // Update waktu secara real-time
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit'
        });
        const dateString = now.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
        
        // Update elemen jika ada
        document.querySelectorAll('.server-time').forEach(el => {
            el.textContent = timeString;
        });
        document.querySelectorAll('.server-date').forEach(el => {
            el.textContent = dateString;
        });
    }
    
    // Update setiap detik
    setInterval(updateTime, 1000);
    updateTime(); // Initial call
</script>
@endpush