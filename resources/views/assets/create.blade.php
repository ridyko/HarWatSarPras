@extends('layouts.app')

@section('title', 'Daftarkan Aset Baru')
@section('header_title', 'Registrasi Aset')
@section('header_subtitle', 'Lengkapi data di bawah untuk mendaftarkan aset baru ke sistem.')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-xl p-8 sm:p-12 animate-fade-in">
        <form action="{{ route('assets.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Asset Code -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Kode Unik Aset</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-barcode text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="text" name="code" value="{{ old('code') }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="Contoh: AST-2026-001">
                    </div>
                    @error('code') <p class="text-xs font-bold text-rose-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Asset Name -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Nama / Judul Aset</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-box-open text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="Contoh: Macbook Pro M3">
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
                            <option value="Elektronik">Elektronik</option>
                            <option value="IT Device">IT Device</option>
                            <option value="Office">Office</option>
                            <option value="Bangunan">Bangunan</option>
                            <option value="Lainnya">Lainnya</option>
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
                        <input type="text" name="location" value="{{ old('location') }}" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white"
                            placeholder="Contoh: Ruang Rapat Lt. 2">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Initial Status -->
                <div class="space-y-2">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Status Kondisi</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-heart-pulse text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <select name="status" required 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white appearance-none cursor-pointer">
                            <option value="good">Kondisi Baik</option>
                            <option value="maintenance">Dalam Perawatan</option>
                            <option value="broken">Rusak Berat</option>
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
                            <i class="fa-solid fa-calendar-plus text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                        </div>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date') }}" 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white">
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label class="text-sm font-black uppercase tracking-widest text-slate-400 ml-1">Deskripsi Detail</label>
                <textarea name="description" rows="4" 
                    class="block w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary-500 rounded-2xl outline-none transition-all dark:text-white resize-none"
                    placeholder="Jelaskan fitur spesifik, nomor seri, atau detail kondisi..."></textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="flex-1 py-4 px-8 bg-primary-600 hover:bg-primary-700 text-white font-black rounded-2xl shadow-xl shadow-primary-600/30 transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fa-solid fa-save mr-2"></i> Konfirmasi Registrasi
                </button>
                <a href="{{ route('assets.index') }}" class="py-4 px-8 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold rounded-2xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
