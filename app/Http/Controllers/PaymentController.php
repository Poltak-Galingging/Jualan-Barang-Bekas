<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function checkout(Request $request, Produk $produk)
    {
        if ($produk->status === 'terjual') {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json(['status' => 'error', 'message' => 'Produk sudah terjual.'], 400);
            }
            return redirect()->back()->with('error', 'Produk sudah terjual.');
        }

        $transaksi = Transaksi::create([
            'produk_id' => $produk->id,
            'pembeli_id' => Auth::id() ?? 1, // Fallback for testing
            'penjual_id' => $produk->user_id,
            'harga_final' => $produk->harga,
            'status_transaksi' => 'pending',
            'alamat' => $request->alamat,
        ]);

        $orderId = 'TRX-' . $transaksi->id . '-' . time();
        
        $pembayaran = Pembayaran::create([
            'transaksi_id' => $transaksi->id,
            'jumlah_bayar' => $transaksi->harga_final,
            'status_pembayaran' => 'pending',
            'midtrans_order_id' => $orderId,
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $transaksi->harga_final,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->nama ?? 'Pembeli',
                'email' => Auth::user()->email ?? 'customer@example.com',
            ],
            'item_details' => [
                [
                    'id' => $produk->id,
                    'price' => (int) $produk->harga,
                    'quantity' => 1,
                    'name' => $produk->nama_produk,
                ]
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'success',
                    'snap_token' => $snapToken,
                    'transaction' => $transaksi,
                    'product' => $produk
                ]);
            }
            
            return view('payment.checkout', compact('snapToken', 'transaksi', 'produk'));
        } catch (\Exception $e) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function callback(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
        
        if ($hashed == $request->signature_key) {
            $pembayaran = Pembayaran::where('midtrans_order_id', $request->order_id)->first();
            if ($pembayaran) {
                $status = 'pending';
                if ($request->transaction_status == 'settlement' || $request->transaction_status == 'capture') {
                    $status = 'settlement';
                    $pembayaran->transaksi->update(['status_transaksi' => 'dibayar']);
                    $pembayaran->transaksi->product->update([
                        'status' => 'terjual',
                        'waktu_terjual' => now(),
                    ]);
                } elseif ($request->transaction_status == 'pending') {
                    $status = 'pending';
                } elseif (in_array($request->transaction_status, ['deny', 'expire', 'cancel'])) {
                    $status = $request->transaction_status;
                    $pembayaran->transaksi->update(['status_transaksi' => 'batal']);
                }

                $pembayaran->update([
                    'status_pembayaran' => $status,
                    'midtrans_transaction_id' => $request->transaction_id,
                    'metode_pembayaran' => $request->payment_type,
                    'waktu_pembayaran' => $request->settlement_time ?? now(),
                ]);
            }
        }

        return response()->json(['status' => 'success']);
    }

    public function success(Request $request)
    {
        // Fallback for local testing without Ngrok (Midtrans webhook bypass)
        if ($request->has('order_id') && $request->has('transaction_status')) {
            $pembayaran = Pembayaran::query()->with(['transaksi.product'])->where('midtrans_order_id', $request->order_id)->first();
            if ($pembayaran && $pembayaran->status_pembayaran === 'pending') {
                if (in_array($request->transaction_status, ['settlement', 'capture'])) {
                    $pembayaran->transaksi->update(['status_transaksi' => 'dibayar']);
                    $pembayaran->transaksi->product->update([
                        'status' => 'terjual',
                        'waktu_terjual' => now(),
                    ]);
                    $pembayaran->update([
                        'status_pembayaran' => 'settlement',
                        'waktu_pembayaran' => now(),
                    ]);
                }
            }
        }

        return view('payment.success');
    }
}
