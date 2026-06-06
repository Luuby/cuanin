<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisSampahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\JenisSampah::insert([
            ['nama_sampah' => 'Plastik PET', 'harga_per_kg' => 3000, 'kategori' => 'Anorganik'],
            ['nama_sampah' => 'Kardus', 'harga_per_kg' => 1500, 'kategori' => 'Anorganik'],
            ['nama_sampah' => 'Kertas HVS', 'harga_per_kg' => 1200, 'kategori' => 'Anorganik'],
            ['nama_sampah' => 'Kaleng Aluminium', 'harga_per_kg' => 10000, 'kategori' => 'Anorganik'],
            ['nama_sampah' => 'Kaca Bening', 'harga_per_kg' => 500, 'kategori' => 'Anorganik'],
            ['nama_sampah' => 'Sampah Sisa Makanan', 'harga_per_kg' => 300, 'kategori' => 'Organik'],
            ['nama_sampah' => 'Daun Kering', 'harga_per_kg' => 200, 'kategori' => 'Organik'],
        ]);
    }
}
