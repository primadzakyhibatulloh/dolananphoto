<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Import Hash untuk password

class KelolaUserController extends Controller
{
    /**
     * Menampilkan daftar semua Customer (Role 1).
     */
    public function index()
    {
        // Mengambil semua user dengan role 1 (Customer) dari yang terbaru
        $customers = User::where('role', 1)->latest()->get();
        return view('admin.users.index', compact('customers'));
    }

    /**
     * Tampilkan detail (Tidak diaktifkan, menggunakan index/edit saja).
     */
    public function show(string $id)
    {
        // Opsional: Bisa di-redirect kembali ke index jika tidak dipakai
        return redirect()->route('admin.users.index');
    }

    /**
     * Menampilkan form edit user.
     */
    public function edit(string $id)
    {
        // Cari user berdasarkan ID, jika tidak ketemu akan error 404
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data user.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // 1. Validasi Input
        $request->validate([
            'name'  => 'required|string|max:255',
            // Email harus unik, KECUALI untuk user yang sedang diedit ini ($id)
            'email' => 'required|email|unique:users,email,' . $user->id, 
            // Password opsional (nullable), minimal 8 karakter, harus match dengan confirmation
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // 2. Update Data Dasar
        $user->name = $request->name;
        $user->email = $request->email;

        // 3. Cek Password: Hanya update jika user mengisi kolom password
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 4. Simpan ke Database
        $user->save();

        // 5. Redirect dengan pesan sukses
        return redirect()->route('admin.users.index')
            ->with('success', 'Data Customer berhasil diperbarui.');
    }

    /**
     * Menghapus user.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Hapus data
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Data Customer berhasil dihapus.');
    }
}