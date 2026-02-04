<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Petugas
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@example.com',
            'password' => bcrypt('petugas123'),
            'role' => 'petugas',
        ]);

        // Peminjam
        User::create([
            'name' => 'Peminjam',
            'email' => 'peminjam@example.com',
            'password' => bcrypt('peminjam123'),
            'role' => 'peminjam',
        ]);
    }
}
