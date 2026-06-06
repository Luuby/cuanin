<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
            <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Permintaan Pembelian Mitra (B2B)</h2>
        </div>
    </x-slot>

    <div>
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h3 class="text-lg font-extrabold text-slate-800">Daftar Pesanan Mitra</h3>
                <p class="text-sm text-slate-500 font-medium mt-0.5">Kelola pengajuan pembelian sampah dari mitra bisnis</p>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Mitra</th>
                            <th class="px-6 py-4">Jenis Sampah</th>
                            <th class="px-6 py-4">Volume</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 font-medium">
                        @forelse($orders as $order)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-extrabold text-sm">
                                            {{ substr($order->mitra_name, 0, 1) }}
                                        </div>
                                        <span class="font-bold text-slate-800">{{ $order->mitra_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $order->nama_sampah }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-extrabold text-slate-800">{{ number_format($order->berat_order, 1) }}</span>
                                    <span class="text-slate-400 text-xs"> kg</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wide
                                        @if($order->status == 'Pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status == 'Disetujui') bg-blue-100 text-blue-800
                                        @elseif($order->status == 'Selesai') bg-green-100 text-green-800
                                        @elseif($order->status == 'Ditolak') bg-red-100 text-red-800
                                        @endif">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500 text-xs max-w-[160px] truncate">{{ $order->keterangan ?? '—' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($order->status == 'Pending')
                                            <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Disetujui">
                                                <button type="submit" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Ditolak">
                                                <button type="submit" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 font-bold text-xs transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Tolak
                                                </button>
                                            </form>
                                        @elseif($order->status == 'Disetujui')
                                            <form action="{{ route('admin.orders.update-status', $order->id_order) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Selesai">
                                                <button type="submit" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 font-bold text-xs transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    Selesaikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-slate-300 text-xs font-medium italic">—</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="text-4xl mb-3">📦</div>
                                    <p class="font-bold text-slate-400 text-sm">Belum ada permintaan pembelian dari mitra.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
