@extends('layouts.app')

@section('title', 'Perintah Kerja')
@section('header_title', 'Perintah Kerja')
@section('header_subtitle', 'Manajemen operasional pemeliharaan aset secara real-time.')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Log Pemeliharaan</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400">Total {{ $logs->count() }} aktivitas pemeliharaan tercatat.</p>
        </div>
        @if(in_array(auth()->user()->role, ['super_admin', 'manager', 'teknisi']))
        <a href="{{ route('maintenance.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl transition-all shadow-lg shadow-primary-600/20">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Catat Aktivitas Baru</span>
        </a>
        @endif
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2rem] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-500">Aset Target</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-500">Info Layanan</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-500">Deskripsi</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-500">Biaya (Rp)</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-500 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-primary-50 dark:bg-primary-900/20 text-primary-600 flex items-center justify-center">
                                    <i class="fa-solid fa-toolbox"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-slate-800 dark:text-white">{{ $log->asset->name }}</p>
                                    <p class="text-[10px] font-bold text-slate-400">{{ $log->asset->code }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ $log->technician_name }}</p>
                            <p class="text-[10px] text-slate-500">
                                <i class="fa-solid fa-calendar-day mr-1"></i> {{ \Carbon\Carbon::parse($log->maintenance_date)->format('d M Y') }}
                            </p>
                        </td>
                        <td class="px-8 py-6">
                            <span class="inline-block px-2 py-0.5 mb-1 text-[9px] font-black uppercase bg-primary-100 text-primary-700 dark:bg-primary-900/30 dark:text-primary-400 rounded-md">
                                {{ $log->type }}
                            </span>
                            <p class="text-xs text-slate-500 truncate max-w-[200px]" title="{{ $log->description }}">
                                {{ $log->description }}
                            </p>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-sm font-black text-slate-800 dark:text-white italic">Rp {{ number_format($log->cost, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end items-center gap-2">
                                @if(in_array(auth()->user()->role, ['super_admin', 'manager', 'teknisi']))
                                <a href="{{ route('maintenance.edit', $log->id) }}" class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('maintenance.destroy', $log->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-all">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-slate-400 italic">Belum ada log pemeliharaan yang tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
