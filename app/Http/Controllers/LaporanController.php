<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\JenisService;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);
        $dari  = $request->get('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->endOfMonth()->toDateString());

        $query = Transaksi::with(['customer', 'user', 'details.jenisService'])
            ->whereBetween('tanggal_masuk', [$dari, $sampai]);

        $transaksis     = $query->latest()->get();
        $totalPendapatan = $transaksis->sum('total_harga');
        $totalTransaksi  = $transaksis->count();
        $totalDiambil    = $transaksis->where('status', 3)->count();

        
        $harian = Transaksi::selectRaw('DATE(tanggal_masuk) as tanggal, COUNT(*) as jumlah, SUM(total_harga) as total')
            ->whereBetween('tanggal_masuk', [$dari, $sampai])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $perService = DetailTransaksi::selectRaw('jenis_service_id, SUM(berat_kg) as total_berat, SUM(subtotal) as total_pendapatan')
            ->whereHas('transaksi', fn($q) => $q->whereBetween('tanggal_masuk', [$dari, $sampai]))
            ->with('jenisService')
            ->groupBy('jenis_service_id')
            ->get();

        $tahunList = range(now()->year, now()->year - 4);

        return view('laporan.index', compact(
            'transaksis', 'totalPendapatan', 'totalTransaksi', 'totalDiambil',
            'harian', 'perService', 'dari', 'sampai', 'tahunList'
        ));
    }
}
