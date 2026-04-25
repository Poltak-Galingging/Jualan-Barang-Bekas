<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@jbb.com'],
            [
                'nama' => 'Admin Jual Barang Bekas',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'no_hp' => '08123456789',
                'alamat' => 'Kantor Admin',
                'is_admin' => true,
            ]
        );
    }
}
