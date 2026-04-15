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
        <div class="fw-700 text-success">Halaman Pengambilan Pakaian</div>
        <div style="font-size:13px;color:#166534;">Berikut daftar transaksi yang sudah <strong>selesai</strong> dan siap diambil oleh customer. Klik tombol "Tandai Diambil" saat customer mengambil pakaiannya.</div>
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
                                    <div class="fw-600">{{ $trx->customer->nama }}</div>
                                    <small class="text-muted">{{ $trx->customer->telepon }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $trx->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $trx->details->count() }} layanan</span>
                        </td>
                        <td>
                            <span class="fw-700" style="font-size:15px;">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('transaksis.show', $trx) }}" class="btn btn-sm" style="background:#f1f5f9;" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('transaksis.ambil', $trx) }}" method="POST" onsubmit="return confirm('Konfirmasi: Customer {{ $trx->customer->nama }} sudah mengambil pakaiannya?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-bag-check-fill me-1"></i>Diambil
                                    </button>
                                </form>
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
@endsection
