@extends('layouts.app')

@section('title', 'Jenis Service')
@section('page-title', 'Jenis Service')
@section('page-subtitle', 'Kelola jenis layanan laundry')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Jenis Service</h6>
        <a href="{{ route('jenis-services.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Service
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Service</th>
                        <th>Harga / Kg</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $i => $svc)
                    <tr>
                        <td class="text-muted">{{ $services->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;">
                                    <i class="bi bi-tags-fill" style="font-size:14px;"></i>
                                </div>
                                <span class="fw-600">{{ $svc->nama_service }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="fw-700 text-success" style="font-size:15px;">
                                Rp {{ number_format($svc->harga_per_kg, 0, ',', '.') }}
                            </span>
                            <small class="text-muted">/kg</small>
                        </td>
                        <td class="text-muted">{{ $svc->keterangan ?: '-' }}</td>
                        <td>
                            @if($svc->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('jenis-services.edit', $svc) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('jenis-services.destroy', $svc) }}" method="POST" onsubmit="return confirm('Hapus jenis service ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-tags fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada jenis service. <a href="{{ route('jenis-services.create') }}">Tambah sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
    <div class="card-body border-top pt-3">{{ $services->links() }}</div>
    @endif
</div>
@endsection
