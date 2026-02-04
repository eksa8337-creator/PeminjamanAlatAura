<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama.
     */
    public function index()
    {
        // Total alat
        $totalAlat = Alat::count();
        // Alat tersedia
        $alatTersedia = Alat::where('status', 'tersedia')->count();
        // Alat dipinjam
        $alatDipinjam = Alat::where('status', 'dipinjam')->count();
        // Total peminjaman aktif
        $totalPeminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();
        // 5 peminjaman terbaru
        $peminjamanTerbaru = Peminjaman::with(['alat', 'user'])
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalAlat',
            'alatTersedia',
            'alatDipinjam',
            'totalPeminjamanAktif',
            'peminjamanTerbaru'
        ));
    }
}
