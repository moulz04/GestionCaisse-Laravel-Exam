<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Moulaye',
            'username' => 'moulaye',
            'email' => 'admin@example.com',
            'password' => bcrypt('135002'),
            'role' => 'admin',
            'status' => true,
        ]);

        User::factory()->create([
            'name' => 'Caissier',
            'username' => 'caissier',
            'email' => 'caissier@example.com',
            'password' => bcrypt('password'),
            'role' => 'caissier',
            'status' => true,
        ]);

        \App\Models\MoyenPaiement::create(['nom' => 'Espèces']);
        \App\Models\MoyenPaiement::create(['nom' => 'Carte Bancaire']);
        \App\Models\MoyenPaiement::create(['nom' => 'Chèque']);
        \App\Models\MoyenPaiement::create(['nom' => 'Orange Money']);
        \App\Models\MoyenPaiement::create(['nom' => 'Wave']);
    }
}
