<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin dealmarket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', sans-serif; }
        .sidebar { width: 280px; background: #0f172a; min-height: 100vh; }
    </style>
</head>
<body class="flex">
    <aside class="sidebar text-slate-400 p-6 hidden md:block">
        <div class="flex items-center gap-3 mb-10">
            <svg viewBox="0 0 100 100" class="w-8 h-8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="70" cy="25" r="12" fill="#fff" />
                <circle cx="30" cy="40" r="12" fill="#fff" />
                <path d="M 70 45 V 60 C 70 80, 50 85, 45 80" stroke="#fff" stroke-width="16" stroke-linecap="round" />
                <path d="M 50 84 C 35 80, 30 65, 30 55" stroke="#2dd4bf" stroke-width="16" stroke-linecap="round" />
            </svg>
            <h1 class="text-2xl font-bold text-white tracking-tight">deal<span class="text-teal-400">market</span></h1>
        </div>
        <nav class="space-y-4">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-white/5 rounded-lg transition">Dashboard</a>
            <a href="{{ route('admin.products') }}" class="block px-4 py-2 bg-indigo-600 text-white rounded-lg transition">Products</a>
            <a href="{{ route('admin.users') }}" class="block px-4 py-2 hover:bg-white/5 rounded-lg transition">Users</a>
            <a href="{{ route('admin.transactions') }}" class="block px-4 py-2 hover:bg-white/5 rounded-lg transition">Transactions</a>
        </nav>
    </aside>

    <main class="flex-grow p-8 max-w-4xl">
        <header class="mb-10">
            <a href="{{ route('admin.products') }}" class="text-indigo-600 hover:underline mb-4 inline-block">&larr; Kembali ke Daftar</a>
            <h2 class="text-3xl font-bold text-slate-800">Edit Produk: {{ $product->nama_produk }}</h2>
        </header>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-6">
            @csrf
            
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan pada input:</h3>
                            <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Penjual</label>
                    <input type="text" name="nama_penjual" value="{{ $product->nama_penjual }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">No. Telepon Penjual</label>
                    <input type="text" name="no_telp_penjual" value="{{ $product->no_telp_penjual }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Harga (RP)</label>
                    <input type="number" name="harga" value="{{ (int)$product->harga }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kondisi</label>
                    <select name="kondisi" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                        <option value="baru" {{ $product->kondisi === 'baru' ? 'selected' : '' }}>Baru</option>
                        <option value="bekas_bagus" {{ $product->kondisi === 'bekas_bagus' ? 'selected' : '' }}>Bekas (Bagus)</option>
                        <option value="bekas_kurang" {{ $product->kondisi === 'bekas_kurang' ? 'selected' : '' }}>Bekas (Kurang)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                <select name="status" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                    <option value="tersedia" {{ $product->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terjual" {{ $product->status === 'terjual' ? 'selected' : '' }}>Terjual</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" required rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">{{ $product->deskripsi }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Tambah Foto (Opsional)</label>
                <input type="file" name="photos[]" multiple class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                <p class="mt-2 text-xs text-slate-400">Foto lama akan tetap dipertahankan.</p>
            </div>

            <button type="submit" class="w-full py-4 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/20">
                Perbarui Produk
            </button>
        </form>
    </main>
</body>
</html>
