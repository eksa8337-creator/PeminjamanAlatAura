<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{


    // Tampilkan semua alat
    public function index()
    {
        $alat = Alat::all();
        return view('alat.index', compact('alat'));
    }

    // Form tambah alat
    public function create()
    {
        return view('alat.create');
    }

    // Simpan alat baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'required|string|max:255',
            'nama_alat' => 'required|string|max:255',
            'stok' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,dipinjam',
        ]);
        $alat = Alat::create($validated);
        \App\Models\LogAktivitas::create([
            'alat_id' => $alat->id,
            'user_id' => auth()->id(),
            'aksi' => 'tambah',
            'keterangan' => 'Menambah alat baru',
        ]);
        return redirect()->route('dashboard.alat.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    // Form edit alat
    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        return view('alat.edit', compact('alat'));
    }

    // Update alat
    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'stok' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,dipinjam',
        ]);
        $alat->update($validated);
        return redirect()->route('dashboard.alat.index')->with('success', 'Alat berhasil diupdate.');
    }

    // Hapus alat
    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        $alat->delete();
        return redirect()->route('dashboard.alat.index')->with('success', 'Alat berhasil dihapus.');
    }
}
