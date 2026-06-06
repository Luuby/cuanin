    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 tracking-tight">
            {{ __('Nasabah Area') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8" x-data="{ showWD: false }">
        <!-- Balance Widget -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-[2rem] shadow-xl shadow-green-100 p-8 text-white relative overflow-hidden group">
            <div class="relative z-10">
                <p class="text-green-100 text-[10px] font-black uppercase tracking-widest mb-2">Saldo Aktif Nasabah</p>
                <div class="flex items-end gap-2 mb-8">
                    <h3 class="text-4xl font-black tracking-tight">Rp {{ number_format($saldo->saldo_aktif ?? 0, 0, ',', '.') }}</h3>
                </div>
                <button @click="showWD = true" class="w-full bg-white text-green-600 hover:bg-green-50 transition-all py-4 rounded-2xl font-black text-sm shadow-lg active:scale-95">
                    Tarik Cuan Sekarang
                </button>
            </div>
            <div class="absolute -right-6 -bottom-6 text-white/10 group-hover:scale-110 transition-transform duration-700">
                <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.97 0-1.8 1.39-3.06 3.11-3.39V4h2.67v1.94c1.62.31 2.68 1.46 2.89 2.98h-1.93c-.15-.93-.85-1.57-2.47-1.57-1.43 0-2.13.73-2.13 1.57 0 .54.31 1.28 2.42 1.83 2.54.66 4.41 1.55 4.41 4.24 0 1.9-1.31 3.25-3.11 3.63z"/></svg>
            </div>
        </div>

        <!-- Info Card -->
        <div class="md:col-span-2 bg-white/40 backdrop-blur-md border border-white/60 rounded-[2rem] p-8 flex flex-col justify-center shadow-2xl shadow-gray-100">
            <h3 class="text-2xl font-black text-gray-800 mb-2 tracking-tight">👋 Halo, {{ auth()->user()->name }}!</h3>
            <p class="text-gray-500 font-bold leading-relaxed">Terima kasih telah berkontribusi menjaga lingkungan. Terus setorkan sampahmu dan kumpulkan cuan untuk masa depan yang lebih hijau!</p>
            <div class="mt-6 flex gap-4">
                <div class="px-4 py-2 bg-green-50 rounded-full text-[10px] font-black text-green-600 uppercase tracking-widest">Environment Agent</div>
                <div class="px-4 py-2 bg-blue-50 rounded-full text-[10px] font-black text-blue-600 uppercase tracking-widest">Top Contributor</div>
            </div>
        </div>

        <!-- Form Columns -->
        <div class="lg:col-span-1 space-y-8">
            <!-- Booking Form -->
            <div class="bg-white rounded-[2rem] shadow-xl shadow-gray-100 border border-gray-100 p-8">
                <h3 class="text-xl font-black text-gray-800 mb-6 flex items-center">
                    <span class="p-2 bg-green-100 rounded-lg mr-3">🚛</span> Booking Jemput
                </h3>
                <form action="{{ route('user.booking.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5 block">Kategori Sampah</label>
                        <select name="id_sampah" class="w-full rounded-2xl border-gray-100 focus:ring-4 focus:ring-green-100 focus:border-green-500 font-bold text-sm py-3 transition-all">
                            @foreach($jenisSampah as $sampah)
                                <option value="{{ $sampah->id_sampah }}">{{ $sampah->nama_sampah }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5 block text-xs">Estimasi Berat (Kg)</label>
                        <input type="number" step="0.1" name="berat_estimasi" class="w-full rounded-2xl border-gray-100 focus:ring-4 focus:ring-green-100 focus:border-green-500 font-bold text-sm py-3 transition-all" placeholder="0.0">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5 block text-xs">Tanggal Penjemputan</label>
                        <input type="date" name="tanggal_jemput" class="w-full rounded-2xl border-gray-100 focus:ring-4 focus:ring-green-100 focus:border-green-500 font-bold text-sm py-3 transition-all">
                    </div>
                    <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-gray-200 active:scale-95">
                        Pesan Sekarang
                    </button>
                </form>
            </div>

            <!-- Profile Widget -->
            <div class="bg-gray-900 rounded-[2rem] p-8 text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <h3 class="text-lg font-black mb-4">Lengkapi Profil</h3>
                    <form action="{{ route('user.profile.update-extra') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="text" name="no_hp" value="{{ auth()->user()->no_hp }}" placeholder="No. WhatsApp" class="w-full bg-white/10 border-white/10 rounded-xl text-sm font-bold text-white placeholder-white/50 focus:ring-green-500">
                        <textarea name="alamat" rows="2" placeholder="Alamat Lengkap" class="w-full bg-white/10 border-white/10 rounded-xl text-sm font-bold text-white placeholder-white/50 focus:ring-green-500">{{ auth()->user()->alamat }}</textarea>
                        <button type="submit" class="w-full bg-green-500 hover:bg-green-400 py-3 rounded-xl font-black text-xs transition-all tracking-widest uppercase">Update</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- History Tables -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[2rem] shadow-xl shadow-gray-100 border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-xl font-black text-gray-800 uppercase tracking-tight">Riwayat Penjemputan</h3>
                    <span class="text-[10px] font-black bg-gray-100 px-3 py-1 rounded-full text-gray-500 uppercase tracking-widest">Recent Activity</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Estimasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($riwayatPenjemputan as $history)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-8 py-5 text-sm font-bold text-gray-700">{{ \Carbon\Carbon::parse($history->tanggal_jemput)->format('d M Y') }}</td>
                                    <td class="px-8 py-5">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter
                                            @if($history->status == 'Menunggu') bg-yellow-100 text-yellow-700 @endif
                                            @if($history->status == 'Diproses') bg-blue-100 text-blue-700 @endif
                                            @if($history->status == 'Selesai') bg-green-100 text-green-700 @endif
                                            @if($history->status == 'Batal') bg-red-100 text-red-700 @endif
                                        ">
                                            {{ $history->status }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-right font-black text-gray-800">{{ $history->transaksi->first()->berat_estimasi ?? '-' }} kg</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-8 py-10 text-center text-gray-400 font-bold italic">Belum ada booking.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl shadow-gray-100 border border-gray-100 overflow-hidden" x-data="{ showProofModal: false, currentProof: '' }">
                <div class="p-8 border-b border-gray-100">
                    <h3 class="text-xl font-black text-gray-800 uppercase tracking-tight">Riwayat Penarikan Saldo</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Nominal</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($riwayatPenarikan as $wd)
                                <tr class="hover:bg-gray-50/50 transition-colors font-bold">
                                    <td class="px-8 py-5 text-green-600">Rp {{ number_format($wd->nominal, 0, ',', '.') }}</td>
                                    <td class="px-8 py-5">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter
                                            @if($wd->status == 'Pending') bg-yellow-100 text-yellow-700 @endif
                                            @if($wd->status == 'Selesai') bg-green-100 text-green-700 @endif
                                            @if($wd->status == 'Ditolak') bg-red-100 text-red-700 @endif">
                                            {{ $wd->status }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        @if($wd->bukti_transfer)
                                            <button @click="currentProof = '{{ asset('storage/' . $wd->bukti_transfer) }}'; showProofModal = true" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-xl text-xs font-black transition-all">Lihat Resi</button>
                                        @else
                                            <span class="text-gray-300">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-8 py-10 text-center text-gray-400 font-bold italic">Belum ada penarikan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Proof Modal (Simplified UI) -->
                <div x-show="showProofModal" class="fixed inset-0 z-[70] flex items-center justify-center bg-gray-900/80 backdrop-blur-md px-4" x-cloak>
                    <div class="bg-white rounded-[2.5rem] shadow-2xl max-w-lg w-full p-6 border border-white relative">
                        <button @click="showProofModal = false" class="absolute -top-4 -right-4 bg-red-500 text-white w-10 h-10 rounded-full shadow-lg font-bold text-2xl flex items-center justify-center pointer shadow-red-200">&times;</button>
                        <h3 class="font-black text-center text-gray-800 uppercase tracking-widest mb-6">Bukti Transfer Resmi</h3>
                        <img :src="currentProof" class="w-full h-auto rounded-[1.5rem] shadow-inner mb-2 border-4 border-gray-50">
                        <p class="text-[10px] text-center text-gray-400 font-black uppercase tracking-tighter">Cuanin Digital Systems • Verified Transaction</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- WD Modal Container -->
        <div x-show="showWD" class="fixed inset-0 z-[70] flex items-center justify-center bg-gray-900/60 backdrop-blur-lg px-4" x-cloak>
            <div class="bg-white rounded-[2.5rem] shadow-2xl max-w-md w-full p-10 border border-white transform transition-all overflow-hidden relative">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-black text-gray-800 tracking-tight">Tarik Cuan 💸</h3>
                    <button @click="showWD = false" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
                </div>
                <form action="{{ route('user.withdrawal.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block">Nominal Penarikan</label>
                        <input type="number" name="nominal" min="10000" max="{{ $saldo->saldo_aktif ?? 0 }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl py-4 font-black text-green-600 text-xl focus:ring-4 focus:ring-green-100 transition-all px-6" required placeholder="Min Rp 10.000">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block">Metode</label>
                            <input type="text" name="metode_pembayaran" placeholder="E-Wallet/Bank" class="w-full bg-gray-50 border-gray-100 rounded-2xl py-3 text-sm font-bold focus:ring-green-100 transition-all px-4" required>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block">No. Rekening</label>
                            <input type="text" name="nomor_rekening" class="w-full bg-gray-50 border-gray-100 rounded-2xl py-3 text-sm font-bold focus:ring-green-100 transition-all px-4" required>
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block">Atas Nama</label>
                        <input type="text" name="atas_nama" class="w-full bg-gray-50 border-gray-100 rounded-2xl py-3 text-sm font-bold focus:ring-green-100 transition-all px-4" required>
                    </div>
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-green-100 active:scale-95">
                        Ajukan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

