<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $stats = [
            'total_purchases' => Transaksi::query()->where('pembeli_id', $user->id)->count(),
        ];
        
        $recent_purchases = Transaksi::query()->with(['product', 'payment'])
            ->where('pembeli_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'stats' => $stats,
                'recent_purchases' => $recent_purchases
            ]);
        }

        return view('user.dashboard', compact('stats', 'recent_purchases'));
    }

    public function myOrders(Request $request)
    {
        $user = Auth::user();
        $purchases = Transaksi::query()->with(['product', 'seller', 'payment'])
            ->where('pembeli_id', $user->id)
            ->latest()
            ->get();

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'purchases' => $purchases
            ]);
        }

        return view('user.orders', compact('purchases'));
    }
}
