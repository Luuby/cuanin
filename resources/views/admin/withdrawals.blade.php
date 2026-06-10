<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[10px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Manajemen Penarikan</h2>
            </div>
            <div class="flex items-center">
                <span class="bg-red-50 text-red-600 px-4 py-2 rounded-2xl text-[10px] sm:text-xs font-black uppercase tracking-widest border border-red-100 flex items-center gap-2 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                    {{ $pendingWithdrawals->count() }} Permintaan Pending
                </span>
            </div>
        </div>
    </x-slot>

    <div class="bg-white/70 backdrop-blur-xl border border-slate-100 rounded-3xl sm:rounded-[2.5rem] shadow-xl shadow-slate-200/40 overflow-hidden" 
        x-data="{ 
            showProof: false, 
            selectedWd: null, 
            showReject: false,
            imageUrl: null,
            handleFile(e) {
                const file = e.target.files[0];
                if (file) {
                    this.imageUrl = URL.createObjectURL(file);
                }
            }
        }">
        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-400 font-bold text-[10px] uppercase tracking-widest border-b border-slate-50 bg-slate-50/50">
                    <tr>
                        <th class="px-8 py-5">Nasabah</th>
                        <th class="px-8 py-5">Metode</th>
                        <th class="px-8 py-5">Rekening & Atas Nama</th>
                        <th class="px-8 py-5 text-right">Nominal</th>
                        <th class="px-8 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 font-medium text-slate-700">
                    @forelse($pendingWithdrawals as $wd)
                        <tr class="hover:bg-slate-50/30 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-600 font-black text-sm shadow-inner group-hover:scale-110 transition-transform">
                                        {{ substr($wd->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 tracking-tight text-sm">{{ $wd->user->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ $wd->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 bg-slate-900 text-white rounded-lg text-[10px] font-black uppercase tracking-widest">{{ $wd->metode_pembayaran }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-xs font-extrabold text-slate-800">{{ $wd->nomor_rekening }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter mt-0.5">a/n {{ $wd->atas_nama }}</div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="text-base font-black text-red-600 tracking-tight">Rp {{ number_format($wd->nominal, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center justify-center gap-3">
                                    <button @click="showProof = true; selectedWd = {{ $wd->id_penarikan }}; imageUrl = null" 
                                        class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2.5 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-emerald-200 transition-all active:scale-95">
                                        Proses
                                    </button>
                                    <button @click="showReject = true; selectedWd = {{ $wd->id_penarikan }}" 
                                        class="bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-200 px-4 py-2.5 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all active:scale-95">
                                        Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-32 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30">Semua Permintaan Sudah Diproses</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card List -->
        <div class="block lg:hidden divide-y divide-slate-100 p-2 sm:p-4">
            @forelse($pendingWithdrawals as $wd)
                <div class="py-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-600 font-black text-sm shadow-inner flex-shrink-0">
                                {{ substr($wd->user->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-black text-slate-900 text-base tracking-tight truncate">{{ $wd->user->name }}</p>
                                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">{{ $wd->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-lg font-black text-red-600 tracking-tighter">Rp {{ number_format($wd->nominal, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                        <div class="min-w-0">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Metode</p>
                            <span class="inline-block px-2 py-0.5 bg-slate-900 text-white rounded-md text-[8px] font-black uppercase tracking-widest">{{ $wd->metode_pembayaran }}</span>
                        </div>
                        <div class="border-l border-slate-200 pl-4">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Rekening</p>
                            <p class="text-xs font-bold text-slate-700 truncate tracking-tight">{{ $wd->nomor_rekening }}</p>
                            <p class="text-[8px] text-slate-400 font-bold uppercase truncate mt-0.5">a/n {{ $wd->atas_nama }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button @click="showProof = true; selectedWd = {{ $wd->id_penarikan }}; imageUrl = null" 
                            class="bg-emerald-500 text-white py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-emerald-100 transition-all active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Proses
                        </button>
                        <button @click="showReject = true; selectedWd = {{ $wd->id_penarikan }}" 
                            class="bg-white border border-slate-200 text-slate-400 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            Tolak
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30 flex flex-col items-center gap-4">
                    <div class="text-5xl">💎</div>
                    <p class="text-xs">Semua Permintaan Sudah Diproses</p>
                </div>
            @endforelse
        </div>

        <div x-show="showProof" 
            class="fixed inset-y-0 right-0 sm:left-64 left-0 z-[60] flex items-center justify-center bg-white/10 backdrop-blur-[2px] p-4" 
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="bg-white rounded-[2rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] max-w-sm w-full p-8 border border-slate-100">
                <div class="text-center mb-6">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-4 text-3xl">📸</div>
                    <h3 class="text-lg font-black text-slate-900 tracking-tight uppercase">Bukti Transfer</h3>
                    <p class="text-slate-400 font-medium text-[11px] mt-1 uppercase tracking-wider">Upload resi asli untuk konfirmasi</p>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-4 bg-rose-50 border border-rose-100 rounded-2xl">
                        @foreach($errors->all() as $error)
                            <p class="text-[10px] font-black text-rose-600 uppercase tracking-widest">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form :action="'{{ url('admin/withdrawal') }}/' + selectedWd + '/confirm'" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <label class="relative border-4 border-dashed border-slate-50 rounded-3xl p-4 flex flex-col items-center justify-center cursor-pointer hover:border-emerald-300 hover:bg-emerald-50/30 transition-all group overflow-hidden min-h-[200px]">
                            <template x-if="!imageUrl">
                                <div class="flex flex-col items-center">
                                    <span class="text-4xl mb-3 group-hover:scale-110 transition-transform duration-500">🖼️</span>
                                    <span class="text-[10px] font-black text-slate-500 tracking-widest uppercase">Pilih Gambar</span>
                                </div>
                            </template>
                            <template x-if="imageUrl">
                                <div class="relative w-full rounded-2xl overflow-y-auto border border-slate-100 shadow-sm max-h-64 custom-scrollbar">
                                    <img :src="imageUrl" class="w-full h-auto">
                                    <div class="absolute inset-x-0 bottom-0 bg-black/60 py-2 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="text-white text-[8px] font-black uppercase tracking-widest text-center">Ganti Gambar</span>
                                    </div>
                                </div>
                            </template>
                            <input type="file" name="bukti_transfer" class="hidden" accept="image/*" required @change="handleFile">
                        </label>
                    </div>
                    <div class="flex flex-col gap-2">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white py-3.5 rounded-xl font-black text-[11px] tracking-widest uppercase shadow-lg transition-all active:scale-95">Selesaikan</button>
                        <button type="button" @click="showProof = false" class="w-full py-3 rounded-xl font-black text-slate-400 hover:text-slate-600 transition-all text-[10px] uppercase tracking-widest text-center">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="showReject" 
            class="fixed inset-y-0 right-0 sm:left-64 left-0 z-[60] flex items-center justify-center bg-white/10 backdrop-blur-[2px] p-4" 
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="bg-white rounded-[2rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] max-w-sm w-full p-8 border border-slate-100">
                <div class="text-center mb-6">
                    <div class="w-12 h-12 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center mx-auto mb-4 text-3xl">⚠️</div>
                    <h3 class="text-lg font-black text-slate-900 tracking-tight uppercase tracking-tight">Tolak Permintaan</h3>
                    <p class="text-slate-400 font-medium text-[11px] mt-1 uppercase tracking-wider">Berikan alasan penolakan kepada nasabah</p>
                </div>
                <form :action="'{{ url('admin/withdrawal') }}/' + selectedWd + '/reject'" method="POST">
                    @csrf
                    <div class="mb-6">
                        <textarea name="alasan_ditolak" rows="3" 
                            class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-4 py-3 text-xs focus:outline-none focus:ring-4 focus:ring-rose-500/5 focus:border-rose-200 font-bold text-slate-700 transition-all placeholder:text-slate-300" 
                            placeholder="Alasan penolakan..."
                            required></textarea>
                    </div>
                    <div class="flex flex-col gap-2">
                        <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white py-3.5 rounded-xl font-black text-[11px] tracking-widest uppercase shadow-lg shadow-rose-200 transition-all active:scale-95">Tolak Sekarang</button>
                        <button type="button" @click="showReject = false" class="w-full py-3 rounded-xl font-black text-slate-400 hover:text-slate-600 transition-all text-[10px] uppercase tracking-widest text-center">Batal</button>
                    </div>
                </form>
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
