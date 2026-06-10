<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-3xl text-slate-900 tracking-tight">
                    Operational <span class="text-emerald-600">Dispatch</span>
                </h2>
                <p class="text-slate-500 text-sm font-medium mt-1">Pantau dan kelola penjemputan sampah hari ini.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-4 py-2 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-2">
                    <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    <span class="text-[10px] font-black text-emerald-700 uppercase tracking-wider">Live System</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="animate-fade-in space-y-6 sm:space-y-10">
        <!-- Status Overview -->
        <div class="relative overflow-hidden bg-slate-900 rounded-[2rem] sm:rounded-[2.5rem] p-6 sm:p-10 md:p-12 text-white shadow-2xl shadow-emerald-900/20">
            <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-10 items-center">
                <div>
                    <h3 class="text-xl sm:text-2xl md:text-3xl font-black mb-3 md:mb-4 tracking-tight leading-tight">Siap Bertugas, <span class="text-emerald-400">{{ auth()->user()->name }}</span>? 🚛</h3>
                    <p class="text-slate-400 font-bold leading-relaxed mb-6 md:mb-8 max-w-lg text-xs sm:text-base">
                        Ada <span class="text-white">{{ $manifesCount }} tugas</span> penjemputan yang menunggu di antrian. Pastikan timbangan dibawa dan dikalibrasi.
                    </p>
                    
                    <!-- Mobile Stats (Simplified) -->
                    <div class="flex md:hidden items-center gap-3 mb-8">
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 px-5 py-3 rounded-2xl flex items-center gap-4">
                            <span class="text-2xl">📦</span>
                            <div>
                                <p class="text-[8px] font-black text-slate-500 uppercase tracking-widest leading-none mb-1">Total Manifes</p>
                                <p class="text-lg font-black text-emerald-400 leading-none">{{ $manifesCount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                        <a href="{{ route('petugas.manifest') }}" class="w-full sm:w-auto px-6 sm:px-8 py-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-2xl font-black text-sm transition-all shadow-xl shadow-emerald-600/20 flex items-center justify-center gap-3 active:scale-95">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            <span>Buka Manifes Tugas</span>
                        </a>
                        <a href="{{ route('petugas.history') }}" class="w-full sm:w-auto px-6 sm:px-8 py-4 bg-white/10 backdrop-blur-md text-white border border-white/10 hover:bg-white/20 rounded-2xl font-black text-sm transition-all flex items-center justify-center gap-3 active:scale-95">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Riwayat Selesai</span>
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex justify-end relative">
                    <div class="absolute inset-0 bg-emerald-500 blur-[100px] opacity-10 animate-pulse"></div>
                    <div class="relative bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-[2rem] flex flex-col items-center gap-4">
                        <div class="text-4xl">📦</div>
                        <div class="text-center">
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Total Manifes</p>
                            <p class="text-4xl font-black text-emerald-400">{{ $manifesCount }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Activity -->
        <div class="grid lg:grid-cols-3 gap-6 sm:gap-8">
            <div class="lg:col-span-1">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.3em] px-2 mb-4 sm:mb-6">Quick Actions</p>
                <div class="grid grid-cols-1 gap-4">
                    <button class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-100 shadow-lg shadow-slate-200/50 flex items-center gap-4 group hover:border-emerald-200 transition-all text-left w-full">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-slate-50 rounded-xl sm:rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-500 transition-colors shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 tracking-tight">Kontak Pengawas</p>
                            <p class="text-[9px] sm:text-[10px] font-black text-slate-500 uppercase tracking-widest mt-1">Emergency Support</p>
                        </div>
                    </button>
                    <button class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-100 shadow-lg shadow-slate-200/50 flex items-center gap-4 group hover:border-emerald-200 transition-all text-left w-full">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-slate-50 rounded-xl sm:rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-500 transition-colors shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 tracking-tight">Cek Area</p>
                            <p class="text-[9px] sm:text-[10px] font-black text-slate-500 uppercase tracking-widest mt-1">Region Monitoring</p>
                        </div>
                    </button>
                </div>
            </div>

            <div class="lg:col-span-2">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.3em] px-2 mb-4 sm:mb-6">Tugas Terakhir Selesai</p>
                <div class="bg-white rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <tbody class="divide-y divide-slate-50">
                                @forelse($riwayatTugas as $task)
                                    <tr class="group hover:bg-slate-50/50 transition-colors">
                                        <td class="px-5 sm:px-8 py-4 sm:py-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-emerald-100 group-hover:text-emerald-600 transition-colors shrink-0">
                                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs sm:text-sm font-extrabold text-slate-900 tracking-tight truncate">{{ $task->user->name }}</p>
                                                    <p class="text-[8px] sm:text-[9px] font-black text-slate-400 uppercase tracking-widest truncate">{{ $task->alamat_jemput }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 sm:px-8 py-4 sm:py-6 text-right shrink-0">
                                            <p class="text-xs sm:text-sm font-black text-slate-900 leading-none whitespace-nowrap">{{ number_format($task->transaksi->first()->berat_aktual ?? 0, 1) }} kg</p>
                                            <p class="text-[8px] sm:text-[9px] font-black text-emerald-500 uppercase tracking-widest mt-1">Verified</p>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-8 py-10 text-center text-slate-400 font-bold italic text-xs uppercase tracking-widest opacity-50">Belum ada tugas hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
