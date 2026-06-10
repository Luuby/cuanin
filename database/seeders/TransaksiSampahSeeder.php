<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Penjemputan;
use App\Models\JenisSampah;
use App\Models\TransaksiSampah;

class TransaksiSampahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $penjemputans = Penjemputan::all();
        $jenisSampahs = JenisSampah::all();

        foreach ($penjemputans as $penjemputan) {
            $sampah = $jenisSampahs->random();
            $berat = rand(1, 10);
            
            TransaksiSampah::create([
                'id_user' => $penjemputan->id_user,
                'id_jemput' => $penjemputan->id_jemput,
                'id_sampah' => $sampah->id_sampah,
                'berat_estimasi' => $berat,
                'berat_aktual' => $berat,
                'total_harga' => $berat * $sampah->harga_per_kg,
                'status_konfirmasi' => 'Verified',
            ]);
        }
    }
}
