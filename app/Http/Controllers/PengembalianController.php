<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PengembalianController extends Controller
{
    // Tampilkan daftar alat yang sedang dipinjam
    public function index()
    {
        $peminjaman = Peminjaman::with(['alat', 'user'])
            ->where('status', 'dipinjam')
            ->orderByDesc('id')
            ->get();
        return view('pengembalian.index', compact('peminjaman'));
    }

    // Proses pengembalian alat
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::with('alat')->findOrFail($id);
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('success', 'Alat sudah dikembalikan.');
        }
        // Update status peminjaman
        $peminjaman->status = 'dikembalikan';
        $peminjaman->tanggal_kembali = Carbon::now()->toDateString();
        $peminjaman->save();
        // Update alat
        $alat = $peminjaman->alat;
        $alat->stok += 1;
        $alat->status = 'tersedia';
        $alat->save();
        return back()->with('success', 'Alat berhasil dikembalikan.');
    }
}
