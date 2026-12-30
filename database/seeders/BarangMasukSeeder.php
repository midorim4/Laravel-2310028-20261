<?php

namespace Database\Seeders;

use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Produk;
use App\Models\StokProduk;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangMasukSeeder extends Seeder
{
    public function run(): void
    {
        // Tidak membuat user baru; gunakan user pertama yang sudah terdaftar
        $user = User::orderBy('id')->first();
        if (! $user) {
            $this->command?->warn('BarangMasukSeeder dilewati: belum ada akun di tabel users.');

            return;
        }

        $supplierMap = Supplier::pluck('id', 'kode_supplier');
        $produkMap = Produk::all()->keyBy('kode_produk');

        $daftarTransaksi = [
            [
                'no_faktur' => 'BM-20261228-0001',
                'tanggal_masuk' => now()->subDays(2)->format('Y-m-d'),
                'kode_supplier' => 'SUP-001',
                'keterangan' => 'Surat Jalan SJ-2026/12/01 — Restok sembako mingguan',
                'items' => [
                    ['kode_produk' => 'PRD-001', 'jumlah' => 12, 'harga_beli' => 32000],
                    ['kode_produk' => 'PRD-002', 'jumlah' => 6, 'harga_beli' => 145000],
                    ['kode_produk' => 'PRD-003', 'jumlah' => 15, 'harga_beli' => 15000],
                ],
            ],
            [
                'no_faktur' => 'BM-20261229-0001',
                'tanggal_masuk' => now()->subDay()->format('Y-m-d'),
                'kode_supplier' => 'SUP-002',
                'keterangan' => 'Pengiriman minuman dingin toko',
                'items' => [
                    ['kode_produk' => 'PRD-004', 'jumlah' => 24, 'harga_beli' => 2600],
                    ['kode_produk' => 'PRD-005', 'jumlah' => 20, 'harga_beli' => 3000],
                ],
            ],
            [
                'no_faktur' => 'BM-20261230-0001',
                'tanggal_masuk' => now()->format('Y-m-d'),
                'kode_supplier' => 'SUP-004',
                'keterangan' => 'Restok kebutuhan rumah tangga & perawatan diri',
                'items' => [
                    ['kode_produk' => 'PRD-007', 'jumlah' => 10, 'harga_beli' => 21000],
                    ['kode_produk' => 'PRD-008', 'jumlah' => 12, 'harga_beli' => 16500],
                ],
            ],
        ];

        foreach ($daftarTransaksi as $trx) {
            if (BarangMasuk::where('no_faktur', $trx['no_faktur'])->exists()) {
                continue;
            }

            $supplierId = $supplierMap[$trx['kode_supplier']] ?? $supplierMap->first();
            if (! $supplierId) {
                continue;
            }

            $prepared = [];
            $totalItem = 0;
            $totalHarga = 0;

            foreach ($trx['items'] as $row) {
                $produk = $produkMap->get($row['kode_produk']);
                if (! $produk) {
                    continue;
                }

                $jumlah = (int) $row['jumlah'];
                $hargaBeli = (int) $row['harga_beli'];
                $subtotal = $jumlah * $hargaBeli;

                $totalItem += $jumlah;
                $totalHarga += $subtotal;

                $prepared[] = [
                    'produk_id' => $produk->id,
                    'jumlah' => $jumlah,
                    'harga_beli' => $hargaBeli,
                    'subtotal' => $subtotal,
                ];
            }

            if (empty($prepared)) {
                continue;
            }

            DB::transaction(function () use ($trx, $supplierId, $user, $totalItem, $totalHarga, $prepared) {
                $barangMasuk = BarangMasuk::create([
                    'no_faktur' => $trx['no_faktur'],
                    'tanggal_masuk' => $trx['tanggal_masuk'],
                    'supplier_id' => $supplierId,
                    'user_id' => $user->id,
                    'total_item' => $totalItem,
                    'total_harga' => $totalHarga,
                    'keterangan' => $trx['keterangan'],
                ]);

                foreach ($prepared as $detail) {
                    DetailBarangMasuk::create([
                        'barang_masuk_id' => $barangMasuk->id,
                        'produk_id' => $detail['produk_id'],
                        'jumlah' => $detail['jumlah'],
                        'harga_beli' => $detail['harga_beli'],
                        'subtotal' => $detail['subtotal'],
                    ]);

                    $stok = StokProduk::where('produk_id', $detail['produk_id'])->first();
                    if ($stok) {
                        $stok->increment('stok_sekarang', $detail['jumlah']);
                    }
                }
            });
        }
    }
}
