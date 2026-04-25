@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900">Jual <span class="text-blue-600">Barang Anda</span></h1>
        <p class="text-gray-500">Isi detail barang yang ingin Anda jual.</p>
    </div>

    <form action="{{ route('produks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 bg-white p-10 rounded-3xl shadow-xl shadow-blue-50 border border-gray-50">
        @csrf
        <div class="space-y-2">
            <label class="block text-sm font-bold text-gray-700">Nama Produk</label>
            <input type="text" name="nama_produk" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all" placeholder="Contoh: MacBook Air M2 2022" required>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-gray-700">Harga (Rp)</label>
            <input type="number" name="harga" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all" placeholder="Contoh: 15000000" required>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all" placeholder="Jelaskan kondisi barang, kelengkapan, dll." required></textarea>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-gray-700">Foto Produk (Bisa Pilih Banyak)</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-100 border-dashed rounded-2xl hover:border-blue-300 transition-colors">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    <div class="flex text-sm text-gray-600">
                        <label class="relative cursor-pointer bg-white rounded-md font-bold text-blue-600 hover:text-blue-500 focus-within:outline-none">
                            <span>Upload foto</span>
                            <input type="file" name="photos[]" multiple class="sr-only" required>
                        </label>
                        <p class="pl-1">atau drag and drop</p>
                    </div>
                    <p class="text-xs text-gray-400">PNG, JPG, GIF sampai 2MB per foto</p>
                </div>
            </div>
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full bg-blue-600 text-white px-8 py-5 rounded-2xl font-bold text-lg hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 hover:shadow-blue-300 active:scale-[0.98]">
                Posting Sekarang
            </button>
        </div>
    </form>
</div>
@endsection
