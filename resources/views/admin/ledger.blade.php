<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
            <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Buku Besar Kas (Ledger)</h2>
        </div>
    </x-slot>

    <div class="space-y-10">
        <!-- Summary Bar -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Pemasukan</p>
                    <p class="text-xl font-extrabold text-green-600">Rp {{ number_format($transactions->sum('total_harga'), 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 font-medium">{{ $transactions->count() }} transaksi terverifikasi</p>
                </div>
            </div>
            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-red-100 text-red-700 flex items-center justify-center text-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Pengeluaran</p>
                    <p class="text-xl font-extrabold text-red-600">Rp {{ number_format($withdrawals->sum('nominal'), 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 font-medium">{{ $withdrawals->count() }} penarikan diselesaikan</p>
                </div>
            </div>
        </div>

        <!-- Pemasukan Table -->
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 rounded-xl bg-green-100 text-green-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-800">Pemasukan Sampah</h3>
                    <p class="text-xs text-slate-400 font-medium">Transaksi yang telah diverifikasi admin</p>
                </div>
            </div>
            <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-green-50/60 border-b border-slate-100 text-slate-500 font-bold text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Nasabah</th>
                                <th class="px-6 py-4">Jenis Sampah</th>
                                <th class="px-6 py-4">Berat Aktual</th>
                                <th class="px-6 py-4">Nilai Transaksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 font-medium">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 text-slate-500 text-xs">{{ $trx->updated_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-lg bg-green-100 text-green-700 flex items-center justify-center text-xs font-extrabold">{{ substr($trx->user->name, 0, 1) }}</div>
                                            <span class="font-bold text-slate-800">{{ $trx->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $trx->jenis_sampah->nama_sampah }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $trx->berat_aktual }} <span class="text-slate-400 text-xs">kg</span></td>
                                    <td class="px-6 py-4 font-extrabold text-green-600">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm font-medium">Belum ada transaksi yang terverifikasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pengeluaran Table -->
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 rounded-xl bg-red-100 text-red-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-800">Pengeluaran Saldo</h3>
                    <p class="text-xs text-slate-400 font-medium">Penarikan saldo nasabah yang diselesaikan</p>
                </div>
            </div>
            <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-red-50/60 border-b border-slate-100 text-slate-500 font-bold text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Nasabah</th>
                                <th class="px-6 py-4">Nominal</th>
                                <th class="px-6 py-4">Metode & Rekening</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 font-medium">
                            @forelse($withdrawals as $wd)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 text-slate-500 text-xs">{{ $wd->updated_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-lg bg-red-100 text-red-700 flex items-center justify-center text-xs font-extrabold">{{ substr($wd->user->name, 0, 1) }}</div>
                                            <span class="font-bold text-slate-800">{{ $wd->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-extrabold text-red-600">- Rp {{ number_format($wd->nominal, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="font-bold text-slate-700">{{ $wd->metode_pembayaran }}</span>
                                        <span class="text-slate-400 text-xs"> • {{ $wd->nomor_rekening }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400 text-sm font-medium">Belum ada penarikan saldo yang diselesaikan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
