@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row gap-8">
    <!-- Dashboard Sidebar -->
    <aside class="w-full md:w-64 space-y-2">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-4 rounded-2xl transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="font-bold">Overview</span>
        </a>
        <a href="{{ route('user.orders') }}" class="flex items-center gap-3 px-6 py-4 rounded-2xl transition-all {{ request()->routeIs('user.orders') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <span class="font-bold">Riwayat Pembelian</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-6 py-4 rounded-2xl text-slate-400 hover:bg-white/5 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="font-bold">Profil</span>
        </a>
    </aside>

    <!-- Dashboard Content -->
    <div class="flex-1 space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="glass-card p-8 rounded-3xl">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-2">Total Pembelian</p>
                <p class="text-4xl font-black text-white">{{ $stats['total_purchases'] }}</p>
            </div>
        </div>

        <div class="glass-card rounded-3xl overflow-hidden">
            <div class="px-8 py-6 border-b border-white/10 flex justify-between items-center">
                <h3 class="font-black text-white uppercase tracking-tight">Pembelian Terbaru</h3>
                <a href="{{ route('user.orders') }}" class="text-indigo-400 text-sm font-bold hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-white/5 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                        <tr>
                            <th class="px-8 py-4">Produk</th>
                            <th class="px-8 py-4">Harga</th>
                            <th class="px-8 py-4">Status</th>
                            <th class="px-8 py-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($recent_purchases as $purchase)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-8 py-6 font-bold text-white">{{ $purchase->product->nama_produk ?? 'N/A' }}</td>
                            <td class="px-8 py-6 text-slate-300">Rp {{ number_format($purchase->harga_final, 0, ',', '.') }}</td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $purchase->status_transaksi == 'dibayar' ? 'bg-green-500/20 text-green-400 border border-green-500/30' : 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30' }}">
                                    {{ $purchase->status_transaksi }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-slate-400 text-sm">{{ $purchase->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-slate-500 italic font-medium">Belum ada riwayat pembelian.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
