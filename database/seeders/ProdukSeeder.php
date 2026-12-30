<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Satuan;
use App\Models\StokProduk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriMap = Kategori::pluck('id', 'nama_kategori');
        $satuanMap = Satuan::pluck('id', 'nama_satuan');

        $daftarProduk = [
            [
                'kode_produk' => 'PRD-001',
                'nama_produk' => 'Minyak Goreng Bimoli 2L',
                'kategori' => 'Sembako',
                'satuan' => 'pcs',
                'harga_beli' => 32000,
                'harga_jual' => 38000,
                'stok_awal' => 24,
                'stok_minimum' => 6,
                'deskripsi' => 'Minyak goreng kemasan pouch 2 liter.',
            ],
            [
                'kode_produk' => 'PRD-002',
                'nama_produk' => 'Beras Solok Anak Daro 10kg',
                'kategori' => 'Sembako',
                'satuan' => 'karung',
                'harga_beli' => 145000,
                'harga_jual' => 162000,
                'stok_awal' => 12,
                'stok_minimum' => 4,
                'deskripsi' => 'Beras pulen kualitas premium kemasan karung 10 kg.',
            ],
            [
                'kode_produk' => 'PRD-003',
                'nama_produk' => 'Gula Pasir Gulaku 1kg',
                'kategori' => 'Sembako',
                'satuan' => 'pcs',
                'harga_beli' => 15000,
                'harga_jual' => 17500,
                'stok_awal' => 30,
                'stok_minimum' => 8,
                'deskripsi' => 'Gula tebu murni kemasan 1 kilogram.',
            ],
            [
                'kode_produk' => 'PRD-004',
                'nama_produk' => 'Air Mineral Le Minerale 600ml',
                'kategori' => 'Minuman',
                'satuan' => 'botol',
                'harga_beli' => 2600,
                'harga_jual' => 3500,
                'stok_awal' => 48,
                'stok_minimum' => 12,
                'deskripsi' => 'Air mineral botol 600 ml.',
            ],
            [
                'kode_produk' => 'PRD-005',
                'nama_produk' => 'Teh Pucuk Harum 350ml',
                'kategori' => 'Minuman',
                'satuan' => 'botol',
                'harga_beli' => 3000,
                'harga_jual' => 4000,
                'stok_awal' => 36,
                'stok_minimum' => 10,
                'deskripsi' => 'Minuman teh melati segar 350 ml.',
            ],
            [
                'kode_produk' => 'PRD-006',
                'nama_produk' => 'Indomie Goreng Original (1 Dus)',
                'kategori' => 'Makanan Ringan',
                'satuan' => 'dus',
                'harga_beli' => 112000,
                'harga_jual' => 124000,
                'stok_awal' => 15,
                'stok_minimum' => 5,
                'deskripsi' => 'Mie instan goreng isi 40 bungkus per dus.',
            ],
            [
                'kode_produk' => 'PRD-007',
                'nama_produk' => 'Deterjen Rinso Anti Noda 770gr',
                'kategori' => 'Kebutuhan Rumah',
                'satuan' => 'pcs',
                'harga_beli' => 21000,
                'harga_jual' => 25500,
                'stok_awal' => 18,
                'stok_minimum' => 5,
                'deskripsi' => 'Deterjen bubuk kemasan 770 gram.',
            ],
            [
                'kode_produk' => 'PRD-008',
                'nama_produk' => 'Sabun Lifebuoy Total 10 (Pak)',
                'kategori' => 'Perawatan Diri',
                'satuan' => 'pak',
                'harga_beli' => 16500,
                'harga_jual' => 20000,
                'stok_awal' => 20,
                'stok_minimum' => 5,
                'deskripsi' => 'Sabun mandi batang isi 4 pcs per pak.',
            ],
        ];

        foreach ($daftarProduk as $item) {
            $kategoriId = $kategoriMap[$item['kategori']] ?? $kategoriMap->first();
            $satuanId = $satuanMap[$item['satuan']] ?? $satuanMap->first();

            if (! $kategoriId || ! $satuanId) {
                continue;
            }

            $produk = Produk::firstOrCreate(
                ['kode_produk' => $item['kode_produk']],
                [
                    'nama_produk' => $item['nama_produk'],
                    'kategori_id' => $kategoriId,
                    'satuan_id' => $satuanId,
                    'harga_beli' => $item['harga_beli'],
                    'harga_jual' => $item['harga_jual'],
                    'gambar_produk' => null,
                    'deskripsi' => $item['deskripsi'],
                ]
            );

            StokProduk::firstOrCreate(
                ['produk_id' => $produk->id],
                [
                    'stok_awal' => $item['stok_awal'],
                    'stok_sekarang' => $item['stok_awal'],
                    'stok_minimum' => $item['stok_minimum'],
                ]
            );
        }
    }
}
