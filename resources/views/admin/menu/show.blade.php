@extends('admin.layouts.app')

@section('title', 'Detail Data')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-eye me-2"></i>Detail Data
                    </h6>
                    <div>
                        <a href="{{ route('admin.items.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </div>
                </div>
            </div>

            <!-- Detail Content -->
            <div class="card shadow">
                <div class="card-body">
                    <!-- Info Box -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Data ini terakhir diperbarui: {{ $item->updated_at->format('d/m/Y H:i:s') }}
                    </div>

                    <!-- Data Display -->
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered table-striped">
                                <tr>
                                    <th width="30%">ID</th>
                                    <td>{{ $item->id }}</td>
                                </tr>
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $item->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>
                                        <a href="mailto:{{ $item->email }}">{{ $item->email }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <table class="table table-bordered table-striped">
                                <tr>
                                    <th width="30%">Tanggal Dibuat</th>
                                    <td>{{ $item->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Diperbarui</th>
                                    <td>{{ $item->updated_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $item->description ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Image Section (Optional) -->
                    @if($item->image)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="mb-3"><i class="fas fa-image me-2"></i>Gambar</h6>
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $item->image) }}" 
                                     alt="{{ $item->name }}" 
                                     class="img-fluid rounded shadow" 
                                     style="max-height: 300px;">
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Additional Information -->
                    @if($item->notes)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="mb-3"><i class="fas fa-sticky-note me-2"></i>Catatan</h6>
                            <div class="border rounded p-3 bg-light">
                                {{ $item->notes }}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                
                <!-- Card Footer -->
                <div class="card-footer d-flex justify-content-between">
                    <div>
                        @if($item->deleted_at)
                        <span class="text-danger">
                            <i class="fas fa-trash me-1"></i> Terhapus pada: 
                            {{ $item->deleted_at->format('d/m/Y H:i:s') }}
                        </span>
                        @endif
                    </div>
                    
                    <!-- Action Buttons -->
                    <div>
                        @if(!$item->deleted_at)
                        <form action="{{ route('admin.items.destroy', $item->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash me-1"></i> Hapus
                            </button>
                        </form>
                        @else
                        <form action="{{ route('admin.items.restore', $item->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin mengembalikan data ini?')">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-undo me-1"></i> Pulihkan
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table th {
        background-color: #f8f9fc;
        font-weight: 600;
    }
    .card {
        border: 1px solid #e3e6f0;
    }
    .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
    }
</style>
@endpush

@push('scripts')
<script>
    // Script untuk tooltip atau fungsi tambahan
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi tooltip jika menggunakan Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush