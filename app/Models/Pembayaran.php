<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'transaksi_id', 'metode_pembayaran', 'jumlah_bayar', 'status_pembayaran',
        'midtrans_order_id', 'midtrans_transaction_id', 'waktu_pembayaran'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }
}
