@extends('layouts.app')

@section('title', 'Log Analitik')
@section('header_title', 'Log Analitik')
@section('header_subtitle', 'Analisis komprehensif efisiensi operasional dan biaya.')

@section('content')
    <!-- Filter Card -->
    <div class="p-8 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-sm">
        <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Tanggal Mulai</label>
                <input type="date" name="from" value="{{ request('from', now()->startOfMonth()->format('Y-m-d')) }}" 
                    class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Tanggal Selesai</label>
                <input type="date" name="to" value="{{ request('to', now()->format('Y-m-d')) }}" 
                    class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-3.5 px-6 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl shadow-lg shadow-primary-600/20 transition-all">
                    <i class="fa-solid fa-filter mr-2"></i> Terapkan Filter
                </button>
                <button type="button" onclick="window.print()" class="p-3.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-2xl hover:bg-slate-200 transition-all">
                    <i class="fa-solid fa-print text-lg"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 bg-primary-600 rounded-[2rem] text-white shadow-xl shadow-primary-600/20">
            <p class="text-xs font-bold uppercase tracking-widest opacity-80 mb-1">Total Biaya Pemeliharaan</p>
            <h3 class="text-3xl font-black italic">Rp {{ number_format($totalCost, 0, ',', '.') }}</h3>
            <div class="mt-4 pt-4 border-t border-white/10 flex items-center gap-2 text-xs font-medium">
                <i class="fa-solid fa-calendar-check opacity-60"></i>
                <span>Periode: {{ request('from', 'Awal Bulan') }} - {{ request('to', 'Hari Ini') }}</span>
            </div>
        </div>

        @foreach($requestStats as $stat)
        <div class="p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2rem] shadow-sm">
            <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-1">Status: {{ ucfirst($stat->status) }}</p>
            <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ $stat->total }} <span class="text-sm font-bold text-slate-400 uppercase italic ml-1">Tiket</span></h3>
            <div class="mt-4 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                <div class="h-full bg-primary-500" style="width: {{ $stat->total > 0 ? 100 : 0 }}%"></div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Critical Assets -->
        <div class="lg:col-span-1 space-y-6">
            <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tight">Frekuensi Servis Tertinggi</h3>
            <div class="space-y-4">
                @foreach($topAssets as $asset)
                <div class="p-4 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl flex items-center justify-between group hover:border-rose-500 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-900/20 text-rose-600 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $asset->asset->name }}</p>
                            <p class="text-[10px] font-medium text-slate-400">{{ $asset->asset->code }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-black text-rose-600">{{ $asset->total_count }}x</p>
                        <p class="text-[10px] font-bold uppercase tracking-tighter text-slate-400">Dirawat</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Detailed Table -->
        <div class="lg:col-span-2 space-y-6">
            <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tight">Data Historis Lengkap</h3>
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2rem] overflow-hidden shadow-sm">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Aset & Tanggal</th>
                            <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Biaya (IDR)</th>
                            <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Teknisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($allLogs as $log)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $log->asset->name }}</p>
                                <p class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($log->maintenance_date)->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-4 font-bold text-primary-600 dark:text-primary-400 text-sm">
                                Rp {{ number_format($log->cost, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-slate-500">
                                {{ $log->technician_name }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            aside, header, form, button { display: none !important; }
            .lg\:ml-72 { margin-left: 0 !important; }
            main { padding: 0 !important; }
            .bg-white, .dark\:bg-slate-900 { background: white !important; color: black !important; border: 1px solid #ddd !important; box-shadow: none !important; }
            .text-white { color: black !important; }
            .bg-primary-600 { background: #eee !important; border: 1px solid #ddd !important; }
        }
    </style>
@endsection
