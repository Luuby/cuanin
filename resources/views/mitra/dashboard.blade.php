<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 animate-fade-in">
            <div>
                <h2 class="font-extrabold text-3xl text-slate-900 tracking-tight">
                    Mitra <span class="text-emerald-600">Overview</span>
                </h2>
                <p class="text-slate-500 text-sm font-medium mt-1">Selamat datang kembali di pusat procurement Cuanin.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-4 py-2 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-2">
                    <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Live Inventory</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="animate-fade-in space-y-6 sm:space-y-10">
        <!-- Warehouse Stats -->
        <div class="relative overflow-hidden bg-slate-900 rounded-[2rem] sm:rounded-[2.5rem] p-6 sm:p-10 md:p-12 shadow-2xl shadow-emerald-900/20">
            <div class="relative z-10 grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-xl sm:text-2xl md:text-3xl font-black text-white leading-tight mb-3 md:mb-4">Gudang Utama <span class="text-emerald-400">Cuanin</span></h3>
                    <p class="text-slate-400 font-bold leading-relaxed mb-6 md:mb-8 max-w-lg text-xs sm:text-base">
                        Pantau ketersediaan volume stok sampah siap beli secara real-time. Hubungi admin logistik kami untuk negosiasi harga partai besar.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                        <a href="{{ route('mitra.catalog') }}" class="w-full sm:w-auto px-6 sm:px-8 py-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-2xl font-black text-sm transition-all shadow-xl shadow-emerald-600/20 flex items-center justify-center gap-3 active:scale-95 text-center">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <span>Buka Katalog Bahan</span>
                        </a>
                        <a href="{{ route('mitra.history') }}" class="w-full sm:w-auto px-6 sm:px-8 py-4 bg-white/10 backdrop-blur-md text-white border border-white/10 hover:bg-white/20 rounded-2xl font-black text-sm transition-all flex items-center justify-center gap-3 active:scale-95 text-center">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            <span>Riwayat PO</span>
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex justify-end relative">
                    <div class="absolute inset-0 bg-emerald-500 blur-[100px] opacity-10 animate-pulse"></div>
                    <svg class="w-40 h-40 text-emerald-500/30 relative z-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z"/></svg>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Left: Quick Stock -->
            <div class="lg:col-span-1 space-y-4 sm:space-y-6">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.3em] px-2">Ketersediaan Stok (Top 3)</p>
                <div class="space-y-4">
                    @foreach($stokSampah as $sampah)
                        <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-100 shadow-lg shadow-slate-200/50 flex items-center justify-between group hover:border-emerald-200 transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-500 transition-colors shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs sm:text-sm font-extrabold text-slate-900 tracking-tight truncate">{{ $sampah->nama_sampah }}</p>
                                    <p class="text-[9px] sm:text-[10px] font-black text-emerald-500 uppercase tracking-widest">{{ $sampah->kategori }}</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-base sm:text-lg font-black text-slate-900 leading-none">{{ number_format($sampah->total_stok ?? 0, 1) }}</p>
                                <p class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Kg</p>
                            </div>
                        </div>
                    @endforeach
                    <a href="{{ route('mitra.catalog') }}" class="block w-full py-4 text-center text-[10px] font-black text-emerald-600 uppercase tracking-widest hover:text-emerald-700 transition-colors bg-emerald-50 rounded-2xl border border-emerald-100 border-dashed">
                        Lihat Semua Katalog →
                    </a>
                </div>
            </div>

            <!-- Right: Recent Activity -->
            <div class="lg:col-span-2">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.3em] px-2 mb-4 sm:mb-6">Aktivitas Terakhir</p>
                <div class="bg-white rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50/50">
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Item & ID</th>
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($riwayatOrders as $order)
                                    <tr class="group hover:bg-slate-50/50 transition-colors">
                                        <td class="px-8 py-5">
                                            <div class="flex items-center gap-4">
                                                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-500 transition-colors shrink-0">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-extrabold text-slate-900 tracking-tight truncate">{{ $order->nama_sampah }}</p>
                                                    <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest">PO-{{ str_pad($order->id_order, 5, '0', STR_PAD_LEFT) }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5 text-right">
                                            <span class="inline-flex px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest
                                                @if($order->status == 'Pending') bg-amber-50 text-amber-600 @endif
                                                @if($order->status == 'Disetujui') bg-blue-50 text-blue-600 @endif
                                                @if($order->status == 'Selesai') bg-emerald-50 text-emerald-600 @endif
                                                @if($order->status == 'Ditolak') bg-red-50 text-red-600 @endif">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-8 py-10 text-center text-slate-300 font-bold italic text-sm tracking-widest uppercase opacity-50">Belum ada aktivitas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile List (Card Style) -->
                    <div class="block sm:hidden divide-y divide-slate-50">
                        @forelse($riwayatOrders as $order)
                            <div class="p-5 flex items-center justify-between group active:bg-slate-50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-9 h-9 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-extrabold text-slate-900 tracking-tight truncate">{{ $order->nama_sampah }}</p>
                                        <p class="text-[8px] font-black text-emerald-600 uppercase tracking-widest">PO-{{ str_pad($order->id_order, 5, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                                <div class="shrink-0 text-right">
                                    <span class="inline-flex px-2 py-0.5 rounded-lg text-[8px] font-black uppercase tracking-widest
                                        @if($order->status == 'Pending') bg-amber-50 text-amber-600 @endif
                                        @if($order->status == 'Disetujui') bg-blue-50 text-blue-600 @endif
                                        @if($order->status == 'Selesai') bg-emerald-50 text-emerald-600 @endif
                                        @if($order->status == 'Ditolak') bg-red-50 text-red-600 @endif">
                                        {{ $order->status }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-300 font-bold italic text-[10px] tracking-widest uppercase opacity-50">Belum ada aktivitas.</div>
                        @endforelse
                    </div>

                    <a href="{{ route('mitra.history') }}" class="block p-5 bg-slate-50 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-slate-900 transition-colors border-t border-slate-100">
                        Buka Riwayat Lengkap →
                    </a>
                </div>
            </div>
        </div>

        <!-- B2B CTA -->
        <div class="relative overflow-hidden bg-slate-900 rounded-[2rem] sm:rounded-[2.5rem] p-8 sm:p-10 md:p-12 text-white shadow-2xl shadow-slate-900/40 mt-10 sm:mt-12">
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-center md:text-left">
                    <h3 class="text-xl sm:text-2xl md:text-3xl font-black mb-2 sm:mb-3 tracking-tight">Dukungan Logistik Spesialis 🚛</h3>
                    <p class="text-slate-400 font-bold text-xs sm:text-base max-w-lg">Sewa armada pengiriman khusus ke pabrik Anda.</p>
                </div>
                <button class="w-full md:w-auto bg-emerald-500 hover:bg-emerald-400 text-white px-8 sm:px-10 py-4 sm:py-5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-emerald-500/20 active:scale-95 flex items-center justify-center gap-3">
                    Chat Admin Logistik
                </button>
            </div>
            <div class="absolute -right-10 -bottom-10 w-64 h-64 border-[32px] border-emerald-500/5 rounded-full"></div>
        </div>
    </div>
</x-app-layout>
