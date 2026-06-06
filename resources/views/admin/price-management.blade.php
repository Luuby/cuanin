<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Manajemen Harga Sampah</h2>
            </div>
        </div>
    </x-slot>

    <div x-data="{ showAdd: false, editing: null }">
        <!-- Header Toolbar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h3 class="text-lg font-extrabold text-slate-800">Daftar Jenis Sampah</h3>
                <p class="text-sm text-slate-500 font-medium mt-0.5">Kelola komoditas dan harga per kilogram</p>
            </div>
            <button @click="showAdd = true; editing = null" 
                class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl font-extrabold text-sm transition-all shadow-lg shadow-green-600/20 active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Tambah Jenis
            </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Nama Sampah</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Harga / Kg</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-slate-700 font-medium">
                        @foreach($jenisSampah as $sampah)
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-lg">
                                            @if($sampah->kategori == 'Organik') 🍂 @elseif($sampah->kategori == 'B3') ⚠️ @else ♻️ @endif
                                        </div>
                                        <span class="font-bold text-slate-800">{{ $sampah->nama_sampah }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wide
                                        @if($sampah->kategori == 'Organik') bg-emerald-100 text-emerald-800
                                        @elseif($sampah->kategori == 'B3') bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800 @endif">
                                        {{ $sampah->kategori }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-extrabold text-green-600">Rp {{ number_format($sampah->harga_per_kg, 0, ',', '.') }}</span>
                                    <span class="text-slate-400 font-medium text-xs"> / kg</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click="editing = {{ $sampah }}; showAdd = true" 
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-700 font-bold text-xs transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.prices.delete', $sampah->id_sampah) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" 
                                                onclick="return confirm('Hapus jenis sampah ini?')"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 font-bold text-xs transition-all">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div x-show="showAdd" 
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-md px-4" 
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 border border-slate-100">
                <h3 class="text-xl font-extrabold text-slate-900 mb-1" x-text="editing ? 'Edit Jenis Sampah' : 'Tambah Jenis Sampah'"></h3>
                <p class="text-slate-500 text-sm mb-6">Isi form di bawah untuk menyimpan data komoditas.</p>

                <form :action="editing ? '{{ url('admin/prices') }}/' + editing.id_sampah : '{{ route('admin.prices.store') }}'" method="POST">
                    @csrf
                    <template x-if="editing">
                        @method('PUT')
                    </template>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Nama Sampah</label>
                            <input type="text" name="nama_sampah" x-model="editing ? editing.nama_sampah : ''" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-slate-800 font-semibold transition-all" 
                                placeholder="Contoh: Botol Plastik PET"
                                required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Kategori</label>
                            <select name="kategori" x-model="editing ? editing.kategori : ''" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-slate-800 font-semibold cursor-pointer transition-all" 
                                required>
                                <option value="Anorganik">Anorganik</option>
                                <option value="Organik">Organik</option>
                                <option value="B3">B3 (Berbahaya)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Harga Per Kg (Rp)</label>
                            <input type="number" name="harga_per_kg" x-model="editing ? editing.harga_per_kg : ''" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-slate-800 font-semibold transition-all" 
                                placeholder="Contoh: 4500"
                                required>
                        </div>
                        <div class="flex gap-3 pt-2">
                            <button type="submit" 
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-extrabold text-sm shadow-lg shadow-green-600/20 transition-all active:scale-95">
                                Simpan Data
                            </button>
                            <button type="button" @click="showAdd = false; editing = null" 
                                class="px-6 py-3 rounded-xl font-bold text-sm text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">
                                Batal
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
