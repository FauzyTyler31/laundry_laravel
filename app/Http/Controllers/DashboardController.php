<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [];

        if ($user->isAdmin() || $user->isOperator()) {
            $stats = [
                'total_customer'       => Customer::count(),
                'transaksi_hari_ini'   => Transaksi::whereDate('tanggal_masuk', today())->count(),
                'transaksi_baru'       => Transaksi::where('status', 0)->count(),
                'transaksi_proses'     => Transaksi::where('status', 1)->count(),
                'transaksi_selesai'    => Transaksi::where('status', 2)->count(),
                'transaksi_diambil'    => Transaksi::where('status', 3)->count(),
                'pendapatan_hari_ini'  => Transaksi::whereDate('tanggal_masuk', today())->sum('total_harga'),
                'pendapatan_bulan_ini' => Transaksi::whereMonth('tanggal_masuk', now()->month)
                                            ->whereYear('tanggal_masuk', now()->year)->sum('total_harga'),
            ];
        }

        if ($user->isPimpinan()) {
            $stats = [
                'pendapatan_hari_ini'   => Transaksi::whereDate('tanggal_masuk', today())->sum('total_harga'),
                'pendapatan_bulan_ini'  => Transaksi::whereMonth('tanggal_masuk', now()->month)
                                            ->whereYear('tanggal_masuk', now()->year)->sum('total_harga'),
                'pendapatan_tahun_ini'  => Transaksi::whereYear('tanggal_masuk', now()->year)->sum('total_harga'),
                'total_transaksi'       => Transaksi::count(),
            ];
        }

        // Recent transactions
        $recentTransaksi = Transaksi::with(['customer', 'user'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact('stats', 'recentTransaksi'));
    }
}
