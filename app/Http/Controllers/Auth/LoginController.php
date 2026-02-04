<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login user.
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            // Redirect based on role
            if ($user->role === 'admin') {
                return redirect()->route('dashboard.index');
            } elseif ($user->role === 'petugas') {
                return redirect()->route('petugas.index');
            } elseif ($user->role === 'peminjam') {
                return redirect()->route('peminjam.index');
            } else {
                Auth::logout();
                return redirect('/login')->with('error', 'Role tidak dikenali.');
            }
        }

        // Jika gagal, kembali ke login dengan error
        return back()->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }
}
