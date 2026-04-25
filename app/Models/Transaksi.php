<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'produk_id', 'pembeli_id', 'penjual_id', 'harga_final', 'status_transaksi', 'alamat'
    ];

    public function product()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'penjual_id');
    }

    public function payment()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
