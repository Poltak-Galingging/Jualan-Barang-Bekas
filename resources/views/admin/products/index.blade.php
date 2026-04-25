<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Products - dealmarket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        .sidebar {
            width: 280px;
            background: #0f172a;
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex">
    <!-- Sidebar -->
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

    <!-- Main Content -->
    <main class="flex-grow p-8">
        <header class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-bold text-slate-800">Manajemen Produk</h2>
            <a href="{{ route('admin.products.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/20">
                + Tambah Produk
            </a>
        </header>

        @if(session('success'))
            <div class="mb-8 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 p-4 bg-red-100 border border-red-200 text-red-700 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-slate-600">Produk</th>
                        <th class="px-6 py-4 font-semibold text-slate-600">Harga</th>
                        <th class="px-6 py-4 font-semibold text-slate-600">Kondisi</th>
                        <th class="px-6 py-4 font-semibold text-slate-600">Status</th>
                        <th class="px-6 py-4 font-semibold text-slate-600 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($products as $product)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0">
                                        @if($product->photos->count() > 0)
                                            <img src="{{ Str::startsWith($product->photos->first()->url_foto, 'http') ? $product->photos->first()->url_foto : asset('storage/' . $product->photos->first()->url_foto) }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $product->nama_produk }}</p>
                                        <p class="text-xs text-slate-400">Oleh: {{ $product->user->name ?? 'Admin' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-md bg-blue-50 text-blue-600 border border-blue-100">
                                    {{ ucfirst(str_replace('_', ' ', $product->kondisi)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-md {{ $product->status === 'tersedia' ? 'bg-green-50 text-green-600 border border-green-100' : 'bg-red-50 text-red-600 border border-red-100' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm">Edit</a>
                                <form action="{{ route('admin.products.delete', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold text-sm" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
