<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'user_id', 'nama_produk', 'deskripsi', 'harga', 'status', 'waktu_post', 'waktu_terjual', 'kondisi', 'nama_penjual', 'no_telp_penjual'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(FotoProduk::class);
    }

    public function transaksi()
    {
        return $this->hasOne(Transaksi::class);
    }
}
