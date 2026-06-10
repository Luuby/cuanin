<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mitra;

class MitraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mitraUser = User::where('role', 'Mitra')->first();

        if ($mitraUser) {
            Mitra::create([
                'id_user' => $mitraUser->id,
                'nama_perusahaan' => 'PT. Daur Ulang Mandiri',
                'alamat_kantor' => 'Kawasan Industri Jababeka, Bekasi',
                'jenis_mitra' => 'Pengepul Besar',
            ]);
        }
    }
}
