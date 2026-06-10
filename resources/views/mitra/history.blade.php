<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-3xl text-slate-900 tracking-tight">
                    Riwayat <span class="text-emerald-600">Pengadaan</span>
                </h2>
                <p class="text-slate-500 text-sm font-medium mt-1">Pantau status Purchase Order (PO) Anda secara real-time.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('mitra.dashboard') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-8 sm:mb-10 animation-fade-in">
        <!-- Total Orders -->
        <div class="bg-white p-6 sm:p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
            <div class="relative z-10">
                <p class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 sm:mb-3">Total Purchase Order</p>
                <div class="flex items-end gap-2 sm:gap-3">
                    <h3 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $stats['total_order'] }}</h3>
                    <span class="text-xs sm:text-sm font-bold text-slate-400 mb-0.5 sm:mb-1.5 uppercase tracking-wider leading-none">Pesanan</span>
                </div>
            </div>
            <div class="absolute -right-6 -bottom-6 w-20 h-20 sm:w-24 sm:h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
            <div class="absolute right-5 top-5 sm:right-6 sm:top-6 w-10 h-10 sm:w-12 sm:h-12 bg-slate-50 rounded-xl sm:rounded-2xl flex items-center justify-center text-slate-400">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
        </div>

        <!-- Total Berat -->
        <div class="bg-white p-6 sm:p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
            <div class="relative z-10">
                <p class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 sm:mb-3">Total Berat Pengadaan</p>
                <div class="flex items-end gap-2 sm:gap-3">
                    <h3 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ number_format($stats['total_berat'], 1) }}</h3>
                    <span class="text-xs sm:text-sm font-bold text-slate-400 mb-0.5 sm:mb-1.5 uppercase tracking-wider leading-none">Kg</span>
                </div>
            </div>
            <div class="absolute -right-6 -bottom-6 w-20 h-20 sm:w-24 sm:h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
            <div class="absolute right-5 top-5 sm:right-6 sm:top-6 w-10 h-10 sm:w-12 sm:h-12 bg-slate-50 rounded-xl sm:rounded-2xl flex items-center justify-center text-slate-400">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
    </div>

    <!-- History Container -->
    <div class="bg-white/70 backdrop-blur-xl rounded-[2.5rem] border border-white/50 shadow-2xl shadow-slate-200/50 overflow-hidden mb-12 animate-fade-in relative">
        <div class="p-6 sm:p-10 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight uppercase">Purchase Order (B2B) Logs</h3>
                <p class="text-slate-400 text-[10px] sm:text-xs font-bold uppercase tracking-widest mt-1">Riwayat lengkap pengadaan bahan baku utama.</p>
            </div>
            <div class="px-5 py-2.5 bg-emerald-50 rounded-2xl border border-emerald-100/50 self-start group hover:bg-emerald-100 transition-colors">
                <span class="text-[10px] sm:text-[11px] font-black text-emerald-600 uppercase tracking-widest">Total Pesanan: {{ $riwayatOrders->total() }}</span>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-10 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">ID & Tanggal</th>
                        <th class="px-10 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">Item Pengadaan</th>
                        <th class="px-10 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">Volume</th>
                        <th class="px-10 py-6 text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">Status PO</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($riwayatOrders as $order)
                        <tr class="group hover:bg-slate-50/80 transition-all duration-300">
                            <td class="px-10 py-6">
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-black text-emerald-600 mb-0.5 whitespace-nowrap tracking-wider">PO-{{ str_pad($order->id_order, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d M Y') }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-sm font-black text-slate-800 tracking-tight">
                                {{ $order->nama_sampah }}
                            </td>
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shadow-sm border border-emerald-100/50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <span class="text-base font-black text-slate-900 tracking-tighter">{{ number_format($order->berat_order, 1) }} <span class="text-slate-400 text-[10px] font-black uppercase ml-0.5 tracking-widest">kg</span></span>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <span class="inline-flex px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-[0.15em] shadow-sm border
                                    @if($order->status == 'Pending') bg-amber-50 text-amber-600 border-amber-100 @endif
                                    @if($order->status == 'Disetujui') bg-blue-50 text-blue-600 border-blue-100 @endif
                                    @if($order->status == 'Selesai') bg-emerald-50 text-emerald-600 border-emerald-100 @endif
                                    @if($order->status == 'Ditolak') bg-red-50 text-red-600 border-red-100 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-10 py-20 text-center">
                                <div class="flex flex-col items-center justify-center opacity-30 grayscale">
                                    <div class="w-20 h-20 bg-slate-100 rounded-[2rem] flex items-center justify-center mb-5">
                                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-[0.3em]">Belum Ada Aktivitas Purchase Order</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile List View (WOW Factor) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($riwayatOrders as $order)
                <div class="p-6 space-y-5 group active:bg-slate-50 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col gap-1">
                            <span class="text-[10px] font-black text-emerald-600 tracking-[0.2em] uppercase">PO-{{ str_pad($order->id_order, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d M Y') }}</span>
                        </div>
                        <span class="inline-flex px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm border
                            @if($order->status == 'Pending') bg-amber-50 text-amber-600 border-amber-100 @endif
                            @if($order->status == 'Disetujui') bg-blue-50 text-blue-600 border-blue-100 @endif
                            @if($order->status == 'Selesai') bg-emerald-50 text-emerald-600 border-emerald-100 @endif
                            @if($order->status == 'Ditolak') bg-red-50 text-red-600 border-red-100 @endif">
                            {{ $order->status }}
                        </span>
                    </div>
                    <div class="bg-slate-50/80 backdrop-blur-sm p-5 rounded-3xl border border-slate-100/50 flex items-center justify-between group-hover:bg-white group-hover:shadow-lg transition-all duration-500">
                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-2xl bg-white shadow-sm flex items-center justify-center text-emerald-600 group-hover:rotate-6 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <span class="text-sm font-black text-slate-800 tracking-tight truncate max-w-[120px]">{{ $order->nama_sampah }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-lg font-black text-slate-900 tracking-tighter">{{ number_format($order->berat_order, 1) }}</span>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-0.5">kg</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-16 text-center">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] italic">Belum Ada Aktivitas PO</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Section -->
        @if($riwayatOrders->hasPages())
            <div class="p-8 sm:p-10 bg-slate-50/50 border-t border-slate-100 mt-2">
                <div class="pagination-wrapper px-4">
                    {{ $riwayatOrders->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Custom Pagination Style -->
    <style>
        .pagination-wrapper nav { display: flex; align-items: center; justify-content: space-between; }
        .pagination-wrapper .relative.z-0 { display: flex; box-shadow: none; gap: 0.5rem; }
        .pagination-wrapper .relative.z-0 > span, 
        .pagination-wrapper .relative.z-0 > a { 
            border-radius: 1rem !important;
            border: none !important;
            background-color: white !important;
            color: #475569 !important; /* slate-600 */
            font-weight: 900 !important;
            font-size: 10px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.1em !important;
            padding: 0.75rem 1.25rem !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
            transition: all 0.2s;
        }
        .pagination-wrapper .relative.z-0 > a:hover {
            background-color: #f1f5f9 !important; /* slate-100 */
        }
        .pagination-wrapper .relative.z-0 > span[aria-current="page"],
        .pagination-wrapper .relative.z-0 > a[aria-current="page"] {
            background-color: #0f172a !important; /* slate-900 */
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        }
        
        @media (max-width: 640px) {
            .pagination-wrapper nav > div:first-child { display: none; }
            .pagination-wrapper nav > div:last-child { width: 100%; display: flex; justify-content: center; }
            .pagination-wrapper .relative.z-0 { gap: 0.375rem; }
            .pagination-wrapper .relative.z-0 > a, 
            .pagination-wrapper .relative.z-0 > span { 
                padding: 0.625rem 0.875rem !important;
                font-size: 9px !important;
            }
        }
    </style>
</x-app-layout>
