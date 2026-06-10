<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Manajemen Pengguna</h2>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Search & Filter Section -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="relative flex-1 group">
                <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau no HP..." 
                            class="block w-full pl-12 pr-6 py-4 bg-white/70 backdrop-blur-md border border-slate-100 rounded-2xl text-sm font-bold placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all shadow-inner">
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 sm:flex-none bg-slate-900 hover:bg-black text-white font-black py-4 px-8 rounded-2xl transition-all text-[10px] uppercase tracking-[0.2em] shadow-xl shadow-slate-200 active:scale-95">
                            Filter
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.users.index') }}" class="flex-1 sm:flex-none justify-center bg-white border border-slate-100 hover:bg-slate-50 text-slate-500 font-black py-4 px-8 rounded-2xl transition-all text-[10px] uppercase tracking-[0.2em] flex items-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex-1 sm:flex-none px-5 py-4 bg-white border border-slate-100 rounded-2xl shadow-sm">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Total Database</p>
                    <p class="text-xl font-black text-slate-900">{{ $users->total() }} <span class="text-[10px] text-slate-400">User</span></p>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-3xl sm:rounded-[2.5rem] shadow-2xl shadow-slate-200/40 overflow-hidden">
            <!-- Desktop Table -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 border-b border-slate-100/50 text-slate-400 font-black text-[10px] uppercase tracking-[0.3em]">
                        <tr>
                            <th class="px-8 py-6">Identitas Pengguna</th>
                            <th class="px-8 py-6">Role Akses</th>
                            <th class="px-8 py-6">Kontak & Alamat</th>
                            <th class="px-8 py-6 text-right">Aksi Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-slate-700">
                        @forelse($users as $user)
                            <tr class="hover:bg-emerald-50/20 transition-all group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-sm font-black text-white shadow-lg group-hover:scale-110 transition-transform flex-shrink-0
                                            @if($user->role == 'Admin') bg-gradient-to-br from-rose-500 to-pink-600 shadow-rose-200
                                            @elseif($user->role == 'Petugas') bg-gradient-to-br from-blue-500 to-indigo-600 shadow-blue-200
                                            @elseif($user->role == 'Mitra') bg-gradient-to-br from-amber-500 to-orange-600 shadow-amber-200
                                            @else bg-gradient-to-br from-emerald-500 to-teal-600 shadow-emerald-200 @endif">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-black text-slate-900 text-sm tracking-tight">{{ $user->name }}</div>
                                            <div class="text-[11px] font-bold text-slate-400">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest inline-block shadow-sm
                                        @if($user->role == 'Admin') bg-rose-100 text-rose-700
                                        @elseif($user->role == 'Petugas') bg-blue-100 text-blue-700
                                        @elseif($user->role == 'Mitra') bg-amber-100 text-amber-700
                                        @else bg-emerald-100 text-emerald-700 @endif">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="space-y-1">
                                        <p class="text-sm font-bold text-slate-700">{{ $user->no_hp ?? '—' }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold max-w-[180px] truncate">{{ $user->alamat ?: 'Alamat belum diatur' }}</p>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-3 transition-opacity">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-900 text-white hover:bg-black transition-all shadow-lg shadow-slate-200 active:scale-90" title="Edit User">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-rose-100 text-rose-500 hover:bg-rose-50 transition-all shadow-sm active:scale-90" title="Hapus User">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-24 text-center">
                                    <div class="w-20 h-20 bg-slate-50 rounded-[2rem] flex items-center justify-center text-4xl mx-auto mb-6 shadow-inner">👥</div>
                                    <p class="font-black text-slate-300 uppercase tracking-[0.3em] text-xs">Data pengguna tidak ditemukan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile List -->
            <div class="block lg:hidden divide-y divide-slate-100">
                <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-100 text-slate-400 font-black text-[10px] uppercase tracking-[0.2em]">
                    Identitas Pengguna
                </div>
                @forelse($users as $user)
                    <div class="p-6 space-y-5 hover:bg-slate-50/50 transition-all">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-sm font-black text-white shadow-lg flex-shrink-0
                                    @if($user->role == 'Admin') bg-gradient-to-br from-rose-500 to-pink-600 shadow-rose-200
                                    @elseif($user->role == 'Petugas') bg-gradient-to-br from-blue-500 to-indigo-600 shadow-blue-200
                                    @elseif($user->role == 'Mitra') bg-gradient-to-br from-amber-500 to-orange-600 shadow-amber-200
                                    @else bg-gradient-to-br from-emerald-500 to-teal-600 shadow-emerald-200 @endif">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-black text-slate-900 text-sm tracking-tight truncate">{{ $user->name }}</div>
                                    <div class="text-[11px] font-bold text-slate-400 truncate">{{ $user->email }}</div>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest flex-shrink-0
                                @if($user->role == 'Admin') bg-rose-100 text-rose-700
                                @elseif($user->role == 'Petugas') bg-blue-100 text-blue-700
                                @elseif($user->role == 'Mitra') bg-amber-100 text-amber-700
                                @else bg-emerald-100 text-emerald-700 @endif">
                                {{ $user->role }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">WhatsApp</p>
                                <p class="text-xs font-bold text-slate-700">{{ $user->no_hp ?? '—' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Aksi</p>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-900 text-white shadow-sm active:scale-95 transition-all">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-rose-100 text-rose-500 shadow-sm active:scale-95 transition-all">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-8 py-24 text-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-[2rem] flex items-center justify-center text-4xl mx-auto mb-6 shadow-inner">👥</div>
                        <p class="font-black text-slate-300 uppercase tracking-[0.3em] text-xs">Data pengguna tidak ditemukan.</p>
                    </div>
                @endforelse
            </div>
        </div>
            
            @if($users->hasPages())
                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100/50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

</x-app-layout>
