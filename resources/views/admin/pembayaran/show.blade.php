@extends('admin.layouts.app')

@section('title', 'Detail Pembayaran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.pembayaran.index') }}">Manajemen Pembayaran</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail Pembayaran</li>
@endsection

@section('page-heading', 'Detail Pembayaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-credit-card me-2"></i>Detail Pembayaran #{{ $pembayaran->id }}
                    </h6>
                    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="card-title">Informasi Pembayaran</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">ID Pembayaran</th>
                                    <td>: {{ $pembayaran->id }}</td>
                                </tr>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <td>: <a href="{{ route('admin.pesanan.show', $pembayaran->pesanan_id) }}">#{{ $pembayaran->pesanan_id }}</a></td>
                                </tr>
                                <tr>
                                    <th>Pelanggan</th>
                                    <td>: {{ $pembayaran->pesanan->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Bayar</th>
                                    <td>: Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Asal</th>
                                    <td>: {{ $pembayaran->bank_asal }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Pengirim</th>
                                    <td>: {{ $pembayaran->nama_pengirim }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Pembayaran</th>
                                    <td>: {{ ucfirst($pembayaran->jenis) }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>:
                                        @if($pembayaran->status == 'verified')
                                            <span class="badge bg-success">Terverifikasi</span>
                                        @elseif($pembayaran->status == 'ditolak')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Bayar</th>
                                    <td>: {{ $pembayaran->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="card-title">Bukti Transfer</h5>
                            @if($pembayaran->bukti_transfer)
                                <div class="text-center">
                                    <img src="{{ asset('storage/' . $pembayaran->bukti_transfer) }}"
                                         alt="Bukti Transfer"
                                         class="img-fluid rounded shadow"
                                         style="max-width: 100%; max-height: 400px;">
                                    <br><br>
                                    <a href="{{ asset('storage/' . $pembayaran->bukti_transfer) }}"
                                       target="_blank"
                                       class="btn btn-info">
                                        <i class="fas fa-eye"></i> Lihat Gambar Asli
                                    </a>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Bukti transfer tidak tersedia.
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($pembayaran->status == 'menunggu_verifikasi')
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h5>Aksi</h5>
                                <div class="btn-group" role="group">
                                    <form action="{{ route('admin.pembayaran.verifikasi', $pembayaran->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                class="btn btn-success"
                                                onclick="return confirm('Verifikasi pembayaran ini?')">
                                            <i class="fas fa-check"></i> Verifikasi Pembayaran
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.pembayaran.tolak', $pembayaran->id) }}"
                                          method="POST"
                                          class="d-inline ms-2">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                class="btn btn-danger"
                                                onclick="return confirm('Tolak pembayaran ini?')">
                                            <i class="fas fa-times"></i> Tolak Pembayaran
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table th {
        font-weight: bold;
    }
</style>
@endpush
