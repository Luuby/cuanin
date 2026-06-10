<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-3xl text-slate-900 tracking-tight">
                    Riwayat <span class="text-emerald-600">Tugas</span>
                </h2>
                <p class="text-slate-500 text-sm font-medium mt-1">Daftar penjemputan sampah yang telah Anda selesaikan.</p>
            </div>
            <a href="{{ route('petugas.dashboard') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all flex items-center gap-2 self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4 sm:mb-6">
        <!-- Total Tugas -->
        <div class="bg-white p-5 sm:p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
            <div class="relative z-10">
                <p class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 sm:mb-3">Total Tugas Selesai</p>
                <div class="flex items-end gap-2 sm:gap-3">
                    <h3 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter">{{ $stats['total_tugas'] }}</h3>
                    <span class="text-xs sm:text-sm font-bold text-slate-400 mb-1.5 uppercase tracking-wider">Tugas</span>
                </div>
            </div>
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center transition-all duration-700 group-hover:scale-125">
                <svg class="w-12 h-12 text-emerald-100 group-hover:text-emerald-200 group-hover:scale-110 transition-all duration-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
        </div>

        <!-- Total Berat -->
        <div class="bg-white p-5 sm:p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
            <div class="relative z-10">
                <p class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 sm:mb-3">Total Berat Dijemput</p>
                <div class="flex items-end gap-2 sm:gap-3">
                    <h3 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter">{{ number_format($stats['total_berat'], 1) }}</h3>
                    <span class="text-xs sm:text-sm font-bold text-slate-400 mb-1.5 uppercase tracking-wider">Kg</span>
                </div>
            </div>
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center transition-all duration-700 group-hover:scale-125">
                <svg class="w-12 h-12 text-blue-100 group-hover:text-blue-200 group-hover:scale-110 transition-all duration-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden mb-12 animate-fade-in">
        <div class="px-5 sm:px-8 py-5 sm:py-6 border-b border-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6">
            <div class="min-w-0">
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">Active & Completed Logs</h3>
                <p class="text-slate-400 text-[8px] sm:text-[10px] font-black uppercase tracking-widest mt-1">Operational records summary</p>
            </div>
            <div class="px-3 sm:px-4 py-1.5 sm:py-2 bg-slate-50 rounded-xl border border-slate-100 self-start shrink-0">
                <span class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest">Total: {{ $riwayatTugas->total() }}</span>
            </div>
        </div>

        <!-- Desktop Table View -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                        <th class="px-8 py-5 border-b border-slate-100">Nasabah & Lokasi</th>
                        <th class="px-8 py-5 border-b border-slate-100">Detail Sampah</th>
                        <th class="px-8 py-5 border-b border-slate-100">Waktu Selesai</th>
                        <th class="px-8 py-5 text-right border-b border-slate-100">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($riwayatTugas as $task)
                        <tr class="group hover:bg-slate-50/80 transition-all duration-300">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-white font-black text-xs shadow-lg group-hover:scale-110 transition-transform shrink-0">
                                        {{ substr($task->user->name, 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-extrabold text-slate-900 tracking-tight truncate">{{ $task->user->name }}</p>
                                        <p class="text-[10px] font-bold text-slate-400 truncate max-w-[200px] mt-0.5">{{ $task->alamat_jemput }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black text-slate-800 tracking-tight">{{ number_format($task->transaksi->first()->berat_aktual ?? 0, 1) }} <span class="text-slate-400 uppercase text-[9px]">kg</span></span>
                                    <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest mt-0.5">{{ $task->transaksi->first()->jenis_sampah->nama_sampah }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col text-[13px]">
                                    <span class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($task->updated_at)->translatedFormat('d F Y') }}</span>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-0.5">{{ \Carbon\Carbon::parse($task->updated_at)->format('H:i') }} WIB</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-xl text-[10px] font-black uppercase tracking-wider border border-emerald-100">
                                    <div class="w-1 h-1 bg-emerald-500 rounded-full"></div>
                                    Selesai
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center justify-center grayscale opacity-30">
                                    <div class="text-5xl mb-4">📂</div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] italic">No logs available</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card List View -->
        <div class="block sm:hidden divide-y divide-slate-50 uppercase">
            @forelse($riwayatTugas as $task)
                <div class="p-5 flex flex-col gap-4 group active:bg-slate-50 transition-colors">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-slate-900 flex items-center justify-center text-white font-black text-[11px] shadow-lg shrink-0">
                                {{ substr($task->user->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-black text-slate-900 tracking-tighter truncate">{{ $task->user->name }}</p>
                                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mt-0.5">#TS-{{ str_pad($task->id_jemput, 5, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-wider border border-emerald-100 shrink-0">
                            <div class="w-1 h-1 bg-emerald-500 rounded-full"></div>
                            Selesai
                        </span>
                    </div>

                    <div class="bg-slate-50/50 rounded-2xl p-4 border border-slate-100 flex items-center justify-between gap-4">
                        <div class="flex flex-col">
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total Berat</span>
                            <span class="text-[15px] font-black text-slate-900 leading-none">{{ number_format($task->transaksi->first()->berat_aktual ?? 0, 1) }} <span class="text-[10px] text-slate-400 ml-0.5">KG</span></span>
                            <span class="text-[9px] font-black text-emerald-600 mt-1">{{ $task->transaksi->first()->jenis_sampah->nama_sampah }}</span>
                        </div>
                        <div class="text-right flex flex-col items-end">
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1 text-right">Waktu</span>
                            <span class="text-[11px] font-black text-slate-700 leading-none">{{ \Carbon\Carbon::parse($task->updated_at)->translatedFormat('d/m/Y') }}</span>
                            <span class="text-[9px] font-black text-slate-400 mt-1 uppercase tracking-widest">{{ \Carbon\Carbon::parse($task->updated_at)->format('H:i') }} WIB</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2 px-1">
                        <span class="text-[10px] mt-0.5 shrink-0 opacity-40">📍</span>
                        <p class="text-[10px] font-bold text-slate-500 leading-relaxed italic normal-case line-clamp-1">{{ $task->alamat_jemput }}</p>
                    </div>
                </div>
            @empty
                <div class="p-16 text-center">
                    <div class="flex flex-col items-center justify-center grayscale opacity-30">
                        <div class="text-4xl mb-4">📂</div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] italic">No logs found</p>
                    </div>
                </div>
            @endforelse
        </div>
        @if($riwayatTugas->hasPages())
            <div class="p-5 sm:p-8 bg-slate-50 border-t border-slate-100">
                {{ $riwayatTugas->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
