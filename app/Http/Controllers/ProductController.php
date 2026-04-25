<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Produk::with('photos')->latest()->get();
        return view('products.index', compact('products'));
    }

    public function show(Produk $produk)
    {
        $produk->load('photos');
        return view('products.show', compact('produk'));
    }
}
