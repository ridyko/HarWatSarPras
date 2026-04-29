@extends('layouts.app')

@section('title', 'Inventaris Aset')
@section('header_title', 'Inventaris Aset')
@section('header_subtitle', 'Database terpusat untuk semua sarana dan prasarana.')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Master Data Aset</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400">Total {{ $assets->count() }} aset terverifikasi dalam database.</p>
        </div>
        @if(auth()->user()->role == 'super_admin' || auth()->user()->role == 'manager')
        <a href="{{ route('assets.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl transition-all shadow-lg shadow-primary-600/20">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Daftarkan Aset Baru</span>
        </a>
        @endif
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2rem] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Informasi Aset</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Kategori & Lokasi</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status Kelayakan</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-right">Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($assets as $asset)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-primary-600">
                                    <i class="fa-solid fa-barcode text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-base font-extrabold text-slate-800 dark:text-white">{{ $asset->name }}</p>
                                    <p class="text-xs font-medium text-slate-500">{{ $asset->code }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $asset->category }}</p>
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <i class="fa-solid fa-location-dot"></i> {{ $asset->location }}
                            </p>
                        </td>
                        <td class="px-8 py-6">
                            @if($asset->status == 'broken')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 dark:bg-rose-900/20 text-rose-700 dark:text-rose-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span> Rusak Berat
                                </span>
                            @elseif($asset->status == 'maintenance')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-600 animate-pulse"></span> Perawatan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Kondisi Baik
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end items-center gap-2">
                                <a href="{{ route('assets.show', $asset->id) }}" class="p-2.5 text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all" title="Lihat Detail">
                                    <i class="fa-solid fa-qrcode text-lg"></i>
                                </a>
                                @if(auth()->user()->role == 'super_admin' || auth()->user()->role == 'manager')
                                <a href="{{ route('assets.edit', $asset->id) }}" class="p-2.5 text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-xl transition-all" title="Edit Data">
                                    <i class="fa-solid fa-pen-to-square text-lg"></i>
                                </a>
                                <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus aset ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-all" title="Hapus Aset">
                                        <i class="fa-solid fa-trash-can text-lg"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center gap-3 opacity-30">
                                <i class="fa-solid fa-folder-open text-6xl"></i>
                                <p class="text-xl font-bold">Aset tidak ditemukan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
