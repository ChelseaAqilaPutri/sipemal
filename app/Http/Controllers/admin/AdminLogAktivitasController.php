<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\View\View;

class AdminLogAktivitasController extends Controller
{
    // Menampilkan riwayat aktivitas dari database.
    public function index(): View
    {
        // Mengambil data aktivitas beserta nama pengguna.
        // Data terbaru ditampilkan paling atas.
        $aktivitas = LogAktivitas::with('user')
            ->latest()
            ->get();

        // Mengirim data ke halaman Log Aktivitas.
        return view('admin.log-aktivitas', compact('aktivitas'));
    }
}
