<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Layanan;

class KelolaLayananController extends Controller
{
    /**
     * Menampilkan daftar layanan. (Method: GET /admin/layanans)
     */
    public function index()
    {
        $layanans = Layanan::orderBy('harga_dasar', 'asc')->get();
        return view('admin.layanans.index', compact('layanans'));
    }

    /**
     * Menampilkan form pembuatan layanan baru. (Method: GET /admin/layanans/create)
     */
    public function create()
    {
        return view('admin.layanans.create');
    }

    /**
     * Menyimpan layanan baru ke database. (Method: POST /admin/layanans)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255|unique:layanan,nama_layanan',
            'deskripsi' => 'required|string',
            'harga_dasar' => 'required|numeric|min:0',
            'ikon_fontawesome' => 'nullable|string|max:50',
        ]);

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'deskripsi' => $request->deskripsi,
            'harga_dasar' => $request->harga_dasar,
            'ikon_fontawesome' => $request->ikon_fontawesome,
        ]);

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    /**
     * Menampilkan layanan spesifik (Tidak diaktifkan, karena resource route tidak menggunakan show).
     */
    public function show(string $id)
    {
        // Method ini biasanya tidak digunakan untuk CRUD sederhana
        abort(404);
    }

    /**
     * Menampilkan form edit layanan. (Method: GET /admin/layanans/{layanan}/edit)
     */
    public function edit(Layanan $layanan)
    {
        // Sesudah (BENAR)
        return view('admin.layanans.edit', compact('layanan'));
    }

    /**
     * Memperbarui data layanan. (Method: PUT/PATCH /admin/layanans/{layanan})
     */
    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255|unique:layanan,nama_layanan,' . $layanan->id,
            'deskripsi' => 'required|string',
            'harga_dasar' => 'required|numeric|min:0',
            'ikon_fontawesome' => 'nullable|string|max:50',
        ]);

        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'deskripsi' => $request->deskripsi,
            'harga_dasar' => $request->harga_dasar,
            'ikon_fontawesome' => $request->ikon_fontawesome,
        ]);

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    /**
     * Menghapus layanan. (Method: DELETE /admin/layanans/{layanan})
     */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil dihapus!');
    }
}