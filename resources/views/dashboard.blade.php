@extends('layouts.app')

@section('title', 'Ringkasan Dashboard')
@section('header_title', 'Ringkasan Dashboard')
@section('header_subtitle', 'Pantau kondisi sarana dan prasarana dalam satu layar.')

@section('content')
    <!-- Stats Section -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat Item -->
        <div class="group p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-sm hover:shadow-xl hover:shadow-primary-500/10 transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-2xl bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400">
                    <i class="fa-solid fa-boxes-stacked text-xl"></i>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 rounded-full">+12%</span>
            </div>
            <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ $totalAssets }}</h3>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Aset Terdaftar</p>
        </div>

        <div class="group p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-sm hover:shadow-xl hover:shadow-yellow-500/10 transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-2xl bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400">
                    <i class="fa-solid fa-screwdriver-wrench text-xl"></i>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold text-yellow-600 bg-yellow-50 dark:bg-yellow-900/20 rounded-full">Aktif</span>
            </div>
            <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ $activeMaintenance }}</h3>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Sedang Pemeliharaan</p>
        </div>

        <div class="group p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-sm hover:shadow-xl hover:shadow-rose-500/10 transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-2xl bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400">
                    <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold text-rose-600 bg-rose-50 dark:bg-rose-900/20 rounded-full">Urgent</span>
            </div>
            <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ $brokenAssets }}</h3>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Aset Kondisi Rusak</p>
        </div>

        <div class="group p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-sm hover:shadow-xl hover:shadow-emerald-500/10 transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400">
                    <i class="fa-solid fa-shield-check text-xl"></i>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 rounded-full">Optimal</span>
            </div>
            <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ $totalAssets > 0 ? round((($totalAssets - $brokenAssets) / $totalAssets) * 100) : 100 }}%</h3>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Tingkat Kelayakan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Categories -->
        <div class="xl:col-span-1 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Kategori Utama</h3>
                <a href="{{ route('assets.index') }}" class="text-sm font-semibold text-primary-600 dark:text-primary-400 hover:underline">Lihat Semua</a>
            </div>
            
            <div class="grid grid-cols-1 gap-4">
                @foreach($categories as $category)
                <a href="{{ route('assets.index', ['category' => $category->category]) }}" class="group flex items-center gap-4 p-4 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl hover:border-primary-500 dark:hover:border-primary-400 transition-all duration-300">
                    <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 group-hover:bg-primary-600 group-hover:text-white transition-colors">
                        @if(Str::contains($category->category, ['AC', 'Elektronik']))
                            <i class="fa-solid fa-bolt"></i>
                        @elseif(Str::contains($category->category, ['Gedung', 'Bangunan']))
                            <i class="fa-solid fa-building"></i>
                        @else
                            <i class="fa-solid fa-box-open"></i>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 dark:text-white">{{ $category->category }}</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $category->total }} Unit Aset</p>
                    </div>
                    <i class="fa-solid fa-chevron-right ml-auto text-slate-300 dark:text-slate-700 group-hover:text-primary-500 transition-colors"></i>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="xl:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Aktivitas Terbaru</h3>
                <button class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors"><i class="fa-solid fa-ellipsis"></i></button>
            </div>

            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl overflow-hidden shadow-sm">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Nama Aset</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Teknisi</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($recentActivities as $log)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-800 dark:text-white">{{ $log->asset->name }}</p>
                                <p class="text-xs text-slate-500">{{ $log->asset->code }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-600 flex items-center justify-center text-[10px] font-bold">
                                        {{ substr($log->technician_name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-slate-600 dark:text-slate-300">{{ $log->technician_name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400">
                                    Selesai
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-slate-500 italic">Belum ada aktivitas terbaru.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
