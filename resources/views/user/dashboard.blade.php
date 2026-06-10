<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">User Dashboard</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Nasabah Area</h2>
            </div>
        </div>
    </x-slot>

    <div class="space-y-10">
        <!-- Premium Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card Total Cuan -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-indigo-500 to-violet-600 rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-7 text-white shadow-2xl shadow-indigo-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-5 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-[10px] font-black text-indigo-100 uppercase tracking-[0.2em] opacity-80">Total Tabungan</p>
                    <h3 class="text-3xl font-black mt-1 tracking-tight">Rp {{ number_format($totalCuan ?? 0, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-lg text-[9px] font-black uppercase tracking-wider">Terakumulasi</span>
                    </div>
                </div>
            </div>

            <!-- Card Total Penarikan -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-rose-500 to-pink-600 rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-7 text-white shadow-2xl shadow-rose-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-5 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <p class="text-[10px] font-black text-rose-100 uppercase tracking-[0.2em] opacity-80">Total Penarikan</p>
                    <h3 class="text-3xl font-black mt-1 tracking-tight">Rp {{ number_format($totalWd ?? 0, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-lg text-[9px] font-black uppercase tracking-wider">Berjalan</span>
                    </div>
                </div>
            </div>

            <!-- Card Saldo Aktif -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-7 text-white shadow-2xl shadow-emerald-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10 text-right">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-5 shadow-inner ml-auto">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-[10px] font-black text-emerald-100 uppercase tracking-[0.2em] opacity-80">Saldo Aktif</p>
                    <h3 class="text-3xl font-black mt-1 tracking-tight">Rp {{ number_format($saldo->saldo_aktif ?? 0, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex flex-col items-end gap-2">
                        <a href="{{ route('user.withdrawal') }}" class="px-3 py-1 bg-white text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-widest flex items-center gap-1.5 hover:bg-emerald-50 transition-colors">
                            Tarik Sekarang
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Welcome Card -->
            <div class="lg:col-span-8 bg-white/70 backdrop-blur-xl border border-slate-100 rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-10 flex flex-col justify-center shadow-2xl shadow-slate-200/50 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-50 rounded-full blur-3xl opacity-50 -mr-20 -mt-20"></div>
                <div class="relative z-10 text-center sm:text-left">
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mb-4 tracking-tight flex items-center justify-center sm:justify-start gap-3">
                        👋 Halo, {{ auth()->user()->getFirstName() ?? auth()->user()->name }}!
                    </h3>
                    <p class="text-slate-500 font-bold text-base sm:text-lg leading-relaxed max-w-2xl">Terima kasih telah berkontribusi menjaga lingkungan. Terus setorkan sampahmu dan kumpulkan cuan!</p>
                    <div class="mt-8 flex flex-col sm:flex-row flex-wrap gap-4">
                        <a href="{{ route('user.booking') }}" class="w-full sm:w-auto px-8 py-4 bg-slate-900 hover:bg-black text-white rounded-2xl text-xs font-black uppercase tracking-widest transition-all active:scale-95 shadow-xl shadow-slate-200 flex items-center justify-center gap-3 group">
                             <span>Setor Sampah</span>
                             <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </a>
                        <a href="{{ route('user.history') }}" class="w-full sm:w-auto px-8 py-4 bg-white/50 backdrop-blur-md hover:bg-white text-slate-900 border border-slate-200 rounded-2xl text-xs font-black uppercase tracking-widest transition-all active:scale-95 flex items-center justify-center gap-3">
                            <span>Buka Riwayat</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Eco Impact Card (New Highlight) -->
            <div class="lg:col-span-4 bg-emerald-600 rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-10 text-white relative overflow-hidden group shadow-2xl shadow-emerald-500/30">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full blur-3xl opacity-20 -mr-10 -mt-10"></div>
                <div class="relative z-10 h-full flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">🌱</div>
                        <h3 class="text-xl font-black mb-4 uppercase tracking-tight">Eco Impact</h3>
                        <p class="text-emerald-50/80 font-bold text-sm leading-relaxed">Kontribusimu telah menyelamatkan lingkungan dari tumpukan sampah yang merusak ekosistem.</p>
                    </div>
                    <div class="mt-8 pt-6 border-t border-white/10">
                        <p class="text-[10px] font-black uppercase tracking-widest text-emerald-200 mb-1">Status Keanggotaan</p>
                        <p class="text-sm font-black text-white">Nasabah Aktif Premium</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 items-start">
            <!-- Left: Quick Info -->
            <div class="space-y-10">
                <div class="bg-slate-900 rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-10 text-white relative overflow-hidden group shadow-2xl shadow-slate-900/40">
                    <div class="absolute top-0 left-0 w-32 h-32 bg-emerald-500 rounded-full blur-3xl opacity-20 -ml-10 -mt-10"></div>
                    <div class="relative z-10">
                        <h3 class="text-xl font-black mb-6 uppercase tracking-tight">Profil Saya</h3>
                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-xl">📱</div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">WhatsApp</p>
                                    <p class="text-sm font-bold">{{ auth()->user()->no_hp ?? 'Belum diatur' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-xl">🏠</div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Alamat</p>
                                    <p class="text-sm font-bold truncate max-w-[150px]">{{ auth()->user()->alamat ?? 'Belum diatur' }}</p>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('user.profile') }}" class="mt-10 w-full inline-flex items-center justify-center bg-white/10 hover:bg-white/20 text-white py-4 rounded-2xl font-black text-[10px] transition-all tracking-[0.2em] uppercase border border-white/10 group">
                            Kelola Profil
                            <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

                <div class="bg-emerald-50 rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-8 border border-emerald-100 hidden sm:block">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-xl">🌱</div>
                        <h4 class="font-black text-emerald-900 uppercase text-xs tracking-widest">Eco Impact</h4>
                    </div>
                    <p class="text-emerald-700/80 font-bold text-sm leading-relaxed">Setiap 1kg sampah yang kamu setorkan membantu mengurangi emisi karbon sebanyak 2.5kg CO2e.</p>
                </div>
            </div>

            <!-- Right: Recent Activity -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl sm:rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                    <div class="p-6 sm:p-10 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                        <h3 class="text-lg sm:text-xl font-black text-slate-800 uppercase tracking-tight">Aktivitas Terakhir</h3>
                        <a href="{{ route('user.history') }}" class="text-[10px] font-black text-emerald-600 uppercase tracking-[0.2em] hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <!-- Desktop Table -->
                        <table class="hidden sm:table w-full">
                            <tbody class="divide-y divide-slate-50">
                                @forelse($recentAktivitas as $history)
                                    <tr class="hover:bg-slate-50/80 transition-all group">
                                        <td class="px-10 py-8">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-xl group-hover:bg-emerald-50 group-hover:text-emerald-500 transition-colors">🚛</div>
                                                <div>
                                                    <p class="text-sm font-black text-slate-800 tracking-tight">Penjemputan Sampah</p>
                                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($history->tanggal_jemput)->format('d M Y') }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-10 py-8">
                                            <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest inline-block
                                                @if($history->status == 'Menunggu') bg-amber-100 text-amber-700 @endif
                                                @if($history->status == 'Diproses') bg-sky-100 text-sky-700 @endif
                                                @if($history->status == 'Selesai') bg-emerald-100 text-emerald-700 @endif
                                                @if($history->status == 'Batal') bg-rose-100 text-rose-700 @endif
                                            ">
                                                {{ $history->status }}
                                            </span>
                                        </td>
                                        <td class="px-10 py-8 text-right font-black text-slate-800 tabular-nums whitespace-nowrap">
                                            <span class="text-slate-400 font-bold mr-1">{{ $history->transaksi->first()->berat_estimasi ?? '-' }}</span> kg
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-10 py-20 text-center text-slate-400 font-bold italic tracking-tight">Belum ada aktivitas terbaru.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Mobile Card List -->
                        <div class="block sm:hidden divide-y divide-slate-50">
                            @forelse($recentAktivitas as $history)
                                <div class="p-6 space-y-4 active:bg-slate-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-lg">🚛</div>
                                            <div>
                                                <p class="text-xs font-black text-slate-800 tracking-tight">Penjemputan</p>
                                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($history->tanggal_jemput)->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest
                                            @if($history->status == 'Menunggu') bg-amber-50 text-amber-600 @endif
                                            @if($history->status == 'Diproses') bg-sky-50 text-sky-600 @endif
                                            @if($history->status == 'Selesai') bg-emerald-50 text-emerald-600 @endif
                                            @if($history->status == 'Batal') bg-rose-50 text-rose-600 @endif">
                                            {{ $history->status }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between bg-slate-50/50 p-4 rounded-2xl border border-slate-100/50">
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Estimasi Berat</span>
                                        <span class="text-xs font-black text-slate-900 tracking-tight">{{ $history->transaksi->first()->berat_estimasi ?? '-' }} <span class="text-slate-400">kg</span></span>
                                    </div>
                                </div>
                            @empty
                                <div class="p-10 text-center text-slate-400 font-bold italic tracking-tight">Belum ada aktivitas terbaru.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
    </div>

