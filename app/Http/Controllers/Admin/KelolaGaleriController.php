<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Galeri;
use App\Models\KategoriFoto;
use App\Models\Pekerja;

class KelolaGaleriController extends Controller
{
    /**
     * Menampilkan daftar semua foto di galeri.
     */
    public function index()
    {
        // Mengambil data galeri beserta relasinya (pekerja & kategori) untuk efisiensi (Eager Loading)
        $galeris = Galeri::with(['pekerja.user', 'kategori'])->latest()->get();
        
        return view('admin.galeri.index', compact('galeris'));
    }

    /**
     * Menampilkan form tambah foto baru.
     */
    public function create()
    {
        $kategoris = KategoriFoto::all();
        $pekerjas = Pekerja::with('user')->get(); // Admin bisa memilih foto ini milik siapa
        
        return view('admin.galeri.create', compact('kategoris', 'pekerjas'));
    }

    /**
     * Menyimpan foto baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pekerja_id' => 'required|exists:pekerja,id',
            'kategori_foto_id' => 'nullable|exists:kategori_foto,id',
            'judul' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string|max:255',
            // PERUBAHAN DISINI: max:10240 (10MB dalam Kilobytes)
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240', 
        ]);

        // Upload Foto
        $path = $request->file('foto')->store('galeri-foto', 'public');

        Galeri::create([
            'pekerja_id' => $request->pekerja_id,
            'kategori_foto_id' => $request->kategori_foto_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'foto_path' => $path,
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil ditambahkan ke galeri!');
    }

    /**
     * Menampilkan form edit foto.
     */
    public function edit(Galeri $galeri)
    {
        $kategoris = KategoriFoto::all();
        $pekerjas = Pekerja::with('user')->get();
        
        return view('admin.galeri.edit', compact('galeri', 'kategoris', 'pekerjas'));
    }

    /**
     * Update data foto.
     */
    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'pekerja_id' => 'required|exists:pekerja,id',
            'kategori_foto_id' => 'nullable|exists:kategori_foto,id',
            'judul' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string|max:255',
            // PERUBAHAN DISINI: max:10240 (10MB dalam Kilobytes)
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $data = [
            'pekerja_id' => $request->pekerja_id,
            'kategori_foto_id' => $request->kategori_foto_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
        ];

        // Jika ada foto baru, hapus yang lama & upload yang baru
        if ($request->hasFile('foto')) {
            if ($galeri->foto_path && Storage::disk('public')->exists($galeri->foto_path)) {
                Storage::disk('public')->delete($galeri->foto_path);
            }
            $data['foto_path'] = $request->file('foto')->store('galeri-foto', 'public');
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Data galeri berhasil diperbarui!');
    }

    /**
     * Hapus foto dari database dan storage.
     */
    public function destroy(Galeri $galeri)
    {
        // Hapus file fisik
        if ($galeri->foto_path && Storage::disk('public')->exists($galeri->foto_path)) {
            Storage::disk('public')->delete($galeri->foto_path);
        }

        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil dihapus!');
    }
}