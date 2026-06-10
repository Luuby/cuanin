<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Penjemputan;

class PenjemputanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'User')->get();
        $petugas = User::where('role', 'Petugas')->first();

        foreach ($users as $user) {
            Penjemputan::create([
                'id_user' => $user->id,
                'id_petugas' => $petugas ? $petugas->id : null,
                'tanggal_jemput' => now()->addDays(rand(1, 7)),
                'alamat_jemput' => $user->alamat ?? 'Alamat Nasabah',
                'status' => 'Menunggu',
            ]);
        }
    }
}
