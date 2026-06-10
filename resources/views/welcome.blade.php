<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cuanin - Mengubah Sampah Menjadi Tabungan Digital Praktis</title>
    <link rel="icon" type="image/png" href="{{ asset('icon Cuanin.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glassmorphism {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .custom-scrollbar::-webkit-scrollbar { width:6px; height:6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background:#f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background:#cbd5e1; border-radius:4px; }
        .faq-accordion-content { max-height:0; overflow:hidden; transition:max-height 0.3s ease-out; }
        .faq-accordion-item.open .faq-accordion-content { max-height:300px; }
        .faq-accordion-item.open .faq-icon { transform:rotate(180deg); }
        .faq-icon { transition: transform 0.3s ease; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased custom-scrollbar">

    <!-- TOAST -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-slate-900 text-white px-5 py-4 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-700 max-w-sm">
            <div id="toast-icon" class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center">
                <i class="fas fa-check text-xs"></i>
            </div>
            <div>
                <p id="toast-title" class="font-bold text-sm">Berhasil</p>
                <p id="toast-desc" class="text-xs text-slate-300">Aksi berhasil dilakukan.</p>
            </div>
        </div>
    </div>

    <!-- HEADER -->
    <header class="sticky top-0 z-40 w-full border-b border-slate-100 glassmorphism transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand -->
                <a href="#" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-green-600 flex items-center justify-center text-white shadow-lg shadow-green-500/30">
                        <i class="fas fa-recycle text-xl"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold tracking-tight bg-gradient-to-r from-green-600 to-amber-600 bg-clip-text text-transparent">Cuanin</span>
                        <span class="block text-[9px] text-slate-500 font-bold tracking-widest uppercase">Digital Bank Sampah</span>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#keuntungan" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition-colors">Keuntungan</a>
                    <a href="#alur" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition-colors">Cara Kerja</a>
                    <a href="#katalog" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition-colors">Katalog & Kalkulator</a>
                    <a href="#faq" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition-colors">Tanya Jawab</a>
                </nav>

                <!-- Auth Buttons Desktop -->
                <div class="hidden md:flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-green-600 hover:bg-green-700 text-white text-sm font-extrabold px-5 py-3 rounded-xl shadow-lg shadow-green-600/20 transition-all flex items-center gap-2">
                                <i class="fas fa-tachometer-alt text-xs"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-green-600 px-4 py-2 rounded-xl transition-all">Masuk Akun</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-green-600 hover:bg-green-700 text-white text-sm font-extrabold px-5 py-3 rounded-xl shadow-lg shadow-green-600/20 transition-all flex items-center gap-2">
                                    <span>Daftar Sekarang</span>
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>

                <!-- Mobile Menu Toggle -->
                <button onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-lg hover:bg-slate-100 text-slate-600 transition-colors">
                    <i class="fas fa-bars text-xl" id="menu-icon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-b border-slate-200 bg-white/95 px-4 py-6 space-y-4">
            <a href="#keuntungan" onclick="toggleMobileMenu()" class="block text-base font-semibold text-slate-700 hover:text-green-600">Keuntungan</a>
            <a href="#alur" onclick="toggleMobileMenu()" class="block text-base font-semibold text-slate-700 hover:text-green-600">Cara Kerja</a>
            <a href="#katalog" onclick="toggleMobileMenu()" class="block text-base font-semibold text-slate-700 hover:text-green-600">Katalog & Kalkulator</a>
            <a href="#faq" onclick="toggleMobileMenu()" class="block text-base font-semibold text-slate-700 hover:text-green-600">Tanya Jawab</a>
            <hr class="border-slate-100">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full py-3 bg-green-600 text-white rounded-xl font-bold text-sm text-center hover:bg-green-700 transition-colors">Dashboard</a>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}" class="py-3 border border-slate-200 rounded-xl font-bold text-sm text-slate-700 text-center hover:bg-slate-50">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="py-3 bg-green-600 text-white rounded-xl font-bold text-sm text-center hover:bg-green-700">Daftar</a>
                        @endif
                    </div>
                @endauth
            @endif
        </div>
    </header>

    <!-- HERO -->
    <section class="relative overflow-hidden pt-10 sm:pt-20 pb-20 sm:pb-32 bg-gradient-to-b from-emerald-50 to-white">
        <div class="absolute top-1/4 left-10 w-80 h-80 bg-green-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-amber-100 rounded-full mix-blend-multiply filter blur-3xl opacity-55 animate-pulse" style="animation-delay:2.5s"></div>

        <div class="max-w-7xl mx-auto px-6 sm:px-10 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">

                <!-- Text -->
                <div class="lg:col-span-7 space-y-8 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 bg-white/70 backdrop-blur-md border border-emerald-100 px-4 py-2 rounded-2xl shadow-sm">
                        <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-ping"></span>
                        <span class="text-[10px] font-black text-emerald-900 tracking-[0.2em] uppercase">Cuanin Apps v1.2</span>
                    </div>
                    <h1 class="text-5xl sm:text-7xl lg:text-8xl font-black text-slate-900 leading-[0.95] tracking-tight">
                        Ubah <span class="bg-gradient-to-r from-emerald-600 to-teal-500 bg-clip-text text-transparent">Sampah</span><br>
                        Jadi <span class="relative">Saldo Cuan<span class="absolute bottom-2 left-0 w-full h-3 bg-emerald-200/50 -z-10 rounded-full"></span></span> Digital!
                    </h1>
                    <p class="text-base sm:text-xl text-slate-500 font-bold max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Cuanin adalah platform bank sampah digital terpadu yang mempermudah Anda menjadwalkan penjemputan sampah dan memantau tabungan secara transparan.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                        <a href="{{ Route::has('register') ? route('register') : '#' }}" class="w-full sm:w-auto bg-slate-900 hover:bg-black text-white font-black px-10 py-5 rounded-[2rem] shadow-2xl shadow-slate-300 transition-all active:scale-[0.98] flex items-center justify-center gap-3 text-xs uppercase tracking-[0.2em]">
                             <span>Mulai Sekarang</span>
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                        <a href="#katalog" class="w-full sm:w-auto bg-white/50 backdrop-blur-sm border border-slate-200 text-slate-700 font-black px-10 py-5 rounded-[2rem] transition-all flex items-center justify-center gap-2 shadow-sm text-xs uppercase tracking-[0.2em] hover:bg-white">
                            <span>Lihat Katalog</span>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400"></i>
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="pt-10 grid grid-cols-3 gap-6 border-t border-slate-100 max-w-md mx-auto lg:mx-0">
                        <div>
                            <span class="block text-lg sm:text-xl md:text-2xl font-black text-slate-900 tracking-tight">{{ number_format($stats['total_terdaur'], 1) }}t</span>
                            <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest">Terdaur</span>
                        </div>
                        <div>
                            <span class="block text-lg sm:text-xl md:text-2xl font-black text-emerald-600 tracking-tight">
                                @if($stats['total_disalurkan'] >= 1000000)
                                    Rp {{ number_format($stats['total_disalurkan'] / 1000000, 1) }}jt+
                                @else
                                    Rp {{ number_format($stats['total_disalurkan'] / 1000, 0) }}k+
                                @endif
                            </span>
                            <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest">Disalurkan</span>
                        </div>
                        <div>
                            <span class="block text-lg sm:text-xl md:text-2xl font-black text-slate-900 tracking-tight">
                                @if($stats['total_nasabah'] >= 1000)
                                    {{ number_format($stats['total_nasabah'] / 1000, 1) }}k+
                                @else
                                    {{ $stats['total_nasabah'] }}
                                @endif
                            </span>
                            <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest">Nasabah</span>
                        </div>
                    </div>
                </div>

                <!-- App Mockup Card -->
                <div class="lg:col-span-5 relative hidden sm:block">
                    <div class="relative mx-auto max-w-[340px] lg:max-w-none">
                        <div class="absolute -top-4 -left-4 w-full h-full bg-green-500/10 rounded-[3rem] transform -rotate-2 z-0"></div>
                        <div class="absolute -bottom-4 -right-4 w-full h-full bg-amber-500/10 rounded-[3rem] transform rotate-2 z-0"></div>
                        <div class="relative bg-white/80 backdrop-blur-xl border border-white rounded-[2.5rem] p-8 shadow-2xl z-10 space-y-6">
                            <!-- Header -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-xl font-['Segoe_UI_Emoji']">
                                        👤
                                    </div>
                                    <div>
                                        <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest">Nasabah Premium</p>
                                        <h4 class="font-black text-slate-800 text-sm tracking-tight">Ahmad Fauzi</h4>
                                    </div>
                                </div>
                                <span class="bg-emerald-50 text-emerald-600 text-[9px] font-black px-3 py-1 rounded-lg uppercase tracking-wider">Verified</span>
                            </div>

                            <!-- Balance Widget -->
                            <div class="bg-slate-900 p-7 rounded-[2rem] text-white shadow-xl relative overflow-hidden group">
                                <div class="absolute right-0 bottom-0 opacity-10 translate-x-4 translate-y-4 group-hover:scale-110 transition-transform duration-700">
                                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.82v-1.91c-.06-.01-.11-.02-.17-.03-1.64-.32-3.11-1.28-3.95-2.58l1.63-1.63c.53.84 1.39 1.41 2.32 1.63v-3.77c-2.07-.63-3.66-1.57-3.66-3.7 0-1.89 1.34-3.41 3.17-3.86V6h2.82v1.94c.04.01.09.02.13.03 1.36.27 2.62.98 3.39 1.95l-1.62 1.62c-.41-.57-1.07-1.01-1.77-1.22v3.63c2.25.75 3.82 1.77 3.82 4.09 0 2.1-1.55 3.51-3.28 3.93zM10.59 10.7c0 .54.55.93 1.32 1.2V9.33c-.76.22-1.32.74-1.32 1.37zm2.82 4.41v2.54c.94-.27 1.5-.94 1.5-1.57 0-.58-.58-.92-1.5-1.22v.25z"/></svg>
                                </div>
                                <p class="text-[9px] text-emerald-400 font-black uppercase tracking-[0.2em] mb-1">Total Saldo Aktif</p>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-xl font-black text-emerald-500/50">Rp</span>
                                    <span class="text-4xl font-black tracking-tighter">750.000</span>
                                </div>
                            </div>

                            <!-- Activity -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    <span>Log Aktivitas</span>
                                    <span class="text-emerald-500">Baru</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-emerald-600 font-['Segoe_UI_Emoji'] text-lg">
                                            🚛
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-800 tracking-tight">Setor Botol PET</p>
                                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">12.5 Kg • Budi</p>
                                        </div>
                                    </div>
                                    <span class="font-black text-emerald-600 tracking-tight">+56k</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- IMPACT STATS -->
    <section class="py-12 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-6 sm:px-10">
            <p class="text-center text-[10px] whitespace-nowrap sm:text-xs font-bold text-slate-400 tracking-[0.2em] uppercase mb-10">Pencapaian Kolektif Komunitas Cuanin</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-50/50 p-6 rounded-3xl border border-slate-100 flex items-center gap-5 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-500 shadow-inner"><i class="fas fa-recycle animate-[spin_8s_linear_infinite]"></i></div>
                    <div>
                        <span class="block text-2xl font-black text-slate-900 tracking-tight">{{ number_format($stats['plastik_didaur'], 0, ',', '.') }} kg</span>
                        <span class="text-[11px] text-slate-500 font-bold uppercase tracking-wide">Plastik Didaur Ulang</span>
                    </div>
                </div>
                <div class="bg-slate-50/50 p-6 rounded-3xl border border-slate-100 flex items-center gap-5 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-500 shadow-inner"><i class="fas fa-tree"></i></div>
                    <div>
                        <span class="block text-2xl font-black text-slate-900 tracking-tight">{{ number_format($stats['co2_reduced'], 1) }} Ton CO₂</span>
                        <span class="text-[11px] text-slate-500 font-bold uppercase tracking-wide">Emisi Karbon Dikurangi</span>
                    </div>
                </div>
                <div class="bg-slate-50/50 p-6 rounded-3xl border border-slate-100 flex items-center gap-5 hover:shadow-xl hover:shadow-amber-500/5 transition-all duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-500 shadow-inner"><i class="fas fa-landmark"></i></div>
                    <div>
                        <span class="block text-2xl font-black text-slate-900 tracking-tight">{{ $stats['bank_sampah'] }} Unit</span>
                        <span class="text-[11px] text-slate-500 font-bold uppercase tracking-wide">Mitra Bank Sampah Aktif</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KEUNTUNGAN -->
    <section id="keuntungan" class="py-20 lg:py-28 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
                <span class="text-xs font-bold text-green-600 tracking-widest uppercase bg-green-100 px-3 py-1 rounded-full">Keuntungan Layanan</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Solusi Bank Sampah Praktis & Berharga Finansial</h2>
                <p class="text-slate-500">Kami merancang platform modern ini dengan mengedepankan keadilan timbangan, kepatuhan finansial, serta kenyamanan logistik untuk setiap nasabah.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all space-y-4">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl"><i class="fas fa-calendar-alt"></i></div>
                    <h3 class="font-bold text-slate-800 text-lg">Jadwal Penjemputan</h3>
                    <p class="text-slate-500 text-sm">Tentukan jadwal pengambilan sampah sesuai keinginan Anda tanpa perlu keluar rumah.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all space-y-4">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl"><i class="fas fa-scale-balanced"></i></div>
                    <h3 class="font-bold text-slate-800 text-lg">Timbangan Riil</h3>
                    <p class="text-slate-500 text-sm">Menggunakan timbangan digital terkalibrasi yang langsung ditimbang di hadapan Anda secara transparan.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all space-y-4">
                    <div class="w-12 h-12 bg-sky-50 text-sky-600 rounded-xl flex items-center justify-center text-xl"><i class="fas fa-file-invoice"></i></div>
                    <h3 class="font-bold text-slate-800 text-lg">Pencatatan Ledger</h3>
                    <p class="text-slate-500 text-sm">Semua riwayat timbangan, harga jual, dan mutasi saldo tercatat aman pada basis data ledger digital.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all space-y-4">
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl"><i class="fas fa-shield-halved"></i></div>
                    <h3 class="font-bold text-slate-800 text-lg">Tarik Cuan Aman</h3>
                    <p class="text-slate-500 text-sm">Sistem validasi transfer semi-manual yang menjamin setiap dana terkirim utuh ke rekening/E-wallet Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ALUR KERJA -->
    <section id="alur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
                <span class="text-xs font-bold text-green-600 tracking-widest uppercase bg-green-100 px-3 py-1 rounded-full">Sederhana & Terjamin</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Bagaimana Cuanin Bekerja?</h2>
                <p class="text-slate-500">Mulai dari pemesanan jadwal jemput hingga penarikan dana ke rekening Anda secara tervalidasi.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-green-50 border-2 border-green-500 text-green-700 font-extrabold text-xl rounded-full flex items-center justify-center mx-auto shadow-md">1</div>
                    <h4 class="font-bold text-slate-800 text-lg">Pesan Penjemputan</h4>
                    <p class="text-slate-500 text-sm max-w-xs mx-auto">Nasabah memesan jadwal jemput lewat dashboard dengan estimasi jenis & berat sampah.</p>
                </div>
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-green-50 border-2 border-green-500 text-green-700 font-extrabold text-xl rounded-full flex items-center justify-center mx-auto shadow-md">2</div>
                    <h4 class="font-bold text-slate-800 text-lg">Timbang & Angkut</h4>
                    <p class="text-slate-500 text-sm max-w-xs mx-auto">Petugas datang ke lokasi Anda, menimbang aktual sampah dengan timbangan digital terpercaya.</p>
                </div>
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-green-50 border-2 border-green-500 text-green-700 font-extrabold text-xl rounded-full flex items-center justify-center mx-auto shadow-md">3</div>
                    <h4 class="font-bold text-slate-800 text-lg">Saldo Bertambah</h4>
                    <p class="text-slate-500 text-sm max-w-xs mx-auto">Admin Cuanin mengonfirmasi timbangan, saldo digital langsung ditambahkan ke wallet akun nasabah.</p>
                </div>
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-amber-100 border-2 border-amber-500 text-amber-700 font-extrabold text-xl rounded-full flex items-center justify-center mx-auto shadow-md">4</div>
                    <h4 class="font-bold text-slate-800 text-lg">Tarik Cuan Anda</h4>
                    <p class="text-slate-500 text-sm max-w-xs mx-auto">Ajukan penarikan dana. Admin akan mentransfer manual lalu menyertakan bukti resi yang sah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- KATALOG & KALKULATOR -->
    <section id="katalog" class="py-20 lg:py-28 bg-slate-50 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

                <!-- Katalog -->
                <div class="lg:col-span-8 bg-white/80 backdrop-blur-xl border border-slate-100 rounded-3xl sm:rounded-[2.5rem] p-8 md:p-12 shadow-2xl shadow-slate-200/40 space-y-10">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                        <div>
                            <h3 class="text-3xl font-black text-slate-900 tracking-tight uppercase">Komoditas <span class="text-emerald-600">Cuan</span></h3>
                            <p class="text-slate-500 font-bold text-sm mt-1">Pembaruan harian sesuai fluktuasi pasar.</p>
                        </div>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                <i class="fas fa-search text-sm"></i>
                            </span>
                            <input type="text" id="trash-search" oninput="filterTrashTable()" placeholder="Cari jenis sampah..." class="pl-12 pr-6 py-4 border-slate-100 bg-slate-50 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 w-full sm:w-72 font-bold transition-all shadow-inner">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button onclick="filterCategory('All', this)" class="category-btn active-cat px-6 py-2.5 bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-xl transition-all shadow-lg active:scale-95">Semua</button>
                        <button onclick="filterCategory('Organik', this)" class="category-btn px-6 py-2.5 bg-white text-slate-500 border border-slate-100 text-[10px] font-black uppercase tracking-[0.2em] rounded-xl transition-all hover:bg-emerald-50 hover:text-emerald-600 active:scale-95">Organik</button>
                        <button onclick="filterCategory('Anorganik', this)" class="category-btn px-6 py-2.5 bg-white text-slate-500 border border-slate-100 text-[10px] font-black uppercase tracking-[0.2em] rounded-xl transition-all hover:bg-blue-50 hover:text-blue-600 active:scale-95">Anorganik</button>
                    </div>

                    <div class="overflow-x-auto rounded-[2rem] border border-slate-50">
                        <table class="hidden sm:table w-full text-left" id="trash-table">
                            <thead class="bg-slate-50/50 text-slate-400 font-black text-[10px] uppercase tracking-[0.3em] border-b border-slate-100">
                                <tr>
                                    <th class="px-8 py-6">Item Sampah</th>
                                    <th class="px-8 py-6">Kategori</th>
                                    <th class="px-8 py-6 text-right">Harga / Kg</th>
                                    <th class="px-8 py-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 text-slate-700">
                                @forelse($jenisSampah as $sampah)
                                    <tr class="hover:bg-emerald-50/30 transition-all group" data-category="{{ $sampah->kategori }}">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-slate-100 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform font-['Segoe_UI_Emoji']">
                                                    @if($sampah->kategori == 'Organik') 🍃 @elseif($sampah->kategori == 'B3') ⚠️ @else ♻️ @endif
                                                </div>
                                                <div>
                                                    <span class="block font-black text-slate-800 text-sm tracking-tight">{{ $sampah->nama_sampah }}</span>
                                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Update Today</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest
                                                @if($sampah->kategori == 'Organik') bg-emerald-100 text-emerald-700
                                                @elseif($sampah->kategori == 'B3') bg-red-100 text-red-700
                                                @else bg-blue-100 text-blue-700 @endif">
                                                {{ $sampah->kategori }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <span class="font-black text-slate-900">Rp {{ number_format($sampah->harga_per_kg, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="px-8 py-6 text-center">
                                            <button onclick="addToCalc('{{ $sampah->nama_sampah }}', {{ $sampah->harga_per_kg }})" class="bg-slate-900 text-white hover:bg-emerald-600 px-5 py-2.5 rounded-xl transition-all font-black text-[10px] uppercase tracking-widest shadow-md active:scale-95">Hitung</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-8 py-20 text-center text-slate-300 font-black uppercase tracking-widest text-xs italic">Belum ada data komoditas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Mobile Card List -->
                        <div class="block sm:hidden divide-y divide-slate-50" id="trash-list-mobile">
                            @forelse($jenisSampah as $sampah)
                                <div class="p-6 space-y-4 hover:bg-emerald-50/20 transition-all group" data-category="{{ $sampah->kategori }}">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-xl group-hover:scale-110 transition-transform font-['Segoe_UI_Emoji']">
                                                @if($sampah->kategori == 'Organik') 🍃 @elseif($sampah->kategori == 'B3') ⚠️ @else ♻️ @endif
                                            </div>
                                            <div>
                                                <h4 class="font-black text-slate-800 text-sm tracking-tight">{{ $sampah->nama_sampah }}</h4>
                                                <span class="px-2 py-0.5 rounded-md text-[8px] font-black uppercase tracking-widest
                                                    @if($sampah->kategori == 'Organik') bg-emerald-100 text-emerald-700
                                                    @elseif($sampah->kategori == 'B3') bg-red-100 text-red-700
                                                    @else bg-blue-100 text-blue-700 @endif">
                                                    {{ $sampah->kategori }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="block text-[8px] font-black text-slate-400 uppercase tracking-widest">Harga / Kg</span>
                                            <span class="text-sm font-black text-emerald-600">Rp {{ number_format($sampah->harga_per_kg, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <button onclick="addToCalc('{{ $sampah->nama_sampah }}', {{ $sampah->harga_per_kg }})" class="w-full bg-slate-900 text-white font-black py-3 rounded-xl text-[9px] uppercase tracking-[0.2em] shadow-lg active:scale-[0.98] transition-all">
                                        Simulasi Hitung
                                    </button>
                                </div>
                            @empty
                                <div class="p-10 text-center text-slate-300 font-bold italic text-xs">Belum ada data.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Kalkulator -->
                <div class="lg:col-span-4 bg-slate-900 text-white rounded-3xl sm:rounded-[2.5rem] p-8 md:p-10 shadow-2xl relative overflow-hidden group">
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-emerald-500 rounded-full blur-[100px] opacity-20 group-hover:opacity-30 transition-opacity"></div>
                    <div class="relative z-10 space-y-8">
                        <div class="border-b border-white/10 pb-6">
                            <h3 class="text-2xl font-black tracking-tight uppercase">Simulasi <span class="text-emerald-400">Cuan</span></h3>
                            <p class="text-slate-400 font-bold text-xs mt-1">Prediksi tabungan Anda secara instan.</p>
                        </div>
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Pilih Komoditas</label>
                                <select id="calc-item" onchange="selectFromDropdown(this)" class="w-full bg-white/5 border-white/10 rounded-2xl px-6 py-5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold appearance-none cursor-pointer">
                                    <option value="" class="bg-slate-900" data-price="0">-- Pilih Jenis --</option>
                                    @foreach($jenisSampah as $sampah)
                                        <option value="{{ $sampah->nama_sampah }}" class="bg-slate-900" data-price="{{ $sampah->harga_per_kg }}">{{ $sampah->nama_sampah }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-1 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-1">Estimasi Berat (Kg)</label>
                                    <div class="relative">
                                        <input type="number" id="calc-weight" oninput="calculateCuan()" min="1" value="1" class="w-full bg-white/5 border-white/10 rounded-2xl px-6 py-5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 font-black">
                                        <span class="absolute right-6 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-500 uppercase tracking-widest">Kg</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-8 border-t border-white/10">
                                <span class="text-[10px] text-slate-500 font-black uppercase tracking-[0.3em] block mb-2">Total Tabungan</span>
                                <div class="flex items-baseline gap-2 text-emerald-400">
                                    <span class="text-2xl font-black opacity-50">Rp</span>
                                    <span id="calc-total" class="text-5xl font-black tracking-tighter">0</span>
                                </div>
                                <input type="hidden" id="calc-price" value="0">
                            </div>
                            <a href="{{ Route::has('register') ? route('register') : '#' }}" class="w-full bg-emerald-500 hover:bg-emerald-400 text-white font-black py-6 rounded-2xl shadow-xl shadow-emerald-500/20 transition-all text-[10px] uppercase tracking-[0.2em] flex items-center justify-center gap-3 active:scale-95">
                                <i class="fas fa-calendar-check"></i>
                                <span>Mulai Menabung</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-20 lg:py-28 bg-white border-t border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-4 mb-16">
                <span class="text-xs font-bold text-green-600 tracking-widest uppercase bg-green-100 px-3 py-1 rounded-full">Butuh Bantuan?</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Pertanyaan yang Sering Diajukan</h2>
                <p class="text-slate-500">Ketahui informasi penting terkait operasional, timbangan, dan proses pencairan dana di Cuanin.</p>
            </div>
            <div class="space-y-4">
                @php
                $faqs = [
                    ['q'=>'Bagaimana proses pencairan saldo di Cuanin bekerja?','a'=>'Pencairan saldo menggunakan skema <strong class="text-slate-800">Ledger Request</strong>. Nasabah mengajukan penarikan via dasbor dengan melengkapi info rekening/E-wallet. Admin keuangan kami selanjutnya akan mentransfer secara manual via m-Banking, kemudian mengunggah bukti transfer fisik/screenshot transaksi ke riwayat akun Anda demi keamanan transaksi.'],
                    ['q'=>'Berapa lama proses verifikasi transfer dana penarikan?','a'=>'Demi menjaga keamanan dan akurasi, peninjauan dan pengiriman transfer manual dilakukan oleh admin internal kami dalam waktu maksimal <strong class="text-slate-800">1x24 jam</strong> kerja setelah pengajuan dikirimkan.'],
                    ['q'=>'Apakah timbangan petugas lapangan bisa dipercaya?','a'=>'Sangat terpercaya. Petugas kami wajib membawa timbangan digital portabel yang telah terkalibrasi dan melakukan proses penimbangan secara transparan langsung di depan Anda. Angka aktual timbangan kemudian dimasukkan langsung ke aplikasi petugas untuk disetujui bersama.'],
                    ['q'=>'Jenis E-wallet apa saja yang didukung untuk pencairan?','a'=>'Kami melayani transfer ke rekening bank lokal utama (BCA, Mandiri, BNI, BRI) serta dompet digital terpopuler seperti DANA, OVO, Gopay, dan LinkAja tanpa biaya admin tambahan.'],
                ];
                @endphp
                @foreach($faqs as $i => $faq)
                <div class="faq-accordion-item bg-slate-50 border border-slate-200 rounded-2xl transition-all">
                    <button onclick="toggleFaq(this)" class="w-full text-left p-6 flex justify-between items-center gap-4 focus:outline-none">
                        <span class="font-bold text-slate-800 text-base">{{ $faq['q'] }}</span>
                        <span class="faq-icon text-slate-400 flex-shrink-0"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-accordion-content">
                        <div class="p-6 pt-0 text-slate-500 text-sm leading-relaxed border-t border-slate-200/50">
                            {!! $faq['a'] !!}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="py-16 bg-gradient-to-br from-green-600 to-green-800 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0,100 C30,40 70,60 100,0 L100,100 Z"></path>
            </svg>
        </div>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-6">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Mulai Bersihkan Lingkungan & Dapatkan Tabungan Berlimpah!</h2>
            <p class="text-green-100 max-w-xl mx-auto text-sm sm:text-base">
                Bergabunglah bersama ribuan warga lainnya yang telah cerdas mengelola limbah rumah tangga menjadi pundi rupiah yang produktif.
            </p>
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-2">
                <a href="{{ Route::has('register') ? route('register') : '#' }}" class="w-full sm:w-auto bg-slate-900 hover:bg-slate-950 text-white font-extrabold px-8 py-4 rounded-2xl transition-all shadow-xl">
                    Buat Akun Sekarang
                </a>
                <a href="#katalog" class="w-full sm:w-auto bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-8 py-4 rounded-2xl transition-all">
                    Konsultasi Kemitraan B2B
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-green-600 flex items-center justify-center text-white">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <span class="text-xl font-extrabold text-white">Cuanin</span>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-400">Inovasi tata kelola bank sampah digital modern. Kami menghubungkan insentif ekologi dengan tabungan finansial secara akurat.</p>
                </div>
                <div>
                    <h5 class="font-extrabold text-white text-sm mb-4">Akses Cepat</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#keuntungan" class="hover:text-green-500 transition-colors">Keuntungan Unggulan</a></li>
                        <li><a href="#alur" class="hover:text-green-500 transition-colors">Alur Kerja Tabungan</a></li>
                        <li><a href="#katalog" class="hover:text-green-500 transition-colors">Katalog Harga Sampah</a></li>
                        <li><a href="#faq" class="hover:text-green-500 transition-colors">Tanya Jawab & Bantuan</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-extrabold text-white text-sm mb-4">Kontak Resmi</h5>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><i class="fas fa-envelope text-green-500 mr-2"></i> admin@cuanin.id</li>
                        <li><i class="fas fa-phone text-green-500 mr-2"></i> +62 812-5929-0343</li>
                        <li><i class="fas fa-map-marker-alt text-green-500 mr-2"></i> Keputih, Kec. Sukolilo, Surabaya, Jawa Timur</li>
                    </ul>
                </div>
                <div class="space-y-3">
                    <h5 class="font-extrabold text-white text-sm">Keamanan Ledger</h5>
                    <p class="text-xs text-slate-400 leading-normal">Semua sistem mutasi divalidasi manual dengan pencocokan resi transfer demi kepatuhan finansial platform.</p>
                    <div class="flex gap-2">
                        <span class="bg-slate-900 border border-slate-800 text-emerald-400 text-[10px] font-extrabold px-2.5 py-1 rounded">SSL SECURED</span>
                        <span class="bg-slate-900 border border-slate-800 text-amber-400 text-[10px] font-extrabold px-2.5 py-1 rounded">LEDGER VALID</span>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-slate-900 text-center text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Cuanin. Hak Cipta Dilindungi Undang-Undang. Pengembang Proyek v1.2</p>
            </div>
        </div>
    </footer>

    <script>
        let calcPrice = 0;
        let calcName = '';

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('menu-icon');
            menu.classList.toggle('hidden');
            icon.className = menu.classList.contains('hidden') ? 'fas fa-bars text-xl' : 'fas fa-times text-xl';
        }

        function showToast(title, desc, isError = false) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-title').innerText = title;
            document.getElementById('toast-desc').innerText = desc;
            const icon = document.getElementById('toast-icon');
            icon.className = `w-8 h-8 rounded-full flex items-center justify-center ${isError ? 'bg-red-500' : 'bg-green-500'}`;
            icon.innerHTML = isError ? '<i class="fas fa-times text-xs text-white"></i>' : '<i class="fas fa-check text-xs text-white"></i>';
            toast.classList.remove('translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
                toast.classList.remove('translate-y-0', 'opacity-100');
            }, 4000);
        }

        function filterTrashTable() {
            const val = document.getElementById('trash-search').value.toLowerCase();
            // Desktop
            document.querySelectorAll('#trash-table tbody tr').forEach(row => {
                const name = row.querySelector('td span.font-black')?.innerText.toLowerCase() || '';
                row.classList.toggle('hidden', !name.includes(val));
            });
            // Mobile
            document.querySelectorAll('#trash-list-mobile > div').forEach(card => {
                const name = card.querySelector('h4')?.innerText.toLowerCase() || '';
                card.classList.toggle('hidden', !name.includes(val));
            });
        }

        function filterCategory(cat, btn) {
            document.querySelectorAll('.category-btn').forEach(b => {
                b.classList.remove('active-cat', 'bg-slate-900', 'text-white');
                b.classList.add('bg-white', 'text-slate-500', 'border-slate-100');
            });
            btn.classList.add('active-cat', 'bg-slate-900', 'text-white');
            btn.classList.remove('bg-white', 'text-slate-500', 'border-slate-100');
            
            // Desktop
            document.querySelectorAll('#trash-table tbody tr').forEach(row => {
                const rowCat = row.getAttribute('data-category');
                row.classList.toggle('hidden', cat !== 'All' && rowCat !== cat);
            });
            // Mobile
            document.querySelectorAll('#trash-list-mobile > div').forEach(card => {
                const cardCat = card.getAttribute('data-category');
                card.classList.toggle('hidden', cat !== 'All' && cardCat !== cat);
            });
        }

        function addToCalc(name, price) {
            calcName = name;
            calcPrice = price;
            const sel = document.getElementById('calc-item');
            if (sel) sel.value = name;
            document.getElementById('calc-price').value = `Rp ${price.toLocaleString('id-ID')}`;
            calculateCuan();
            showToast('Sampah Dipilih', `${name} dimasukkan ke kalkulator.`);
            document.getElementById('katalog').scrollIntoView({ behavior: 'smooth' });
        }

        function selectFromDropdown(sel) {
            const opt = sel.options[sel.selectedIndex];
            calcName = opt.value;
            calcPrice = parseFloat(opt.getAttribute('data-price')) || 0;
            document.getElementById('calc-price').value = calcName ? `Rp ${calcPrice.toLocaleString('id-ID')}` : 'Rp 0';
            calculateCuan();
            if (calcName) showToast('Sampah Terpilih', `${calcName} berhasil dipilih.`);
        }

        function calculateCuan() {
            const w = parseFloat(document.getElementById('calc-weight').value) || 0;
            document.getElementById('calc-total').innerText = (w * calcPrice).toLocaleString('id-ID');
        }

        function toggleFaq(btn) {
            const item = btn.closest('.faq-accordion-item');
            const isOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-accordion-item').forEach(el => el.classList.remove('open'));
            if (!isOpen) item.classList.add('open');
        }
    </script>
</body>
</html>
