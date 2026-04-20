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
.member-badge { background: linear-gradient(135deg, #10b981, #059669); color: white; border-radius: 8px; padding: 3px 10px; font-size: 12px; font-weight: 700; }
.voucher-badge { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border-radius: 8px; padding: 3px 10px; font-size: 12px; font-weight: 700; }
.diskon-badge { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border-radius: 8px; padding: 3px 10px; font-size: 12px; font-weight: 700; }
.form-member-baru { background: #f0fdf4; border: 1.5px dashed #86efac; border-radius: 12px; padding: 16px; margin-top: 12px; }
.voucher-input-wrap { position: relative; }
.voucher-input-wrap .voucher-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #f59e0b; font-size: 16px; }
.voucher-input-wrap input { padding-left: 36px; text-transform: uppercase; letter-spacing: 0.05em; }
.diskon-row { display: none; }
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
                        <div class="fw-700 d-flex align-items-center gap-2">
                            {{ $selectedCustomer->nama }}
                            @if($selectedCustomer->is_member)
                                <span class="member-badge"><i class="bi bi-star-fill me-1"></i>Member</span>
                            @endif
                        </div>
                        <small class="text-muted">{{ $selectedCustomer->kode_customer }} &bull; {{ $selectedCustomer->telepon }}</small>
                    </div>
                    <a href="{{ route('transaksis.create') }}" class="btn btn-sm btn-outline-secondary">Ganti</a>
                </div>
                @else
                {{-- Tab: Cari / Daftar Baru --}}
                <ul class="nav nav-pills mb-3" id="customerTab">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" id="tab-cari-btn" onclick="switchTab('cari')">
                            <i class="bi bi-search me-1"></i>Cari Customer
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" id="tab-baru-btn" onclick="switchTab('baru')">
                            <i class="bi bi-person-plus me-1"></i>Customer Baru
                        </button>
                    </li>
                </ul>

                {{-- Panel: Cari Customer --}}
                <div id="panel-cari">
                    <div class="position-relative" id="customerSearchWrapper">
                        <input type="hidden" name="customer_id" id="customerIdInput">
                        <input type="text" class="form-control" id="customerSearch"
                            placeholder="Ketik nama atau kode customer..."
                            autocomplete="off">
                        <div class="customer-search-result" id="customerSearchResult"></div>
                    </div>
                    <div id="selectedCustomerBox" class="mt-2" style="display:none;">
                        <div class="d-flex align-items-center gap-3 p-3" style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:12px;">
                            <div style="width:40px;height:40px;background:linear-gradient(135deg,#10b981,#059669);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;color:white;flex-shrink:0;" id="custAvatar"></div>
                            <div class="flex-grow-1">
                                <div class="fw-700 d-flex align-items-center gap-2" id="custName"></div>
                                <small class="text-muted" id="custInfo"></small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCustomer()">Hapus</button>
                        </div>
                    </div>
                </div>

                {{-- Panel: Daftar Member Baru --}}
                <div id="panel-baru" style="display:none;">
                    <input type="hidden" name="customer_baru" id="customerBaruInput" value="0">
                    <div class="form-member-baru">
                        <div class="form-check form-switch mb-3" style="padding-left: 2.5em;">
                            <input class="form-check-input" type="checkbox" name="daftar_member" id="daftarMemberCheck" value="1" onchange="toggleDaftarMember(this.checked)" style="width: 3em; height: 1.5em; margin-left: -2.5em; cursor: pointer;">
                            <label class="form-check-label fw-700 ms-2" for="daftarMemberCheck" style="cursor: pointer; padding-top: 3px;">
                                Daftar sebagai Member <span class="badge bg-success ms-1">Diskon 5%</span>
                            </label>
                            <small class="d-block text-muted mt-1">Dapatkan potongan harga 5% dengan mendaftar sebagai member baru!</small>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_baru" id="nama_baru" class="form-control"
                                    placeholder="Nama customer baru" value="{{ old('nama_baru') }}">
                                @error('nama_baru')
                                <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="telepon_baru" id="telepon_baru" class="form-control"
                                    placeholder="08xxxxxxxxxx" value="{{ old('telepon_baru') }}">
                                @error('telepon_baru')
                                <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat <span class="text-muted">(opsional)</span></label>
                                <input type="text" name="alamat_baru" class="form-control"
                                    placeholder="Alamat lengkap" value="{{ old('alamat_baru') }}">
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @error('customer_id')
                <div class="text-danger mt-1" style="font-size:13px;"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
                @error('nama_baru')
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
                    <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan khusus...">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Kode Voucher --}}
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-ticket-perforated me-2 text-warning"></i>Kode Voucher</h6>
            </div>
            <div class="card-body">
                <div class="voucher-input-wrap">
                    <input type="text" name="kode_voucher" id="kodeVoucherInput" class="form-control"
                        placeholder="Masukkan Kode Voucher..."
                        value="{{ old('kode_voucher') }}"
                        oninput="onVoucherInput(this)">
                </div>
                <div id="voucherInfo" class="mt-2" style="display:none;">
                    <div class="d-flex align-items-center gap-2 p-2" style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <small class="text-warning fw-700">Voucher digunakan! Total Diskon <span id="voucherDiskonPersen"></span></small>
                    </div>
                </div>
                <small class="text-muted d-block mt-1">
                    <i class="bi bi-info-circle me-1"> Masukkan kode voucher</i> : <strong>LAUNDRYERWLYR</strong>.
                </small>
            </div>
        </div>

        {{-- Total Preview --}}
        <div class="total-preview mb-3">
            <div style="font-size:13px;opacity:0.85;">Ringkasan Pembayaran</div>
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
                <div class="d-flex justify-content-between mb-1 diskon-row" id="previewDiskonRow">
                    <span id="previewDiskonLabel">Diskon (0%)</span>
                    <span id="previewDiskon" style="color:#fde68a;">- Rp 0</span>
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

// ── State Diskon ──────────────────────────────────────────
// isMemberMode        : apakah customer yang dipilih adalah member
// memberDiscountUsed  : apakah diskon 5% pertama member sudah pernah dipakai
// isNewMember         : mode daftar member baru (pasti belum pakai diskon)
// hasVoucher          : apakah kode voucher diisi
let isMemberMode       = {{ isset($selectedCustomer) && $selectedCustomer->is_member ? 'true' : 'false' }};
let memberDiscountUsed = {{ isset($selectedCustomer) && $selectedCustomer->member_discount_used ? 'true' : 'false' }};
let isNewMember        = false;
let hasVoucher         = false;

/**
 * Hitung persen diskon yang berlaku:
 *  - Member baru (transaksi pertama): 5%  → hanya jika is_member=true DAN member_discount_used=false
 *  - Voucher: 10%                         → berlaku kapanpun voucher diisi
 *  - Kombinasi: 15%                       → member pertama kali + voucher
 */
function getPersenDiskon() {
    // Member eligible = (mode member DAN belum pakai diskon) ATAU (member baru)
    const memberEligible = (isMemberMode && !memberDiscountUsed) || isNewMember;
    if (memberEligible && hasVoucher) return 15;
    if (memberEligible) return 5;
    if (hasVoucher) return 10;
    return 0;
}

/**
 * Kembalikan label deskriptif untuk diskon yang berlaku
 */
function getDiskonLabel(persen) {
    const memberEligible = (isMemberMode && !memberDiscountUsed) || isNewMember;
    if (memberEligible && hasVoucher) return `Diskon (${persen}%) ⭐ Member + 🎟️ Voucher`;
    if (memberEligible) return `Diskon (${persen}%) ⭐ Member Baru`;
    if (hasVoucher) return `Diskon (${persen}%) 🎟️ Voucher`;
    return `Diskon (${persen}%)`;
}

// ── Switch Tab (Cari / Daftar Baru) ──────────────────────
function switchTab(tab) {
    const panelCari = document.getElementById('panel-cari');
    const panelBaru = document.getElementById('panel-baru');
    const btnCari   = document.getElementById('tab-cari-btn');
    const btnBaru   = document.getElementById('tab-baru-btn');
    const inputBaru = document.getElementById('customerBaruInput');

    if (tab === 'cari') {
        panelCari.style.display = 'block';
        panelBaru.style.display = 'none';
        btnCari.classList.add('active');
        btnBaru.classList.remove('active');
        inputBaru.value = '0';
        isNewMember = false;
    } else {
        panelCari.style.display = 'none';
        panelBaru.style.display = 'block';
        btnCari.classList.remove('active');
        btnBaru.classList.add('active');
        inputBaru.value = '1';
        const cb = document.getElementById('daftarMemberCheck');
        if (cb) {
            cb.checked = false;
            isNewMember = false;
        }
        // Wajib clear customer_id supaya validasi tidak konflik
        const custId = document.getElementById('customerIdInput');
        if (custId) custId.value = '';
        clearCustomer(true);
    }
    updateGrandTotal();
}

function toggleDaftarMember(checked) {
    isNewMember = checked;
    updateGrandTotal();
}

// ── Customer Search ───────────────────────────────────────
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
                box.innerHTML = '<div class="customer-search-item text-muted">Tidak ada customer ditemukan.<br><a href="#" onclick="switchTab(\'baru\');return false;" class="text-success">+ Daftarkan sebagai member baru</a></div>';
            } else {
                box.innerHTML = data.map(c => {
                    const memberEligible = c.is_member && !c.member_discount_used;
                    let badge = '';
                    if (c.is_member && memberEligible) {
                        badge = '<span class="member-badge" style="font-size:10px;"><i class="bi bi-star-fill me-1"></i>Member ✓ Diskon</span>';
                    } else if (c.is_member && !memberEligible) {
                        badge = '<span style="background:#94a3b8;color:white;border-radius:8px;padding:2px 8px;font-size:10px;"><i class="bi bi-star me-1"></i>Member</span>';
                    }
                    return `
                    <div class="customer-search-item" onclick="selectCustomer(${c.id}, '${c.nama}', '${c.kode_customer}', '${c.telepon}', ${c.is_member ? 'true' : 'false'}, ${c.member_discount_used ? 'true' : 'false'})">
                        <div class="fw-600 d-flex align-items-center gap-2">${c.nama} ${badge}</div>
                        <small class="text-muted">${c.kode_customer} &bull; ${c.telepon}</small>
                    </div>`;
                }).join('');
            }
            box.style.display = 'block';
        });
    }, 300);
});

