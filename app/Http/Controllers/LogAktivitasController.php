<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index()
    {
        $logAktivitas = LogAktivitas::with(['alat', 'user'])->orderByDesc('created_at')->paginate(20);
        return view('dashboard.log', compact('logAktivitas'));
    }
}
