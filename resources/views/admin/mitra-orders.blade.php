<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
            <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Permintaan Pembelian Mitra (B2B)</h2>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 transition-all">
            <div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight uppercase">Daftar Pesanan <span class="text-indigo-600">Mitra</span></h3>
                <p class="text-slate-500 font-bold text-sm mt-1">Kelola pengajuan pembelian komoditas dari mitra bisnis Cuanin.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex-1 sm:flex-none px-5 py-4 bg-white border border-slate-100 rounded-2xl shadow-sm">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Total Pengajuan</p>
                    <p class="text-xl font-black text-slate-900">{{ count($orders) }} <span class="text-[10px] text-slate-400">Order</span></p>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-3xl sm:rounded-[2.5rem] shadow-2xl shadow-slate-200/40 overflow-hidden">
            <!-- Desktop Table -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 border-b border-slate-100/50 text-slate-400 font-black text-[10px] uppercase tracking-[0.3em]">
                        <tr>
                            <th class="px-8 py-6">Profil Mitra</th>
                            <th class="px-8 py-6">Komoditas</th>
                            <th class="px-8 py-6 text-center">Volume (Kg)</th>
                            <th class="px-8 py-6 text-center">Status</th>
                            <th class="px-8 py-6 text-right">Aksi Operasional</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-slate-700">
                        @forelse($orders as $order)
                            <tr class="hover:bg-indigo-50/30 transition-all group">
                                <td class="px-8 py-6 font-medium">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-indigo-500 text-white flex items-center justify-center font-black text-sm shadow-lg shadow-indigo-500/20 group-hover:scale-110 transition-transform">
                                            {{ substr($order->mitra_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="block font-black text-slate-900 text-sm tracking-tight">{{ $order->mitra_name }}</span>
                                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Business Partner</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-indigo-400"></div>
                                        <span class="font-bold text-slate-700 text-sm italic">{{ $order->nama_sampah }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="text-lg font-black text-slate-900 tracking-tighter">{{ number_format($order->berat_order, 1) }}</span>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Kg</span>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest inline-block shadow-sm
                                        @if($order->status == 'Pending') bg-amber-100 text-amber-700
                                        @elseif($order->status == 'Disetujui') bg-blue-100 text-blue-700
                                        @elseif($order->status == 'Selesai') bg-emerald-100 text-emerald-700
                                        @elseif($order->status == 'Ditolak') bg-rose-100 text-rose-700
                                        @endif">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-3 transition-opacity">
                                        @if($order->status == 'Pending')
                                            <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Disetujui">
                                                <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-500 text-white hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20 active:scale-90" title="Setujui">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Ditolak">
                                                <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-rose-500 text-white hover:bg-rose-600 transition-all shadow-lg shadow-rose-500/20 active:scale-90" title="Tolak">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </form>
                                        @elseif($order->status == 'Disetujui')
                                            <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Selesai">
                                                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-white hover:bg-emerald-600 font-black text-[10px] uppercase tracking-[0.2em] transition-all shadow-lg shadow-emerald-500/20 active:scale-95 flex items-center gap-2">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                                    Selesaikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-slate-300 font-bold italic text-xs tracking-widest">PROCESSED</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-24 text-center">
                                    <div class="w-20 h-20 bg-slate-50 rounded-[2rem] flex items-center justify-center text-4xl mx-auto mb-6 shadow-inner">📦</div>
                                    <p class="font-black text-slate-300 uppercase tracking-[0.3em] text-xs">Belum ada permintaan mitra.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile List -->
            <div class="block lg:hidden divide-y divide-slate-100">
                <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-100 text-slate-400 font-black text-[10px] uppercase tracking-[0.2em]">
                    Daftar Pesanan Mitra
                </div>
                @forelse($orders as $order)
                    <div class="p-6 space-y-6 hover:bg-slate-50/50 transition-all">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0 flex-1">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-500 text-white flex items-center justify-center font-black text-sm shadow-lg shadow-indigo-500/20 flex-shrink-0">
                                    {{ substr($order->mitra_name, 0, 1) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="block font-black text-slate-900 text-sm tracking-tight truncate">{{ $order->mitra_name }}</span>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Business Partner</span>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest flex-shrink-0
                                @if($order->status == 'Pending') bg-amber-100 text-amber-700
                                @elseif($order->status == 'Disetujui') bg-blue-100 text-blue-700
                                @elseif($order->status == 'Selesai') bg-emerald-100 text-emerald-700
                                @elseif($order->status == 'Ditolak') bg-rose-100 text-rose-700
                                @endif">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                            <div class="min-w-0 flex-1">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Komoditas</p>
                                <p class="text-xs font-bold text-slate-700 italic truncate">{{ $order->nama_sampah }}</p>
                            </div>
                            <div class="border-l border-slate-200 pl-4 text-right">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Volume</p>
                                <p class="text-base font-black text-slate-900 tracking-tighter">
                                    {{ number_format($order->berat_order, 1) }} <span class="text-xs">Kg</span>
                                </p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-2">
                            @if($order->status == 'Pending')
                                <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="status" value="Disetujui">
                                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-blue-500 text-white font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-500/20 active:scale-95 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        Setujui
                                    </button>
                                </form>
                                <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="status" value="Ditolak">
                                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-white border border-rose-100 text-rose-500 font-black text-[10px] uppercase tracking-widest active:scale-95 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Tolak
                                    </button>
                                </form>
                            @elseif($order->status == 'Disetujui')
                                <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="w-full">
                                    @csrf
                                    <input type="hidden" name="status" value="Selesai">
                                    <button type="submit" class="w-full py-4 rounded-2xl bg-emerald-500 text-white font-black text-[10px] uppercase tracking-[0.2em] transition-all shadow-xl shadow-emerald-500/20 active:scale-95 flex items-center justify-center gap-3">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        Selesaikan Pesanan
                                    </button>
                                </form>
                            @else
                                <div class="w-full text-center py-2 bg-slate-50 rounded-xl border border-slate-100">
                                    <span class="text-slate-300 font-bold italic text-[10px] uppercase tracking-widest">Pesanan Selesai Terproses</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-8 py-24 text-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-[2rem] flex items-center justify-center text-4xl mx-auto mb-6 shadow-inner">📦</div>
                        <p class="font-black text-slate-300 uppercase tracking-[0.3em] text-xs">Belum ada permintaan mitra.</p>
                    </div>
                @endforelse
            </div>
        </div>
        </div>
    </div>
</x-app-layout>
