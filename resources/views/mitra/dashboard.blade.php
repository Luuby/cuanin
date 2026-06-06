    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 tracking-tight">
            {{ __('Mitra Procurement') }}
        </h2>
    </x-slot>

    <!-- Warehouse Stats -->
    <div class="bg-white/40 backdrop-blur-md rounded-[2rem] border border-white/60 p-8 shadow-2xl shadow-gray-100 mb-10 overflow-hidden relative group">
        <div class="relative z-10">
            <h3 class="text-xl font-black text-gray-800 uppercase tracking-tight mb-2">Gudang Utama Cuanin</h3>
            <p class="text-gray-500 font-bold max-w-2xl">Pantau ketersediaan volume stok sampah siap beli secara real-time. Hubungi admin untuk negosiasi harga partai besar.</p>
        </div>
        <div class="absolute -right-10 -top-10 text-indigo-50 opacity-20 group-hover:rotate-12 transition-transform duration-700">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z"/></svg>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" x-data="{ showOrder: false, selectedSampah: null }">
        @foreach($stokSampah as $sampah)
            <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-gray-100 border border-gray-100 flex flex-col justify-between group hover:border-indigo-200 transition-all">
                <div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-3 bg-indigo-50 rounded-2xl text-indigo-600 transition-colors group-hover:bg-indigo-600 group-hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div class="text-right">
                            <span class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Volume Stok</span>
                            <span class="text-3xl font-black text-gray-800">{{ number_format($sampah->total_stok ?? 0, 1) }} <span class="text-xs font-bold text-gray-400">kg</span></span>
                        </div>
                    </div>
                    <h4 class="text-xl font-black text-gray-800 tracking-tight mb-1">{{ $sampah->nama_sampah }}</h4>
                    <p class="text-xs font-black text-indigo-500 uppercase tracking-widest mb-6">{{ $sampah->kategori }}</p>
                    
                    <!-- Simplified Visual Indicator -->
                    <div class="h-1.5 w-full bg-gray-100 rounded-full mb-8 overflow-hidden">
                        <div class="h-full bg-indigo-500 rounded-full" style="width: {{ min(($sampah->total_stok / 1000) * 100, 100) }}%"></div>
                    </div>
                </div>

                <button @click="showOrder = true; selectedSampah = {{ $sampah }}" class="w-full bg-gray-900 hover:bg-black text-white py-4 rounded-2xl font-black text-sm transition-all shadow-xl shadow-gray-200 active:scale-95">
                    Buat PO (B2B)
                </button>
            </div>
        @endforeach

        <!-- Order Modal -->
        <div x-show="showOrder" class="fixed inset-0 z-[70] flex items-center justify-center bg-gray-900/60 backdrop-blur-lg px-4" x-cloak>
            <div class="bg-white rounded-[2.5rem] shadow-2xl max-w-md w-full p-10 border border-white relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8">
                    <button @click="showOrder = false" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
                </div>
                <h3 class="text-2xl font-black text-gray-800 mb-2 tracking-tight">Formulir PO 📋</h3>
                <p class="text-sm font-bold text-gray-400 mb-8">Memesan: <span class="text-indigo-600" x-text="selectedSampah?.nama_sampah"></span></p>
                
                <form action="{{ route('mitra.order.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="id_sampah" :value="selectedSampah?.id_sampah">
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block">Volume Pembelian (Kg)</label>
                        <input type="number" step="0.1" name="berat_order" class="w-full bg-gray-50 border-gray-100 rounded-2xl py-4 font-black text-indigo-600 text-xl focus:ring-4 focus:ring-indigo-100 transition-all px-6" required placeholder="0.0">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block">Instruksi Khusus</label>
                        <textarea name="keterangan" rows="2" class="w-full bg-gray-50 border-gray-100 rounded-2xl py-4 font-bold text-sm focus:ring-indigo-100 transition-all px-6" placeholder="Contoh: Pengambilan hari Senin h-1 jam 08:00..."></textarea>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-indigo-100 active:scale-95">
                        Kirim Purchase Order
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Order History -->
    <div class="mt-20 bg-white rounded-[2rem] shadow-xl shadow-gray-100 border border-gray-100 overflow-hidden mb-12">
        <div class="p-8 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-black text-gray-800 uppercase tracking-tight">Riwayat Purchase Order</h3>
            <span class="text-[10px] font-black bg-indigo-100 px-3 py-1 rounded-full text-indigo-600 uppercase tracking-widest">B2B Logs</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal</th>
                        <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Item Sampah</th>
                        <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Volume</th>
                        <th class="px-8 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($riwayatOrders as $order)
                        <tr class="hover:bg-gray-50/50 transition-colors font-bold">
                            <td class="px-8 py-5 text-sm text-gray-500">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</td>
                            <td class="px-8 py-5 text-gray-800">{{ $order->nama_sampah }}</td>
                            <td class="px-8 py-5 text-indigo-600">{{ number_format($order->berat_order, 1) }} kg</td>
                            <td class="px-8 py-5 text-right">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter
                                    @if($order->status == 'Pending') bg-yellow-100 text-yellow-700 @endif
                                    @if($order->status == 'Disetujui') bg-blue-100 text-blue-700 @endif
                                    @if($order->status == 'Selesai') bg-green-100 text-green-700 @endif
                                    @if($order->status == 'Ditolak') bg-red-100 text-red-700 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-10 text-center text-gray-300 font-bold italic">Belum ada aktivitas PO.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- B2B CTA -->
    <div class="bg-gray-900 rounded-[2.5rem] p-10 text-white flex flex-col md:flex-row items-center justify-between shadow-2xl shadow-indigo-100 overflow-hidden relative group">
        <div class="relative z-10">
            <h3 class="text-2xl font-black mb-2 tracking-tight">Butuh Dukungan Logistik? 🚛</h3>
            <p class="text-gray-400 font-bold max-w-lg">Hubungi tim operasional kami untuk request armada pengiriman langsung ke lokasi pabrik Anda.</p>
        </div>
        <button class="relative z-10 mt-8 md:mt-0 bg-white text-gray-900 px-10 py-4 rounded-2xl font-black hover:bg-indigo-50 transition-all shadow-xl active:scale-95">
            Chat Admin Logistik
        </button>
        <div class="absolute right-0 bottom-0 opacity-5 group-hover:scale-150 transition-transform duration-1000">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
        </div>
    </div>

