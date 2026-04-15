<?php

namespace App\Http\Controllers;

use App\Models\JenisService;
use Illuminate\Http\Request;

class JenisServiceController extends Controller
{
    public function index()
    {
        $services = JenisService::latest()->paginate(10);
        return view('jenis_services.index', compact('services'));
    }

    public function create()
    {
        return view('jenis_services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_service' => 'required|string|max:100|unique:jenis_services',
            'harga_per_kg' => 'required|numeric|min:0',
            'keterangan'   => 'nullable|string|max:255',
        ], [
            'nama_service.required' => 'Nama service wajib diisi.',
            'nama_service.unique'   => 'Nama service sudah ada.',
            'harga_per_kg.required' => 'Harga per kg wajib diisi.',
            'harga_per_kg.numeric'  => 'Harga per kg harus berupa angka.',
        ]);

        JenisService::create([
            'nama_service' => $request->nama_service,
            'harga_per_kg' => $request->harga_per_kg,
            'keterangan'   => $request->keterangan,
            'is_active'    => true,
        ]);

        return redirect()->route('jenis-services.index')->with('success', 'Jenis service berhasil ditambahkan.');
    }

    public function edit(JenisService $jenisService)
    {
        return view('jenis_services.edit', compact('jenisService'));
    }

    public function update(Request $request, JenisService $jenisService)
    {
        $request->validate([
            'nama_service' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::unique('jenis_services')->ignore($jenisService->id)],
            'harga_per_kg' => 'required|numeric|min:0',
            'keterangan'   => 'nullable|string|max:255',
        ]);

        $jenisService->update([
            'nama_service' => $request->nama_service,
            'harga_per_kg' => $request->harga_per_kg,
            'keterangan'   => $request->keterangan,
            'is_active'    => $request->has('is_active'),
        ]);

        return redirect()->route('jenis-services.index')->with('success', 'Jenis service berhasil diperbarui.');
    }

    public function destroy(JenisService $jenisService)
    {
        if ($jenisService->detailTransaksis()->count() > 0) {
            return back()->with('error', 'Jenis service tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }
        $jenisService->delete();
        return redirect()->route('jenis-services.index')->with('success', 'Jenis service berhasil dihapus.');
    }
}
