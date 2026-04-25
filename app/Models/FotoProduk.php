<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoProduk extends Model
{
    protected $fillable = ['produk_id', 'url_foto'];

    public function product()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
