<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Selamat Datang Kembali 👋</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Admin Center</h2>
            </div>
            <div class="hidden sm:flex items-center gap-2 bg-green-50 border border-green-200 px-4 py-2 rounded-xl">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                <span class="text-xs font-bold text-green-800 uppercase tracking-wider">Sistem Aktif</span>
            </div>
        </div>
    </x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
        <!-- Total Sampah -->
        <div class="relative bg-gradient-to-br from-green-500 to-emerald-600 p-6 rounded-3xl shadow-xl shadow-green-200/50 overflow-hidden group">
            <div class="relative z-10">
                <p class="text-green-100 text-[10px] font-extrabold uppercase tracking-[0.2em] mb-2">Total Sampah Terkumpul</p>
                <h3 class="text-4xl font-extrabold text-white tracking-tight">{{ number_format($stats['total_kg'] ?? 0, 1) }}</h3>
                <span class="text-green-100 font-bold text-sm">kg terdaur ulang</span>
            </div>
            <div class="absolute -right-6 -bottom-6 opacity-10 group-hover:opacity-20 group-hover:scale-110 transition-all duration-500">
                <svg class="w-36 h-36 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
            </div>
        </div>

        <!-- Total Perputaran Ekonomi -->
        <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm hover:shadow-md transition-all group">
            <p class="text-[10px] font-extrabold text-blue-500 uppercase tracking-[0.2em] mb-2">Total Perputaran Ekonomi</p>
            <h3 class="text-3xl font-extrabold text-blue-700 tracking-tight">Rp {{ number_format($stats['total_cuan'] ?? 0, 0, ',', '.') }}</h3>
            <div class="mt-3 flex items-center gap-2 text-[10px] font-extrabold text-blue-400 uppercase tracking-wider">
                <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">Verified</span>
                <span>Dana berputar di sistem</span>
            </div>
        </div>

        <!-- Antrean Penjemputan -->
        <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm hover:shadow-md transition-all group">
            <p class="text-[10px] font-extrabold text-amber-500 uppercase tracking-[0.2em] mb-2">Antrean Penjemputan</p>
            <h3 class="text-3xl font-extrabold text-amber-700 tracking-tight">{{ $stats['pending_pickup'] }} <span class="text-lg font-bold text-amber-400">Task</span></h3>
            <div class="mt-3 flex items-center gap-2 text-[10px] font-extrabold text-amber-500 uppercase tracking-wider">
                <span class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full">Pending</span>
                <span>Menunggu Petugas</span>
            </div>
        </div>

        <!-- Permintaan Withdrawal -->
        <div class="bg-white border border-slate-100 p-6 rounded-3xl shadow-sm hover:shadow-md transition-all group">
            <p class="text-[10px] font-extrabold text-red-500 uppercase tracking-[0.2em] mb-2">Permintaan Withdrawal</p>
            <h3 class="text-3xl font-extrabold text-red-700 tracking-tight">{{ $stats['pending_wd'] }} <span class="text-lg font-bold text-red-400">User</span></h3>
            <div class="mt-3 flex items-center gap-2 text-[10px] font-extrabold text-red-500 uppercase tracking-wider">
                <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full">Urgent</span>
                <span>Segera Proses</span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Verifikasi Transaksi -->
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-5 sm:px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight">Verifikasi Transaksi</h3>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Konfirmasi timbangan masuk nasabah</p>
                </div>
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-extrabold">{{ $pendingTransactions->count() }} Baru</span>
            </div>
            <div class="p-5 sm:p-8 flex-1">
                <div class="space-y-4">
                    @forelse($pendingTransactions as $trx)
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-green-200 hover:bg-green-50/30 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="h-11 w-11 rounded-2xl bg-green-100 flex items-center justify-center text-green-700 font-extrabold text-sm flex-shrink-0">
                                    {{ substr($trx->user->name, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-sm truncate">{{ $trx->user->name }}</div>
                                    <div class="text-xs text-slate-400 font-medium truncate">{{ $trx->jenis_sampah->nama_sampah }} • {{ $trx->berat_aktual }} kg</div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end gap-3 w-full sm:w-auto pt-3 sm:pt-0 border-t border-slate-200/60 sm:border-0">
                                <div class="font-extrabold text-green-600 text-sm">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
                                <form action="{{ route('admin.transaction.verify', $trx->id_transaksi) }}" method="POST" class="flex-shrink-0">
                                    @csrf
                                    <button type="submit" 
                                        class="bg-slate-900 hover:bg-green-600 text-white px-5 py-2.5 rounded-xl text-xs font-extrabold transition-all active:scale-95 shadow-sm">
                                        Verifikasi
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="text-5xl mb-3">🎉</div>
                            <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">Semua transaksi beres!</p>
                            <p class="text-slate-300 text-xs font-medium mt-1">Tidak ada transaksi yang perlu diverifikasi</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Penarikan Terbaru (Preview) -->
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-5 sm:px-8 py-6 border-b border-slate-100 flex items-center justify-between gap-4">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight">Penarikan Terbaru</h3>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Antrean permintaan saldo nasabah</p>
                </div>
                <a href="{{ route('admin.withdrawals.index') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 rounded-xl text-[10px] sm:text-xs font-extrabold transition-all active:scale-95 shadow-sm whitespace-nowrap">
                    Kelola Semua
                </a>
            </div>
            <div class="p-5 sm:p-8 flex-1">
                <div class="space-y-4">
                    @forelse($pendingWithdrawals->take(4) as $wd)
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-red-200 hover:bg-red-50/30 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="h-11 w-11 rounded-2xl bg-red-100 flex items-center justify-center text-red-600 font-extrabold text-sm flex-shrink-0">🏦</div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-sm truncate">{{ $wd->user->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest truncate">{{ $wd->metode_pembayaran }} • {{ $wd->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto pt-3 sm:pt-0 border-t border-slate-200/60 sm:border-0">
                                <div class="sm:hidden text-[10px] font-black text-slate-400 uppercase tracking-widest">Nominal</div>
                                <div class="font-extrabold text-red-600 text-sm">Rp {{ number_format($wd->nominal, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="text-5xl mb-3">💎</div>
                            <p class="font-bold text-slate-400 uppercase tracking-widest text-xs px-10">Belum ada permintaan penarikan saldo.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
