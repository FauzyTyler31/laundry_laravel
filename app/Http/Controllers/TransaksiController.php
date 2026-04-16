<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DetailTransaksi;
use App\Models\JenisService;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['customer', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($cq) => $cq->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_masuk', $request->tanggal);
        }

        $transaksis = $query->latest()->paginate(10)->withQueryString();
        return view('transaksis.index', compact('transaksis'));
    }

    public function create(Request $request)
    {
        $customers = Customer::orderBy('nama')->get();
        $services  = JenisService::where('is_active', true)->orderBy('nama_service')->get();
        $selectedCustomer = null;

        if ($request->filled('customer_id')) {
            $selectedCustomer = Customer::find($request->customer_id);
        }

        return view('transaksis.create', compact('customers', 'services', 'selectedCustomer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'          => 'required|exists:customers,id',
            'tanggal_masuk'        => 'required|date',
            'estimasi_selesai'     => 'nullable|date|after_or_equal:tanggal_masuk',
            'catatan'              => 'nullable|string|max:500',
            'services'             => 'required|array|min:1',
            'services.*.jenis_service_id' => 'required|exists:jenis_services,id',
            'services.*.berat_kg'           => 'required|numeric|min:0.1',
        ], [
            'customer_id.required'  => 'Customer wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'services.required'     => 'Minimal satu jenis service wajib dipilih.',
            'services.min'          => 'Minimal satu jenis service wajib dipilih.',
        ]);

        DB::beginTransaction();
        try {
            $totalHarga = 0;
            $details    = [];

            foreach ($request->services as $svc) {
                $jenisService = JenisService::findOrFail($svc['jenis_service_id']);
                $subtotal     = $jenisService->harga_per_kg * $svc['berat_kg'];
                $totalHarga  += $subtotal;
                $details[]    = [
                    'jenis_service_id' => $jenisService->id,
                    'berat_kg'         => $svc['berat_kg'],
                    'harga_per_kg'     => $jenisService->harga_per_kg,
                    'subtotal'         => $subtotal,
                ];
            }

            $pajak      = round($totalHarga * 0.10, 2);
            $totalBayar = $totalHarga + $pajak;

            $transaksi = Transaksi::create([
                'customer_id'      => $request->customer_id,
                'user_id'          => auth()->id(),
                'tanggal_masuk'    => $request->tanggal_masuk,
                'estimasi_selesai' => $request->estimasi_selesai,
                'total_harga'      => $totalHarga,
                'pajak'            => $pajak,
                'total_bayar'      => $totalBayar,
                'status'           => 0,
                'catatan'          => $request->catatan,
            ]);

            foreach ($details as $detail) {
                $transaksi->details()->create($detail);
            }

            DB::commit();
            return redirect()->route('transaksis.show', $transaksi)->with('success', 'Transaksi berhasil dibuat! Kode: ' . $transaksi->kode_transaksi);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat transaksi: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['customer', 'user', 'operatorAmbil', 'details.jenisService']);
        return view('transaksis.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => 'required|in:0,1,2,3',
        ]);

        $data = ['status' => $request->status];

        if ((int)$request->status === 3) {
            $data['tanggal_ambil']     = now()->toDateString();
            $data['operator_ambil_id'] = auth()->id();
        }

        $transaksi->update($data);

        $labels = ['Baru', 'Proses', 'Selesai', 'Diambil'];
        return back()->with('success', 'Status transaksi diubah menjadi "' . $labels[$request->status] . '".');
    }

    public function ambil(Transaksi $transaksi)
    {
        if ((int)$transaksi->status === 3) {
            return back()->with('error', 'Pakaian sudah diambil sebelumnya.');
        }

        $transaksi->update([
            'status'           => 3,
            'tanggal_ambil'    => now()->toDateString(),
            'operator_ambil_id' => auth()->id(),
        ]);

        return back()->with('success', 'Pakaian berhasil ditandai sebagai sudah diambil.');
    }

    public function destroy(Transaksi $transaksi)
    {
        if ((int)$transaksi->status > 0) {
            return back()->with('error', 'Transaksi yang sedang diproses tidak dapat dihapus.');
        }

        $transaksi->details()->delete();
        $transaksi->delete();

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function pengambilan(Request $request)
    {
        $query = Transaksi::with(['customer', 'user'])->where('status', 2);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($cq) => $cq->where('nama', 'like', "%{$search}%"));
            });
        }

        $transaksis = $query->latest()->paginate(10)->withQueryString();
        return view('transaksis.pengambilan', compact('transaksis'));
    }
}
