<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'user_id' => 1,
                'nama_produk' => 'Macbook Pro M2',
                'deskripsi' => 'Kondisi mulus banget, jarang pakai. Masih garansi.',
                'harga' => 15000000,
                'status' => 'tersedia',
                'kondisi' => 'bekas_bagus',
            ],
            [
                'user_id' => 1,
                'nama_produk' => 'iPhone 14 Pro',
                'deskripsi' => 'Baterai health 95%, kelengkapan fullset.',
                'harga' => 12000000,
                'status' => 'tersedia',
                'kondisi' => 'bekas_bagus',
            ],
            [
                'user_id' => 1,
                'nama_produk' => 'Sepatu Nike Air Jordan',
                'deskripsi' => 'Baru beli 2 minggu, kegedean. Original.',
                'harga' => 2500000,
                'status' => 'tersedia',
                'kondisi' => 'baru',
            ],
            [
                'user_id' => 1,
                'nama_produk' => 'Monitor Gaming LG',
                'deskripsi' => 'Ada dead pixel sedikit di pojok kanan bawah.',
                'harga' => 1500000,
                'status' => 'tersedia',
                'kondisi' => 'bekas_kurang',
            ],
        ];

        foreach ($products as $p) {
            $produk = \App\Models\Produk::create($p);
            \App\Models\FotoProduk::create([
                'produk_id' => $produk->id,
                'url_foto' => 'https://via.placeholder.com/400x300?text=' . urlencode($p['nama_produk']),
            ]);
        }
    }
}
