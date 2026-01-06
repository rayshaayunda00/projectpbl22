<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Jalankan hanya seeder buatanmu sendiri
        $this->call([
            AdminSeeder::class,
            KategoriPengeluaranSeeder::class,
        ]);

    }
}
