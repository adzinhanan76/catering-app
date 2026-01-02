@extends('customer.layouts.app')

@section('title', 'Menu Catering')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold mb-2" style="color: #cc2a2e;">
            Menu Kami
        </h1>
        <p class="lead text-muted">
            Pilihan lengkap untuk berbagai kebutuhan acara Anda dengan rasa terbaik.
        </p>
    </div>

    <div class="row g-3 mb-5 justify-content-center">
        <div class="col-md-5">
            <div class="input-group custom-search">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari menu favorit Anda...">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select custom-filter" id="categoryFilter">
                <option value="">Semua Kategori</option>
                @if(isset($categories) && $categories->count() > 0)
                    @foreach($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                @else
                    <option value="Paket Nasi Kotak">Paket Nasi Kotak</option>
                    <option value="Paket Prasmanan">Paket Prasmanan</option>
                    <option value="Tumpeng & Nasi Kuning">Tumpeng & Nasi Kuning</option>
                @endif
            </select>
        </div>
    </div>

    @if($menus->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-utensils fa-4x text-muted mb-3 opacity-25"></i>
            <h4 class="text-muted">Belum ada menu tersedia</h4>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4" id="menuContainer">
            @foreach($menus as $menu)
            <div class="col menu-item" data-category="{{ $menu->kategori }}">
                <div class="card h-100 menu-card">
                    <div class="position-relative">
                        @if($menu->foto)
                            <img src="{{ asset('storage/' . $menu->foto) }}" 
                                 class="card-img-top" 
                                 alt="{{ $menu->nama_menu }}">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center card-img-top">
                                <i class="fas fa-utensils fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge-category">{{ $menu->kategori }}</span>
                        </div>
                    </div>
                    
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title mb-2">{{ $menu->nama_menu }}</h5>
                        <p class="card-text text-muted mb-3">
                            {{ Str::limit($menu->deskripsi, 70) }}
                        </p>
                        
                        <div class="mt-auto">
                            <h4 class="harga-text mb-3">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </h4>
                            <div class="d-grid">
                                <a href="{{ route('customer.pesanan.create') }}" class="btn btn-pesan">
                                    Lihat Menu
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-5 text-center">
            <p class="text-muted small">
                Menampilkan <span class="fw-bold" id="visibleCount">{{ $menus->count() }}</span> menu tersedia
            </p>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    /* Styling Dasar Page */
    body { background-color: #f8f9fa; }

    /* Card Styling agar Mirip Beranda */
    .menu-card {
        border: none !important;
        border-radius: 20px !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .menu-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

    .card-img-top {
        height: 200px !important;
        object-fit: cover;
    }

    /* Typography */
    .card-title {
        font-weight: 700;
        color: #333;
        font-size: 1.15rem;
    }

    .card-text {
        font-size: 0.85rem;
        line-height: 1.5;
    }

    .harga-text {
        color: #cc2a2e;
        font-weight: 800;
        font-size: 1.2rem;
    }

    /* Badge Kategori */
    .badge-category {
        background-color: #0d6efd;
        color: white;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* Tombol Lonjong Merah (Mirip Beranda) */
    .btn-pesan {
        color: #cc2a2e !important;
        background-color: transparent !important;
        border: 2px solid #cc2a2e !important;
        border-radius: 50px !important;
        font-weight: 700;
        padding: 8px 20px;
        transition: all 0.3s;
        text-transform: capitalize;
    }

    .btn-pesan:hover {
        background-color: #cc2a2e !important;
        color: white !important;
        box-shadow: 0 5px 15px rgba(204, 42, 46, 0.3);
    }

    /* Input & Filter Styling */
    .custom-search .form-control, .custom-filter {
        border-radius: 12px !important;
        padding: 12px;
        border: 1px solid #eee;
    }

    .custom-search .input-group-text {
        border-radius: 12px 0 0 12px !important;
        border: 1px solid #eee;
    }
</style>
@endpush

@push('scripts')
<script>
    function filterMenu() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const category = document.getElementById('categoryFilter').value;
        const menuItems = document.querySelectorAll('.menu-item');
        let visibleCount = 0;
        
        menuItems.forEach(item => {
            const menuText = item.querySelector('.card-title').textContent.toLowerCase();
            const itemCategory = item.dataset.category;
            
            const matchesSearch = menuText.includes(searchTerm);
            const matchesCategory = !category || itemCategory === category;
            
            if (matchesSearch && matchesCategory) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        document.getElementById('visibleCount').textContent = visibleCount;
    }

    document.getElementById('searchInput').addEventListener('input', filterMenu);
    document.getElementById('categoryFilter').addEventListener('change', filterMenu);
</script>
@endpush