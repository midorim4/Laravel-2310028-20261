<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database (kecuali tabel users).
     */
    public function run(): void
    {
        $this->call([
            KategoriSatuanSeeder::class,
            PelangganSeeder::class,
            SupplierSeeder::class,
            ProdukSeeder::class,
            BarangMasukSeeder::class,
        ]);
    }
}
