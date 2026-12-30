<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $daftarSupplier = [
            [
                'kode_supplier' => 'SUP-001',
                'nama_supplier' => 'PT Sumber Pangan Nusantara',
                'nama_kontak' => 'Andi Wijaya',
                'no_hp' => '081166001101',
                'email' => 'sales@sumberpangan.co.id',
                'alamat' => 'Kawasan Pergudangan Bypass KM 12, Padang',
            ],
            [
                'kode_supplier' => 'SUP-002',
                'nama_supplier' => 'CV Tirta Segar Abadi',
                'nama_kontak' => 'Rina Marlina',
                'no_hp' => '081166001102',
                'email' => 'order@tirtasegar.co.id',
                'alamat' => 'Jl. Raya Indarung No. 88, Padang',
            ],
            [
                'kode_supplier' => 'SUP-003',
                'nama_supplier' => 'PT Prima Snack Mandiri',
                'nama_kontak' => 'Dedi Kurniawan',
                'no_hp' => '081166001103',
                'email' => 'distribusi@primasnack.co.id',
                'alamat' => 'Jl. Prof. Dr. Hamka No. 102, Padang',
            ],
            [
                'kode_supplier' => 'SUP-004',
                'nama_supplier' => 'UD Bersih Sejahtera',
                'nama_kontak' => 'Hendra Putra',
                'no_hp' => '081166001104',
                'email' => null,
                'alamat' => 'Jl. Pasar Raya Barat No. 19, Padang',
            ],
        ];

        foreach ($daftarSupplier as $data) {
            Supplier::firstOrCreate(
                ['kode_supplier' => $data['kode_supplier']],
                $data
            );
        }
    }
}
