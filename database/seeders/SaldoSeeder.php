<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Saldo;

class SaldoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'User')->get();

        foreach ($users as $user) {
            Saldo::create([
                'id_user' => $user->id,
                'saldo_aktif' => rand(10000, 50000),
            ]);
        }
    }
}
