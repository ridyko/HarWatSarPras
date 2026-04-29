@extends('layouts.app')

@section('title', 'Edit Aset')
@section('header_title', 'Ubah Data Aset')
@section('header_subtitle', 'Perbarui informasi aset ' . $asset->code . ' di dalam database.')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-xl p-8 sm:p-12 animate-fade-in">
        <form action="{{ route('assets.update', $asset->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Asset Code -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Kode Aset</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-barcode text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="text" name="code" value="{{ old('code', $asset->code) }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="AST-XXXX">
                    </div>
                    @error('code') <p class="text-xs font-bold text-rose-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Asset Name -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Nama Aset</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-box-open text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name', $asset->name) }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="Nama">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Category -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Kategori</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-layer-group text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <select name="category" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white appearance-none cursor-pointer">
                            <option value="Elektronik" {{ $asset->category == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                            <option value="IT Device" {{ $asset->category == 'IT Device' ? 'selected' : '' }}>IT Device</option>
                            <option value="Office" {{ $asset->category == 'Office' ? 'selected' : '' }}>Office</option>
                            <option value="Bangunan" {{ $asset->category == 'Bangunan' ? 'selected' : '' }}>Bangunan</option>
                            <option value="Lainnya" {{ $asset->category == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Lokasi Penempatan</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-location-dot text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="text" name="location" value="{{ old('location', $asset->location) }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Status -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Status Kelayakan</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-heart-pulse text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <select name="status" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white appearance-none cursor-pointer">
                            <option value="good" {{ $asset->status == 'good' ? 'selected' : '' }}>Kondisi Baik</option>
                            <option value="maintenance" {{ $asset->status == 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                            <option value="broken" {{ $asset->status == 'broken' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Purchase Date -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Tanggal Akuisisi</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-calendar-alt text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date', $asset->purchase_date) }}" 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white">
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Deskripsi Detail</label>
                <textarea name="description" rows="4" 
                    class="block w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white resize-none">{{ old('description', $asset->description) }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="flex-1 py-4 px-8 bg-primary-600 hover:bg-primary-700 text-white font-black rounded-2xl shadow-xl shadow-primary-600/30 transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fa-solid fa-check-double mr-2"></i> Perbarui Data Aset
                </button>
                <a href="{{ route('assets.index') }}" class="py-4 px-8 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold rounded-2xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
