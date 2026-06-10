<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Mitra Area</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Pengaturan Profil</h2>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6 sm:space-y-10 animate-fade-in pb-12">
        <!-- Account Info (Centered Premium) -->
        <div class="bg-white/70 backdrop-blur-xl rounded-[2rem] sm:rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white/50 p-8 sm:p-12 flex flex-col items-center text-center gap-6 relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-700"></div>
            
            <div class="relative z-10 h-24 w-24 sm:h-28 sm:w-28 rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white font-black text-4xl sm:text-5xl shadow-2xl shadow-blue-200 shrink-0 transform group-hover:rotate-3 transition-transform duration-500">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="relative z-10 flex flex-col items-center">
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ auth()->user()->name }}</h3>
                <p class="text-slate-500 font-bold mb-4 text-base sm:text-lg">{{ auth()->user()->email }}</p>
                <span class="px-6 py-2 bg-blue-50 rounded-full text-[10px] sm:text-[11px] font-black text-blue-600 uppercase tracking-[0.2em] border border-blue-100 italic">Mitra Strategis</span>
            </div>
        </div>

        <!-- Update Profile Form -->
        <div class="bg-white/70 backdrop-blur-xl rounded-[2rem] sm:rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white/50 p-6 sm:p-10 relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center gap-4 mb-8 sm:mb-10">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-blue-50 rounded-xl sm:rounded-2xl flex items-center justify-center text-2xl sm:text-3xl shadow-inner pb-1">🏢</div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-black text-slate-800 uppercase tracking-tight">Lengkapi Data Diri</h3>
                        <p class="text-slate-500 font-bold text-sm sm:text-base">Pastikan nomor dan alamat Anda selalu terbaru.</p>
                    </div>
                </div>

                <form action="{{ route('mitra.profile.update-extra') }}" method="POST" class="space-y-6 sm:space-y-10">
                    @csrf
                    <div class="grid grid-cols-1 gap-6 sm:gap-8">
                        <div>
                            <label class="text-[10px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 block ml-1">No. WhatsApp / HP</label>
                            <input type="text" name="no_hp" value="{{ auth()->user()->no_hp }}" class="w-full rounded-2xl border-slate-100 bg-slate-50/50 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 font-bold text-base py-4 px-6 transition-all shadow-inner" placeholder="08123456789">
                            <p class="text-[10px] text-slate-400 font-bold italic mt-3 ml-1">Gunakan nomor yang aktif untuk memudahkan koordinasi penjemputan oleh petugas.</p>
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 block ml-1">Alamat Lengkap Penjemputan</label>
                        <textarea name="alamat" rows="4" class="w-full rounded-2xl border-slate-100 bg-slate-50/50 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 font-bold text-base py-4 px-6 transition-all shadow-inner" placeholder="Tuliskan alamat lengkap Anda di sini...">{{ auth()->user()->alamat }}</textarea>
                    </div>

                    <div class="pt-4 sm:pt-6">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-black py-4 sm:py-6 rounded-2xl sm:rounded-[2rem] transition-all shadow-xl shadow-slate-200 active:scale-[0.98] flex items-center justify-center gap-3 group text-sm sm:text-base uppercase tracking-widest">
                            <span>Simpan Perubahan Profil</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Hint -->
        <div class="p-6 sm:p-10 bg-slate-50 rounded-[2rem] border border-slate-100 flex items-start gap-5 sm:gap-6 shadow-inner relative overflow-hidden group">
            <div class="text-2xl sm:text-3xl mt-1 relative z-10">🔒</div>
            <div class="relative z-10">
                <h4 class="font-black text-slate-800 text-sm sm:text-base uppercase tracking-tight mb-1">Keamanan Data</h4>
                <p class="text-slate-500 text-sm sm:text-base font-bold leading-relaxed">Data Anda tersimpan dengan aman di sistem kami dan hanya digunakan untuk keperluan operasional penjemputan sampah Cuanin.</p>
            </div>
        </div>
    </div>
</x-app-layout>
