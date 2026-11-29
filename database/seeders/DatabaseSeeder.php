<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya panggil seeder master data kita
        $this->call([
            MasterDataSeeder::class,
        ]);
    }
}