@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')
@section('page-subtitle', 'Analisis pendapatan laundry')

@push('styles')
<style>
.report-stat { background: white; border-radius: 14px; padding: 20px; border: 1.5px solid #e2e8f0; }
.report-stat .val { font-size: 22px; font-weight: 800; }
.report-stat .lbl { font-size: 13px; color: #64748b; }
</style>
@endpush

@section('content')

{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="{{ $dari }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="{{ $sampai }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
                <a href="{{ route('laporan.index') }}" class="btn btn-light ms-1">Reset</a>
            </div>
            {{-- Quick date buttons --}}
            <div class="col-md-4 d-flex gap-1 align-items-end flex-wrap">
                <a href="{{ route('laporan.index', ['dari' => today()->toDateString(), 'sampai' => today()->toDateString()]) }}" class="btn btn-sm btn-outline-secondary">Hari ini</a>
                <a href="{{ route('laporan.index', ['dari' => now()->startOfWeek()->toDateString(), 'sampai' => now()->endOfWeek()->toDateString()]) }}" class="btn btn-sm btn-outline-secondary">Minggu ini</a>
                <a href="{{ route('laporan.index', ['dari' => now()->startOfMonth()->toDateString(), 'sampai' => now()->endOfMonth()->toDateString()]) }}" class="btn btn-sm btn-outline-secondary">Bulan ini</a>
                <a href="{{ route('laporan.index', ['dari' => now()->startOfYear()->toDateString(), 'sampai' => now()->endOfYear()->toDateString()]) }}" class="btn btn-sm btn-outline-secondary">Tahun ini</a>
            </div>
        </form>
    </div>
</div>

{{-- Summary Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="report-stat">
            <div class="d-flex align-items-center gap-2 mb-1">
                <div style="width:32px;height:32px;background:#ede9fe;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-cash-stack" style="color:#7c3aed;"></i>
                </div>
                <span class="lbl">Total Pendapatan</span>
            </div>
            <div class="val text-primary">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="report-stat">
            <div class="d-flex align-items-center gap-2 mb-1">
                <div style="width:32px;height:32px;background:#d1fae5;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-receipt" style="color:#059669;"></i>
                </div>
                <span class="lbl">Total Transaksi</span>
            </div>
            <div class="val" style="color:#059669;">{{ number_format($totalTransaksi) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="report-stat">
            <div class="d-flex align-items-center gap-2 mb-1">
                <div style="width:32px;height:32px;background:#fef3c7;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-bag-check" style="color:#d97706;"></i>
                </div>
                <span class="lbl">Sudah Diambil</span>
            </div>
            <div class="val" style="color:#d97706;">{{ number_format($totalDiambil) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="report-stat">
            <div class="d-flex align-items-center gap-2 mb-1">
                <div style="width:32px;height:32px;background:#fee2e2;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-calculator" style="color:#dc2626;"></i>
                </div>
                <span class="lbl">Rata-rata/Transaksi</span>
            </div>
            <div class="val" style="color:#dc2626;">
                Rp {{ $totalTransaksi > 0 ? number_format($totalPendapatan / $totalTransaksi, 0, ',', '.') : 0 }}
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Revenue Chart --}}
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart me-2 text-primary"></i>Grafik Pendapatan Harian</h6></div>
            <div class="card-body">
                <canvas id="hariChart" style="max-height:260px;"></canvas>
            </div>
        </div>
    </div>

    {{-- Per Service --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-2 text-primary"></i>Pendapatan per Layanan</h6></div>
            <div class="card-body">
                @foreach($perService as $ps)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="fw-600">{{ $ps->jenisService->nama_service }}</small>
                        <small class="fw-700" style="color:#6366f1;">Rp {{ number_format($ps->total_pendapatan, 0, ',', '.') }}</small>
                    </div>
                    <div style="height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;">
                        @php $pct = $totalPendapatan > 0 ? ($ps->total_pendapatan / $totalPendapatan * 100) : 0; @endphp
                        <div style="height:100%;width:{{ min(100,$pct) }}%;background:linear-gradient(90deg,#6366f1,#8b5cf6);border-radius:3px;"></div>
                    </div>
                    <small class="text-muted">{{ number_format($ps->total_berat, 1) }} kg &bull; {{ number_format($pct, 1) }}%</small>
                </div>
                @endforeach
                @if($perService->isEmpty())
                <p class="text-muted text-center py-3">Belum ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Transaction Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Detail Transaksi</h6>
        <span class="badge bg-primary">{{ $transaksis->count() }} transaksi</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trx)
                    <tr>
                        <td><code>{{ $trx->kode_transaksi }}</code></td>
                        <td>{{ $trx->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>{{ $trx->customer->nama }}</td>
                        <td>
                            @foreach($trx->details as $d)
                            <span class="badge bg-light text-dark me-1" style="font-size:11px;">{{ $d->jenisService->nama_service }}</span>
                            @endforeach
                        </td>
                        <td class="fw-700">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $trx->status_color }}">{{ $trx->status_label }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-graph-up fs-2 d-block mb-2 opacity-50"></i>
                            Tidak ada transaksi di periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($transaksis->count() > 0)
                <tfoot style="background:#f8fafc;">
                    <tr>
                        <td colspan="4" class="fw-700 text-end">TOTAL PENDAPATAN</td>
                        <td class="fw-800" style="font-size:15px;color:#6366f1;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const harian = @json($harian);
new Chart(document.getElementById('hariChart'), {
    type: 'bar',
    data: {
        labels: harian.map(d => d.tanggal),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: harian.map(d => d.total),
            backgroundColor: 'rgba(99,102,241,0.15)',
            borderColor: '#6366f1',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') }, grid: { color: 'rgba(0,0,0,0.05)' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
