<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-3xl text-slate-900 tracking-tight">
                    Katalog <span class="text-emerald-600">Sampah</span>
                </h2>
                <p class="text-slate-500 text-sm font-medium mt-1">Cek ketersediaan stok sampah dan buat penawaran pembelian (PO).</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('mitra.dashboard') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div x-data="{ showOrder: false, selectedSampah: null }" class="animate-fade-in">
        <!-- Inventory List -->
        <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.3em] mb-4 sm:mb-6 px-2">Katalog Item Tersedia</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 mb-12 sm:mb-16">
            @foreach($stokSampah as $sampah)
                <div class="group relative bg-white rounded-[2rem] p-6 sm:p-7 border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-emerald-900/10 hover:border-emerald-200 transition-all duration-500 flex flex-col justify-between overflow-hidden">
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4 sm:mb-6">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-slate-50 group-hover:bg-emerald-500 rounded-xl sm:rounded-2xl flex items-center justify-center text-slate-400 group-hover:text-white transition-all duration-500 shadow-inner shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <div class="text-right">
                                <span class="block text-[8px] sm:text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Stock Ready</span>
                                <span class="text-xl sm:text-2xl font-black text-slate-900 leading-none">{{ number_format($sampah->total_stok ?? 0, 1) }} <span class="text-[10px] sm:text-xs font-bold text-slate-400">kg</span></span>
                            </div>
                        </div>

                        <h4 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight group-hover:text-emerald-700 transition-colors truncate">{{ $sampah->nama_sampah }}</h4>
                        <div class="flex items-center gap-2 mt-1 mb-4 sm:mb-6">
                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-md italic font-black uppercase text-[8px] tracking-widest border border-emerald-100">{{ $sampah->kategori }}</span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="flex justify-between text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">
                                <span>Gudang</span>
                                <span>{{ min(round(($sampah->total_stok / 1000) * 100), 100) }}%</span>
                            </div>
                            <div class="h-2 w-full bg-slate-50 rounded-full overflow-hidden border border-slate-100 p-[1px]">
                                <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full transition-all duration-1000 group-hover:shadow-[0_0_12px_rgba(16,185,129,0.4)]" style="width: {{ min(($sampah->total_stok / 1000) * 100, 100) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <button @click="showOrder = true; selectedSampah = {{ $sampah }}" 
                        class="relative z-10 w-full py-3.5 sm:py-4 bg-slate-900 group-hover:bg-emerald-600 text-white rounded-2xl font-extrabold text-[10px] sm:text-xs uppercase tracking-widest transition-all duration-500 shadow-xl shadow-slate-200 group-hover:shadow-emerald-600/30 active:scale-95 flex items-center justify-center gap-2 mt-2 sm:mt-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        Buat Penawaran PO
                    </button>

                    <!-- Background Pattern -->
                    <div class="absolute -right-4 -bottom-4 text-slate-50 group-hover:text-emerald-50 transition-colors duration-500 pointer-events-none">
                        <svg class="w-24 h-24 sm:w-32 sm:h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4z"/></svg>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Order Modal (Refined to match Premium Style) -->
        <div x-show="showOrder" 
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 overflow-x-hidden overflow-y-auto"
            x-cloak>
            
            <!-- Modal Backdrop (Lighter & Premium) -->
            <div x-show="showOrder"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-transparent" @click="showOrder = false"></div>

            <!-- Modal Content -->
            <div class="relative bg-white rounded-[2.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.3)] border border-white/20 max-w-sm w-full p-6 sm:p-8 overflow-hidden transform transition-all"
                x-show="showOrder"
                @click.away="showOrder = false"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-8"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-8">
                
                <!-- Close Button -->
                <button @click="showOrder = false" class="absolute top-6 right-6 w-9 h-9 rounded-xl bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all flex items-center justify-center shadow-sm z-20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="mb-8 text-center relative z-10">
                    <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 tracking-tight uppercase leading-none">PO <span class="text-blue-600 font-black">B2B</span></h3>
                    <div class="mt-2 flex items-center justify-center gap-2">
                        <span class="px-4 py-1.5 bg-slate-50 rounded-xl text-[10px] font-black text-slate-500 uppercase tracking-widest border border-slate-100" x-text="selectedSampah?.nama_sampah"></span>
                    </div>
                </div>
                
                <form action="{{ route('mitra.order.store') }}" method="POST" class="space-y-6 relative z-10">
                    @csrf
                    <input type="hidden" name="id_sampah" :value="selectedSampah?.id_sampah">
                    
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 block ml-1">Volume Pembelian</label>
                        <div class="relative">
                            <input type="number" step="0.1" name="berat_order" 
                                class="w-full border-slate-100 bg-slate-50 rounded-2xl py-5 font-black text-blue-600 text-3xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all px-7 shadow-inner" 
                                required placeholder="0.0">
                            <div class="absolute right-7 top-1/2 -translate-y-1/2 font-black text-slate-300 uppercase text-[10px] tracking-[0.2em]">KG</div>
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 block ml-1">Keterangan Pengiriman</label>
                        <textarea name="keterangan" rows="2" 
                            class="w-full border-slate-100 bg-slate-50 rounded-2xl py-4 font-bold text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all px-6 shadow-inner placeholder:text-slate-300" 
                            placeholder="Contoh: Pengambilan hari Senin h-1 jam 08:00..."></textarea>
                    </div>

                    <div class="pt-2 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-black py-5 rounded-2xl transition-all shadow-xl shadow-slate-200 active:scale-[0.98] flex items-center justify-center gap-3 text-xs uppercase tracking-widest">
                            <span>Kirim Purchase Order</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                        <button type="button" @click="showOrder = false" class="w-full py-4 text-slate-400 hover:text-slate-900 font-black text-[10px] uppercase tracking-widest transition-all">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
