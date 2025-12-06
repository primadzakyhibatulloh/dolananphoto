<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriFoto;

class KelolaKategoriFotoController extends Controller
{
    public function index()
    {
        $kategoris = KategoriFoto::latest()->get();
        return view('admin.kategori_foto.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori_foto.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_foto,nama_kategori',
        ]);

        KategoriFoto::create($request->all());

        return redirect()->route('admin.kategori-foto.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(KategoriFoto $kategoriFoto)
    {
        return view('admin.kategori_foto.edit', compact('kategoriFoto'));
    }

    public function update(Request $request, KategoriFoto $kategoriFoto)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_foto,nama_kategori,' . $kategoriFoto->id,
        ]);

        $kategoriFoto->update($request->all());

        return redirect()->route('admin.kategori-foto.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(KategoriFoto $kategoriFoto)
    {
        $kategoriFoto->delete();
        return redirect()->route('admin.kategori-foto.index')->with('success', 'Kategori berhasil dihapus!');
    }
}