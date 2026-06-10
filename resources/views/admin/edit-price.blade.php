<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.prices.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration / Edit</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Edit Jenis Sampah: {{ $sampah->nama_sampah }}</h2>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <form action="{{ route('admin.prices.update', $sampah->id_sampah) }}" method="POST" class="p-6 sm:p-8">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Sampah</label>
                        <input type="text" name="nama_sampah" value="{{ old('nama_sampah', $sampah->nama_sampah) }}" required 
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                        @error('nama_sampah') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                            <select name="kategori" required 
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all appearance-none">
                                <option value="Anorganik" {{ old('kategori', $sampah->kategori) == 'Anorganik' ? 'selected' : '' }}>Anorganik</option>
                                <option value="Organik" {{ old('kategori', $sampah->kategori) == 'Organik' ? 'selected' : '' }}>Organik</option>
                                <option value="B3" {{ old('kategori', $sampah->kategori) == 'B3' ? 'selected' : '' }}>B3 (Berbahaya)</option>
                            </select>
                            @error('kategori') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga / KG (RP)</label>
                            <input type="number" name="harga_per_kg" value="{{ old('harga_per_kg', $sampah->harga_per_kg) }}" required 
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                            @error('harga_per_kg') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Stok Saat Ini (KG)</label>
                            <input type="number" step="0.1" name="stok" value="{{ old('stok', $sampah->stok) }}" required 
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                            @error('stok') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('admin.prices.index') }}" 
                        class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-4 px-6 rounded-2xl transition-all text-sm text-center">
                        Batal
                    </a>
                    <button type="submit" 
                        class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-4 px-6 rounded-2xl transition-all shadow-lg shadow-emerald-200 text-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
