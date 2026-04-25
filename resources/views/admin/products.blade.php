@extends('layouts.admin')

@section('content')
<div class="mb-10 flex justify-between items-center text-slate-800">
    <h1 class="text-3xl font-extrabold">Manage Products</h1>
    <a href="{{ route('admin.products.create') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
        + Tambah Produk
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-wider">
            <tr>
                <th class="px-6 py-4">Produk</th>
                <th class="px-6 py-4">Penjual</th>
                <th class="px-6 py-4">Harga</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-600">
            @foreach($products as $product)
            <tr class="hover:bg-slate-50 transition-colors text-sm">
                <td class="px-6 py-4 flex items-center gap-3">
                    @if($product->photos->count() > 0)
                        <img src="{{ asset('storage/' . $product->photos->first()->url_foto) }}" class="w-10 h-10 rounded-lg object-cover">
                    @endif
                    <span class="font-medium text-slate-800">{{ $product->nama_produk }}</span>
                </td>
                <td class="px-6 py-4">{{ $product->user->nama ?? 'Unknown' }}</td>
                <td class="px-6 py-4">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 {{ $product->status === 'tersedia' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} rounded-md text-xs font-bold uppercase">
                        {{ $product->status }}
                    </span>
                </td>
                <td class="px-6 py-4 flex gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-400 hover:text-blue-600 font-bold">Edit</a>
                    <form action="{{ route('admin.products.delete', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 font-bold">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
