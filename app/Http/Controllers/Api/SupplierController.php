<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::latest('id');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_supplier', 'like', "%{$search}%")
                    ->orWhere('kode_supplier', 'like', "%{$search}%")
                    ->orWhere('nama_kontak', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $daftarSupplier = $query->get();

        return response()->json([
            'success' => true,
            'data' => $daftarSupplier,
            'total' => Supplier::count(),
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_supplier' => 'required|string|max:50|unique:supplier,kode_supplier',
            'nama_supplier' => 'required|string|max:255',
            'nama_kontak' => 'nullable|string|max:150',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
        ], [
            'kode_supplier.required' => 'Kode supplier wajib diisi.',
            'kode_supplier.unique' => 'Kode supplier ini sudah digunakan.',
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'no_hp.required' => 'Nomor telepon / WhatsApp pemasok wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $supplier = Supplier::create([
            'kode_supplier' => strtoupper(trim($validated['kode_supplier'])),
            'nama_supplier' => trim($validated['nama_supplier']),
            'nama_kontak' => ! empty($validated['nama_kontak']) ? trim($validated['nama_kontak']) : null,
            'no_hp' => trim($validated['no_hp']),
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'alamat' => ! empty($validated['alamat']) ? trim($validated['alamat']) : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data supplier berhasil ditambahkan.',
            'data' => $supplier,
        ], 201);
    }

    public function show(Supplier $supplier)
    {
        return response()->json([
            'success' => true,
            'data' => $supplier,
        ], 200);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'kode_supplier' => [
                'required',
                'string',
                'max:50',
                Rule::unique('supplier', 'kode_supplier')->ignore($supplier->id),
            ],
            'nama_supplier' => 'required|string|max:255',
            'nama_kontak' => 'nullable|string|max:150',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
        ], [
            'kode_supplier.required' => 'Kode supplier wajib diisi.',
            'kode_supplier.unique' => 'Kode supplier ini sudah dipakai supplier lain.',
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'no_hp.required' => 'Nomor telepon / WhatsApp pemasok wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $supplier->update([
            'kode_supplier' => strtoupper(trim($validated['kode_supplier'])),
            'nama_supplier' => trim($validated['nama_supplier']),
            'nama_kontak' => ! empty($validated['nama_kontak']) ? trim($validated['nama_kontak']) : null,
            'no_hp' => trim($validated['no_hp']),
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'alamat' => ! empty($validated['alamat']) ? trim($validated['alamat']) : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data supplier berhasil diperbarui.',
            'data' => $supplier->fresh(),
        ], 200);
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data supplier berhasil dihapus.',
        ], 200);
    }
}
