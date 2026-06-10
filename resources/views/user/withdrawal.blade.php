<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">User Dashboard</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Tarik Cuan</h2>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <!-- Withdrawal Form -->
        <div class="bg-white/70 backdrop-blur-xl rounded-3xl sm:rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white/50 p-6 md:p-12">
            <div class="flex items-center gap-4 sm:gap-5 mb-8 sm:mb-10">
                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-indigo-500 rounded-2xl flex items-center justify-center text-2xl sm:text-3xl shadow-lg shadow-indigo-500/20">💸</div>
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight uppercase">Form Tarik Cuan</h3>
                    <p class="text-slate-500 font-bold text-xs sm:text-sm">Cairkan saldo hasil setor sampahmu sekarang.</p>
                </div>
            </div>

            <form action="{{ route('user.withdrawal.store') }}" method="POST" class="space-y-8 sm:space-y-10">
                @csrf
                
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl sm:rounded-[2rem] p-6 sm:p-10 text-white shadow-2xl relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-[10px] font-black text-emerald-100 uppercase tracking-[0.2em] mb-2 opacity-80">Saldo Tersedia</p>
                            <div class="flex items-baseline gap-2">
                                <span class="text-xl sm:text-2xl font-black text-white/40">Rp</span>
                                <h4 class="text-4xl sm:text-5xl font-black tracking-tighter">{{ number_format($saldo->saldo_aktif ?? 0, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                        <div class="hidden md:flex w-20 h-20 bg-white/10 backdrop-blur-md rounded-3xl items-center justify-center text-4xl shadow-inner">💰</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-10">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nominal Penarikan</label>
                        <div class="relative group">
                            <input type="number" name="nominal" min="10000" max="{{ $saldo->saldo_aktif ?? 0 }}" class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 font-bold text-sm py-4 sm:py-5 px-5 sm:px-6 transition-all shadow-inner" placeholder="0">
                            <span class="absolute right-6 top-1/2 -translate-y-1/2 text-slate-400 font-black text-[10px] uppercase tracking-widest bg-white/80 px-2 py-1 rounded-md">Rupiah</span>
                        </div>
                        <p class="mt-2 text-[8px] sm:text-[9px] font-black text-slate-400 italic flex items-center gap-1.5 uppercase tracking-wider">
                            <svg class="w-3 h-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            Minimal Rp 10.000
                        </p>
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Metode Pembayaran</label>
                        <input type="text" name="metode_pembayaran" placeholder="Dana / OVO / GoPay / Nama Bank" class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 font-bold text-sm py-4 sm:py-5 px-5 sm:px-6 transition-all shadow-inner" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-10">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">No. Rekening / No. HP</label>
                        <input type="text" name="nomor_rekening" class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 font-bold text-sm py-4 sm:py-5 px-5 sm:px-6 transition-all shadow-inner" required>
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Atas Nama</label>
                        <input type="text" name="atas_nama" class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 font-bold text-sm py-4 sm:py-5 px-5 sm:px-6 transition-all shadow-inner" required>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-black py-5 sm:py-7 rounded-2xl sm:rounded-[2rem] transition-all shadow-2xl shadow-slate-300 active:scale-[0.98] flex items-center justify-center gap-4 group text-[10px] sm:text-xs uppercase tracking-[0.2em]">
                        <span>Konfirmasi Penarikan Saldo</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </button>
                    <a href="{{ route('user.history') }}" class="w-full mt-8 flex items-center justify-center gap-3 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] hover:text-slate-900 transition-all group">
                        <svg class="w-4 h-4 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Lihat Riwayat Lengkap
                    </a>
                </div>
            </form>
        </div>

        <div class="mt-8 sm:mt-10 bg-indigo-50/50 backdrop-blur-sm rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-8 border border-indigo-100 flex items-center gap-6">
            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white rounded-2xl flex items-center justify-center text-2xl sm:text-3xl shadow-sm border border-indigo-100 flex-shrink-0">⚡</div>
            <div>
                <h4 class="font-black text-indigo-900 uppercase text-[10px] sm:text-xs tracking-widest mb-1">Info Penarikan</h4>
                <p class="text-indigo-700/80 font-bold text-xs sm:text-sm leading-relaxed">Proses verifikasi penarikan saldo membutuhkan waktu maksimal 1x24 jam di hari kerja. Cek menu Riwayat secara berkala!</p>
            </div>
        </div>
    </div>
</x-app-layout>
