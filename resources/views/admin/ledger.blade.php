<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
            <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Buku Besar Kas (Ledger)</h2>
        </div>
    </x-slot>

    <div class="space-y-10">
    @php
        $totalPemasukanMitra = $mitraOrders->sum(function($order) {
            return $order->berat_order * $order->harga_per_kg;
        });
        $totalPemasukanNasabah = $transactions->sum('total_harga');
        $totalPengeluaran = $withdrawals->sum('nominal');
    @endphp

    <div class="space-y-10" x-data="{ activeTab: 'penarikan', showLightbox: false, lightboxUrl: '' }">
        <!-- Premium Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card Mitra -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl sm:rounded-[2rem] p-6 sm:p-7 text-white shadow-2xl shadow-emerald-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-4 sm:mb-5 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-[10px] sm:text-xs font-bold text-emerald-100 uppercase tracking-widest opacity-80">Kas Masuk (Mitra)</p>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mt-1 tracking-tight">Rp {{ number_format($totalPemasukanMitra, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-lg text-[10px] font-bold uppercase tracking-wider">{{ $mitraOrders->count() }} Penjualan</span>
                        <span class="text-[10px] font-bold text-emerald-100 opacity-60 italic">Selesai</span>
                    </div>
                </div>
            </div>

            <!-- Card Penarikan -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-rose-500 to-pink-600 rounded-3xl sm:rounded-[2rem] p-6 sm:p-7 text-white shadow-2xl shadow-rose-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-4 sm:mb-5 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <p class="text-[10px] sm:text-xs font-bold text-rose-100 uppercase tracking-widest opacity-80">Kas Keluar (User)</p>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mt-1 tracking-tight">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-lg text-[10px] font-bold uppercase tracking-wider">{{ $withdrawals->count() }} Penarikan</span>
                        <span class="text-[10px] font-bold text-rose-100 opacity-60 italic">Diselesaikan</span>
                    </div>
                </div>
            </div>

            <!-- Card Tabungan -->
            <div class="relative group overflow-hidden bg-gradient-to-br from-indigo-500 to-violet-600 rounded-3xl sm:rounded-[2rem] p-6 sm:p-7 text-white shadow-2xl shadow-indigo-200/50 transition-all hover:scale-[1.02] duration-500">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-4 sm:mb-5 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <p class="text-[10px] sm:text-xs font-bold text-indigo-100 uppercase tracking-widest opacity-80">Tabungan Nasabah</p>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mt-1 tracking-tight">Rp {{ number_format($totalPemasukanNasabah, 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-lg text-[10px] font-bold uppercase tracking-wider">{{ $transactions->count() }} Transaksi</span>
                        <span class="text-[10px] font-bold text-indigo-100 opacity-60 italic">Terkumpul</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabbed Interface for Tables -->
        <div class="bg-white/70 backdrop-blur-xl border border-slate-100 rounded-3xl sm:rounded-[2.5rem] shadow-xl shadow-slate-200/40 p-2 sm:p-5">
            <!-- Tab Headers -->
            <div class="flex flex-wrap items-center gap-2 mb-6 p-2 bg-slate-100/50 rounded-2xl w-fit mx-auto sm:mx-0">
                <button @click="activeTab = 'mitra'" 
                    :class="activeTab === 'mitra' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-6 py-2.5 rounded-xl font-bold text-sm transition-all duration-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full" :class="activeTab === 'mitra' ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                    Penjualan Mitra
                </button>
                <button @click="activeTab = 'nasabah'" 
                    :class="activeTab === 'nasabah' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-6 py-2.5 rounded-xl font-bold text-sm transition-all duration-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full" :class="activeTab === 'nasabah' ? 'bg-indigo-500' : 'bg-slate-300'"></span>
                    Tabungan Sampah
                </button>
                <button @click="activeTab = 'penarikan'" 
                    :class="activeTab === 'penarikan' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-6 py-2.5 rounded-xl font-bold text-sm transition-all duration-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full" :class="activeTab === 'penarikan' ? 'bg-rose-500' : 'bg-slate-300'"></span>
                    Penarikan Saldo
                </button>
            </div>

            <!-- Tab Contents -->
            <div class="overflow-hidden">
                <!-- Mitra Tab -->
                <div x-show="activeTab === 'mitra'" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <!-- Desktop Table -->
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="text-slate-400 font-bold text-[10px] uppercase tracking-widest border-b border-slate-50">
                                <tr>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Mitra</th>
                                    <th class="px-6 py-4">Jenis Sampah</th>
                                    <th class="px-6 py-4 text-center">Berat</th>
                                    <th class="px-6 py-4 text-right">Nilai Jual</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 font-medium text-slate-700">
                                @forelse($mitraOrders as $order)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-6 py-4">
                                            <p class="text-slate-400 text-[10px] font-bold">{{ \Carbon\Carbon::parse($order->updated_at)->format('d M') }}</p>
                                            <p class="text-slate-400 text-[10px]">{{ \Carbon\Carbon::parse($order->updated_at)->format('H:i') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-extrabold shadow-sm">{{ substr($order->mitra_name, 0, 1) }}</div>
                                                <span class="font-bold text-slate-800 tracking-tight">{{ $order->mitra_name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[11px] font-extrabold uppercase">{{ $order->nama_sampah }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center font-bold">{{ number_format($order->berat_order, 1, ',', '.') }} <span class="text-slate-300 font-medium text-[10px]">KG</span></td>
                                        <td class="px-6 py-4 text-right font-extrabold text-emerald-600 text-base">Rp {{ number_format($order->berat_order * $order->harga_per_kg, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30">Belum ada penjualan selesai</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Card List -->
                    <div class="block lg:hidden divide-y divide-slate-100">
                        @forelse($mitraOrders as $order)
                            <div class="py-6 space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3 min-w-0 flex-1">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-extrabold shadow-sm flex-shrink-0">{{ substr($order->mitra_name, 0, 1) }}</div>
                                        <div class="min-w-0">
                                            <p class="font-black text-slate-900 text-sm tracking-tight truncate">{{ $order->mitra_name }}</p>
                                            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">{{ \Carbon\Carbon::parse($order->updated_at)->format('d M') }} • {{ \Carbon\Carbon::parse($order->updated_at)->format('H:i') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="text-lg font-black text-emerald-600 tracking-tighter">Rp {{ number_format($order->berat_order * $order->harga_per_kg, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                                    <div class="min-w-0">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Sampah</p>
                                        <p class="text-xs font-bold text-slate-700 truncate capitalize">{{ $order->nama_sampah }}</p>
                                    </div>
                                    <div class="border-l border-slate-200 pl-4 text-right">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Volume</p>
                                        <p class="text-sm font-black text-slate-900 tracking-tight">{{ number_format($order->berat_order, 1, ',', '.') }} <span class="text-[10px]">KG</span></p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-12 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30">Belum ada penjualan selesai</div>
                        @endforelse
                    </div>
                </div>

                <!-- Nasabah Tab -->
                <div x-show="activeTab === 'nasabah'" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <!-- Desktop Table -->
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="text-slate-400 font-bold text-[10px] uppercase tracking-widest border-b border-slate-50">
                                <tr>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Nasabah</th>
                                    <th class="px-6 py-4">Jenis Sampah</th>
                                    <th class="px-6 py-4 text-center">Berat</th>
                                    <th class="px-6 py-4 text-right">Nilai Tabungan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 font-medium text-slate-700">
                                @forelse($transactions as $trx)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-6 py-4">
                                            <p class="text-slate-400 text-[10px] font-bold">{{ $trx->updated_at->format('d M') }}</p>
                                            <p class="text-slate-400 text-[10px]">{{ $trx->updated_at->format('H:i') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-extrabold shadow-sm">{{ substr($trx->user->name, 0, 1) }}</div>
                                                <span class="font-bold text-slate-800 tracking-tight">{{ $trx->user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[11px] font-extrabold uppercase">{{ $trx->jenis_sampah->nama_sampah }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center font-bold">{{ $trx->berat_aktual }} <span class="text-slate-300 font-medium text-[10px]">KG</span></td>
                                        <td class="px-6 py-4 text-right font-extrabold text-blue-600 text-base">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30">Belum ada transaksi tabungan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Card List -->
                    <div class="block lg:hidden divide-y divide-slate-100">
                        @forelse($transactions as $trx)
                            <div class="py-6 space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3 min-w-0 flex-1">
                                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-extrabold shadow-sm flex-shrink-0">{{ substr($trx->user->name, 0, 1) }}</div>
                                        <div class="min-w-0">
                                            <p class="font-black text-slate-900 text-sm tracking-tight truncate">{{ $trx->user->name }}</p>
                                            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">{{ $trx->updated_at->format('d M') }} • {{ $trx->updated_at->format('H:i') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="text-lg font-black text-blue-600 tracking-tighter">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                                    <div class="min-w-0">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Setoran</p>
                                        <p class="text-xs font-bold text-slate-700 truncate capitalize">{{ $trx->jenis_sampah->nama_sampah }}</p>
                                    </div>
                                    <div class="border-l border-slate-200 pl-4 text-right">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Berat</p>
                                        <p class="text-sm font-black text-slate-900 tracking-tight">{{ number_format($trx->berat_aktual, 1, ',', '.') }} <span class="text-[10px]">KG</span></p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-12 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30">Belum ada transaksi tabungan</div>
                        @endforelse
                    </div>
                </div>

                <!-- Penarikan Tab -->
                <div x-show="activeTab === 'penarikan'" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <!-- Desktop Table -->
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="text-slate-400 font-bold text-[10px] uppercase tracking-widest border-b border-slate-50">
                                <tr>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Nasabah</th>
                                    <th class="px-6 py-4">Nominal</th>
                                    <th class="px-6 py-4">Metode & Rekening</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 font-medium text-slate-700">
                                @forelse($withdrawals as $wd)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-6 py-4">
                                            <p class="text-slate-400 text-[10px] font-bold">{{ $wd->updated_at->format('d M') }}</p>
                                            <p class="text-slate-400 text-[10px]">{{ $wd->updated_at->format('H:i') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-extrabold shadow-sm">{{ substr($wd->user->name, 0, 1) }}</div>
                                                <span class="font-bold text-slate-800 tracking-tight">{{ $wd->user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-extrabold text-rose-600 text-base">- Rp {{ number_format($wd->nominal, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 bg-slate-900 text-white rounded-lg text-[10px] font-bold uppercase tracking-wider mr-2">{{ $wd->metode_pembayaran }}</span>
                                            <span class="text-slate-400 text-xs font-bold">{{ $wd->nomor_rekening }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($wd->bukti_transfer)
                                                <button @click="showLightbox = true; lightboxUrl = '{{ asset('storage/' . $wd->bukti_transfer) }}'" 
                                                    class="bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm active:scale-95 flex items-center gap-2 mx-auto">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    Cek Resi
                                                </button>
                                            @else
                                                <span class="text-[10px] text-slate-300 font-bold uppercase tracking-widest">No Resi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30">Belum ada penarikan selesai</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Card List -->
                    <div class="block lg:hidden divide-y divide-slate-100">
                        @forelse($withdrawals as $wd)
                            <div class="py-6 space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3 min-w-0 flex-1">
                                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-extrabold shadow-sm flex-shrink-0">{{ substr($wd->user->name, 0, 1) }}</div>
                                        <div class="min-w-0">
                                            <p class="font-black text-slate-900 text-sm tracking-tight truncate">{{ $wd->user->name }}</p>
                                            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">{{ $wd->updated_at->format('d M') }} • {{ $wd->updated_at->format('H:i') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="text-lg font-black text-rose-600 tracking-tighter">- Rp {{ number_format($wd->nominal, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                                    <div class="min-w-0">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Pembayaran</p>
                                        <p class="text-xs font-bold text-slate-700 truncate">{{ $wd->metode_pembayaran }}</p>
                                    </div>
                                    <div class="border-l border-slate-200 pl-4 text-right">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Rekening</p>
                                        <p class="text-[11px] font-bold text-slate-500 tracking-tight">{{ $wd->nomor_rekening }}</p>
                                    </div>
                                </div>
                                @if($wd->bukti_transfer)
                                    <button @click="showLightbox = true; lightboxUrl = '{{ asset('storage/' . $wd->bukti_transfer) }}'" 
                                        class="w-full bg-slate-100 text-slate-900 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all active:scale-95 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Lihat Bukti Transfer
                                    </button>
                                @endif
                            </div>
                        @empty
                            <div class="py-12 text-center text-slate-400 font-bold uppercase tracking-widest opacity-30">Belum ada penarikan selesai</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="showLightbox" 
            class="fixed inset-0 z-[100] flex items-center justify-center p-4"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            
            <!-- Modal Backdrop -->
            <div class="absolute inset-0 bg-transparent" @click="showLightbox = false"></div>

            <!-- Modal Content -->
            <div class="relative max-w-sm w-full bg-white/70 backdrop-blur-2xl rounded-[2.5rem] p-7 shadow-[0_20px_50px_rgba(0,0,0,0.3)] border border-white/50 overflow-hidden transform transition-all"
                x-show="showLightbox"
                x-transition:enter="transition ease-out duration-300 delay-100"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">
                
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Verifikasi Transaksi</p>
                        <h3 class="text-lg font-black text-slate-800 tracking-tight">Pratinjau Resi</h3>
                    </div>
                    <button @click="showLightbox = false" class="w-10 h-10 rounded-xl bg-slate-100/50 hover:bg-slate-200/50 text-slate-400 hover:text-slate-900 transition-all flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 max-h-96 shadow-inner custom-scrollbar relative group">
                    <img :src="lightboxUrl" class="w-full h-auto transition-transform duration-700 group-hover:scale-110">
                </div>

                <div class="mt-6 flex gap-3">
                    <button @click="showLightbox = false" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all shadow-xl shadow-slate-200 active:scale-95">Tutup Pratinjau</button>
                </div>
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
