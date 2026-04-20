@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas laundry hari ini')



@section('content')
@php $user = auth()->user(); @endphp

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    @if($user->isAdmin() || $user->isOperator())
    <div class="col-6 col-md-3">
        <div class="stat-card stat-primary">
            <div class="stat-icon"><img src="{{ asset('images/customer.png') }}" alt="Logo" style="width:40px;height:40px;object-fit:contain;"></div>
            <div class="stat-value">{{ number_format($stats['total_customer']) }}</div>
            <div class="stat-label">Total Customer</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="bi bi-clock-fill"></i></div>
            <div class="stat-value">{{ number_format($stats['transaksi_baru']) }}</div>
            <div class="stat-label">Transaksi Baru</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-value">{{ number_format($stats['transaksi_selesai']) }}</div>
            <div class="stat-label">Selesai (Siap Ambil)</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-info">
            <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
            <div class="stat-value">{{ 'Rp ' . number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan Hari Ini</div>
        </div>
    </div>
    @endif

    @if($user->isPimpinan())
    <div class="col-6 col-md-3">
        <div class="stat-card stat-info">
            <div class="stat-icon"><i class="bi bi-calendar-day"></i></div>
            <div class="stat-value">{{ 'Rp ' . number_format($stats['pendapatan_hari_ini'] ?? 0, 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan Hari Ini</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="bi bi-calendar-month"></i></div>
            <div class="stat-value">{{ 'Rp ' . number_format($stats['pendapatan_bulan_ini'] ?? 0, 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan Bulan Ini</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="bi bi-graph-up"></i></div>
            <div class="stat-value">{{ 'Rp ' . number_format($stats['pendapatan_tahun_ini'] ?? 0, 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan Tahun Ini</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-value">{{ number_format($stats['total_transaksi'] ?? 0) }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
    </div>
    @endif
</div>

{{-- Status Summary --}}
@if($user->isAdmin() || $user->isOperator())
<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <!-- <div class="card-header">
                <h6 class="mb-0 fw-700">Status Transaksi</h6>
            </div>
            <div class="card-body">
                <canvas id="statusChart" style="max-height:200px;"></canvas>
                <div class="mt-3">
                    @foreach([
                        ['label'=>'Baru', 'count'=>$stats['transaksi_baru'], 'color'=>'#f59e0b'],
                        ['label'=>'Proses', 'count'=>$stats['transaksi_proses'], 'color'=>'#06b6d4'],
                        ['label'=>'Selesai', 'count'=>$stats['transaksi_selesai'], 'color'=>'#10b981'],
                        ['label'=>'Diambil', 'count'=>$stats['transaksi_diambil'], 'color'=>'#94a3b8'],
                    ] as $st)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:10px;height:10px;border-radius:3px;background:{{ $st['color'] }};"></div>
                            <span style="font-size:13px;">{{ $st['label'] }}</span>
                        </div>
                        <span class="fw-700" style="font-size:14px;">{{ $st['count'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div> -->
        </div>
    </div>
</div>
@endif

{{-- Recent Transactions --}}
<div class="card mt-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h6 class="mb-0 fw-700">Transaksi Terbaru</h6>
            <small class="text-muted">8 transaksi terakhir</small>
        </div>
        @if($user->isAdmin() || $user->isOperator())
        <a href="{{ route('transaksis.index') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-list-ul me-1"></i>Lihat Semua
        </a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Customer</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        @if($user->isAdmin() || $user->isOperator())
                        <th></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransaksi as $trx)
                    <tr>
                        <td><code>{{ $trx->kode_transaksi }}</code></td>
                        <td>
                            <div class="fw-600">{{ $trx->customer->nama }}</div>
                            <small class="text-muted">{{ $trx->customer->telepon }}</small>
                        </td>
                        <td>{{ $trx->tanggal_masuk->format('d/m/Y') }}</td>
                        <td class="fw-700">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $trx->status_color }}">{{ $trx->status_label }}</span>
                        </td>
                        @if($user->isAdmin() || $user->isOperator())
                        <td>
                            <a href="{{ route('transaksis.show', $trx) }}" class="btn btn-sm" style="background:#f1f5f9;">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>

@if(auth()->user()->isAdmin() || auth()->user()->isOperator())
// Status Doughnut Chart
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Baru', 'Proses', 'Selesai', 'Diambil'],
        datasets: [{
            data: [
                {{ $stats['transaksi_baru'] }},
                {{ $stats['transaksi_proses'] }},
                {{ $stats['transaksi_selesai'] }},
                {{ $stats['transaksi_diambil'] }}
            ],
            backgroundColor: ['#f59e0b','#06b6d4','#10b981','#94a3b8'],
            borderWidth: 0,
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true, cutout: '70%',
        plugins: { legend: { display: false } }
    }
});
@endif
</script>
@endpush
