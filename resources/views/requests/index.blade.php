@extends('layouts.app')

@section('title', 'Pusat Bantuan')
@section('header_title', 'Pusat Bantuan')
@section('header_subtitle', 'Monitoring status penanganan permintaan perbaikan aset.')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Tiket Perbaikan</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400">Pusat laporan dan penanganan kendala teknis.</p>
        </div>
        <a href="{{ route('requests.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl transition-all shadow-lg shadow-primary-600/20">
            <i class="fa-solid fa-paper-plane"></i>
            <span>Buat Tiket Baru</span>
        </a>
    </div>

    <!-- Ticket Grid -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2rem] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Informasi Pelapor</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Detail Masalah</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Prioritas</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status Saat Ini</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($requests as $req)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center font-bold text-slate-600 dark:text-slate-400">
                                    {{ substr($req->requester_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-slate-800 dark:text-white">{{ $req->requester_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $req->department }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            @if($req->asset)
                                <p class="text-sm font-bold text-primary-600 dark:text-primary-400">{{ $req->asset->name }}</p>
                                <p class="text-xs text-slate-500 italic truncate max-w-[200px]" title="{{ $req->issue_description }}">"{{ $req->issue_description }}"</p>
                            @else
                                <p class="text-sm font-bold text-slate-500 italic">Masalah Non-Aset</p>
                                <p class="text-xs text-slate-400 truncate max-w-[200px]">{{ $req->issue_description }}</p>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            @if($req->priority == 'high')
                                <span class="px-2.5 py-1 text-[10px] font-black uppercase bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 rounded-lg">High</span>
                            @elseif($req->priority == 'medium')
                                <span class="px-2.5 py-1 text-[10px] font-black uppercase bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 rounded-lg">Med</span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-black uppercase bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400 rounded-lg">Low</span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            @if(in_array(auth()->user()->role, ['super_admin', 'manager', 'teknisi']))
                            <form action="{{ route('requests.update', $req->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold rounded-xl px-3 py-2 outline-none focus:ring-2 focus:ring-primary-500 transition-all cursor-pointer">
                                    <option value="pending" {{ $req->status == 'pending' ? 'selected' : '' }}>⏳ Menunggu</option>
                                    <option value="in_progress" {{ $req->status == 'in_progress' ? 'selected' : '' }}>⚙️ Diproses</option>
                                    <option value="resolved" {{ $req->status == 'resolved' ? 'selected' : '' }}>✅ Selesai</option>
                                    <option value="rejected" {{ $req->status == 'rejected' ? 'selected' : '' }}>❌ Ditolak</option>
                                </select>
                            </form>
                            @else
                                <span class="text-sm font-bold {{ $req->status == 'resolved' ? 'text-emerald-600' : ($req->status == 'rejected' ? 'text-rose-600' : 'text-yellow-600') }}">
                                    {{ ucfirst($req->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right">
                            <button onclick="Swal.fire({title: 'Deskripsi Masalah', text: '{{ $req->issue_description }}', icon: 'info', customClass: { popup: 'rounded-3xl dark:bg-slate-900 dark:text-white' }})" class="p-2.5 text-slate-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all">
                                <i class="fa-solid fa-circle-info text-lg"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-slate-400 italic">Tidak ada tiket aktif saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
