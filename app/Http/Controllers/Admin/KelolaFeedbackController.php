<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class KelolaFeedbackController extends Controller
{
    /**
     * Menampilkan daftar semua Feedback.
     */
    public function index()
    {
        $feedback = Feedback::with(['user', 'pekerja.user', 'booking'])->latest()->get();
        return view('admin.feedback.index', compact('feedback'));
    }

    /**
     * Menampilkan form edit feedback.
     */
    public function edit($id)
    {
        // Cari data feedback
        $feedback = Feedback::with(['user', 'pekerja.user', 'booking'])->findOrFail($id);
        return view('admin.feedback.edit', compact('feedback'));
    }

    /**
     * Memperbarui data feedback.
     */
    public function update(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);

        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        $feedback->update([
            'rating'   => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Ulasan berhasil diperbarui.');
    }

    /**
     * Menghapus feedback.
     */
    public function destroy($id)
    {
        $item = Feedback::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}