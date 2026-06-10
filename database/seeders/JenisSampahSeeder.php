<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisSampahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenis_sampah = [
            [
                'nama_sampah' => 'Plastik PET',
                'harga_per_kg' => 3000,
                'kategori' => 'Anorganik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_sampah' => 'Kertas Koran',
                'harga_per_kg' => 2000,
                'kategori' => 'Anorganik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_sampah' => 'Kardus Bekas',
                'harga_per_kg' => 2500,
                'kategori' => 'Anorganik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_sampah' => 'Logam Besi',
                'harga_per_kg' => 5000,
                'kategori' => 'Anorganik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_sampah' => 'Sampah Organik Rumah Tangga',
                'harga_per_kg' => 500,
                'kategori' => 'Organik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('jenis_sampah')->insert($jenis_sampah);
    }
}
