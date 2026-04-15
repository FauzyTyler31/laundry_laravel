@extends('layouts.app')

@section('title', 'Tambah Jenis Service')
@section('page-title', 'Jenis Service')
@section('page-subtitle', 'Tambah layanan baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-tags me-2 text-primary"></i>Form Tambah Jenis Service</h6>
            </div>
            <div class="card-body">
                {{-- Info Harga--}}
                <div class="alert alert-info d-flex gap-2 mb-4" style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;">
                    <i class="bi bi-info-circle-fill mt-1"></i>
                    <div>
                        <strong>Harga Standar:</strong>
                        <div class="mt-1" style="font-size:13px;">
                            Cuci &amp; Gosok: <b>Rp 5.000/kg</b> &nbsp;|&nbsp;
                            Cuci: <b>Rp 4.500/kg</b> &nbsp;|&nbsp;
                            Gosok: <b>Rp 5.000/kg</b> &nbsp;|&nbsp;
                            Laundry Besar: <b>Rp 7.000/kg</b>
                        </div>
                    </div>
                </div>
                <form action="{{ route('jenis-services.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Service <span class="text-danger">*</span></label>
                        <input type="text" name="nama_service" class="form-control @error('nama_service') is-invalid @enderror"
                            value="{{ old('nama_service') }}" placeholder="e.g. Cuci dan Gosok" required>
                        @error('nama_service') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga per Kg (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:10px 0 0 10px!important;background:#f8fafc;border:1.5px solid #e2e8f0;border-right:none;">Rp</span>
                            <input type="number" name="harga_per_kg" class="form-control @error('harga_per_kg') is-invalid @enderror"
                                value="{{ old('harga_per_kg') }}" placeholder="5000" min="0" step="500" required style="border-left:none!important;">
                        </div>
                        @error('harga_per_kg') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Deskripsi singkat layanan...">{{ old('keterangan') }}</textarea>
                    </div>

                    {{-- Quick fill buttons --}}
                    <div class="mb-4">
                        <label class="form-label text-muted" style="font-size:12px;">ISI CEPAT:</label>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="quickFill('Cuci dan Gosok', 5000, 'Layanan cuci dan gosok (setrika) pakaian per kg')">Cuci &amp; Gosok</button>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="quickFill('Cuci Saja', 4500, 'Layanan cuci pakaian saja per kg')">Cuci Saja</button>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="quickFill('Gosok Saja', 5000, 'Layanan gosok (setrika) pakaian saja per kg')">Gosok Saja</button>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="quickFill('Laundry Besar', 7000, 'Selimut, karpet, mantel, sprei my love')">Laundry Besar</button>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-2"></i>Simpan Service
                        </button>
                        <a href="{{ route('jenis-services.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function quickFill(nama, harga, ket) {
    document.querySelector('[name=nama_service]').value = nama;
    document.querySelector('[name=harga_per_kg]').value = harga;
    document.querySelector('[name=keterangan]').value = ket;
}
</script>
@endpush