function selectCustomer(id, nama, kode, telp, isMember, discountUsed) {
    document.getElementById('customerIdInput').value = id;
    document.getElementById('customerSearch').value = nama;
    document.getElementById('customerSearchResult').style.display = 'none';
    document.getElementById('custAvatar').textContent = nama.charAt(0).toUpperCase();

    // Buat badge sesuai status diskon member
    let nameHtml = nama;
    if (isMember && !discountUsed) {
        nameHtml += ' <span class="member-badge" style="font-size:11px;"><i class="bi bi-star-fill me-1"></i>Member ✓ Diskon</span>';
    } else if (isMember && discountUsed) {
        nameHtml += ' <span style="background:#94a3b8;color:white;border-radius:8px;padding:2px 8px;font-size:11px;"><i class="bi bi-star me-1"></i>Member</span>';
    }
    // Tambah info jika diskon sudah habis
    let infoHtml = kode + ' • ' + telp;
    if (isMember && discountUsed) {
        infoHtml += ' <span style="color:#f59e0b;font-size:11px;">⚠️ Diskon member sudah digunakan</span>';
    }

    document.getElementById('custName').innerHTML = nameHtml;
    document.getElementById('custInfo').innerHTML = infoHtml;
    document.getElementById('selectedCustomerBox').style.display = 'block';
    document.getElementById('customerSearch').parentElement.style.display = 'none';

    isMemberMode       = isMember;
    memberDiscountUsed = discountUsed;
    updateGrandTotal();
}

