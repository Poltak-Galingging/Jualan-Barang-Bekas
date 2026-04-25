<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total_users' => User::count(),
            'total_products' => Produk::count(),
            'total_transactions' => Transaksi::count(),
            'total_revenue' => Transaksi::where('status_transaksi', 'dibayar')->sum('harga_final'),
        ];
        
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'stats' => $stats
            ]);
        }
        
        return view('admin.dashboard', compact('stats'));
    }

    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function products()
    {
        $products = Produk::with(['user', 'photos'])->latest()->get();
        return view('admin.products', compact('products'));
    }

    public function transactions(Request $request)
    {
        $transactions = Transaksi::with(['buyer', 'seller', 'product', 'payment'])->latest()->get();
        
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'transactions' => $transactions
            ]);
        }
        
        return view('admin.transactions', compact('transactions'));
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }
        
        try {
            // Hapus semua transaksi dimana user ini sebagai pembeli atau penjual
            Transaksi::where('pembeli_id', $user->id)
                ->orWhere('penjual_id', $user->id)
                ->delete();

            // Hapus produk beserta foto
            $produks = Produk::where('user_id', $user->id)->get();
            foreach ($produks as $produk) {
                // Hapus foto fisik di storage
                foreach ($produk->photos as $photo) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($photo->url_foto);
                }
                $produk->delete(); // Ini otomatis men-cascade DB record foto_produks
            }

            // Hapus usernya
            $user->delete();
            return back()->with('success', 'User dan seluruh data terkait berhasil dihapus paksa.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }

    public function deleteProduct(Produk $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
