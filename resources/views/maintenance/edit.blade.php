@extends('layouts.app')

@section('title', 'Ubah Perintah Kerja')
@section('header_title', 'Perbarui Perintah Kerja')
@section('header_subtitle', 'Perbarui detail aktivitas pemeliharaan aset yang telah dicatat sebelumnya.')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-xl p-8 sm:p-12 animate-fade-in">
        <form action="{{ route('maintenance.update', $maintenance->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Asset Selection -->
            <div class="space-y-2">
                <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Aset Target</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-boxes-stacked text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                    </div>
                    <select name="asset_id" required 
                        class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white appearance-none cursor-pointer">
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}" {{ $maintenance->asset_id == $asset->id ? 'selected' : '' }}>
                                {{ $asset->code }} - {{ $asset->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Technician Name -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Teknisi yang Bertugas</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-user-gear text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="text" name="technician_name" value="{{ old('technician_name', $maintenance->technician_name) }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="Nama Teknisi">
                    </div>
                </div>

                <!-- Date -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Tanggal Layanan</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-calendar-check text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="date" name="maintenance_date" value="{{ old('maintenance_date', $maintenance->maintenance_date) }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Maintenance Type -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Tipe Pemeliharaan</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-wrench text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <select name="type" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white appearance-none cursor-pointer">
                            <option value="Routine" {{ $maintenance->type == 'Routine' ? 'selected' : '' }}>Pengecekan Rutin</option>
                            <option value="Emergency" {{ $maintenance->type == 'Emergency' ? 'selected' : '' }}>Perbaikan Darurat</option>
                            <option value="Repair" {{ $maintenance->type == 'Repair' ? 'selected' : '' }}>Penggantian Komponen</option>
                            <option value="Installation" {{ $maintenance->type == 'Installation' ? 'selected' : '' }}>Instalasi Baru</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Cost -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Total Biaya (Rp)</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-receipt text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="number" name="cost" value="{{ old('cost', $maintenance->cost) }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="0">
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Deskripsi Pekerjaan</label>
                <textarea name="description" rows="5" required 
                    class="block w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white resize-none"
                    placeholder="Detail tentang pekerjaan yang dilakukan...">{{ old('description', $maintenance->description) }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="flex-1 py-4 px-8 bg-primary-600 hover:bg-primary-700 text-white font-black rounded-2xl shadow-xl shadow-primary-600/30 transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fa-solid fa-check-double mr-2"></i> Simpan Perubahan
                </button>
                <a href="{{ route('maintenance.index') }}" class="py-4 px-8 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold rounded-2xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