function clearCustomer(silent = false) {
    const custSearch = document.getElementById('customerIdInput');
    if (custSearch) custSearch.value = '';
    const searchEl = document.getElementById('customerSearch');
    if (searchEl) {
        searchEl.value = '';
        searchEl.parentElement.style.display = 'block';
    }
    const box = document.getElementById('selectedCustomerBox');
    if (box) box.style.display = 'none';
    isMemberMode       = false;
    memberDiscountUsed = false;
    if (!silent) updateGrandTotal();
}

document.addEventListener('click', (e) => {
    const box = document.getElementById('customerSearchResult');
    if (box && !box.contains(e.target) && !document.getElementById('customerSearch')?.contains(e.target)) {
        box.style.display = 'none';
    }
});

// ── Voucher Input ─────────────────────────────────────────
function onVoucherInput(el) {
    el.value = el.value.toUpperCase();
    hasVoucher = el.value.trim().length > 0;
    const info = document.getElementById('voucherInfo');
    const label = document.getElementById('voucherDiskonPersen');
    if (hasVoucher) {
        info.style.display = 'block';
        const persen = getPersenDiskon();
        label.textContent = persen + '%';
    } else {
        info.style.display = 'none';
    }
    updateGrandTotal();
}

// ── Service Rows ──────────────────────────────────────────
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
    const TAX_RATE   = 0.10;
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

    const persen     = getPersenDiskon();
    const diskon     = Math.round(subtotal * (persen / 100));
    const setelah    = subtotal - diskon;
    const pajak      = Math.round(setelah * TAX_RATE);
    const total      = setelah + pajak;

    document.getElementById('previewSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('previewPajak').textContent    = 'Rp ' + pajak.toLocaleString('id-ID');
    document.getElementById('grandTotal').textContent      = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('summaryItems').innerHTML      = items.map(i => `<div style="opacity:0.75;font-size:11px;">${i}</div>`).join('');

    // Tampilkan/sembunyikan baris diskon
    const diskonRow = document.getElementById('previewDiskonRow');
    if (persen > 0) {
        diskonRow.style.display = 'flex';
        document.getElementById('previewDiskonLabel').textContent = getDiskonLabel(persen);
        document.getElementById('previewDiskon').textContent = '- Rp ' + diskon.toLocaleString('id-ID');
    } else {
        diskonRow.style.display = 'none';
    }

    // Update label voucher info
    const voucherLabel = document.getElementById('voucherDiskonPersen');
    if (voucherLabel) voucherLabel.textContent = persen + '%';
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
