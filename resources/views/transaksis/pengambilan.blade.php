@extends('layouts.app')

@section('title', 'Pengambilan Pakaian')
@section('page-title', 'Pengambilan')
@section('page-subtitle', 'Transaksi yang siap diambil')

@section('content')
<div class="alert d-flex gap-3 mb-3" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1.5px solid #86efac;border-radius:14px;">
    <div style="width:48px;height:48px;background:#10b981;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="bi bi-bag-check-fill text-white fs-5"></i>
    </div>
    <div>
        <div class="fw-700 text-success">Berikut Daftar Laundry Yang Sudah Selesai</div>
        <div style="font-size:13px;color:#166534;">Daftar Laundry Customer yang sudah <strong>selesai</strong> dan siap diambil oleh customer. Mohon konfirmasi <strong>"Pembayaran"</strong></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Siap Diambil <span class="badge bg-success ms-2">{{ $transaksis->total() }}</span></h6>
        <form method="GET" class="d-flex gap-2">
            <div class="input-group" style="max-width:300px;">
                <span class="input-group-text" style="border-radius:10px 0 0 10px!important;background:#f8fafc;border:1.5px solid #e2e8f0;border-right:none;">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control" placeholder="Kode / nama customer..." value="{{ request('search') }}" style="border-left:none!important;">
                <button class="btn btn-primary" type="submit" style="border-radius:0 10px 10px 0!important;">Cari</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Customer</th>
                        <th>Tanggal Masuk</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trx)
                    <tr>
                        <td>
                            <code style="background:#f1f5f9;padding:4px 8px;border-radius:6px;">{{ $trx->kode_transaksi }}</code>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:36px;height:36px;background:linear-gradient(135deg,#10b981,#059669);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:14px;flex-shrink:0;">
                                    {{ strtoupper(substr($trx->customer->nama,0,1)) }}
                                </div>
                                <div>
                                    <div class="fw-600 d-flex align-items-center gap-1">
                                        {{ $trx->customer->nama }}
                                        @if($trx->customer->is_member)
                                        <span class="badge" style="background:linear-gradient(135deg,#10b981,#059669);font-size:9px;"><i class="bi bi-star-fill"></i> Member</span>
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ $trx->customer->telepon }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $trx->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $trx->details->count() }} layanan</span>
                        </td>
                        <td>
                            {{-- Tampilkan total_bayar (sudah include diskon & pajak) --}}
                            <span class="fw-700" style="font-size:15px;color:#6366f1;">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</span>
                            @if($trx->diskon > 0)
                            <br><small class="text-success"><i class="bi bi-tag-fill me-1"></i>Hemat Rp {{ number_format($trx->diskon, 0, ',', '.') }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('transaksis.show', $trx) }}" class="btn btn-sm" style="background:#f1f5f9;" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                {{-- Pass semua data dari DB: subtotal, diskon, persen_diskon, pajak, total_bayar --}}
                                <button type="button" class="btn btn-sm btn-success"
                                    onclick="bukaPembayaran(
                                        {{ $trx->id }},
                                        '{{ addslashes($trx->customer->nama) }}',
                                        '{{ $trx->kode_transaksi }}',
                                        {{ $trx->total_harga }},
                                        {{ $trx->diskon }},
                                        {{ $trx->persen_diskon }},
                                        {{ $trx->pajak }},
                                        {{ $trx->total_bayar }},
                                        '{{ $trx->kode_voucher ?? '' }}',
                                        {{ $trx->customer->is_member ? 'true' : 'false' }}
                                    )">
                                    <i class="bi bi-cash-coin me-1"></i>Bayar & Ambil
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-bag-check fs-2 d-block mb-2 opacity-50"></i>
                            @if(request('search'))
                                Tidak ada transaksi yang sesuai.
                            @else
                                Tidak ada pakaian yang menunggu pengambilan.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transaksis->hasPages())
    <div class="card-body border-top pt-3">{{ $transaksis->links() }}</div>
    @endif
