<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-3xl text-slate-900 tracking-tight">
                    Manifes <span class="text-emerald-600">Penjemputan</span>
                </h2>
                <p class="text-slate-500 text-sm font-medium mt-1">Daftar tugas pickup yang harus diproses hari ini.</p>
            </div>
            <a href="{{ route('petugas.dashboard') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all flex items-center gap-2 self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="animate-fade-in space-y-6 sm:space-y-8">
        @forelse($manifes as $tugas)
            <div class="bg-white rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 p-6 sm:p-10 shadow-xl shadow-slate-200/50 group hover:border-emerald-200 transition-all relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-slate-50 rounded-full blur-3xl -mr-32 -mt-32 opacity-50 transition-all group-hover:bg-emerald-50"></div>
                
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 sm:gap-8 relative z-10">
                    <div class="flex-1 w-full">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="h-12 w-12 sm:h-14 sm:w-14 bg-slate-900 rounded-2xl sm:rounded-[1.25rem] flex items-center justify-center text-white font-black text-lg sm:text-xl shadow-lg shrink-0">
                                {{ substr($tugas->user->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight truncate">{{ $tugas->user->name }}</h4>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    <span class="px-2.5 py-1 rounded-full text-[8px] sm:text-[9px] font-black uppercase tracking-widest flex items-center gap-1.5
                                        @if($tugas->status == 'Menunggu') bg-amber-50 text-amber-600 border border-amber-100 @else bg-sky-50 text-sky-600 border border-sky-100 @endif">
                                        <div class="w-1.5 h-1.5 rounded-full {{ $tugas->status == 'Menunggu' ? 'bg-amber-500 animate-pulse' : 'bg-sky-500 animate-pulse' }}"></div>
                                        {{ $tugas->status }}
                                    </span>
                                    <span class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest pl-2 border-l border-slate-200">#TS-{{ str_pad($tugas->id_jemput, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 text-slate-600 font-bold text-sm sm:text-base mb-6 sm:mb-8 max-w-2xl leading-relaxed">
                            <div class="mt-0.5 w-7 h-7 sm:w-8 sm:h-8 bg-slate-50 flex items-center justify-center rounded-lg text-base sm:text-lg shrink-0 shadow-inner">📍</div>
                            <span class="pt-0.5">{{ $tugas->alamat_jemput }}</span>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 bg-slate-50/50 rounded-3xl p-5 sm:p-6 border border-slate-100 backdrop-blur-sm shadow-inner">
                            <div>
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 sm:mb-2">Item</span>
                                <span class="text-xs sm:text-sm font-black text-slate-700 tracking-tight block truncate">{{ $tugas->transaksi->first()->jenis_sampah->nama_sampah }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 sm:mb-2">Estimasi</span>
                                <span class="text-xs sm:text-sm font-black text-slate-700 tracking-tight block">{{ $tugas->transaksi->first()->berat_estimasi }} kg</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 sm:mb-2">Jadwal</span>
                                <span class="text-xs sm:text-sm font-black text-slate-700 tracking-tight block">{{ \Carbon\Carbon::parse($tugas->tanggal_jemput)->translatedFormat('d M Y') }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 sm:mb-2">Kontak</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $tugas->user->no_hp) }}" target="_blank" class="text-xs sm:text-sm font-black text-emerald-600 hover:text-emerald-500 transition-colors flex items-center gap-1 group/wa">
                                    <span class="truncate">{{ $tugas->user->no_hp ?? '-' }}</span>
                                    <svg class="w-3 h-3 flex-shrink-0 group-hover/wa:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="w-full lg:w-72 mt-2 lg:mt-0">
                        @if($tugas->status == 'Menunggu')
                            <form action="{{ route('petugas.pickup.process', $tugas->id_jemput) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white p-4 sm:p-5 rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-[.2em] transition-all shadow-xl shadow-slate-200 active:scale-95 flex items-center justify-center gap-3 group/btn">
                                    <span>Ambil Tugas</span>
                                    <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                            </form>
                        @else
                            <form action="{{ route('petugas.pickup.weight', $tugas->id_jemput) }}" method="POST" class="space-y-3 sm:space-y-4">
                                @csrf
                                <div class="relative group/input">
                                    <input type="number" step="0.1" name="berat_aktual" 
                                        class="w-full rounded-2xl border-slate-100 bg-emerald-50/50 py-4 sm:py-5 px-4 sm:px-6 font-black text-emerald-700 text-xl sm:text-2xl placeholder-emerald-300 focus:ring-4 focus:ring-emerald-500/10 transition-all border-dashed border-2 text-center shadow-inner" 
                                        placeholder="0.0" required>
                                    <div class="absolute right-5 sm:right-6 top-1/2 -translate-y-1/2 font-black text-emerald-300 uppercase text-[8px] tracking-widest pointer-events-none">Kg</div>
                                </div>
                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white p-4 sm:p-5 rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-[.2em] transition-all shadow-xl shadow-emerald-200 active:scale-95 flex items-center justify-center gap-3">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span>Simpan Timbangan</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-32 bg-white rounded-[3rem] border border-dashed border-slate-200">
                <div class="text-7xl mb-8 grayscale opacity-30">🚛</div>
                <h4 class="text-xl font-extrabold text-slate-900 tracking-tight mb-2">Semua Beres!</h4>
                <p class="font-black text-slate-400 uppercase tracking-[0.3em] text-[10px]">Standby Mode • Belum ada antrian tugas baru</p>
            </div>
        @endforelse

        <div class="mt-8">
            {{ $manifes->links() }}
        </div>
    </div>
</x-app-layout>
