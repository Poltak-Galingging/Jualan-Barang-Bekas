<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - dealmarket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 min-h-screen text-slate-300 p-6 flex flex-col fixed h-full">
        <div class="flex items-center gap-3 mb-10">
            <svg viewBox="0 0 100 100" class="w-8 h-8 flex-shrink-0" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="70" cy="25" r="12" fill="#fff" />
                <circle cx="30" cy="40" r="12" fill="#fff" />
                <path d="M 70 45 V 60 C 70 80, 50 85, 45 80" stroke="#fff" stroke-width="16" stroke-linecap="round" />
                <path d="M 50 84 C 35 80, 30 65, 30 55" stroke="#2dd4bf" stroke-width="16" stroke-linecap="round" />
            </svg>
            <span class="text-xl font-bold tracking-tight text-white truncate">deal<span class="text-teal-400">market</span></span>
        </div>
        
        <nav class="space-y-4 flex-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.users') ? 'bg-blue-600 text-white' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Manage Users
            </a>
            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.products') ? 'bg-blue-600 text-white' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Manage Products
            </a>
            <a href="{{ route('admin.transactions') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.transactions') ? 'bg-blue-600 text-white' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Transactions
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left flex items-center gap-3 p-3 rounded-xl hover:bg-red-500 hover:text-white transition-all text-red-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
