    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 tracking-tight">
            {{ __('Petugas Dispatch') }}
        </h2>
    </x-slot>

    <!-- Dispatch Board -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8">
            <div class="bg-white/40 backdrop-blur-md rounded-[2rem] border border-white/60 shadow-2xl shadow-gray-100 overflow-hidden mb-10">
                <div class="p-8 border-b border-gray-100 flex items-center justify-between bg-white/50">
                    <div>
                        <h3 class="text-xl font-black text-gray-800 uppercase tracking-tight">Manifes Penjemputan</h3>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest mt-1">Real-time Task queue</p>
                    </div>
                    <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-[10px] font-black uppercase">{{ $manifes->count() }} Tugas</span>
                </div>
                
                <div class="p-8 space-y-6">
                    @forelse($manifes as $tugas)
                        <div class="bg-white rounded-[2rem] border border-gray-100 p-8 shadow-sm hover:shadow-xl transition-all group">
                            <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="h-10 w-10 bg-gray-900 rounded-2xl flex items-center justify-center text-white font-black text-xs">
                                            {{ substr($tugas->user->name, 0, 1) }}
                                        </div>
                                        <h4 class="font-black text-xl text-gray-800 tracking-tight">{{ $tugas->user->name }}</h4>
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter 
                                            @if($tugas->status == 'Menunggu') bg-yellow-100 text-yellow-700 @else bg-blue-100 text-blue-700 @endif">
                                            {{ $tugas->status }}
                                        </span>
                                    </div>
                                    <div class="flex items-start gap-2 text-gray-500 font-bold text-sm mb-6 leading-relaxed">
                                        <span class="text-lg">📍</span> {{ $tugas->alamat_jemput }}
                                    </div>

                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-gray-50 rounded-2xl p-5 border border-gray-50">
                                        <div>
                                            <span class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">Kategori</span>
                                            <span class="text-xs font-black text-gray-700">{{ $tugas->transaksi->first()->jenis_sampah->nama_sampah }}</span>
                                        </div>
                                        <div>
                                            <span class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">Estimasi</span>
                                            <span class="text-xs font-black text-gray-700">{{ $tugas->transaksi->first()->berat_estimasi }} kg</span>
                                        </div>
                                        <div>
                                            <span class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">Jadwal</span>
                                            <span class="text-xs font-black text-gray-700">{{ \Carbon\Carbon::parse($tugas->tanggal_jemput)->format('d M') }}</span>
                                        </div>
                                        <div>
                                            <span class="block text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">Kontak</span>
                                            <span class="text-xs font-black text-blue-600">{{ $tugas->user->no_hp ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="w-full md:w-auto h-full flex flex-col justify-center">
                                    @if($tugas->status == 'Menunggu')
                                        <form action="{{ route('petugas.pickup.process', $tugas->id_jemput) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-sm transition-all shadow-xl shadow-gray-200 active:scale-95">
                                                Ambil Tugas
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('petugas.pickup.weight', $tugas->id_jemput) }}" method="POST" class="space-y-3">
                                            @csrf
                                            <div class="relative">
                                                <input type="number" step="0.1" name="berat_actual" class="w-full rounded-2xl border-gray-100 bg-green-50/50 py-4 px-6 font-black text-green-700 text-lg placeholder-green-300 focus:ring-4 focus:ring-green-100 transition-all border-dashed border-2" placeholder="0.0 kg" required>
                                            </div>
                                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-black text-sm transition-all shadow-xl shadow-green-100 active:scale-95 flex items-center justify-center gap-2">
                                                <span>✅</span> Konfirmasi Selesai
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-16 opacity-40">
                            <div class="text-6xl mb-4">🏠</div>
                            <p class="font-black text-gray-400 uppercase tracking-[0.2em] text-xs">Semua Tugas Beres • Standby</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:col-span-4">
            <!-- Sidebar History -->
            <div class="bg-gray-900 rounded-[2.5rem] p-8 text-white sticky top-8 shadow-2xl shadow-gray-200">
                <h3 class="text-lg font-black uppercase tracking-widest mb-8 flex items-center">
                    <span class="mr-3 p-2 bg-white/10 rounded-xl">📜</span> Riwayat Tugas
                </h3>
                
                <div class="space-y-6">
                    @forelse($riwayatTugas as $task)
                        <div class="relative pl-6 border-l-2 border-white/10">
                            <div class="absolute -left-[5px] top-0 w-2 h-2 rounded-full bg-green-500 shadow-lg shadow-green-500/50"></div>
                            <p class="text-[10px] font-black text-gray-500 uppercase tracking-tighter mb-1">{{ \Carbon\Carbon::parse($task->tanggal_jemput)->format('d/m/Y') }}</p>
                            <h4 class="font-bold text-sm text-white mb-1">{{ $task->user->name }}</h4>
                            <div class="flex justify-between items-center bg-white/5 rounded-xl p-3">
                                <span class="text-xs font-black text-gray-400">{{ $task->transaksi->first()->berat_aktual }} kg</span>
                                <span class="text-xs font-black text-green-400">Rp {{ number_format($task->transaksi->first()->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 text-xs font-bold italic">Belum ada riwayat tugas.</p>
                    @endforelse
                </div>

                <div class="mt-10 pt-8 border-t border-white/5">
                    <p class="text-[8px] font-black text-gray-600 uppercase tracking-[0.3em] text-center">Petugas Authorization System v1.1</p>
                </div>
            </div>
        </div>
    </div>

