<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  mixed  ...$roles  Role yang diizinkan (misal: '1', '2', '3')
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        $userRole = $user->role;

        // 2. Logika Khusus untuk Pekerja (Role 2) yang Belum Diverifikasi
        // Jika user adalah Pekerja TAPI belum verified, dan mencoba akses halaman yang butuh role pekerja/admin
        if ($userRole == 2 && in_array('2', $roles)) {
            // Asumsi relasi 'pekerja' ada di model User
            $pekerjaData = $user->pekerja; 
            
            if ($pekerjaData && !$pekerjaData->is_verified) {
                // Redirect ke halaman tunggu jika belum diverifikasi
                // Pastikan route 'menunggu.verifikasi' ada di web.php
                return redirect()->route('menunggu.verifikasi');
            }
        }

        // 3. Cek apakah role user ada dalam daftar role yang diizinkan
        // $roles adalah array string, misal ["1", "3"]
        if (!in_array((string)$userRole, $roles)) {
            
            // Jika ditolak, redirect ke dashboard masing-masing
            if ($userRole == 3) {
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            } elseif ($userRole == 2) {
                return redirect()->route('pekerja.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            } else {
                return redirect()->route('customer.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }

        return $next($request);
    }
}