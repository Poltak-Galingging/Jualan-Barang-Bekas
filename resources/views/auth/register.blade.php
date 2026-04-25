<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Buat Akun Baru</h2>
        <p class="text-slate-400 mt-1">Mulai jual-beli barang bekas dengan mudah.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label class="block text-sm font-bold text-slate-300 mb-1.5 ml-1">Email</label>
            <input id="email" 
                   class="w-full px-5 py-3.5 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   placeholder="email@example.com"
                   required>
            <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1" />
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-bold text-slate-300 mb-1.5 ml-1">Password</label>
            <input id="password" 
                   class="w-full px-5 py-3.5 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none" 
                   type="password" 
                   name="password" 
                   placeholder="••••••••"
                   required>
            <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-sm font-bold text-slate-300 mb-1.5 ml-1">Konfirmasi Password</label>
            <input id="password_confirmation" 
                   class="w-full px-5 py-3.5 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none" 
                   type="password" 
                   name="password_confirmation" 
                   placeholder="••••••••"
                   required>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 ml-1" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-4 rounded-xl font-bold text-white shadow-lg shadow-indigo-500/20" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); transition: all 0.3s ease;" onmouseover="this.style.filter='brightness(1.1)'; this.style.transform='scale(1.02)';" onmouseout="this.style.filter='brightness(1)'; this.style.transform='scale(1)';">
                Daftar Sekarang
            </button>
        </div>

        <div class="text-center mt-6">
            <p class="text-sm text-slate-400 font-medium">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-indigo-400 font-bold hover:underline">Masuk</a>
            </p>
        </div>
    </form>
</x-guest-layout>
