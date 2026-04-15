@extends('layouts.app')

@section('title', 'Daftar Customer')
@section('page-title', 'Customer')
@section('page-subtitle', 'Kelola data customer laundry')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Customer</h6>
        <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Customer
        </a>
    </div>
    <div class="card-body border-bottom pb-3">
        <form method="GET" action="{{ route('customers.index') }}">
            <div class="input-group" style="max-width:380px;">
                <span class="input-group-text" style="border-radius:10px 0 0 10px!important; background:#f8fafc; border:1.5px solid #e2e8f0; border-right:none;">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, atau telepon..." value="{{ request('search') }}" style="border-left:none!important;">
                <button class="btn btn-primary" type="submit" style="border-radius:0 10px 10px 0!important;">Cari</button>
                @if(request('search'))
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
                @endif
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Customer</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Total Transaksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td><span class="badge" style="background:#ede9fe;color:#7c3aed;font-size:12px;">{{ $customer->kode_customer }}</span></td>
                        <td>
                            <div class="fw-600">{{ $customer->nama }}</div>
                        </td>
                        <td><i class="bi bi-telephone text-muted me-1"></i>{{ $customer->telepon }}</td>
                        <td class="text-muted" style="max-width:180px;">{{ Str::limit($customer->alamat, 40) ?? '-' }}</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $customer->transaksis_count ?? 0 }} transaksi</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('transaksis.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-success" title="Buat Transaksi">
                                    <i class="bi bi-plus-circle"></i>
                                </a>
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm" style="background:#f1f5f9;" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Hapus customer ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-2 d-block mb-2 opacity-50"></i>
                            @if(request('search'))
                                Tidak ada customer yang sesuai dengan pencarian "<strong>{{ request('search') }}</strong>"
                            @else
                                Belum ada data customer. <a href="{{ route('customers.create') }}">Tambah sekarang</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
    <div class="card-body border-top pt-3">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection
