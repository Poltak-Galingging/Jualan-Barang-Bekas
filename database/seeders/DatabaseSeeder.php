<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        $admin = \App\Models\User::factory()->create([
            'nama' => 'Admin Dealmarket',
            'email' => 'admin@dealmarket.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'is_admin' => true,
        ]);

        // Regular User
        $user = \App\Models\User::factory()->create([
            'nama' => 'Test User',
            'email' => 'test@example.com',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Test No. 123',
            'is_admin' => false,
        ]);

        $produk = \App\Models\Produk::create([
            'user_id' => $user->id,
            'nama_produk' => 'MacBook Pro M2',
            'deskripsi' => 'MacBook Pro M2 2022, 8/256GB, Space Gray. Like New!',
            'harga' => 18000000,
            'status' => 'tersedia',
            'waktu_post' => now(),
        ]);

        \App\Models\FotoProduk::create([
            'produk_id' => $produk->id,
            'url_foto' => 'produk_photos/dummy.jpg',
        ]);
    }
}
