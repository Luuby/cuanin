<aside id="sidebar" 
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed top-0 left-0 z-50 w-64 h-[100dvh] transition-all duration-500 sm:translate-x-0 bg-[#0f172a] border-r border-white/5 shadow-2xl" aria-label="Sidebar">
   <div class="h-full flex flex-col overflow-hidden">
      <!-- Menu Area (Scrollable) -->
      <div class="flex-1 overflow-y-auto px-4 py-6 custom-scrollbar scroll-smooth">
         <!-- Logo -->
         <div class="flex items-center mb-10 px-2">
             <a href="/" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-green-600 flex items-center justify-center shadow-lg shadow-green-600/30 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                </div>
                <div>
                    <span class="text-lg font-extrabold tracking-tight text-white">Cuanin</span>
                    <span class="block text-[9px] text-slate-500 font-bold tracking-widest uppercase">
                        @if(auth()->user()->role == 'Admin')
                            Admin Panel
                        @elseif(auth()->user()->role == 'Petugas')
                            Petugas Panel
                        @elseif(auth()->user()->role == 'Mitra')
                            Mitra Panel
                        @else
                            Nasabah Area
                        @endif
                    </span>
                </div>
             </a>
         </div>
         
         <!-- Main Menu -->
         <div class="mb-6">
            <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] px-3 mb-2">Main Menu</p>
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('*.dashboard') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('*.dashboard') ? 'bg-green-500/20' : 'bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <span class="font-bold text-sm">Dashboard</span>
                    </a>
                </li>

                @if(auth()->user()->role == 'Petugas')
                <li>
                    <a href="{{ route('petugas.manifest') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('petugas.manifest') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('petugas.manifest') ? 'bg-green-500/20' : 'bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <span class="font-bold text-sm">Manifes Jemput</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('petugas.history') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('petugas.history') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('petugas.history') ? 'bg-green-500/20' : 'bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="font-bold text-sm">Riwayat Tugas</span>
                    </a>
                </li>
                @endif
                @if(auth()->user()->role == 'User')
                <li>
                    <a href="{{ route('user.booking') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('user.booking') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('user.booking') ? 'bg-green-500/20' : 'bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="font-bold text-sm">Setor Sampah</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.withdrawal') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('user.withdrawal') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('user.withdrawal') ? 'bg-green-500/20' : 'bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="font-bold text-sm">Tarik Cuan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.history') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('user.history') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('user.history') ? 'bg-green-500/20' : 'bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="font-bold text-sm">Riwayat</span>
                    </a>
                </li>
                @endif

                @if(auth()->user()->role == 'Mitra')
                <li>
                    <a href="{{ route('mitra.catalog') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('mitra.catalog') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('mitra.catalog') ? 'bg-green-500/20' : 'bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <span class="font-bold text-sm">Katalog Sampah</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('mitra.history') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('mitra.history') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('mitra.history') ? 'bg-green-500/20' : 'bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <span class="font-bold text-sm">Riwayat PO</span>
                    </a>
                </li>
                @endif
            </ul>
         </div>

         @if(auth()->user()->role == 'Admin')
            <div class="mb-6">
                <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] px-3 mb-2">Administration</p>
                <ul class="space-y-0.5">
                    <li>
                        <a href="{{ route('admin.prices.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.prices.*') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.prices.*') ? 'bg-green-500/20' : 'bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                            </div>
                            <span class="font-bold text-sm">Manajemen Sampah</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.users.*') ? 'bg-green-500/20' : 'bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <span class="font-bold text-sm">Pengguna</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.orders.*') ? 'bg-green-500/20' : 'bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                            <span class="font-bold text-sm">Pesanan Mitra</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.ledger.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.ledger.*') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.ledger.*') ? 'bg-green-500/20' : 'bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <span class="font-bold text-sm">Buku Kas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.withdrawals.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.withdrawals.*') ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.withdrawals.*') ? 'bg-green-500/20' : 'bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <span class="font-bold text-sm">Penarikan Saldo</span>
                        </a>
                    </li>
                </ul>
            </div>
         @endif
      </div>

      <!-- User Card & Actions (Fixed at Bottom) -->
      <div class="px-4 py-4 sm:py-6 border-t border-white/5 bg-[#0f172a] shadow-[0_-10px_30px_rgba(0,0,0,0.3)]">
         <div class="space-y-2 sm:space-y-3">

         <div class="px-2 py-2 sm:py-3 rounded-2xl bg-white/5 border border-white/8">
             <div class="flex items-center gap-3">
                 <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center text-white font-extrabold text-sm shadow-lg shadow-green-600/20">
                     {{ substr(auth()->user()->name, 0, 1) }}
                 </div>
                 <div class="flex-1 min-w-0">
                     <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                     <p class="text-[9px] text-green-400 font-extrabold uppercase tracking-wider">{{ auth()->user()->role }}</p>
                 </div>
                 <div class="w-2 h-2 bg-green-400 rounded-full flex-shrink-0 shadow-sm shadow-green-400/50"></div>
             </div>
         </div>

          <div class="grid grid-cols-2 gap-2">
             @php
                $role = strtolower(trim(auth()->user()->role));
                $profileRoute = 'profile.edit';
                if ($role == 'user') $profileRoute = 'user.profile';
                elseif ($role == 'petugas') $profileRoute = 'petugas.profile';
                elseif ($role == 'mitra') $profileRoute = 'mitra.profile';
             @endphp
             <a href="{{ route($profileRoute) }}" 
                class="flex items-center justify-center gap-1.5 p-2 sm:p-2.5 rounded-xl bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 transition-all border border-white/5 text-[10px] sm:text-xs font-bold {{ (request()->routeIs($profileRoute)) ? 'text-white bg-white/10' : '' }}">
                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                 Profil
             </a>
             <form method="POST" action="{{ route('logout') }}" class="w-full">
                 @csrf
                 <button type="submit" class="w-full flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-red-500/10 text-red-400 hover:text-white hover:bg-red-500 transition-all border border-red-500/15 text-xs font-bold">
                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                     Keluar
                 </button>
             </form>
         </div>
      </div>
   </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</aside>
