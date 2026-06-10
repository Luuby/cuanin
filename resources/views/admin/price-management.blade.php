<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Manajemen Sampah</h2>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 transition-all">
            <div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight uppercase">Komoditas & <span class="text-emerald-600">Harga</span></h3>
                <p class="text-slate-500 font-bold text-sm mt-1">Kelola jenis sampah, harga per kilogram, dan monitoring stok gudang.</p>
            </div>
            <a href="{{ route('admin.prices.create') }}" 
                class="inline-flex items-center justify-center gap-3 bg-slate-900 hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] transition-all shadow-xl shadow-slate-200 active:scale-95 group">
                <svg class="w-4 h-4 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Tambah Jenis Baru
            </a>
        </div>

        <!-- Table Card -->
        <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-3xl sm:rounded-[2.5rem] shadow-2xl shadow-slate-200/40 overflow-hidden">
            <!-- Desktop Table -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 border-b border-slate-100/50 text-slate-400 font-black text-[10px] uppercase tracking-[0.3em]">
                        <tr>
                            <th class="px-8 py-6">Komoditas Sampah</th>
                            <th class="px-8 py-6">Kategori</th>
                            <th class="px-8 py-6">Harga / Kg</th>
                            <th class="px-8 py-6 text-center">Stok Tersedia</th>
                            <th class="px-8 py-6 text-right">Aksi Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-slate-700">
                        @foreach($jenisSampah as $sampah)
                            <tr class="hover:bg-emerald-50/30 transition-all group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-slate-100 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                                            @if($sampah->kategori == 'Organik') 🍃 @elseif($sampah->kategori == 'B3') ⚠️ @else ♻️ @endif
                                        </div>
                                        <div>
                                            <span class="block font-black text-slate-900 text-sm tracking-tight">{{ $sampah->nama_sampah }}</span>
                                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Inventory Item</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest inline-block shadow-sm
                                        @if($sampah->kategori == 'Organik') bg-emerald-100 text-emerald-700
                                        @elseif($sampah->kategori == 'B3') bg-rose-100 text-rose-700
                                        @else bg-blue-100 text-blue-700 @endif">
                                        {{ $sampah->kategori }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-xs font-black text-emerald-600/50">Rp</span>
                                        <span class="text-lg font-black text-emerald-600 tracking-tighter">{{ number_format($sampah->harga_per_kg, 0, ',', '.') }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="text-base font-black text-slate-900">{{ number_format($sampah->stok, 1, ',', '.') }}</span>
                                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Kilogram</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-3 transition-opacity">
                                        <a href="{{ route('admin.prices.edit', $sampah->id_sampah) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-900 text-white hover:bg-black transition-all shadow-lg shadow-slate-200 active:scale-90" title="Edit Komoditas">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('admin.prices.delete', $sampah->id_sampah) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus jenis sampah ini?')" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-rose-100 text-rose-500 hover:bg-rose-50 transition-all shadow-sm active:scale-90" title="Hapus Komoditas">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile List -->
            <div class="block lg:hidden divide-y divide-slate-100">
                <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-100 text-slate-400 font-black text-[10px] uppercase tracking-[0.2em]">
                    Komoditas Sampah
                </div>
                @foreach($jenisSampah as $sampah)
                    <div class="p-6 space-y-6 hover:bg-slate-50/50 transition-all">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0 flex-1">
                                <div class="w-14 h-14 rounded-[1.25rem] bg-white shadow-sm border border-slate-100 flex items-center justify-center text-2xl flex-shrink-0">
                                    @if($sampah->kategori == 'Organik') 🍃 @elseif($sampah->kategori == 'B3') ⚠️ @else ♻️ @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="block font-black text-slate-900 text-base tracking-tight truncate">{{ $sampah->nama_sampah }}</span>
                                    <span class="px-3 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest inline-block mt-1
                                        @if($sampah->kategori == 'Organik') bg-emerald-100 text-emerald-700
                                        @elseif($sampah->kategori == 'B3') bg-rose-100 text-rose-700
                                        @else bg-blue-100 text-blue-700 @endif">
                                        {{ $sampah->kategori }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <a href="{{ route('admin.prices.edit', $sampah->id_sampah) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-900 text-white shadow-lg active:scale-95 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.prices.delete', $sampah->id_sampah) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus jenis sampah ini?')" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-rose-100 text-rose-500 shadow-sm active:scale-95 transition-all font-bold">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 text-center">Harga / KG</p>
                                <div class="flex items-baseline justify-center gap-1">
                                    <span class="text-[10px] font-black text-emerald-600/50">Rp</span>
                                    <span class="text-lg font-black text-emerald-600 tracking-tighter">{{ number_format($sampah->harga_per_kg, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="border-l border-slate-200 pl-4">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 text-center">Stok Tersedia</p>
                                <div class="flex items-baseline justify-center gap-1">
                                    <span class="text-lg font-black text-slate-900 tracking-tighter">{{ number_format($sampah->stok, 1, ',', '.') }}</span>
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">KG</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        </div>
    </div>
</x-app-layout>
