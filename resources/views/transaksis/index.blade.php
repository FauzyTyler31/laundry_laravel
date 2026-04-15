@extends('layouts.app')

@section('title', 'Daftar Transaksi')
@section('page-title', 'Transaksi')
@section('page-subtitle', 'Manajemen transaksi laundry')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Transaksi</h6>
        <a href="{{ route('transaksis.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Transaksi Baru
        </a>
    </div>

    {{-- Filters --}}
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text" style="border-radius:10px 0 0 10px!important;background:#f8fafc;border:1.5px solid #e2e8f0;border-right:none;">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="Kode / nama customer..." value="{{ request('search') }}" style="border-left:none!important;">
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Baru</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Proses</option>
                    <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>Selesai</option>
                    <option value="3" {{ request('status') === '3' ? 'selected' : '' }}>Diambil</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
                @if(request()->anyFilled(['search','status','tanggal']))
                <a href="{{ route('transaksis.index') }}" class="btn btn-light ms-1">Reset</a>
                @endif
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
                        <th>Est. Selesai</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Operator</th>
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
                            <div class="fw-600">{{ $trx->customer->nama }}</div>
                            <small class="text-muted">{{ $trx->customer->telepon }}</small>
                        </td>
                        <td>{{ $trx->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>
                            @if($trx->estimasi_selesai)
                                {{ $trx->estimasi_selesai->format('d/m/Y') }}
                                @if($trx->estimasi_selesai->isPast() && $trx->status < 2)
                                    <span class="badge bg-danger ms-1" style="font-size:10px;">Terlambat</span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-700">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $trx->status_color }}">{{ $trx->status_label }}</span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $trx->user->name }}</small>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('transaksis.show', $trx) }}" class="btn btn-sm" style="background:#f1f5f9;" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($trx->status == 2)
                                <form action="{{ route('transaksis.ambil', $trx) }}" method="POST" onsubmit="return confirm('Tandai pakaian sudah diambil?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success" title="Tandai Diambil">
                                        <i class="bi bi-bag-check"></i>
                                    </button>
                                </form>
                                @endif
                                @if($trx->status == 0)
                                <form action="{{ route('transaksis.destroy', $trx) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-receipt fs-2 d-block mb-2 opacity-50"></i>
                            Tidak ada transaksi ditemukan.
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
@endsection
