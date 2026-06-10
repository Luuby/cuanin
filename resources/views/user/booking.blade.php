<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">User Area</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Setor Sampah</h2>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto" x-data="{ 
        id_sampah: '', 
        berat: 0, 
        prices: {
            @foreach($jenisSampah as $sampah)
                '{{ $sampah->id_sampah }}': {{ $sampah->harga_per_kg }},
            @endforeach
        },
        get estimasi_cuan() {
            if(!this.id_sampah || !this.berat) return 0;
            return this.prices[this.id_sampah] * this.berat;
        }
    }">
        <div class="bg-white/70 backdrop-blur-xl rounded-3xl sm:rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white/50 p-6 md:p-12">
            <div class="flex items-center gap-4 sm:gap-5 mb-8 sm:mb-10">
                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-emerald-500 rounded-2xl flex items-center justify-center text-2xl sm:text-3xl shadow-lg shadow-emerald-500/20">🚛</div>
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight uppercase">Booking Penjemputan</h3>
                    <p class="text-slate-500 font-bold text-xs sm:text-sm">Pilih kategori sampah dan atur jadwal penjemputanmu.</p>
                </div>
            </div>
            
            <form action="{{ route('user.booking.store') }}" method="POST" class="space-y-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Kategori Sampah</label>
                        <select name="id_sampah" x-model="id_sampah" class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 font-bold text-sm py-4 sm:py-5 px-5 sm:px-6 transition-all appearance-none cursor-pointer shadow-inner">
                            <option value="">Pilih Kategori</option>
                            @foreach($jenisSampah as $sampah)
                                <option value="{{ $sampah->id_sampah }}">{{ $sampah->nama_sampah }} (Rp {{ number_format($sampah->harga_per_kg, 0, ',', '.') }}/kg)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Estimasi Berat (Kg)</label>
                        <div class="relative group">
                            <input type="number" step="0.1" name="berat_estimasi" x-model="berat" class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 font-bold text-sm py-4 sm:py-5 px-5 sm:px-6 transition-all shadow-inner" placeholder="0.0">
                            <span class="absolute right-6 top-1/2 -translate-y-1/2 text-slate-400 font-black text-[10px] uppercase tracking-widest bg-white/80 px-2 py-1 rounded-md">Kilogram</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-slate-900 to-emerald-900 rounded-3xl sm:rounded-[2rem] p-6 sm:p-10 text-white shadow-2xl relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/5 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-[10px] font-black text-emerald-400 uppercase tracking-[0.2em] mb-2">Estimasi Cuan Diterima</p>
                            <div class="flex items-baseline gap-2">
                                <span class="text-xl sm:text-2xl font-black text-emerald-500/50">Rp</span>
                                <h4 class="text-4xl sm:text-5xl font-black tracking-tighter" x-text="estimasi_cuan.toLocaleString('id-ID')">0</h4>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-4xl shadow-inner">💰</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-10">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Tanggal Penjemputan</label>
                        <input type="date" name="tanggal_jemput" class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 font-bold text-sm py-4 sm:py-5 px-5 sm:px-6 transition-all shadow-inner">
                        <p class="mt-2 text-[10px] font-bold text-slate-400 italic flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            Petugas akan datang sesuai jadwal yang Anda tentukan.
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Alamat Lengkap Penjemputan</label>
                    <textarea name="alamat_jemput" rows="3" class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 font-bold text-sm py-4 sm:py-5 px-5 sm:px-6 transition-all shadow-inner" placeholder="Tuliskan alamat lengkap penjemputan...">{{ auth()->user()->alamat }}</textarea>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-black py-5 sm:py-7 rounded-2xl sm:rounded-[2rem] transition-all shadow-2xl shadow-slate-300 active:scale-[0.98] flex items-center justify-center gap-4 group text-xs uppercase tracking-[0.2em]">
                        <span>Konfirmasi Booking</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-8 sm:mt-10 bg-emerald-50/50 backdrop-blur-sm rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-8 border border-emerald-100 flex items-center gap-6">
            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white rounded-2xl flex items-center justify-center text-2xl sm:text-3xl shadow-sm border border-emerald-100 flex-shrink-0">💡</div>
            <div>
                <h4 class="font-black text-emerald-900 uppercase text-[10px] sm:text-xs tracking-widest mb-1">Tips Cuan</h4>
                <p class="text-emerald-700/80 font-bold text-xs sm:text-sm">Pastikan sampah sudah dipilah sesuai kategori untuk mempercepat proses penimbangan oleh petugas kami!</p>
            </div>
        </div>
    </div>
</x-app-layout>
