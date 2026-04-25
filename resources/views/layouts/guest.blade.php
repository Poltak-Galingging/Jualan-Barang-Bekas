<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>dealmarket - Auth</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
<body class="flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <!-- Brand/Logo Area -->
        <div class="text-center mb-10">
            <a href="{{ route('produks.index') }}" class="inline-flex items-center gap-3 justify-center">
                <svg viewBox="0 0 100 100" class="w-12 h-12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="70" cy="25" r="12" fill="#fff" />
                    <circle cx="30" cy="40" r="12" fill="#fff" />
                    <path d="M 70 45 V 60 C 70 80, 50 85, 45 80" stroke="#fff" stroke-width="16" stroke-linecap="round" />
                    <path d="M 50 84 C 35 80, 30 65, 30 55" stroke="#2dd4bf" stroke-width="16" stroke-linecap="round" />
                </svg>
                <h1 class="text-4xl font-bold tracking-tight text-white mb-0">deal<span class="text-teal-400">market</span></h1>
            </a>
            <p class="text-slate-400 font-medium mt-4">Platform Jual Beli Premium Anda</p>
        </div>

        <!-- Auth Card -->
        <div class="glass-card p-8 shadow-[0_20px_50px_rgba(0,0,0,0.5)]">
            {{ $slot }}
        </div>

        <!-- Footer Help -->
        <div class="text-center mt-10 text-slate-500 text-sm">
            <p>&copy; {{ date('Y') }} dealmarket. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
