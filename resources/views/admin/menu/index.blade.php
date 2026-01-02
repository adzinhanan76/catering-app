@extends('admin.layouts.app')

@section('title', 'Daftar Menu Catering')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Daftar Menu</li>
@endsection

@section('page-heading', 'Daftar Menu Catering')

@section('header-action')
    <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-2"></i>Tambah Menu Baru
    </a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Menu Table -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list me-2"></i>Daftar Menu
                    </h6>
                </div>
                <div class="card-body">
                    @if($menus->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada menu</h5>
                            <p class="text-muted">Mulai dengan menambahkan menu pertama Anda</p>
                            <a href="{{ route('admin.menu.create') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-plus me-2"></i>Tambah Menu
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th width="100">Foto</th>
                                        <th>Nama Menu</th>
                                        <th>Deskripsi</th>
                                        <th width="120">Harga</th>
                                        <th width="120">Kategori</th>
                                        <th width="100">Status</th>
                                        <th width="120" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($menus as $menu)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">
                                            @if($menu->foto)
                                                <img src="{{ asset('storage/' . $menu->foto) }}" 
                                                     class="img-fluid rounded" 
                                                     alt="{{ $menu->nama_menu }}"
                                                     style="width: 80px; height: 80px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 80px; height: 80px; margin: 0 auto;">
                                                    <i class="fas fa-utensils text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $menu->nama_menu }}</strong>
                                        </td>
                                        <td>{{ Str::limit($menu->deskripsi, 80) }}</td>
                                        <td>
                                            <span class="text-success fw-bold">
                                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $menu->kategori }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($menu->status == 'tersedia')
                                                <span class="badge bg-success">Tersedia</span>
                                            @else
                                                <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('admin.menu.edit', $menu->id) }}" 
                                                   class="btn btn-warning"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.menu.destroy', $menu->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">
                                Total: {{ $menus->count() }} menu
                            </span>
                        </div>
                        <div>
                            <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i> Tambah Menu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection