@extends('admin.layouts.app')


@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Pesanan</h1>
    </div>

    {{-- Tampilkan Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pesanan Masuk</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Menu</th>
                            <th>Jml</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanans as $key => $p)
                        <tr>
                            <td>{{ $pesanans->firstItem() + $key }}</td>
                            <td class="fw-bold">{{ $p->kode_pesanan }}</td>
                            <td>
                                {{ $p->user->name ?? 'User Hapus' }}<br>
                                <small class="text-muted">{{ $p->no_hp }}</small>
                            </td>
                            <td>{{ $p->menu->nama_menu ?? 'Menu Hapus' }}</td>
                            <td>{{ $p->jumlah }}</td>
                            <td>
                                @if($p->status == 'pending') <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($p->status == 'diproses') <span class="badge bg-info text-dark">Diproses</span>
                                @elseif($p->status == 'dikirim') <span class="badge bg-primary">Dikirim</span>
                                @elseif($p->status == 'selesai') <span class="badge bg-success">Selesai</span>
                                @else <span class="badge bg-danger">Batal</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pengambilan)->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group">
                                    {{-- Tombol Detail --}}
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modal{{ $p->id }}"><i class="fas fa-eye"></i></button>
                                    
                                    {{-- Form Update Status --}}
                                    <form action="{{ route('admin.pesanan.update', $p->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        @if($p->status == 'pending')
                                            <input type="hidden" name="status" value="diproses">
                                            <button class="btn btn-sm btn-primary" title="Proses"><i class="fas fa-check"></i></button>
                                        @elseif($p->status == 'diproses')
                                            <input type="hidden" name="status" value="dikirim">
                                            <button class="btn btn-sm btn-warning" title="Kirim"><i class="fas fa-truck"></i></button>
                                        @elseif($p->status == 'dikirim')
                                            <input type="hidden" name="status" value="selesai">
                                            <button class="btn btn-sm btn-success" title="Selesai"><i class="fas fa-check-double"></i></button>
                                        @endif
                                    </form>

                                    {{-- Form Hapus --}}
                                    <form action="{{ route('admin.pesanan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- Modal Detail --}}
                        <div class="modal fade" id="modal{{ $p->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail {{ $p->kode_pesanan }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Alamat:</strong> {{ $p->alamat_pengiriman }}</p>
                                        <p><strong>Catatan:</strong> {{ $p->catatan }}</p>
                                        <p><strong>Total:</strong> Rp {{ number_format($p->total_harga) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="8" class="text-center">Kosong</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pesanans->links() }}
        </div>
    </div>
</div>
@endsection