<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelolaVoucherController extends Controller
{
    /**
     * Menampilkan daftar semua voucher.
     */
    public function index()
    {
        $vouchers = Voucher::latest()->get();
        return view('admin.vouchers.index', compact('vouchers'));
    }

    /**
     * Menampilkan form pembuatan voucher baru.
     */
    public function create()
    {
        return view('admin.vouchers.create');
    }

    /**
     * Menyimpan voucher baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:vouchers'],
            'type' => ['required', Rule::in(['fixed', 'percent'])],
            'value' => ['required', 'numeric', 'min:1'],
            'max_uses' => ['required', 'integer', 'min:1'],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        Voucher::create($request->all());

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher baru berhasil dibuat!');
    }

    /**
     * Menampilkan form edit voucher.
     */
    public function edit(string $id)
    {
        $voucher = Voucher::findOrFail($id);
        return view('admin.vouchers.edit', compact('voucher'));
    }

    /**
     * Memperbarui voucher.
     */
    public function update(Request $request, string $id)
    {
        $voucher = Voucher::findOrFail($id);

        $request->validate([
            // Validasi unique: abaikan ID voucher ini sendiri agar tidak error jika kode tidak diubah
            'code' => ['required', 'string', 'max:255', Rule::unique('vouchers')->ignore($voucher->id)],
            'type' => ['required', Rule::in(['fixed', 'percent'])],
            'value' => ['required', 'numeric', 'min:1'],
            'max_uses' => ['required', 'integer', 'min:1'],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'], // Hapus after_or_equal:today agar bisa edit tanggal lama jika perlu
        ]);

        $voucher->update($request->all());

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui!');
    }

    /**
     * Menghapus voucher.
     */
    public function destroy(string $id)
    {
        $voucher = Voucher::findOrFail($id);
        
        // Hapus data
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }
}