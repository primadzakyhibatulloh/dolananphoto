<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pekerja;
use App\Models\Payment;
use App\Models\Booking;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Overview Admin (Role 3).
     */
    public function index()
    {
        // Total User (Role 1)
        $totalUsers = User::where('role', 1)->count();

        // Total Pekerja Aktif (Role 2 yang sudah diverifikasi)
        $totalPekerja = Pekerja::where('is_verified', true)->count();
        
        // Total Booking Selesai
        $completedBookings = Booking::where('status', 'completed')->count();

        // Total Pendapatan (dari Payment yang statusnya 'success')
        $totalPendapatan = Payment::where('status', 'success')->sum('amount');
        
        // Data untuk Chart Pekerja
        $fotograferCount = Pekerja::where('spesialisasi', 'fotografer')->where('is_verified', true)->count();
        $muaCount = Pekerja::where('spesialisasi', 'makeup artist')->where('is_verified', true)->count();
        
        $chartData = [
            'labels' => ['Fotografer', 'Makeup Artist'],
            'counts' => [$fotograferCount, $muaCount],
        ];

        // 🚨 Anda bisa menambahkan data untuk aktivitas terbaru atau chart lainnya di sini.

        return view('admin.dashboard', compact('totalUsers', 'totalPekerja', 'completedBookings', 'totalPendapatan', 'chartData'));
    }
}