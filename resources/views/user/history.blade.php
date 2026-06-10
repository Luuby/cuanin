<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">User Area</p>
            <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Riwayat Aktivitas</h2>
        </div>
    </x-slot>

    <div class="space-y-10" x-data="{ activeTab: 'penjemputan', showProofModal: false, currentProof: '' }">
        <!-- Premium Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card Total Cuan -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-indigo-500 to-violet-600 rounded-3xl sm:rounded-[2rem] p-6 sm:p-7 text-white shadow-2xl shadow-indigo-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-5 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-xs font-bold text-indigo-100 uppercase tracking-widest opacity-80">Total Tabungan</p>
                    <h3 class="text-3xl font-extrabold mt-1 tracking-tight">Rp {{ number_format($totalCuan, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-lg text-[10px] font-bold uppercase tracking-wider">{{ $riwayatPenjemputan->where('status', 'Selesai')->count() }} Penjemputan</span>
                        <span class="text-[10px] font-bold text-indigo-100 opacity-60 italic text-right">Terakumulasi</span>
                    </div>
                </div>
            </div>

            <!-- Card Total Penarikan -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-rose-500 to-pink-600 rounded-3xl sm:rounded-[2rem] p-6 sm:p-7 text-white shadow-2xl shadow-rose-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-5 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <p class="text-xs font-bold text-rose-100 uppercase tracking-widest opacity-80">Total Penarikan</p>
                    <h3 class="text-3xl font-extrabold mt-1 tracking-tight">Rp {{ number_format($totalWd, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-lg text-[10px] font-bold uppercase tracking-wider">{{ $riwayatPenarikan->count() }} Transaksi</span>
                        <span class="text-[10px] font-bold text-rose-100 opacity-60 italic">Keluar</span>
                    </div>
                </div>
            </div>

            <!-- Card Saldo Aktif -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl sm:rounded-[2rem] p-6 sm:p-7 text-white shadow-2xl shadow-emerald-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-5 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <p class="text-xs font-bold text-emerald-100 uppercase tracking-widest opacity-80">Saldo Aktif</p>
                    <h3 class="text-3xl font-extrabold mt-1 tracking-tight">Rp {{ number_format($saldo->saldo_aktif, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-lg text-[10px] font-bold uppercase tracking-wider">Ready to Cash</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabbed Interface -->
        <div class="bg-white/70 backdrop-blur-xl border border-slate-100 rounded-3xl sm:rounded-[2.5rem] shadow-xl shadow-slate-200/40 p-2 sm:p-5">
            <!-- Tab Headers -->
            <div class="flex flex-wrap items-center gap-2 mb-6 p-2 bg-slate-100/50 rounded-2xl w-fit mx-auto sm:mx-0">
                <button @click="activeTab = 'penjemputan'" 
                    :class="activeTab === 'penjemputan' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-4 sm:px-6 py-2 sm:py-2.5 rounded-xl font-bold text-xs sm:text-sm transition-all duration-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full" :class="activeTab === 'penjemputan' ? 'bg-indigo-500' : 'bg-slate-300'"></span>
                    Riwayat Penjemputan
                </button>
                <button @click="activeTab = 'penarikan'" 
                    :class="activeTab === 'penarikan' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-4 sm:px-6 py-2 sm:py-2.5 rounded-xl font-bold text-xs sm:text-sm transition-all duration-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full" :class="activeTab === 'penarikan' ? 'bg-rose-500' : 'bg-slate-300'"></span>
                    Riwayat Penarikan
                </button>
            </div>

            <!-- Tab Contents -->
            <div class="overflow-hidden">
                <!-- Penjemputan Tab -->
                <div x-show="activeTab === 'penjemputan'" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="overflow-x-auto">
                        <!-- Desktop Table -->
                        <table class="hidden sm:table w-full text-left text-sm">
                            <thead class="text-slate-400 font-bold text-[10px] uppercase tracking-widest border-b border-slate-50">
                                <tr>
                                    <th class="px-6 py-4">Tanggal Penjemputan</th>
                                    <th class="px-6 py-4">ID Order</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4 text-right">Berat Estimasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 font-medium text-slate-700">
                                @forelse($riwayatPenjemputan as $history)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-6 py-4">
                                            <p class="text-slate-800 font-bold tracking-tight">{{ \Carbon\Carbon::parse($history->tanggal_jemput)->format('d M Y') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-extrabold uppercase tracking-widest">#PJ-{{ $history->id_jemput }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest
                                                @if($history->status == 'Menunggu') bg-amber-100 text-amber-700 @endif
                                                @if($history->status == 'Diproses') bg-sky-100 text-sky-700 @endif
                                                @if($history->status == 'Selesai') bg-emerald-100 text-emerald-700 @endif
                                                @if($history->status == 'Batal') bg-rose-100 text-rose-700 @endif
                                            ">
                                                {{ $history->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right font-extrabold text-slate-900 tabular-nums text-base">
                                            {{ $history->transaksi->first()->berat_estimasi ?? '-' }} <span class="text-slate-300 font-medium text-[10px]">KG</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-20 text-center">
                                            <div class="flex flex-col items-center gap-3 opacity-30">
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                <p class="text-sm font-bold tracking-widest uppercase">Belum ada riwayat penjemputan</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Mobile Card List -->
                        <div class="block sm:hidden divide-y divide-slate-50">
                            @forelse($riwayatPenjemputan as $history)
                                <div class="p-5 space-y-4 active:bg-slate-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[9px] font-black text-slate-400 tracking-widest uppercase">#PJ-{{ $history->id_jemput }}</span>
                                        <span class="px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest
                                            @if($history->status == 'Menunggu') bg-amber-50 text-amber-600 @endif
                                            @if($history->status == 'Diproses') bg-sky-50 text-sky-600 @endif
                                            @if($history->status == 'Selesai') bg-emerald-50 text-emerald-600 @endif
                                            @if($history->status == 'Batal') bg-rose-50 text-rose-600 @endif">
                                            {{ $history->status }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between bg-slate-50/50 p-4 rounded-2xl border border-slate-100/50">
                                        <div>
                                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Tanggal</p>
                                            <p class="text-xs font-black text-slate-800 tracking-tight">{{ \Carbon\Carbon::parse($history->tanggal_jemput)->format('d M Y') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Berat</p>
                                            <p class="text-xs font-black text-slate-900 tracking-tight">{{ $history->transaksi->first()->berat_estimasi ?? '-' }} <span class="text-slate-400">kg</span></p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-10 text-center opacity-30">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Belum Ada Riwayat Penjemputan</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Penarikan Tab -->
                <div x-show="activeTab === 'penarikan'" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="overflow-x-auto">
                        <!-- Desktop Table -->
                        <table class="hidden sm:table w-full text-left text-sm">
                            <thead class="text-slate-400 font-bold text-[10px] uppercase tracking-widest border-b border-slate-50">
                                <tr>
                                    <th class="px-6 py-4">Tanggal Pengajuan</th>
                                    <th class="px-6 py-4">Nominal</th>
                                    <th class="px-6 py-4">Metode & Rekening</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 font-medium text-slate-700">
                                @forelse($riwayatPenarikan as $wd)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-6 py-4">
                                            <p class="text-slate-400 text-[10px] font-bold">{{ $wd->created_at->format('d M Y') }}</p>
                                            <p class="text-slate-400 text-[10px]">{{ $wd->created_at->format('H:i') }}</p>
                                        </td>
                                        <td class="px-6 py-4 font-extrabold text-rose-600 text-base whitespace-nowrap">
                                            - Rp {{ number_format($wd->nominal, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 bg-slate-900 text-white rounded-lg text-[10px] font-bold uppercase tracking-wider mr-2">{{ $wd->metode_pembayaran }}</span>
                                            <span class="text-slate-400 text-xs font-bold">{{ $wd->nomor_rekening }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest
                                                @if($wd->status == 'Pending') bg-amber-100 text-amber-700 @endif
                                                @if($wd->status == 'Selesai') bg-emerald-100 text-emerald-700 @endif
                                                @if($wd->status == 'Ditolak') bg-rose-100 text-rose-700 @endif">
                                                {{ $wd->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            @if($wd->bukti_transfer)
                                                <button @click="currentProof = '{{ asset('storage/' . $wd->bukti_transfer) }}'; showProofModal = true" 
                                                    class="bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm active:scale-95 flex items-center gap-2 ml-auto">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    Cek Resi
                                                </button>
                                            @else
                                                <span class="text-[10px] text-slate-300 font-bold uppercase tracking-widest">Belum Ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30">Belum ada riwayat penarikan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Mobile Card List -->
                        <div class="block sm:hidden divide-y divide-slate-50">
                            @forelse($riwayatPenarikan as $wd)
                                <div class="p-5 space-y-4 active:bg-slate-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[9px] font-black text-slate-400 tracking-widest uppercase">{{ $wd->created_at->format('d M Y') }}</span>
                                        <span class="px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest
                                            @if($wd->status == 'Pending') bg-amber-50 text-amber-600 @endif
                                            @if($wd->status == 'Selesai') bg-emerald-50 text-emerald-600 @endif
                                            @if($wd->status == 'Ditolak') bg-rose-50 text-rose-600 @endif">
                                            {{ $wd->status }}
                                        </span>
                                    </div>
                                    <div class="bg-slate-50/50 p-4 rounded-2xl border border-slate-100/50 space-y-3">
                                        <div class="flex justify-between items-center">
                                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Nominal</span>
                                            <span class="text-xs font-black text-rose-600">- Rp {{ number_format($wd->nominal, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Metode</span>
                                            <div class="text-right">
                                                <p class="text-[9px] font-black text-slate-800 uppercase tracking-wider">{{ $wd->metode_pembayaran }}</p>
                                                <p class="text-[10px] font-bold text-slate-400">{{ $wd->nomor_rekening }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @if($wd->bukti_transfer)
                                        <button @click="currentProof = '{{ asset('storage/' . $wd->bukti_transfer) }}'; showProofModal = true" 
                                            class="w-full bg-emerald-50 text-emerald-600 py-3 rounded-xl text-[9px] font-black uppercase tracking-[0.2em] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Lihat Bukti Transfer
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <div class="p-10 text-center opacity-30">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Belum Ada Riwayat Penarikan</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proof Modal (Lightbox) -->
        <div x-show="showProofModal" 
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto" 
            x-cloak>
            
            <!-- Backdrop -->
            <div x-show="showProofModal"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="showProofModal = false"
                class="fixed inset-0 bg-transparent transition-opacity"></div>

            <!-- Modal Content -->
            <div x-show="showProofModal"
                @click.away="showProofModal = false"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                class="relative max-w-sm w-full bg-white rounded-3xl p-5 shadow-[0_20px_60px_rgba(0,0,0,0.3)] border border-white/20 overflow-hidden transform transition-all">
                
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Cek Bukti</h3>
                    <button @click="showProofModal = false" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="rounded-2xl overflow-y-auto bg-slate-50 border border-slate-100 max-h-[60vh] shadow-inner custom-scrollbar relative">
                    <img :src="currentProof" class="w-full h-auto rounded-xl">
                </div>
                <div class="mt-4">
                    <button @click="showProofModal = false" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-4 rounded-2xl font-bold text-[10px] uppercase tracking-[0.1em] transition-all shadow-lg shadow-slate-200 active:scale-[0.98]">
                        Tutup Pratinjau
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
    </style>
</x-app-layout>
