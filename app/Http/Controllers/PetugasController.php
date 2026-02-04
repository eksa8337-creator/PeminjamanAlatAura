<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PetugasController extends Controller
{
    // Dashboard petugas
    public function index()
    {
        // Ambil data peminjaman yang statusnya 'menunggu'
        $peminjaman = \App\Models\Peminjaman::with(['user', 'alat'])
            ->where('status', 'menunggu')
            ->get();
        return view('petugas.index', compact('peminjaman'));
    }

    // Setujui peminjaman
    public function setujui($id)
    {
        $peminjaman = \App\Models\Peminjaman::findOrFail($id);
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Peminjaman tidak valid!');
        }
        $peminjaman->status = 'dipinjam';
        $peminjaman->save();
        return back()->with('success', 'Peminjaman disetujui!');
    }

    // Tolak peminjaman
    public function tolak($id)
    {
        $peminjaman = \App\Models\Peminjaman::findOrFail($id);
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Peminjaman tidak valid!');
        }
        $peminjaman->delete();
        return back()->with('success', 'Peminjaman ditolak dan dihapus!');
    }
}
