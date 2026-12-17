<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Admin User if empty
        $adminId = DB::table('users')->where('username', 'admin')->value('id_user');
        if (! $adminId) {
            $adminId = DB::table('users')->insertGetId([
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'nama_lengkap' => 'Admin Toko',
                'role' => 'admin',
            ]);
        }

        // Seed Pelanggan if empty
        $pelangganId = DB::table('pelanggan')->value('id_pelanggan');
        if (! $pelangganId) {
            $pelangganId = DB::table('pelanggan')->insertGetId([
                'nama_lengkap' => 'Ibu Sari Lestari',
                'email' => 'sari.lestari@example.com',
                'password' => Hash::make('pelanggan123'),
                'no_hp' => '085611223344',
                'alamat' => 'Jl. Melati No. 18',
            ]);
        }

        // Seed Kategori
        $kategoriNames = [
            'Beras & Biji-bijian',
            'Minyak & Lemak',
            'Gula & Pemanis',
            'Telur & Susu',
            'Tepung & Bumbu',
            'Minuman & Mie Instan',
        ];

        $kategoriMap = [];
        foreach ($kategoriNames as $nama) {
            $kategori = Kategori::firstOrCreate(['nama_kategori' => $nama]);
            $kategoriMap[$nama] = $kategori->id_kategori;
        }

        // Seed Barang (some with stok <= stok_minimum for realistic dashboard warning)
        $barangList = [
            ['kode' => 'BRS-001', 'nama' => 'Beras Pandan Wangi 5kg', 'kategori' => 'Beras & Biji-bijian', 'beli' => 64000, 'jual' => 72000, 'stok' => 38, 'min' => 10],
            ['kode' => 'BRS-002', 'nama' => 'Beras Ramos Setra 5kg', 'kategori' => 'Beras & Biji-bijian', 'beli' => 60000, 'jual' => 68000, 'stok' => 6, 'min' => 12],
            ['kode' => 'MYK-001', 'nama' => 'Minyak Goreng Bimoli 2L', 'kategori' => 'Minyak & Lemak', 'beli' => 33000, 'jual' => 38000, 'stok' => 45, 'min' => 15],
            ['kode' => 'MYK-002', 'nama' => 'Minyak Goreng SunCo 1L', 'kategori' => 'Minyak & Lemak', 'beli' => 17500, 'jual' => 20000, 'stok' => 5, 'min' => 10],
            ['kode' => 'GUL-001', 'nama' => 'Gula Pasir Gulaku 1kg', 'kategori' => 'Gula & Pemanis', 'beli' => 15000, 'jual' => 17500, 'stok' => 32, 'min' => 10],
            ['kode' => 'GUL-002', 'nama' => 'Gula Merah Kelapa 500g', 'kategori' => 'Gula & Pemanis', 'beli' => 11000, 'jual' => 13500, 'stok' => 16, 'min' => 5],
            ['kode' => 'TLR-001', 'nama' => 'Telur Ayam Negeri 1kg', 'kategori' => 'Telur & Susu', 'beli' => 26000, 'jual' => 29500, 'stok' => 7, 'min' => 10],
            ['kode' => 'TLR-002', 'nama' => 'Susu Kental Manis Frisian Flag 370g', 'kategori' => 'Telur & Susu', 'beli' => 10500, 'jual' => 12500, 'stok' => 28, 'min' => 8],
            ['kode' => 'TPG-001', 'nama' => 'Tepung Terigu Segitiga Biru 1kg', 'kategori' => 'Tepung & Bumbu', 'beli' => 11500, 'jual' => 13500, 'stok' => 24, 'min' => 10],
            ['kode' => 'TPG-002', 'nama' => 'Garam Halus Refina 500g', 'kategori' => 'Tepung & Bumbu', 'beli' => 4500, 'jual' => 6000, 'stok' => 4, 'min' => 8],
            ['kode' => 'TPG-003', 'nama' => 'Kecap Manis Bango 520ml', 'kategori' => 'Tepung & Bumbu', 'beli' => 21000, 'jual' => 24500, 'stok' => 19, 'min' => 6],
            ['kode' => 'MNM-001', 'nama' => 'Mie Instan Indomie Goreng (Dus)', 'kategori' => 'Minuman & Mie Instan', 'beli' => 108000, 'jual' => 118000, 'stok' => 14, 'min' => 5],
            ['kode' => 'MNM-002', 'nama' => 'Kopi Kapal Api Special Mix (Renceng)', 'kategori' => 'Minuman & Mie Instan', 'beli' => 14000, 'jual' => 16500, 'stok' => 3, 'min' => 6],
            ['kode' => 'MNM-003', 'nama' => 'Teh Celup Sariwangi Isi 25', 'kategori' => 'Minuman & Mie Instan', 'beli' => 6500, 'jual' => 8000, 'stok' => 22, 'min' => 8],
        ];

        $barangIds = [];
        foreach ($barangList as $item) {
            $barang = Barang::firstOrCreate(
                ['kode_barang' => $item['kode']],
                [
                    'id_kategori' => $kategoriMap[$item['kategori']],
                    'nama_barang' => $item['nama'],
                    'harga_beli' => $item['beli'],
                    'harga_jual' => $item['jual'],
                    'stok' => $item['stok'],
                    'stok_minimum' => $item['min'],
                ]
            );
            $barangIds[] = $barang->id_barang;
        }

        // Seed 12 months of stock movement data if tables are currently empty
        if (DB::table('barang_masuk')->count() === 0 && DB::table('penjualan_langsung')->count() === 0) {
            $now = Carbon::now();
            $masukPattern = [85, 92, 78, 110, 95, 120, 105, 130, 115, 140, 125, 135];
            $keluarPattern = [64, 70, 68, 88, 82, 96, 90, 108, 94, 112, 102, 98];

            for ($i = 11; $i >= 0; $i--) {
                $monthDate = $now->copy()->subMonthsNoOverflow($i);
                $dateStr = $i === 0
                    ? $now->toDateString()
                    : $monthDate->copy()->day(min(15, $monthDate->daysInMonth))->toDateString();

                $idx = 11 - $i;
                $barangMasukId = $barangIds[$idx % count($barangIds)];
                $barangKeluarId = $barangIds[($idx + 2) % count($barangIds)];

                DB::table('barang_masuk')->insert([
                    'id_barang' => $barangMasukId,
                    'id_user' => $adminId,
                    'tanggal' => $dateStr,
                    'jumlah' => $masukPattern[$idx],
                ]);

                DB::table('penjualan_langsung')->insert([
                    'id_barang' => $barangKeluarId,
                    'id_user' => $adminId,
                    'tanggal' => $dateStr,
                    'jumlah' => $keluarPattern[$idx],
                ]);
            }

            // Extra transactions for today so "Transaksi Hari Ini" reflects active daily store activity
            $today = $now->toDateString();
            DB::table('penjualan_langsung')->insert([
                [
                    'id_barang' => $barangIds[0],
                    'id_user' => $adminId,
                    'tanggal' => $today,
                    'jumlah' => 4,
                ],
                [
                    'id_barang' => $barangIds[2],
                    'id_user' => $adminId,
                    'tanggal' => $today,
                    'jumlah' => 6,
                ],
                [
                    'id_barang' => $barangIds[4],
                    'id_user' => $adminId,
                    'tanggal' => $today,
                    'jumlah' => 5,
                ],
            ]);

            $pesananId = DB::table('pesanan')->insertGetId([
                'id_pelanggan' => $pelangganId,
                'id_user' => $adminId,
                'tanggal_pesan' => $now->toDateTimeString(),
                'total' => 110000,
                'status_pesanan' => 'diproses',
                'status_verifikasi' => 'terverifikasi',
            ]);

            DB::table('detail_pesanan')->insert([
                [
                    'id_pesanan' => $pesananId,
                    'id_barang' => $barangIds[0],
                    'jumlah' => 1,
                    'harga_satuan' => 72000,
                ],
                [
                    'id_pesanan' => $pesananId,
                    'id_barang' => $barangIds[2],
                    'jumlah' => 1,
                    'harga_satuan' => 38000,
                ],
            ]);
        }
    }
}
