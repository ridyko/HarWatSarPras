@extends('layouts.app')

@section('title', 'Detail Aset: ' . $asset->code)

@section('header_title', 'Detail Inventaris')
@section('header_subtitle', 'Informasi spesifikasi teknis dan riwayat pemeliharaan aset.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-10 animate-fade-in">
    <!-- QR & Basic Info -->
    <div class="lg:col-span-1 space-y-8">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-sm p-8 text-center">
            <div class="inline-block p-6 bg-white border border-slate-100 rounded-[2rem] shadow-inner mb-6">
                {!! QrCode::size(200)->generate(route('assets.show', $asset->id)) !!}
            </div>
            <h2 class="text-2xl font-black text-slate-800 dark:text-white mb-1">{{ $asset->code }}</h2>
            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Digital ID Terverifikasi</p>
            
            <button onclick="window.print()" class="w-full mt-8 py-3.5 px-6 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold rounded-2xl hover:bg-slate-200 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i> Cetak Label Inventaris
            </button>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-sm p-8 space-y-6">
            <h3 class="text-lg font-black text-slate-800 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-list-check text-primary-600"></i> Spesifikasi Teknis
            </h3>
            
            <div class="space-y-4">
                <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama Barang</p>
                    <p class="font-bold text-slate-800 dark:text-white">{{ $asset->name }}</p>
                </div>
                <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Kategori</p>
                    <p class="font-bold text-slate-800 dark:text-white">{{ $asset->category }}</p>
                </div>
                <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Lokasi Sekarang</p>
                    <p class="font-bold text-slate-800 dark:text-white">{{ $asset->location }}</p>
                </div>
                <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal Perolehan</p>
                    <p class="font-bold text-slate-800 dark:text-white">{{ $asset->purchase_date ? \Carbon\Carbon::parse($asset->purchase_date)->format('d F Y') : '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Maintenance Timeline -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-sm p-10">
            <h3 class="text-xl font-black text-slate-800 dark:text-white mb-10 flex items-center gap-3">
                <i class="fa-solid fa-clock-rotate-left text-primary-600"></i> Timeline Pemeliharaan
            </h3>
            
            <div class="relative space-y-10 before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-300 before:to-transparent">
                @forelse($logs as $log)
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-300 group-[.is-active]:bg-primary-600 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                        <i class="fa-solid fa-wrench text-xs"></i>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-6 bg-slate-50 dark:bg-slate-800/50 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center justify-between space-x-2 mb-2">
                            <div class="font-black text-slate-800 dark:text-white">{{ $log->type }}</div>
                            <time class="font-bold text-xs text-primary-600">{{ \Carbon\Carbon::parse($log->maintenance_date)->format('d M, Y') }}</time>
                        </div>
                        <div class="text-slate-500 dark:text-slate-400 text-sm mb-4">{{ $log->description }}</div>
                        <div class="flex items-center gap-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-600 flex items-center justify-center text-[10px] font-bold">
                                    {{ substr($log->technician_name, 0, 1) }}
                                </div>
                                <span class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ $log->technician_name }}</span>
                            </div>
                            <div class="ml-auto text-xs font-black text-emerald-600 italic">Rp {{ number_format($log->cost, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-20 opacity-30">
                    <i class="fa-solid fa-history text-6xl mb-4 block"></i>
                    <p class="text-xl font-bold italic">Belum ada riwayat aktivitas</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    aside, header, button, .icon-btn { display: none !important; }
    .lg\:ml-72 { margin-left: 0 !important; }
    main { padding: 0 !important; }
    .bg-white, .dark\:bg-slate-900 { background: white !important; color: black !important; border: 1px solid #ddd !important; box-shadow: none !important; }
    .text-white { color: black !important; }
}
</style>
@endsection
