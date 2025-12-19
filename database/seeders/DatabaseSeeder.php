<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pengurus;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun ADMIN
        User::create([
            'name' => 'Admin Sekolah',
            'username' => 'admin',  // <--- WAJIB DITAMBAHKAN
            'email' => 'admin@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Akun USER / SISWA
        User::create([
            'name' => 'Siswa Teladan',
            'username' => 'siswa',  // <--- WAJIB DITAMBAHKAN
            'email' => 'siswa@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // 3. Dummy Pengurus
        Pengurus::create([
            'nama' => 'Dr. Budi Santoso',
            'jabatan' => 'Kepala Sekolah',
            'foto' => 'kepsek.jpg'
        ]);

        Pengurus::create([
            'nama' => 'Siti Aminah, M.Pd',
            'jabatan' => 'Wakil Kepala Sekolah',
            'foto' => 'wakil.jpg'
        ]);
    }
}