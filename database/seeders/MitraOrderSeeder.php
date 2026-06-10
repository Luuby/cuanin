<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\JenisSampah;

class MitraOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mitraUser = User::where('role', 'Mitra')->first();
        $jenisSampahs = JenisSampah::all();

        if ($mitraUser && $jenisSampahs->count() > 0) {
            foreach ($jenisSampahs as $sampah) {
                DB::table('mitra_orders')->insert([
                    'id_user' => $mitraUser->id,
                    'id_sampah' => $sampah->id_sampah,
                    'berat_order' => rand(100, 500),
                    'keterangan' => 'Order rutin mingguan',
                    'status' => 'Pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
