<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Carbon;

class AlatPeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        // Buat beberapa alat
        $alat1 = Alat::create([
            'nama_alat' => 'Laptop Lenovo',
            'kategori' => 'Elektronik',
            'stok' => 5,
            'status' => 'tersedia',
        ]);
        $alat2 = Alat::create([
            'nama_alat' => 'Proyektor Epson',
            'kategori' => 'Elektronik',
            'stok' => 2,
            'status' => 'dipinjam',
        ]);
        $alat3 = Alat::create([
            'nama_alat' => 'Kamera Canon',
            'kategori' => 'Elektronik',
            'stok' => 3,
            'status' => 'tersedia',
        ]);

        // Ambil user admin
        $user = User::where('email', 'admin@example.com')->first();

        // Buat beberapa peminjaman
        if ($user) {
            Peminjaman::create([
                'user_id' => $user->id,
                'alat_id' => $alat2->id,
                'tanggal_pinjam' => Carbon::now()->subDays(2)->toDateString(),
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ]);
            Peminjaman::create([
                'user_id' => $user->id,
                'alat_id' => $alat1->id,
                'tanggal_pinjam' => Carbon::now()->subDays(5)->toDateString(),
                'tanggal_kembali' => Carbon::now()->subDays(1)->toDateString(),
                'status' => 'dikembalikan',
            ]);
        }
    }
}
