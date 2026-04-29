@extends('layouts.app')

@section('title', 'Lapor Masalah')
@section('header_title', 'Tiket Pusat Bantuan Baru')
@section('header_subtitle', 'Laporkan kerusakan atau kebutuhan perawatan aset dengan detail.')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-xl p-8 sm:p-12 animate-fade-in">
        <form action="{{ route('requests.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Requester Name -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Nama Lengkap Pelapor</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-user text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="text" name="requester_name" value="{{ old('requester_name', auth()->user()->name) }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="Nama Anda">
                    </div>
                </div>

                <!-- Department -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Unit / Departemen</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-building-user text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="text" name="department" value="{{ old('department') }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="Contoh: IT, Keuangan, Sarpras">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Asset Link -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Hubungkan ke Aset (Opsional)</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-boxes-stacked text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <select name="asset_id" 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white appearance-none cursor-pointer">
                            <option value="">-- Umum / Masalah Non-Aset --</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}">{{ $asset->code }} - {{ $asset->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Priority -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Prioritas Tiket</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-triangle-exclamation text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <select name="priority" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white appearance-none cursor-pointer">
                            <option value="low">Low (Pemeliharaan)</option>
                            <option value="medium">Medium (Butuh Perbaikan)</option>
                            <option value="high">High (Mendesak / Rusak)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Deskripsi Masalah</label>
                <textarea name="issue_description" rows="5" required 
                    class="block w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white resize-none"
                    placeholder="Jelaskan masalah secara detail. Apa yang terjadi? Kapan mulainya?"></textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="flex-1 py-4 px-8 bg-primary-600 hover:bg-primary-700 text-white font-black rounded-2xl shadow-xl shadow-primary-600/30 transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Tiket Bantuan
                </button>
                <a href="{{ route('requests.index') }}" class="py-4 px-8 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold rounded-2xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
