@extends('layouts.app')

@section('title', 'Detail Customer')
@section('page-title', 'Detail Customer')
@section('page-subtitle', $customer->nama)

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div style="width:72px;height:72px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;color:white;margin:0 auto 16px;">
                    {{ strtoupper(substr($customer->nama,0,1)) }}
                </div>
                <h5 class="fw-bold mb-1">{{ $customer->nama }}</h5>
                <span class="badge" style="background:#ede9fe;color:#7c3aed;">{{ $customer->kode_customer }}</span>
                <hr>
                <div class="text-start">
                    <div class="mb-2"><small class="text-muted d-block">Telepon</small><strong>{{ $customer->telepon }}</strong></div>
                    <div><small class="text-muted d-block">Alamat</small><strong>{{ $customer->alamat ?: '-' }}</strong></div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning btn-sm flex-fill text-white">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="{{ route('transaksis.create', ['customer_id' => $customer->id]) }}" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-plus me-1"></i>Transaksi
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-bold">Riwayat Transaksi</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
                        </thead>
                        <tbody>
                            @forelse($transaksis as $trx)
                            <tr>
                                <td><code>{{ $trx->kode_transaksi }}</code></td>
                                <td>{{ $trx->tanggal_masuk->format('d/m/Y') }}</td>
                                <td class="fw-700">Rp {{ number_format($trx->total_harga,0,',','.') }}</td>
                                <td><span class="badge bg-{{ $trx->status_color }}">{{ $trx->status_label }}</span></td>
                                <td><a href="{{ route('transaksis.show', $trx) }}" class="btn btn-sm" style="background:#f1f5f9;"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($transaksis->hasPages())
            <div class="card-body border-top pt-3">{{ $transaksis->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
