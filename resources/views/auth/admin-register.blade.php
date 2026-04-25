<x-guest-layout>
<div class="space-y-8">
    <div class="text-center">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase italic">Admin Portal</h2>
        <p class="text-slate-500 font-medium mt-1">Create an administrative account</p>
    </div>

    <form method="POST" action="{{ route('admin.register') }}" class="space-y-4 text-left">
        @csrf

        <!-- Email Address -->
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1.5 ml-1">Admin Email</label>
            <input id="email" 
                   class="w-full px-5 py-3 bg-slate-50 border-0 ring-1 ring-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all outline-none" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   placeholder="admin@example.com"
                   required>
            <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1" />
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1.5 ml-1">Password</label>
            <input id="password" 
                   class="w-full px-5 py-3 bg-slate-50 border-0 ring-1 ring-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all outline-none" 
                   type="password" 
                   name="password" 
                   placeholder="••••••••"
                   required>
            <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1.5 ml-1">Confirm Password</label>
            <input id="password_confirmation" 
                   class="w-full px-5 py-3 bg-slate-50 border-0 ring-1 ring-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all outline-none" 
                   type="password" 
                   name="password_confirmation" 
                   placeholder="••••••••"
                   required>
        </div>

        <!-- Admin Secret Key -->
        <div class="pt-2 border-t border-slate-100 mt-6">
            <label class="block text-sm font-bold text-red-600 mb-1.5 ml-1">Secret Admin Key</label>
            <input id="admin_secret" 
                   class="w-full px-5 py-3 bg-red-50 border-0 ring-1 ring-red-200 rounded-2xl focus:ring-2 focus:ring-red-600 focus:bg-white transition-all outline-none font-mono" 
                   type="password" 
                   name="admin_secret" 
                   placeholder="Enter Secret Key"
                   required>
            <x-input-error :messages="$errors->get('admin_secret')" class="mt-1 ml-1" />
            <p class="text-[10px] text-slate-400 mt-2 ml-1 italic">*Required for administrative identity verification.</p>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-indigo-200 uppercase tracking-widest text-sm">
                Register as Admin
            </button>
        </div>
    </form>
</div>
</x-guest-layout>
