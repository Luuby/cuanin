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
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight">Verifikasi Transaksi</h3>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Konfirmasi timbangan masuk nasabah</p>
                </div>
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-extrabold">{{ $pendingTransactions->count() }} Baru</span>
            </div>
            <div class="p-8">
                <div class="space-y-4">
                    @forelse($pendingTransactions as $trx)
                        <div class="flex justify-between items-center p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-green-200 hover:bg-green-50/30 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="h-11 w-11 rounded-2xl bg-green-100 flex items-center justify-center text-green-700 font-extrabold text-sm">
                                    {{ substr($trx->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 text-sm">{{ $trx->user->name }}</div>
                                    <div class="text-xs text-slate-400 font-medium">{{ $trx->jenis_sampah->nama_sampah }} • {{ $trx->berat_aktual }} kg</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="font-extrabold text-green-600 text-sm">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
                                <form action="{{ route('admin.transaction.verify', $trx->id_transaksi) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                        class="bg-slate-900 hover:bg-green-600 text-white px-4 py-2 rounded-xl text-xs font-extrabold transition-all active:scale-95 shadow-sm">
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

        <!-- Antrean Penarikan -->
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden" 
            x-data="{ showProof: false, selectedWd: null, showReject: false }">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight">Antrean Penarikan</h3>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Proses permintaan pencairan dana nasabah</p>
                </div>
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-extrabold">{{ $pendingWithdrawals->count() }} Antrean</span>
            </div>
            <div class="p-8">
                <div class="space-y-4">
                    @forelse($pendingWithdrawals as $wd)
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-red-200 hover:bg-red-50/20 transition-all">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-11 w-11 rounded-2xl bg-red-100 flex items-center justify-center text-red-600 font-extrabold text-lg">🏦</div>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $wd->user->name }}</div>
                                        <span class="text-[10px] bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-extrabold uppercase">{{ $wd->metode_pembayaran }}</span>
                                    </div>
                                </div>
                                <div class="text-lg font-extrabold text-red-600">- Rp {{ number_format($wd->nominal, 0, ',', '.') }}</div>
                            </div>

                            <div class="bg-white rounded-xl p-3.5 border border-slate-100 mb-4">
                                <p class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Rekening Tujuan</p>
                                <p class="text-sm font-bold text-slate-700">{{ $wd->nomor_rekening }} <span class="text-slate-400">|</span> a/n {{ $wd->atas_nama }}</p>
                            </div>

                            <div class="flex gap-2">
                                <button @click="showProof = true; selectedWd = {{ $wd->id_penarikan }}" 
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl text-xs font-extrabold transition-all shadow-md shadow-blue-200 active:scale-95">
                                    Kirim Bukti Transfer
                                </button>
                                <button @click="showReject = true; selectedWd = {{ $wd->id_penarikan }}" 
                                    class="bg-slate-100 hover:bg-slate-200 text-slate-600 py-2.5 px-5 rounded-xl text-xs font-extrabold transition-all active:scale-95">
                                    Tolak
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="text-5xl mb-3">💎</div>
                            <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">Belum ada permintaan WD.</p>
                            <p class="text-slate-300 text-xs font-medium mt-1">Antrean penarikan saldo kosong</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Proof Upload Modal -->
            <div x-show="showProof" 
                class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/60 backdrop-blur-md px-4" 
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 border border-slate-100">
                    <div class="text-center mb-6">
                        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl">📸</div>
                        <h3 class="text-xl font-extrabold text-slate-900">Konfirmasi Transfer</h3>
                        <p class="text-slate-500 text-sm mt-1">Upload bukti resi atau screenshot transfer</p>
                    </div>
                    <form :action="'{{ url('admin/withdrawal') }}/' + selectedWd + '/confirm'" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-6">
                            <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-3">Upload Resi / Screenshot</label>
                            <label class="border-2 border-dashed border-slate-200 rounded-2xl p-10 flex flex-col items-center justify-center cursor-pointer hover:border-blue-400 hover:bg-blue-50/30 transition-all group">
                                <span class="text-3xl mb-2 group-hover:scale-110 transition-transform">🖼️</span>
                                <span class="text-xs font-bold text-slate-500">Klik untuk pilih gambar</span>
                                <span class="text-[10px] text-slate-400 mt-1">PNG, JPG, JPEG</span>
                                <input type="file" name="bukti_transfer" class="hidden" accept="image/*" required>
                            </label>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3.5 rounded-xl font-extrabold shadow-lg shadow-green-600/20 transition-all active:scale-95">Selesaikan</button>
                            <button type="button" @click="showProof = false" class="px-6 py-3.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">Batal</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Reject Modal -->
            <div x-show="showReject" 
                class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/60 backdrop-blur-md px-4" 
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 border border-slate-100">
                    <div class="text-center mb-6">
                        <div class="w-14 h-14 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl">⚠️</div>
                        <h3 class="text-xl font-extrabold text-red-600">Tolak Permintaan WD</h3>
                        <p class="text-slate-500 text-sm mt-1">Berikan alasan mengapa penarikan ditolak.</p>
                    </div>
                    <form :action="'{{ url('admin/withdrawal') }}/' + selectedWd + '/reject'" method="POST">
                        @csrf
                        <div class="mb-5">
                            <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-2">Alasan Penolakan</label>
                            <textarea name="alasan_ditolak" rows="3" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent font-medium text-slate-700 transition-all" 
                                placeholder="Contoh: Nomor rekening tidak cocok..."
                                required></textarea>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-3.5 rounded-xl font-extrabold shadow-lg shadow-red-600/20 transition-all active:scale-95">Kirim Penolakan</button>
                            <button type="button" @click="showReject = false" class="px-6 py-3.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