</div>
{{-- ===== MODAL PEMBAYARAN ===== --}}
<div class="modal fade" id="modalPembayaran" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:16px 16px 0 0;">
                <h6 class="modal-title text-white fw-bold">
                    <i class="bi bi-cash-coin me-2"></i>Konfirmasi Pembayaran
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">

                {{-- Info Customer --}}
                <div class="mb-3 p-3" style="background:#f8fafc;border-radius:10px;border:1.5px solid #e2e8f0;">
                    <small class="text-muted d-block mb-1">Customer</small>
                    <div class="fw-700" id="pay-customer"></div>
                    <small class="text-muted" id="pay-kode"></small>
                </div>

                <p class="text-muted mb-2" style="font-size:13px;">Rincian Pembayaran</p>
                <div class="mb-3 p-3" style="background:#fafafa;border-radius:10px;border:1.5px solid #e2e8f0;">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal Layanan</span>
                        <span class="fw-600" id="pay-subtotal"></span>
                    </div>
                      <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Pajak (10%)</span>
                        <span class="fw-600" style="color:#f59e0b;" id="pay-pajak"></span>
                    </div>
                    {{-- Baris diskon: hanya muncul jika ada diskon --}}
                    <div class="d-flex justify-content-between mb-2" id="pay-diskon-row" style="display:none!important;">
                        <span class="text-success" id="pay-diskon-label">Diskon (0%)</span>
                        <span class="fw-600 text-success" id="pay-diskon">- Rp 0</span>
                    </div>
                    {{-- Info voucher: hanya muncul jika pakai voucher --}}
                    <div class="mb-2" id="pay-voucher-row" style="display:none;">
                        <div class="p-2" style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;font-size:12px;">
                            <i class="bi bi-ticket-perforated me-1 text-warning"></i>
                            <span class="text-warning fw-600">Voucher: </span>
                            <strong id="pay-voucher-kode" style="color:#d97706;"></strong>
                        </div>
                    </div>
                    <!-- <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Pajak (10%)</span>
                        <span class="fw-600" style="color:#f59e0b;" id="pay-pajak"></span>
                    </div> -->
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                        <span class="fw-700 fs-6">Total Bayar</span>
                        <span class="fw-800 fs-5" style="color:#6366f1;" id="pay-total"></span>
                    </div>
                </div>

               <!--  pembayaran -->
                <div class="mb-3">
                    <label class="form-label fw-600">Metode Pembayaran</label>
                    <select class="form-select" id="pay-metode">
                        <option value="tunai">💵 Tunai (Cash)</option>
                    </select>
                </div>

                {{-- Input Uang Diterima (hanya muncul jika Tunai) --}}
                <div id="pay-tunai-box">
                    <label class="form-label fw-600">Uang Diterima</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="pay-uang-diterima"
                               placeholder="0" oninput="hitungKembalian()">
                    </div>
                    <div class="mt-2 p-2 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;display:none;" id="pay-kembalian-box">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Kembalian</span>
                            <span class="fw-700 text-success" id="pay-kembalian"></span>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <form id="formAmbil" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="metode_pembayaran" id="input-metode" value="tunai">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle-fill me-2"></i>Konfirmasi Bayar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let totalBayar = 0;

/**
 * @param {number} id           - ID transaksi
 * @param {string} nama         - Nama customer
 * @param {string} kode         - Kode transaksi
 * @param {number} subtotal     - total_harga (sebelum diskon & pajak)
 * @param {number} diskon       - Nominal diskon dari DB
 * @param {number} persenDiskon - Persentase diskon dari DB (0/5/10/15)
 * @param {number} pajak        - Nilai pajak dari DB
 * @param {number} totalDB      - total_bayar dari DB (nilai final)
 * @param {string} kodeVoucher  - Kode voucher (kosong jika tidak ada)
 * @param {boolean} isMember    - Apakah customer member
 */
