<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PeminjamanController extends Controller
{
    // Tampilkan semua peminjaman
    public function index()
    {
        $peminjaman = Peminjaman::with(['alat', 'user'])->orderByDesc('id')->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    // Form tambah peminjaman
    public function create()
    {
        $alat = Alat::where('status', 'tersedia')->where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('alat'));
    }

    // Proses simpan peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'alat_id' => 'required|exists:alat,id',
        ]);
        $alat = Alat::findOrFail($validated['alat_id']);
        if ($alat->stok < 1 || $alat->status != 'tersedia') {
            return back()->withErrors(['alat_id' => 'Alat tidak tersedia atau stok habis.'])->withInput();
        }
        // Simpan peminjaman
        $peminjaman = Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $alat->id,
            'tanggal_pinjam' => Carbon::now()->toDateString(),
            'status' => 'menunggu', // agar masuk ke dashboard petugas
        ]);
        // Update alat
        $alat->stok -= 1;
        if ($alat->stok == 0) {
            $alat->status = 'dipinjam';
        }
        $alat->save();
        return redirect()->route('dashboard.peminjaman.index')->with('success', 'Peminjaman berhasil.');
    }
}
