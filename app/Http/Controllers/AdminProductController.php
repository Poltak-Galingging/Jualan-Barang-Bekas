<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\FotoProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Produk::with(['user', 'photos'])->latest()->get();
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json(['status' => 'success', 'data' => $products]);
        }
        return view('admin.products', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kondisi' => 'required|in:baru,bekas_bagus,bekas_kurang',
            'nama_penjual' => 'required|string|max:255',
            'no_telp_penjual' => 'required|string|max:20',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $produk = Produk::create([
            'user_id' => Auth::id(),
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kondisi' => $request->kondisi,
            'nama_penjual' => $request->nama_penjual,
            'no_telp_penjual' => $request->no_telp_penjual,
            'status' => 'tersedia',
            'waktu_post' => now(),
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('produk_photos', 'public');
                FotoProduk::create([
                    'produk_id' => $produk->id,
                    'url_foto' => $path,
                ]);
            }
        }

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json(['status' => 'success', 'message' => 'Produk berhasil ditambahkan.', 'data' => $produk], 201);
        }

        return redirect()->route('produks.index')->with('success', 'Produk berhasil ditambahkan dan langsung tampil di halaman awal!');
    }

    public function edit(Request $request, Produk $product)
    {
        if ($request->wantsJson() || $request->is('api/*')) {
            $product->load('photos');
            return response()->json(['status' => 'success', 'data' => $product]);
        }
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Produk $product)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kondisi' => 'required|in:baru,bekas_bagus,bekas_kurang',
            'status' => 'required|in:tersedia,terjual',
            'nama_penjual' => 'required|string|max:255',
            'no_telp_penjual' => 'required|string|max:20',
        ]);

        $product->update($request->only(['nama_produk', 'deskripsi', 'harga', 'kondisi', 'status', 'nama_penjual', 'no_telp_penjual']));

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('produk_photos', 'public');
                FotoProduk::create([
                    'produk_id' => $product->id,
                    'url_foto' => $path,
                ]);
            }
        }

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json(['status' => 'success', 'message' => 'Produk berhasil diperbarui.', 'data' => $product]);
        }

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Produk $product)
    {
        try {
            // Load photos into memory before deleting product
            $photos = $product->photos;
            
            // Delete product first. This cascades foto_produks in DB, or throws exception if transaksis exist
            $product->delete();

            // If we reach here, product DB deletion succeeded. Now we can safely delete physical files.
            foreach ($photos as $photo) {
                Storage::disk('public')->delete($photo->url_foto);
            }

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json(['status' => 'success', 'message' => 'Produk berhasil dihapus.']);
            }

            return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == '23000') {
                if ($request->wantsJson() || $request->is('api/*')) {
                    return response()->json(['status' => 'error', 'message' => 'Produk tidak bisa dihapus karena memiliki riwayat transaksi.'], 400);
                }
                return redirect()->route('admin.products')->with('error', 'Produk tidak bisa dihapus karena sudah memiliki riwayat transaksi terjual/dibeli.');
            }
            throw $e;
        }
    }
}