function bukaPembayaran(id, nama, kode, subtotal, diskon, persenDiskon, pajak, totalDB, kodeVoucher, isMember) {
    // ── Gunakan nilai dari DB, BUKAN hitung ulang ─────────────────
    totalBayar = totalDB;

    // ── Isi info customer ─────────────────────────────────────────
    let namaHtml = nama;
    if (isMember) namaHtml += ' <span class="badge" style="background:linear-gradient(135deg,#10b981,#059669);font-size:9px;"><i class="bi bi-star-fill"></i> Member</span>';
    document.getElementById('pay-customer').innerHTML = namaHtml;
    document.getElementById('pay-kode').textContent   = kode;

    // ── Isi rincian harga ─────────────────────────────────────────
    document.getElementById('pay-subtotal').textContent = 'Rp ' + Math.round(subtotal).toLocaleString('id-ID');
    document.getElementById('pay-pajak').textContent    = 'Rp ' + Math.round(pajak).toLocaleString('id-ID');
    document.getElementById('pay-total').textContent    = 'Rp ' + Math.round(totalDB).toLocaleString('id-ID');

    // ── Tampilkan/sembunyikan baris diskon ────────────────────────
    const diskonRow   = document.getElementById('pay-diskon-row');
    const diskonLabel = document.getElementById('pay-diskon-label');
    const diskonVal   = document.getElementById('pay-diskon');

    if (diskon > 0 && persenDiskon > 0) {
        let labelDiskon = `Diskon (${persenDiskon}%)`;
        if (isMember && kodeVoucher) labelDiskon += ' 🌟+🎟️';
        else if (isMember)           labelDiskon += ' ⭐ Member';
        else if (kodeVoucher)        labelDiskon += ' 🎟️ Voucher';

        diskonLabel.textContent   = labelDiskon;
        diskonVal.textContent     = '- Rp ' + Math.round(diskon).toLocaleString('id-ID');
        diskonRow.style.display   = 'flex';
    } else {
        diskonRow.style.display = 'none';
    }

    // ── Tampilkan/sembunyikan info voucher ────────────────────────
    const voucherRow  = document.getElementById('pay-voucher-row');
    const voucherKode = document.getElementById('pay-voucher-kode');
    if (kodeVoucher && kodeVoucher.trim() !== '') {
        voucherKode.textContent  = kodeVoucher;
        voucherRow.style.display = 'block';
    } else {
        voucherRow.style.display = 'none';
    }

    // ── Reset input uang ──────────────────────────────────────────
    document.getElementById('pay-uang-diterima').value       = '';
    document.getElementById('pay-kembalian-box').style.display = 'none';
    document.getElementById('pay-tunai-box').style.display     = 'block';
    document.getElementById('pay-metode').value               = 'tunai';
    document.getElementById('input-metode').value             = 'tunai';

    // ── Set action form ke route ambil ────────────────────────────
    document.getElementById('formAmbil').action = `/transaksis/${id}/ambil`;

    new bootstrap.Modal(document.getElementById('modalPembayaran')).show();
}

// Tampil/sembunyikan kolom uang tunai
document.getElementById('pay-metode').addEventListener('change', function () {
    document.getElementById('input-metode').value = this.value;
    document.getElementById('pay-tunai-box').style.display = this.value === 'tunai' ? 'block' : 'none';
    document.getElementById('pay-kembalian-box').style.display = 'none';
});

function hitungKembalian() {
    const uang = parseFloat(document.getElementById('pay-uang-diterima').value || 0);
    const box  = document.getElementById('pay-kembalian-box');
    if (uang >= totalBayar) {
        document.getElementById('pay-kembalian').textContent =
            'Rp ' + Math.round(uang - totalBayar).toLocaleString('id-ID');
        box.style.display = 'block';
    } else {
        box.style.display = 'none';
    }
}
</script>
@endpush

@endsection
