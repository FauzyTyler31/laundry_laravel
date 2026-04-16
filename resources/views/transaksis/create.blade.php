@extends('layouts.app')

@section('title', 'Transaksi Baru')
@section('page-title', 'Buat Transaksi')
@section('page-subtitle', 'Input transaksi laundry baru')

@push('styles')
<style>
.service-row { background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 10px; transition: border-color 0.2s; }
.service-row:hover { border-color: #6366f1; }
.btn-remove-row { color: #ef4444; background: #fef2f2; border: none; border-radius: 8px; padding: 6px 10px; cursor: pointer; transition: all 0.2s; }
.btn-remove-row:hover { background: #ef4444; color: white; }
.customer-search-result { position: absolute; z-index: 999; background: white; border: 1.5px solid #e2e8f0; border-radius: 12px; width: 100%; box-shadow: 0 8px 24px rgba(0,0,0,0.1); max-height: 280px; overflow-y: auto; display: none; }
.customer-search-item { padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f1f5f9; font-size: 14px; transition: background 0.15s; }
.customer-search-item:hover { background: #f8fafc; }
.customer-search-item:last-child { border-bottom: none; }
.total-preview { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border-radius: 14px; padding: 20px 24px; }
</style>
@endpush

@section('content')
<form action="{{ route('transaksis.store') }}" method="POST" id="formTransaksi">
@csrf
<div class="row g-3">
    {{-- Left Column - Customer & Services --}}
    <div class="col-md-8">
        {{-- Customer --}}
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-circle me-2 text-primary"></i>Data Customer</h6>
            </div>
            <div class="card-body">
                @if($selectedCustomer)
                {{-- Customer already selected --}}
                <input type="hidden" name="customer_id" value="{{ $selectedCustomer->id }}">
                <div class="d-flex align-items-center gap-3 p-3" style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:12px;">
                    <div style="width:48px;height:48px;background:linear-gradient(135deg,#10b981,#059669);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;color:white;font-size:18px;flex-shrink:0;">
                        {{ strtoupper(substr($selectedCustomer->nama,0,1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-700">{{ $selectedCustomer->nama }}</div>
                        <small class="text-muted">{{ $selectedCustomer->kode_customer }} &bull; {{ $selectedCustomer->telepon }}</small>
                    </div>
                    <a href="{{ route('transaksis.create') }}" class="btn btn-sm btn-outline-secondary">Ganti</a>
                </div>
                @else
                {{-- Customer Search --}}
                <div class="position-relative" id="customerSearchWrapper">
                    <label class="form-label">Cari Customer <span class="text-danger">*</span></label>
                    <input type="hidden" name="customer_id" id="customerIdInput">
                    <input type="text" class="form-control" id="customerSearch"
                        placeholder="Ketik nama atau kode customer..."
                        autocomplete="off" required>
                    <div class="customer-search-result" id="customerSearchResult"></div>
                </div>
                <div id="selectedCustomerBox" class="mt-2" style="display:none;">
                    <div class="d-flex align-items-center gap-3 p-3" style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:12px;">
                        <div style="width:40px;height:40px;background:linear-gradient(135deg,#10b981,#059669);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;color:white;flex-shrink:0;" id="custAvatar"></div>
                        <div class="flex-grow-1">
                            <div class="fw-700" id="custName"></div>
                            <small class="text-muted" id="custInfo"></small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCustomer()">Hapus</button>
                    </div>
                </div>
                <div class="mt-2">
                    <small class="text-muted">Customer baru? </small>
                    <a href="{{ route('customers.create') }}" class="text-primary" style="font-size:13px;">Daftarkan customer baru</a>
                </div>
                @endif

                @error('customer_id')
                <div class="text-danger mt-1" style="font-size:13px;"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Services --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-tags me-2 text-primary"></i>Jenis Layanan</h6>
                <button type="button" class="btn btn-primary btn-sm" onclick="addServiceRow()">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Layanan
                </button>
            </div>
            <div class="card-body">
                @error('services')
                <div class="alert alert-danger py-2 mb-3" style="font-size:13px;"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror

                <div id="serviceRows">
                    {{-- Initial row --}}
                    <div class="service-row" data-row="0">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-6">
                                <label class="form-label">Jenis Service <span class="text-danger">*</span></label>
                                <select name="services[0][jenis_service_id]" class="form-select service-select" onchange="updateHarga(this, 0)" required>
                                    <option value="">-- Pilih Jenis Service --</option>
                                    @foreach($services as $svc)
                                    <option value="{{ $svc->id }}" data-harga="{{ $svc->harga_per_kg }}">
                                        {{ $svc->nama_service }} - Rp {{ number_format($svc->harga_per_kg,0,',','.') }}/kg
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Berat (kg)</label>
                                <input type="number" name="services[0][berat_kg]" class="form-control berat-input"
                                    placeholder="0" min="0.1" step="0.1" oninput="updateSubtotal(0)" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Subtotal</label>
                                <div class="form-control" id="subtotal-0" style="background:#f8fafc;font-weight:700;color:#6366f1;">Rp 0</div>
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button" class="btn-remove-row" onclick="removeRow(this)" title="Hapus" style="display:none;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column - Summary & Date --}}
    <div class="col-md-4">
        {{-- Tanggal --}}
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-calendar me-2 text-primary"></i>Tanggal & Catatan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                        value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Estimasi Selesai</label>
                    <input type="date" name="estimasi_selesai" class="form-control"
                        value="{{ old('estimasi_selesai', date('Y-m-d', strtotime('+2 days'))) }}">
                </div>
                <div>
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan khusus...">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Total Preview --}}
        <div class="total-preview mb-3">
            <div style="font-size:13px;opacity:0.85;">Total Pembayaran</div>
            <div id="grandTotal" style="font-size:28px;font-weight:800;margin:4px 0;">Rp 0</div>
            <div style="font-size:12px;opacity:0.8;margin-top:10px;border-top:1px solid rgba(255,255,255,0.2);padding-top:8px;">
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal</span>
                    <span id="previewSubtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Pajak (10%)</span>
                    <span id="previewPajak">Rp 0</span>
                </div>
                <div style="border-top:1px solid rgba(255,255,255,0.2);margin:6px 0;padding-top:6px;" id="summaryItems"></div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100" style="padding:14px; font-size:15px;">
            <i class="bi bi-check-circle-fill me-2"></i>Simpan Transaksi
        </button>
        <a href="{{ route('transaksis.index') }}" class="btn btn-light w-100 mt-2">Batal</a>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
let rowCount = 1;
const servicesData = @json($services->keyBy('id'));

// --- Customer Search ---
let searchTimeout;
document.getElementById('customerSearch')?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const q = this.value.trim();
    if (q.length < 2) { document.getElementById('customerSearchResult').style.display = 'none'; return; }
    searchTimeout = setTimeout(() => {
        fetch(`{{ route('customers.search') }}?q=${encodeURIComponent(q)}`, {
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
        })
        .then(r => r.json())
        .then(data => {
            const box = document.getElementById('customerSearchResult');
            if (!data.length) {
                box.innerHTML = '<div class="customer-search-item text-muted">Tidak ada customer ditemukan.<br><a href="{{ route("customers.create") }}">+ Tambah customer baru</a></div>';
            } else {
                box.innerHTML = data.map(c => `
                    <div class="customer-search-item" onclick="selectCustomer(${c.id}, '${c.nama}', '${c.kode_customer}', '${c.telepon}')">
                        <div class="fw-600">${c.nama}</div>
                        <small class="text-muted">${c.kode_customer} &bull; ${c.telepon}</small>
                    </div>`).join('');
            }
            box.style.display = 'block';
        });
    }, 300);
});

function selectCustomer(id, nama, kode, telp) {
    document.getElementById('customerIdInput').value = id;
    document.getElementById('customerSearch').value = nama;
    document.getElementById('customerSearchResult').style.display = 'none';
    document.getElementById('custAvatar').textContent = nama.charAt(0).toUpperCase();
    document.getElementById('custName').textContent = nama;
    document.getElementById('custInfo').textContent = kode + ' • ' + telp;
    document.getElementById('selectedCustomerBox').style.display = 'block';
    document.getElementById('customerSearch').parentElement.style.display = 'none';
}

function clearCustomer() {
    document.getElementById('customerIdInput').value = '';
    document.getElementById('customerSearch').value = '';
    document.getElementById('selectedCustomerBox').style.display = 'none';
    document.getElementById('customerSearch').parentElement.style.display = 'block';
}

document.addEventListener('click', (e) => {
    const box = document.getElementById('customerSearchResult');
    if (box && !box.contains(e.target) && !document.getElementById('customerSearch')?.contains(e.target)) {
        box.style.display = 'none';
    }
});

// --- Service Rows ---
function addServiceRow() {
    const idx = rowCount++;
    const row = document.createElement('div');
    row.className = 'service-row';
    row.dataset.row = idx;
    row.innerHTML = `
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Jenis Service <span class="text-danger">*</span></label>
                <select name="services[${idx}][jenis_service_id]" class="form-select service-select" onchange="updateHarga(this, ${idx})" required>
                    <option value="">-- Pilih Jenis Service --</option>
                    ${Object.values(servicesData).map(s => `<option value="${s.id}" data-harga="${s.harga_per_kg}">${s.nama_service} - Rp ${parseInt(s.harga_per_kg).toLocaleString('id-ID')}/kg</option>`).join('')}
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Berat (kg)</label>
                <input type="number" name="services[${idx}][berat_kg]" class="form-control berat-input" placeholder="0" min="0.1" step="0.1" oninput="updateSubtotal(${idx})" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Subtotal</label>
                <div class="form-control" id="subtotal-${idx}" style="background:#f8fafc;font-weight:700;color:#6366f1;">Rp 0</div>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn-remove-row" onclick="removeRow(this)" title="Hapus"><i class="bi bi-trash"></i></button>
            </div>
        </div>`;
    document.getElementById('serviceRows').appendChild(row);
}

function updateHarga(select, idx) { updateSubtotal(idx); }

function updateSubtotal(idx) {
    const row = document.querySelector(`[data-row="${idx}"]`);
    if (!row) return;
    const select = row.querySelector('.service-select');
    const beratEl = row.querySelector('.berat-input');
    const subtotalEl = document.getElementById(`subtotal-${idx}`);
    const opt = select.options[select.selectedIndex];
    const harga = parseFloat(opt?.dataset.harga || 0);
    const berat = parseFloat(beratEl?.value || 0);
    const sub = harga * berat;
    if (subtotalEl) subtotalEl.textContent = 'Rp ' + sub.toLocaleString('id-ID');
    updateGrandTotal();
}

function updateGrandTotal() {
    const TAX_RATE = 0.10;
    let subtotal = 0;
    let items = [];
    document.querySelectorAll('.service-row').forEach(row => {
        const s = row.querySelector('.service-select');
        const b = row.querySelector('.berat-input');
        const opt = s?.options[s.selectedIndex];
        const harga = parseFloat(opt?.dataset.harga || 0);
        const berat = parseFloat(b?.value || 0);
        if (harga && berat) {
            const sub = harga * berat;
            subtotal += sub;
            items.push(`${opt.text.split(' - ')[0]}: ${berat}kg = Rp ${sub.toLocaleString('id-ID')}`);
        }
    });
    const pajak = subtotal * TAX_RATE;
    const total = subtotal + pajak;

    document.getElementById('previewSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('previewPajak').textContent    = 'Rp ' + Math.round(pajak).toLocaleString('id-ID');
    document.getElementById('grandTotal').textContent      = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    document.getElementById('summaryItems').innerHTML      = items.map(i => `<div style="opacity:0.75;font-size:11px;">${i}</div>`).join('');
}

function removeRow(btn) {
    const rows = document.querySelectorAll('.service-row');
    if (rows.length > 1) {
        btn.closest('.service-row').remove();
        updateGrandTotal();
    }
}
</script>
@endpush
