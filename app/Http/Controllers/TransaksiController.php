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
            'customer_id'                 => 'required_without:customer_baru|nullable|exists:customers,id',
            'customer_baru'               => 'required_without:customer_id|nullable|boolean',
            'nama_baru'                   => 'required_if:customer_baru,1|nullable|string|max:100',
            'telepon_baru'                => 'required_if:customer_baru,1|nullable|string|max:20',
            'alamat_baru'                 => 'nullable|string|max:255',
            'kode_voucher'                => 'nullable|string|max:50',
            'tanggal_masuk'               => 'required|date',
            'estimasi_selesai'            => 'nullable|date|after_or_equal:tanggal_masuk',
            'catatan'                     => 'nullable|string|max:500',
            'services'                    => 'required|array|min:1',
            'services.*.jenis_service_id' => 'required|exists:jenis_services,id',
            'services.*.berat_kg'         => 'required|numeric|min:0.1',
        ], [
            'customer_id.required_without' => 'Customer wajib dipilih atau daftarkan customer baru.',
            'nama_baru.required_if'        => 'Nama customer baru wajib diisi.',
            'telepon_baru.required_if'     => 'Nomor telepon customer baru wajib diisi.',
            'tanggal_masuk.required'       => 'Tanggal masuk wajib diisi.',
            'services.required'            => 'Minimal satu jenis service wajib dipilih.',
            'services.min'                 => 'Minimal satu jenis service wajib dipilih.',
        ]);

        DB::beginTransaction();
        try {
            // ════════════════════════════════════════════════════════════
            // STEP 1 — Tentukan / buat customer
            // ════════════════════════════════════════════════════════════
            if ($request->customer_baru) {
                /**
                 * Customer BARU:
                 *  - is_member ditentukan berdasarkan checkbox daftar_member
                 *  - member_discount_used = false →  kalau daftar member, dia berhak dapat diskon pertama
                 */
                $isDaftarMember = $request->boolean('daftar_member');
                $customer = Customer::create([
                    'nama'                 => $request->nama_baru,
                    'telepon'              => $request->telepon_baru,
                    'alamat'               => $request->alamat_baru,
                    'is_member'            => $isDaftarMember,
                    'member_discount_used' => false,   
                ]);
            } else {
                $customer = Customer::findOrFail($request->customer_id);
            }

            // ════════════════════════════════════════════════════════════
            // STEP 2 — Hitung subtotal semua layanan
            // ════════════════════════════════════════════════════════════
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

            // ════════════════════════════════════════════════════════════
            // STEP 3 — Tentukan kelayakan diskon
            // ════════════════════════════════════════════════════════════
            /**
             * Diskon Member (5%):
             *   HANYA berlaku jika:
             *   1. customer->is_member = true
             *   2. customer->member_discount_used = false  ← belum pernah pakai
             *
             * Diskon Voucher (10%):
             *   Berlaku kapanpun selama kode_voucher diisi dan valid.
             *
             * Kombinasi:
             *   Jika keduanya berlaku → 5% + 10% = 15%
             */
            $memberDiscountEligible = $customer->isMemberDiscountEligible();
            $hasVoucher             = !empty(trim($request->kode_voucher ?? ''));

            // Hitung persen diskon berdasarkan eligibility
            $persenMember  = $memberDiscountEligible ? 5  : 0;
            $persenVoucher = $hasVoucher             ? 10 : 0;
            $persenDiskon  = $persenMember + $persenVoucher;   // max = 15%

            // ════════════════════════════════════════════════════════════
            // STEP 4 — Hitung nilai finansial
            // ════════════════════════════════════════════════════════════
            /**
             * Urutan hitung (sesuai ketentuan):
             *   1. diskon   = totalHarga × persenDiskon%
             *   2. setelah  = totalHarga - diskon
             *   3. pajak    = setelah × 10%            (pajak dihitung SETELAH diskon)
             *   4. total    = setelah + pajak
             */
            $diskon        = round($totalHarga * ($persenDiskon / 100), 2);
            $setelahDiskon = $totalHarga - $diskon;
            $pajak         = round($setelahDiskon * 0.10, 2);
            $totalBayar    = $setelahDiskon + $pajak;

            // ════════════════════════════════════════════════════════════
            // STEP 5 — Simpan transaksi
            // ════════════════════════════════════════════════════════════
            $transaksi = Transaksi::create([
                'customer_id'      => $customer->id,
                'user_id'          => auth()->id(),
                'tanggal_masuk'    => $request->tanggal_masuk,
                'estimasi_selesai' => $request->estimasi_selesai,
                'total_harga'      => $totalHarga,
                'diskon'           => $diskon,
                'persen_diskon'    => $persenDiskon,
                'pajak'            => $pajak,
                'total_bayar'      => $totalBayar,
                'status'           => 0,
                'catatan'          => $request->catatan,
                'kode_voucher'     => $hasVoucher
                                      ? strtoupper(trim($request->kode_voucher))
                                      : null,
            ]);

            foreach ($details as $detail) {
                $transaksi->details()->create($detail);
            }

            // ════════════════════════════════════════════════════════════
            // STEP 6 — Tandai diskon member sudah dipakai (jika berlaku)
            // ════════════════════════════════════════════════════════════
            /**
             * Hanya dilakukan setelah transaksi tersimpan (dalam satu DB transaction).
             * Setelah ini, isMemberDiscountEligible() akan return false untuk transaksi berikutnya.
             */
            if ($memberDiscountEligible) {
                $customer->markMemberDiscountUsed();
            }

            DB::commit();

            $msg = 'Transaksi berhasil dibuat! Kode: ' . $transaksi->kode_transaksi;
            if ($persenDiskon > 0) {
                $msg .= " (Diskon {$persenDiskon}% diterapkan)";
            }

            return redirect()->route('transaksis.show', $transaksi)->with('success', $msg);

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

    public function print(Transaksi $transaksi)
    {
        $transaksi->load(['customer', 'user', 'operatorAmbil', 'details.jenisService']);
        return view('transaksis.print', compact('transaksi'));
    }
}
