@extends('layouts.admin')

@section('content')
<div class="mb-10 text-slate-800">
    <h1 class="text-3xl font-extrabold">Transactions</h1>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left text-slate-600">
        <thead class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-wider">
            <tr>
                <th class="px-6 py-4">Order ID</th>
                <th class="px-6 py-4">Produk</th>
                <th class="px-6 py-4">Pembeli</th>
                <th class="px-6 py-4">Amount</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Waktu</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($transactions as $trx)
            <tr class="hover:bg-slate-50 transition-colors text-sm">
                <td class="px-6 py-4 font-mono text-xs">{{ $trx->payment->midtrans_order_id ?? '-' }}</td>
                <td class="px-6 py-4 text-slate-800 font-medium">{{ $trx->product->nama_produk ?? 'N/A' }}</td>
                <td class="px-6 py-4">{{ $trx->buyer->nama ?? 'Unknown' }}</td>
                <td class="px-6 py-4">Rp {{ number_format($trx->harga_final, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 
                        @if($trx->status_transaksi == 'dibayar') bg-green-50 text-green-600
                        @elseif($trx->status_transaksi == 'pending') bg-yellow-50 text-yellow-600
                        @else bg-red-50 text-red-600 @endif 
                        rounded-md text-xs font-bold uppercase">
                        {{ $trx->status_transaksi }}
                    </span>
                </td>
                <td class="px-6 py-4 text-xs">{{ $trx->created_at->format('d M Y, H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
