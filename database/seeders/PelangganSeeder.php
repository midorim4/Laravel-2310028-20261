<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $daftarPelanggan = [
            [
                'kode_pelanggan' => 'PLG-001',
                'nama_pelanggan' => 'Budi Santoso',
                'no_hp' => '081234567801',
                'email' => 'budi.santoso@example.com',
                'alamat' => 'Jl. Sudirman No. 12, Padang',
            ],
            [
                'kode_pelanggan' => 'PLG-002',
                'nama_pelanggan' => 'Siti Aminah',
                'no_hp' => '081234567802',
                'email' => 'siti.aminah@example.com',
                'alamat' => 'Jl. Khatib Sulaiman No. 45, Padang',
            ],
            [
                'kode_pelanggan' => 'PLG-003',
                'nama_pelanggan' => 'Rudi Hartono',
                'no_hp' => '081234567803',
                'email' => 'rudi.hartono@example.com',
                'alamat' => 'Jl. Veteran No. 8, Padang',
            ],
            [
                'kode_pelanggan' => 'PLG-004',
                'nama_pelanggan' => 'Dewi Lestari',
                'no_hp' => '081234567804',
                'email' => 'dewi.lestari@example.com',
                'alamat' => 'Jl. Pemuda No. 27, Padang',
            ],
            [
                'kode_pelanggan' => 'PLG-005',
                'nama_pelanggan' => 'Ahmad Fauzi',
                'no_hp' => '081234567805',
                'email' => null,
                'alamat' => 'Komp. Taruko Permai Blok C4',
            ],
        ];

        foreach ($daftarPelanggan as $data) {
            Pelanggan::firstOrCreate(
                ['kode_pelanggan' => $data['kode_pelanggan']],
                $data
            );
        }
    }
}
