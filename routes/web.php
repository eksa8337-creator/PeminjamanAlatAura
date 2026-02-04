<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PetugasController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route login (hanya untuk guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Route logout (hanya untuk user yang sudah login)
Route::post('/logout', function () {
    \Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->middleware('auth')->name('logout');

// Route dashboard dan menu terkait (hanya untuk user yang sudah login)
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::resource('alat', AlatController::class)->except(['show']);
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store']);
    Route::get('pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::post('pengembalian/{id}', [PengembalianController::class, 'kembalikan'])->name('pengembalian.kembalikan');
    Route::get('/laporan', [\App\Http\Controllers\LogAktivitasController::class, 'index'])->name('laporan');
});

// Route untuk petugas dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::post('/petugas/setujui/{id}', [PetugasController::class, 'setujui'])->name('petugas.setujui');
    Route::post('/petugas/tolak/{id}', [PetugasController::class, 'tolak'])->name('petugas.tolak');
});

// Route untuk peminjam dashboard
Route::middleware(['auth'])->get('/peminjam', function () {
    if (auth()->user()->role !== 'peminjam') {
        abort(403);
    }
    return view('peminjam.index');
})->name('peminjam.index');

// Route form create peminjaman khusus peminjam
Route::middleware(['auth'])->get('/peminjam/create', function () {
    $alat = \App\Models\Alat::where('status', 'tersedia')->where('stok', '>', 0)->get();
    return view('peminjam.create', compact('alat'));
})->name('peminjam.create');

// Route simpan peminjaman khusus peminjam
Route::middleware(['auth'])->post('/peminjam/store', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'alat_id' => 'required|exists:alat,id',
    ]);
    $alat = \App\Models\Alat::findOrFail($validated['alat_id']);
    if ($alat->stok < 1 || $alat->status != 'tersedia') {
        return back()->withErrors(['alat_id' => 'Alat tidak tersedia atau stok habis.'])->withInput();
    }
    \App\Models\Peminjaman::create([
        'user_id' => auth()->id(),
        'alat_id' => $alat->id,
        'tanggal_pinjam' => now()->toDateString(),
        'status' => 'menunggu',
    ]);
    $alat->stok -= 1;
    if ($alat->stok == 0) {
        $alat->status = 'dipinjam';
    }
    $alat->save();
    return redirect()->route('peminjam.index')->with('success', 'Peminjaman berhasil diajukan!');
})->name('peminjam.store');
