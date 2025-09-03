<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'nama' => 'Administrator',
            'username' => 'kania',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::create([
            'nama' => 'Petugas',
            'username' => 'amelia',
            'role' => 'petugas',
            'password' => bcrypt('password'),
        ]);

        \App\Models\Pelanggan::create([
            'nama' => 'Dodo Sidodo',
            'alamat' => 'Padaherang',
            'nomor_tlp' => '0822888978'
        ]);

        \App\Models\Pelanggan::create([
            'nama' => 'Kania Amelia',
            'alamat' => 'Padaherang',
            'nomor_tlp' => '0895803208'
        ]);

        // Perbaikan: Nama model harus konsisten (Kategori, bukan kategori)
        \App\Models\Kategori::create([
            'nama_kategori' => 'Makanan',
        ]);
        
        \App\Models\Kategori::create([
            'nama_kategori' => 'Minuman',
        ]);

        // Perbaikan: Tambahkan stok dan diskon default
        \App\Models\Produk::create([
            'kategori_id' => 1,
            'kode_produk' => '1001',
            'nama_produk' => 'Chiki Taro',
            'harga' => 5000,
            'harga_produk' => 5000,
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 2,
            'kode_produk' => '1002',
            'nama_produk' => 'Le Mineral',
            'harga' => 3500,
            'harga_produk' => 3500,
        ]);

        // Tambahkan produk dengan diskon untuk testing
        \App\Models\Produk::create([
            'kategori_id' => 1,
            'kode_produk' => '1003',
            'nama_produk' => 'Keripik Kentang',
            'harga_produk' => 8000,
            'diskon' => 10,     // Diskon 10%
            'harga' => 7200,    // 8000 - (8000 * 10/100)
            'stok' => 25
        ]);

        \App\Models\Stok::create([
            'produk_id' => 1,
            'nama_suplier' => 'Suplier 1',
            'jumlah' => 100,
            'tanggal' => '2024-07-28',
        ]);

        \App\Models\Penjualan::create([
            'user_id' => 1,
            'pelanggan_id' => 1,
            'nomor_transaksi' => date('Ymd') . '0001',
            'tanggal' => date('Y-m-d H:i:s'),
            'subtotal' => 8500,
            'pajak' => 850,
            'total' => 9350,
            'tunai' => 10000,
            'kembalian' => 650
        ]);

        \App\Models\Penjualan::create([
            'user_id' => 2,
            'pelanggan_id' => 2,
            'nomor_transaksi' => date('Ymd') . '0002',
            'tanggal' => date('Y-m-d H:i:s'),
            'subtotal' => 13500,
            'pajak' => 1350,
            'total' => 14850,
            'tunai' => 20000,
            'kembalian' => 5150
        ]);

        \App\Models\DetilPenjualan::create([
            'penjualan_id' => 1,
            'produk_id' => 1,
            'jumlah' => 1,
            'harga_produk' => 5000,
            'subtotal' => 5000,
        ]);

        \App\Models\DetilPenjualan::create([
            'penjualan_id' => 1,
            'produk_id' => 2,
            'jumlah' => 1,
            'harga_produk' => 3500,
            'subtotal' => 3500,
        ]);

        \App\Models\DetilPenjualan::create([
            'penjualan_id' => 2,
            'produk_id' => 1,
            'jumlah' => 2,          
            'harga_produk' => 5000,
            'subtotal' => 10000,
        ]);

        \App\Models\DetilPenjualan::create([
            'penjualan_id' => 2,
            'produk_id' => 2,
            'jumlah' => 1,
            'harga_produk' => 3500,
            'subtotal' => 3500,
        ]);
    }
}