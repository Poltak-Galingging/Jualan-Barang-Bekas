<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\FotoProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $produks = Produk::query()
            ->with('photos')
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 1 ELSE 2 END")
            ->latest()
            ->get();
        
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'data' => $produks
            ]);
        }
        
        return view('produks.index', compact('produks'));
    }

    public function create()
    {
        return view('produks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kondisi' => 'required|in:baru,bekas_bagus,bekas_kurang',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $produk = Produk::create([
            'user_id' => Auth::id() ?? 1, // Fallback to 1 for testing if not auth
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kondisi' => $request->kondisi,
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

        return redirect()->route('produks.index')->with('success', 'Produk berhasil diposting!');
    }

    public function show(Request $request, Produk $produk)
    {
        $produk->load(['photos', 'user']);
        
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'data' => $produk
            ]);
        }
        
        return view('produks.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        return view('produks.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        // Simple update for now
        $produk->update($request->only(['nama_produk', 'deskripsi', 'harga']));
        return redirect()->route('produks.show', $produk)->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk)
    {
        try {
            // Load photos into memory before deleting product
            $photos = $produk->photos;
            
            // Delete product first. This cascades foto_produks in DB, or throws exception if transaksis exist
            $produk->delete();

            // If we reach here, product DB deletion succeeded. Now we can safely delete physical files.
            foreach ($photos as $photo) {
                Storage::disk('public')->delete($photo->url_foto);
            }
            
            return redirect()->route('produks.index')->with('success', 'Produk berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == '23000') {
                return redirect()->route('produks.index')->with('error', 'Produk tidak bisa dihapus karena sudah memiliki riwayat transaksi terjual/dibeli.');
            }
            throw $e;
        }
    }
}
