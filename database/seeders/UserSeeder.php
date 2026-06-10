<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Cuanin',
            'email' => 'admin@cuanin.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
            'no_hp' => '081234567890',
            'alamat' => 'Kantor Pusat Cuanin',
        ]);

        // Petugas
        User::create([
            'name' => 'Petugas Lapangan',
            'email' => 'petugas@cuanin.com',
            'password' => Hash::make('password'),
            'role' => 'Petugas',
            'no_hp' => '081234567891',
            'alamat' => 'Gudang Penampungan A',
        ]);

        // Mitra
        User::create([
            'name' => 'Mitra Industri ABC',
            'email' => 'mitra@cuanin.com',
            'password' => Hash::make('password'),
            'role' => 'Mitra',
            'no_hp' => '081234567892',
            'alamat' => 'Kawasan Industri B',
        ]);

        // Nasabah / User
        User::create([
            'name' => 'Budi Nasabah',
            'email' => 'user@cuanin.com',
            'password' => Hash::make('password'),
            'role' => 'User',
            'no_hp' => '081234567893',
            'alamat' => 'Jl. Mawar No. 10',
        ]);

        // Tambahkan 50 user tambahan untuk testing pagination
        \App\Models\User::factory(50)->create([
            'role' => 'User',
            'password' => Hash::make('password'),
        ]);
    }
}
