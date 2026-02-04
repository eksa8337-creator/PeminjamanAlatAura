<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $fillable = [
        'user_id', 'alat_id', 'tanggal_pinjam', 'tanggal_kembali', 'status',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke alat
    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }
}
