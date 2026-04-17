<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('transaksis')->where('is_member', true);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode_customer', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
            });
        }
        $customers = $query->latest()->paginate(10)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'alamat'  => 'nullable|string|max:255',
        ], [
            'nama.required'    => 'Nama customer wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
        ]);

        $customer = Customer::create([
            'nama'                 => $request->nama,
            'telepon'              => $request->telepon,
            'alamat'               => $request->alamat,
            'is_member'            => true,
            'member_discount_used' => false,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'customer' => $customer]);
        }

        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        $transaksis = $customer->transaksis()->with('details.jenisService')->latest()->paginate(5);
        return view('customers.show', compact('customer', 'transaksis'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'alamat'  => 'nullable|string|max:255',
        ]);

        $customer->update($request->only(['nama', 'telepon', 'alamat']));

        return redirect()->route('customers.index')->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->transaksis()->count() > 0) {
            return back()->with('error', 'Customer tidak dapat dihapus karena memiliki transaksi.');
        }
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $customers = Customer::where('nama', 'like', "%{$query}%")
            ->orWhere('kode_customer', 'like', "%{$query}%")
            ->orWhere('telepon', 'like', "%{$query}%")
            ->take(10)
            ->get(['id', 'kode_customer', 'nama', 'telepon', 'alamat', 'is_member', 'member_discount_used']);
        return response()->json($customers);
    }
}
