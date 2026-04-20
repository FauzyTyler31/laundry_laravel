@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', $transaksi->kode_transaksi)

@section('content')
<div class="row g-3">
    {{-- Left: Detail Transaksi --}}
    <div class="col-md-8">
        {{-- Header Card --}}
        <div class="card mb-3" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;border-radius:16px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div style="font-size:12px;opacity:0.8;text-transform:uppercase;letter-spacing:0.08em;">NOTA TRANSAKSI</div>
                        <div style="font-size:22px;font-weight:800;margin:4px 0;">{{ $transaksi->kode_transaksi }}</div>
                        <div style="font-size:13px;opacity:0.85;">{{ $transaksi->tanggal_masuk->isoFormat('dddd, D MMMM Y') }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-white text-dark" style="font-size:13px;padding:8px 14px;">
                            <i class="bi bi-circle-fill me-1" style="font-size:8px;color:
                                @if($transaksi->status==0) #f59e0b
                                @elseif($transaksi->status==1) #06b6d4
                                @elseif($transaksi->status==2) #10b981
                                @else #94a3b8 @endif;"></i>
                            {{ $transaksi->status_label }}
                        </span>
                        <div style="font-size:24px;font-weight:800;margin-top:8px;">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</div>
                        <div style="font-size:13px;opacity:0.8;">Total Pembayaran</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Items --}}
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2"></i>Rincian Layanan</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jenis Service</th>
                                <th class="text-center">Berat (kg)</th>
                                <th class="text-end">Harga/kg</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->details as $i => $detail)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:32px;height:32px;background:linear-gradient(135deg,#ede9fe,#ddd6fe);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-tag" style="color:#7c3aed;font-size:13px;"></i>
                                        </div>
                                        {{ $detail->jenisService->nama_service }}
                                    </div>
                                </td>
                                <td class="text-center fw-600">{{ $detail->berat_kg }} kg</td>
                                <td class="text-end">Rp {{ number_format($detail->harga_per_kg, 0, ',', '.') }}</td>
                                <td class="text-end fw-700" style="color:#6366f1;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background:#f8fafc;">
                            <tr>
                                <td colspan="4" class="text-end text-muted">Subtotal</td>
                                <td class="text-end fw-700">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            @if($transaksi->diskon > 0)
                            <tr>
                                <td colspan="4" class="text-end text-muted">
                                    Diskon
                                    @if($transaksi->kode_voucher && $transaksi->customer->is_member)
                                        <span class="badge" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);font-size:10px;">Member + Voucher {{ $transaksi->persen_diskon }}%</span>
                                    @elseif($transaksi->customer->is_member)
                                        <span class="badge" style="background:linear-gradient(135deg,#10b981,#059669);font-size:10px;"><i class="bi bi-star-fill me-1"></i>Member {{ $transaksi->persen_diskon }}%</span>
                                    @elseif($transaksi->kode_voucher)
                                        <span class="badge" style="background:linear-gradient(135deg,#f59e0b,#d97706);font-size:10px;"><i class="bi bi-ticket-perforated me-1"></i>Voucher {{ $transaksi->persen_diskon }}%</span>
                                    @endif
                                </td>
                                <td class="text-end fw-700" style="color:#10b981;">- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="4" class="text-end text-muted">Pajak (10%)</td>
                                <td class="text-end fw-700" style="color:#f59e0b;">Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</td>
                            </tr>
                            <tr style="border-top:2px solid #e2e8f0;">
                                <td colspan="4" class="text-end fw-800">TOTAL BAYAR</td>
                                <td class="text-end fw-800" style="font-size:16px;color:#6366f1;">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        @if($transaksi->catatan)
        <div class="card mb-3">
            <div class="card-body">
                <label class="form-label text-muted"><i class="bi bi-chat-left-text me-1"></i>Catatan</label>
                <p class="mb-0">{{ $transaksi->catatan }}</p>
            </div>
        </div>
        @endif
    </div>

    {{-- Right: Info & Actions --}}
    <div class="col-md-4">
        {{-- Customer Info --}}
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-person me-2"></i>Data Customer</h6></div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:48px;height:48px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;color:white;font-size:18px;">
                        {{ strtoupper(substr($transaksi->customer->nama,0,1)) }}
                    </div>
                    <div>
                        <div class="fw-700 d-flex align-items-center gap-2">
                            {{ $transaksi->customer->nama }}
                            @if($transaksi->customer->is_member)
                            <span class="badge" style="background:linear-gradient(135deg,#10b981,#059669);font-size:10px;"><i class="bi bi-star-fill me-1"></i>Member</span>
                            @endif
                        </div>
                        <small class="text-muted">{{ $transaksi->customer->kode_customer }}</small>
                    </div>
                </div>
                <div class="mb-2"><small class="text-muted d-block">Telepon</small>{{ $transaksi->customer->telepon }}</div>
                <div class="mb-2"><small class="text-muted d-block">Alamat</small>{{ $transaksi->customer->alamat ?: '-' }}</div>
                @if($transaksi->kode_voucher)
                <div class="mt-2 p-2" style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;">
                    <small class="text-muted d-block"><i class="bi bi-ticket-perforated me-1"></i>Kode Voucher</small>
                    <strong style="color:#d97706;letter-spacing:0.05em;">{{ $transaksi->kode_voucher }}</strong>
                </div>
                @endif
            </div>
        </div>

        {{-- Dates --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block"><i class="bi bi-calendar-check me-1"></i>Tanggal Masuk</small>
                    <strong>{{ $transaksi->tanggal_masuk->format('d/m/Y') }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block"><i class="bi bi-calendar-event me-1"></i>Est. Selesai</small>
                    <strong>{{ $transaksi->estimasi_selesai ? $transaksi->estimasi_selesai->format('d/m/Y') : '-' }}</strong>
                </div>
                @if($transaksi->tanggal_ambil)
                <div>
                    <small class="text-muted d-block"><i class="bi bi-bag-check me-1"></i>Tanggal Diambil</small>
                    <strong>{{ $transaksi->tanggal_ambil->format('d/m/Y') }}</strong>
                </div>
                @endif
            </div>
        </div>

        {{-- Operator Info --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-2">
                    <small class="text-muted d-block">Dibuat oleh</small>
                    <strong>{{ $transaksi->user->name }}</strong>
                </div>
                @if($transaksi->operatorAmbil)
                <div>
                    <small class="text-muted d-block">Diserahkan oleh</small>
                    <strong>{{ $transaksi->operatorAmbil->name }}</strong>
                </div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-gear me-2"></i>Update Status</h6></div>
            <div class="card-body">
                @if($transaksi->status < 3)
                <form action="{{ route('transaksis.update-status', $transaksi) }}" method="POST" class="mb-2">
                    @csrf @method('PATCH')
                    <div class="mb-2">
                        <select name="status" class="form-select">
                            <option value="0" {{ $transaksi->status==0?'selected':'' }}>🟡 Baru</option>
                            <option value="1" {{ $transaksi->status==1?'selected':'' }}>🔵 Proses</option>
                            <option value="2" {{ $transaksi->status==2?'selected':'' }}>🟢 Selesai</option>
                            <option value="3" {{ $transaksi->status==3?'selected':'' }}>⚪ Diambil</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-sm">
                        <i class="bi bi-arrow-repeat me-1"></i>Simpan Status
                    </button>
                </form>
                @endif

                @if($transaksi->status == 2)
                <form action="{{ route('transaksis.ambil', $transaksi) }}" method="POST" onsubmit="return confirm('Baju sudah diambil customer?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-bag-check-fill me-2"></i>Tandai Sudah Diambil
                    </button>
                </form>
                @endif

                @if($transaksi->status == 3)
                <div class="text-center py-2">
                    <i class="bi bi-check-circle-fill text-success fs-4 d-block mb-1"></i>
                    <small class="text-success fw-600">Transaksi Selesai & Diambil</small>
                </div>
                @endif
            </div>
        </div>
        @endif

        <div class="mt-2 mb-2">
            <a href="{{ route('transaksis.print', $transaksi) }}" target="_blank" class="btn btn-info text-white w-100 mb-2">
                <i class="bi bi-printer me-2"></i>Print Invoice
            </a>
            <a href="{{ route('transaksis.index') }}" class="btn btn-light w-100">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
</div>
@endsection
