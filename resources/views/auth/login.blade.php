<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Selamat Datang Kembali</h2>
        <p class="text-slate-400 mt-1">Silakan masuk ke akun Anda untuk melanjutkan.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label class="block text-sm font-bold text-slate-300 mb-1.5 ml-1">Email</label>
            <input id="email" 
                   class="w-full px-5 py-3.5 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   placeholder="Enter your email"
                   required 
                   autofocus>
            <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-1.5 ml-1">
                <label class="block text-sm font-bold text-slate-300">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition-colors" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input id="password" 
                   class="w-full px-5 py-3.5 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none" 
                   type="password" 
                   name="password" 
                   placeholder="••••••••"
                   required>
            <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center ml-1">
            <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-slate-600 bg-white/5 text-indigo-500 focus:ring-indigo-500" name="remember">
            <span class="ms-2 text-sm text-slate-400 font-medium">Ingat saya</span>
        </div>

        <button type="submit" class="w-full py-4 rounded-xl font-bold text-white shadow-lg shadow-indigo-500/20" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); transition: all 0.3s ease;" onmouseover="this.style.filter='brightness(1.1)'; this.style.transform='scale(1.02)';" onmouseout="this.style.filter='brightness(1)'; this.style.transform='scale(1)';">
            Log in
        </button>

        <div class="text-center mt-6">
            <p class="text-sm text-slate-400 font-medium">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-indigo-400 font-bold hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </form>
</x-guest-layout>
