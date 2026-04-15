@extends('layouts.app')

@section('title', 'Edit Jenis Service')
@section('page-title', 'Edit Jenis Service')
@section('page-subtitle', 'Perbarui data layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pencil me-2 text-warning"></i>Edit Service - {{ $jenisService->nama_service }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('jenis-services.update', $jenisService) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Service <span class="text-danger">*</span></label>
                        <input type="text" name="nama_service" class="form-control @error('nama_service') is-invalid @enderror"
                            value="{{ old('nama_service', $jenisService->nama_service) }}" required>
                        @error('nama_service') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga per Kg (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:10px 0 0 10px!important;background:#f8fafc;border:1.5px solid #e2e8f0;border-right:none;">Rp</span>
                            <input type="number" name="harga_per_kg" class="form-control"
                                value="{{ old('harga_per_kg', $jenisService->harga_per_kg) }}" min="0" step="500" required style="border-left:none!important;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $jenisService->keterangan) }}</textarea>
                    </div>
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                {{ $jenisService->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-600" for="is_active">Aktif</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="bi bi-check-lg me-2"></i>Update Service
                        </button>
                        <a href="{{ route('jenis-services.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
