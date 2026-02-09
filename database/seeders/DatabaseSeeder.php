<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'email' => 'admin@app.com',
            'password' => Hash::make('password'),
            'name' => 'Admin User',
            'is_admin' => 1
        ]);

        User::create([
            'email' => 'siswa@app.com',
            'password' => Hash::make('password'),
            'name' => 'Hendri Winarto',
            'nis' => '1234567',
            'kelas' => 'XI RPL 3',
            'is_admin' => 0
        ]);

        User::create([
            'email' => 'siswa2@app.com',
            'password' => Hash::make('password'),
            'name' => 'Anang Prasetyo',
            'nis' => '1234568',
            'kelas' => 'XI RPL 4',
            'is_admin' => 0
        ]);

        Kategori::insert([
            ['nama' => 'Sarana Prasarana'],
            ['nama' => 'Kebersihan'],
            ['nama' => 'Keamanan'],
        ]);
    }
}
