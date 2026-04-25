<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dealmarket - Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, #1e1b4b, #030617);
            color: #fff;
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .gradient-text {
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .buy-btn {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            transition: all 0.3s ease;
        }
        .buy-btn:hover {
            filter: brightness(1.1);
            transform: scale(1.02);
        }
    </style>
</head>
<body class="p-6 md:p-12">
    <header class="max-w-7xl mx-auto flex justify-between items-center mb-16">
        <div class="flex items-center gap-4">
            <svg viewBox="0 0 100 100" class="w-12 h-12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="70" cy="25" r="12" fill="#fff" />
                <circle cx="30" cy="40" r="12" fill="#fff" />
                <path d="M 70 45 V 60 C 70 80, 50 85, 45 80" stroke="#fff" stroke-width="16" stroke-linecap="round" />
                <path d="M 50 84 C 35 80, 30 65, 30 55" stroke="#2dd4bf" stroke-width="16" stroke-linecap="round" />
            </svg>
            <div>
                <h1 class="text-4xl font-bold tracking-tight text-white mb-0">deal<span class="text-teal-400">market</span></h1>
                <p class="text-slate-400 mt-2 font-medium">Temukan Penawaran Terbaik Hanya di Sini</p>
            </div>
        </div>
        <div class="flex gap-4">
            @auth
                @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.products') }}" class="glass px-6 py-3 hover:bg-white/5 transition">Admin Panel</a>
                @else
                    <a href="{{ route('dashboard') }}" class="glass px-6 py-3 hover:bg-white/5 transition">Dashboard</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="glass px-6 py-3 bg-red-500/10 hover:bg-red-500/20 text-red-400 transition border-red-500/20">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="glass px-6 py-3 hover:bg-white/5 transition">Login</a>
                <a href="{{ route('register') }}" class="glass px-6 py-3 hover:bg-white/5 transition">Register</a>
            @endauth
        </div>
    </header>

    <main class="max-w-7xl mx-auto">
        @if(session('success'))
            <div class="mb-8 p-4 bg-green-500/10 border border-green-500/20 text-green-400 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($produks as $produk)
                <div class="glass card-hover overflow-hidden flex flex-col">
                    <div class="relative h-64 overflow-hidden bg-slate-900 flex items-center justify-center border-b border-white/10">
                        @if($produk->photos->count() > 0)
                            <img src="{{ Str::startsWith($produk->photos->first()->url_foto, 'http') ? $produk->photos->first()->url_foto : asset('storage/' . $produk->photos->first()->url_foto) }}" 
                                 alt="{{ $produk->nama_produk }}" 
                                 class="w-full h-full object-contain p-2">
                        @else
                            <div class="w-full h-full bg-slate-800 flex items-center justify-center text-slate-500">No Image</div>
                        @endif
                    </div>

                    <div class="p-6 flex flex-col flex-grow">
                        <!-- Badges moved here -->
                        <div class="flex flex-wrap gap-2 mb-3">
                            <span class="px-2.5 py-1 text-[10px] uppercase tracking-wider font-bold rounded border {{ $produk->status === 'tersedia' ? 'bg-green-500/10 text-green-400 border-green-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20' }}">
                                {{ $produk->status }}
                            </span>
                            <span class="px-2.5 py-1 text-[10px] uppercase tracking-wider font-bold rounded border bg-blue-500/10 text-blue-400 border-blue-500/20">
                                @if($produk->kondisi === 'baru') Baru
                                @elseif($produk->kondisi === 'bekas_bagus') Bekas (Bagus)
                                @else Bekas (Kurang) @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-start mb-6">
                            <h2 class="text-xl font-bold text-white truncate mr-2">{{ $produk->nama_produk }}</h2>
                            <p class="text-indigo-400 font-black whitespace-nowrap">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                        </div>

                        <div class="mt-auto">
                            @if($produk->status === 'tersedia')
                                <a href="{{ route('produks.show', $produk) }}" class="block text-center w-full py-4 rounded-xl buy-btn font-bold text-white shadow-lg shadow-indigo-500/20">
                                    Lihat Detail
                                </a>
                            @else
                                <button disabled class="w-full py-4 rounded-xl bg-slate-800 text-slate-500 font-bold cursor-not-allowed">
                                    Sudah Terjual
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>
