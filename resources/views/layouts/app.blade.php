<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dealmarket - Dashboard</title>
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
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
        }
        .gradient-text {
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 glass border-b border-white/10 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="{{ route('produks.index') }}" class="inline-flex items-center gap-2">
                <svg viewBox="0 0 100 100" class="w-8 h-8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="70" cy="25" r="12" fill="#fff" />
                    <circle cx="30" cy="40" r="12" fill="#fff" />
                    <path d="M 70 45 V 60 C 70 80, 50 85, 45 80" stroke="#fff" stroke-width="16" stroke-linecap="round" />
                    <path d="M 50 84 C 35 80, 30 65, 30 55" stroke="#2dd4bf" stroke-width="16" stroke-linecap="round" />
                </svg>
                <span class="text-2xl font-bold tracking-tight text-white">deal<span class="text-teal-400">market</span></span>
            </a>
            
            <div class="flex items-center gap-6">
                <a href="{{ route('produks.index') }}" class="text-slate-400 hover:text-white font-medium transition-colors">Telusuri</a>
                
                <div class="h-6 w-px bg-white/20 mx-2"></div>

                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.products') }}" class="text-indigo-400 font-bold hover:text-indigo-300 transition-colors">Admin Panel</a>
                    @endif
                    <div class="flex items-center gap-4">
                        <span class="text-slate-400 text-sm font-medium">Hi, {{ auth()->user()->nama }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="mb-0">
                            @csrf
                            <button type="submit" class="text-slate-400 hover:text-red-400 transition-colors">Logout</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-slate-400 hover:text-white font-medium">Masuk</a>
                    <a href="{{ route('register') }}" class="text-white hover:text-indigo-200 font-bold border-2 border-white/20 px-4 py-1.5 rounded-xl transition-all">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-10 w-full flex-grow">
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 mb-8 rounded-xl font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 mb-8 rounded-xl font-medium">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-white/10 glass py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-6 flex flex-col justify-center items-center gap-2">
            <div class="text-sm font-bold text-white tracking-tight">deal<span class="text-teal-400">market</span></div>
            <div class="text-slate-500 text-xs mt-1">© {{ date('Y') }} dealmarket. All rights reserved.</div>
        </div>
    </footer>
</body>
</html>
