<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Aktivasi Produk</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Aplikasi Harwat Sarpras belum diaktifkan.</p>
    </div>

    @if(session('error'))
    <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 border border-rose-100 dark:border-rose-800 rounded-2xl flex items-center gap-3">
        <i class="fa-solid fa-circle-exclamation text-lg"></i>
        <p class="text-xs font-bold">{{ session('error') }}</p>
    </div>
    @endif

    <form method="POST" action="{{ route('license.store') }}" class="space-y-6">
        @csrf

        <div class="space-y-2">
            <label class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">Kunci Lisensi (License Key)</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-key text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                </div>
                <input type="text" name="license_key" required autofocus
                    class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white uppercase placeholder:normal-case"
                    placeholder="XXXXX-XXXXX-XXXXX-XXXXX">
            </div>
            <p class="text-[10px] text-slate-400 ml-1 mt-2">Hubungi administrator atau pengembang untuk mendapatkan kunci lisensi Anda.</p>
        </div>

        <button type="submit" class="w-full py-4 px-6 bg-primary-600 hover:bg-primary-700 text-white font-black rounded-2xl shadow-xl shadow-primary-600/30 transform hover:-translate-y-0.5 transition-all duration-200">
            Aktifkan Sekarang <i class="fa-solid fa-bolt-lightning ml-2"></i>
        </button>
    </form>

    <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 text-center">
        <p class="text-xs font-bold text-slate-400 italic">Harwat Sarpras Ecosystem v1.0.4</p>
    </div>
</x-guest-layout>
