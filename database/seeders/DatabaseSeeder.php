<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa; 
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('passwordbaru'),
            'role' => 'admin'
        ]);

        $userSiswa1 = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'siswa' 
        ]);

        Siswa::create([
            'nama' => 'Budi Santoso',
            'kelas' => 'XII',
            'jurusan' => 'RPL',
            'user_id' => $userSiswa1->id, 
        ]);

        $userSiswa2 = User::create([
            'nama' => 'Siti Aisyah',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'siswa'
        ]);

        Siswa::create([
            'nama' => 'Siti Aisyah',
            'kelas' => 'XI',
            'jurusan' => 'TKJ',
            'user_id' => $userSiswa2->id, 
        ]);
    }
}