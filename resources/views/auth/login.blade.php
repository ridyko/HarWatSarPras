<x-guest-layout>
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div class="space-y-2">
            <label for="email" class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">Alamat Email</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-envelope text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                </div>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 dark:focus:border-primary-600 focus:bg-white dark:focus:bg-slate-900 text-slate-900 dark:text-white rounded-2xl outline-none transition-all duration-200 placeholder:text-slate-400"
                    placeholder="nama@perusahaan.com">
            </div>
            @error('email')
                <p class="text-xs font-bold text-rose-500 mt-1 ml-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2">
            <label for="password" class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">Kata Sandi</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-lock text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                </div>
                <input type="password" name="password" id="password" required
                    class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 dark:focus:border-primary-600 focus:bg-white dark:focus:bg-slate-900 text-slate-900 dark:text-white rounded-2xl outline-none transition-all duration-200 placeholder:text-slate-400"
                    placeholder="••••••••">
            </div>
            @error('password')
                <p class="text-xs font-bold text-rose-500 mt-1 ml-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between py-1">
            <label class="flex items-center gap-2 cursor-pointer group">
                <input type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-2 border-slate-200 dark:border-slate-700 text-primary-600 focus:ring-primary-500 transition-all cursor-pointer">
                <span class="text-sm font-bold text-slate-500 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-slate-200 transition-colors">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <button type="submit" class="w-full py-4 px-6 bg-primary-600 hover:bg-primary-700 text-white font-black rounded-2xl shadow-xl shadow-primary-600/30 hover:shadow-primary-600/40 transform hover:-translate-y-0.5 transition-all duration-200">
            Masuk Sekarang <i class="fa-solid fa-arrow-right-long ml-2"></i>
        </button>
    </form>
    
    <!-- Demo Footer -->
    <div class="mt-10 pt-8 border-t border-slate-100 dark:border-slate-800">
        <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 text-center">
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Akses Demo</p>
            <p class="text-xs font-bold text-slate-600 dark:text-slate-300 italic">admin@harwat.com / password</p>
        </div>
    </div>
</x-guest-layout>
