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
    <section class="relative overflow-hidden py-16 lg:py-24 bg-gradient-to-b from-green-50 to-white">
        <div class="absolute top-1/4 left-10 w-80 h-80 bg-green-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-amber-100 rounded-full mix-blend-multiply filter blur-3xl opacity-55 animate-pulse" style="animation-delay:2.5s"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Text -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 bg-green-100 border border-green-200 px-4 py-1.5 rounded-full">
                        <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-ping"></span>
                        <span class="text-xs font-bold text-green-900 tracking-wider uppercase">Cuanin Apps v1.2 - Rilis Resmi</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-none">
                        Ubah Sampah Jadi<br>
                        <span class="bg-gradient-to-r from-green-600 to-amber-500 bg-clip-text text-transparent">Saldo Cuan</span> Digital!
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Cuanin adalah platform bank sampah digital terpadu yang mempermudah Anda menjadwalkan penjemputan sampah, memantau timbangan riil, dan langsung mencairkan saldo tabungan ke rekening atau e-wallet pilihan secara aman dan transparan.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                        <a href="{{ Route::has('register') ? route('register') : '#' }}" class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white font-extrabold px-8 py-4 rounded-2xl shadow-xl shadow-green-600/30 transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-calendar-plus text-lg"></i>
                            <span>Daftar & Setor Sampah</span>
                        </a>
                        <a href="#katalog" class="w-full sm:w-auto bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-bold px-8 py-4 rounded-2xl transition-all flex items-center justify-center gap-2 shadow-sm">
                            <span>Lihat Katalog Harga</span>
                            <i class="fas fa-arrow-down text-xs text-slate-400"></i>
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="pt-8 grid grid-cols-3 gap-4 border-t border-slate-100 max-w-md mx-auto lg:mx-0">
                        <div>
                            <span class="block text-2xl font-extrabold text-green-700">12.4 Ton</span>
                            <span class="text-xs text-slate-500 font-medium">Sampah Terdaur</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-extrabold text-amber-600">Rp 150Jt+</span>
                            <span class="text-xs text-slate-500 font-medium">Cuan Disalurkan</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-extrabold text-green-700">1,500+</span>
                            <span class="text-xs text-slate-500 font-medium">Nasabah Aktif</span>
                        </div>
                    </div>
                </div>

                <!-- App Mockup Card -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-[340px] lg:max-w-none">
                        <div class="absolute -top-4 -left-4 w-full h-full bg-green-500/10 rounded-3xl transform -rotate-2 z-0"></div>
                        <div class="absolute -bottom-4 -right-4 w-full h-full bg-amber-500/10 rounded-3xl transform rotate-2 z-0"></div>
                        <div class="relative bg-white border border-slate-200 rounded-3xl p-6 shadow-2xl z-10 space-y-5">
                            <!-- Header -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-600">
                                        <i class="fas fa-user-circle text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Nasabah Premium</p>
                                        <h4 class="font-bold text-slate-800 text-sm">Ahmad Fauzi</h4>
                                    </div>
                                </div>
                                <span class="bg-green-100 text-green-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase">ID: USR-89211</span>
                            </div>

                            <!-- Balance Widget -->
                            <div class="bg-gradient-to-br from-slate-900 via-green-900 to-slate-950 p-5 rounded-2xl text-white shadow-lg relative overflow-hidden">
                                <div class="absolute right-0 bottom-0 opacity-10 translate-x-4 translate-y-4">
                                    <i class="fas fa-recycle text-9xl"></i>
                                </div>
                                <span class="text-[10px] text-green-200 font-bold uppercase tracking-wider">Saldo Tabungan Aktif</span>
                                <div class="flex items-baseline gap-1 mt-1">
                                    <span class="text-lg font-bold text-green-300">Rp</span>
                                    <span class="text-3xl font-extrabold tracking-tight">750.000</span>
                                </div>
                                <div class="mt-4 pt-4 border-t border-white/10 flex justify-between items-center text-[10px] text-slate-400">
                                    <span>Penarikan terakhir: Kemarin</span>
                                    <span class="font-bold text-green-400"><i class="fas fa-shield-alt mr-1"></i>Ledger Verified</span>
                                </div>
                            </div>

                            <!-- CTA Grid -->
                            <div class="grid grid-cols-2 gap-3">
                                <a href="{{ Route::has('login') ? route('login') : '#' }}" class="flex flex-col items-center justify-center p-3 border border-slate-100 rounded-xl hover:bg-green-50 hover:border-green-300 transition-all text-slate-700 gap-1.5 shadow-sm">
                                    <i class="fas fa-truck-pickup text-green-500 text-lg"></i>
                                    <span class="text-xs font-bold">Pesan Penjemputan</span>
                                </a>
                                <a href="{{ Route::has('login') ? route('login') : '#' }}" class="flex flex-col items-center justify-center p-3 border border-slate-100 rounded-xl hover:bg-amber-50 hover:border-amber-300 transition-all text-slate-700 gap-1.5 shadow-sm">
                                    <i class="fas fa-money-bill-wave text-amber-500 text-lg"></i>
                                    <span class="text-xs font-bold">Tarik Saldo</span>
                                </a>
                            </div>

                            <!-- Activity -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                    <span>Log Transaksi Terakhir</span>
                                    <span class="text-green-600">Selesai</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl text-xs">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-700">
                                            <i class="fas fa-check text-xs"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800">Setor Botol Plastik PET</p>
                                            <p class="text-[9px] text-slate-400">12.5 Kg • Petugas: Budi</p>
                                        </div>
                                    </div>
                                    <span class="font-extrabold text-emerald-600">+Rp 56.250</span>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs font-bold text-slate-400 tracking-widest uppercase mb-8">Pencapaian Kolektif Komunitas Cuanin</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 flex items-center gap-4 hover:shadow-sm transition-all">
                    <div class="w-12 h-12 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-2xl"><i class="fas fa-recycle"></i></div>
                    <div>
                        <span class="block text-2xl font-extrabold text-slate-800">4,812 kg</span>
                        <span class="text-xs text-slate-500 font-medium">Plastik Berhasil Didaur Ulang</span>
                    </div>
                </div>
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 flex items-center gap-4 hover:shadow-sm transition-all">
                    <div class="w-12 h-12 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-2xl"><i class="fas fa-tree"></i></div>
                    <div>
                        <span class="block text-2xl font-extrabold text-slate-800">120 Ton CO₂</span>
                        <span class="text-xs text-slate-500 font-medium">Emisi Gas Karbon Dikurangi</span>
                    </div>
                </div>
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 flex items-center gap-4 hover:shadow-sm transition-all">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl"><i class="fas fa-building"></i></div>
                    <div>
                        <span class="block text-2xl font-extrabold text-slate-800">15 Bank Sampah</span>
                        <span class="text-xs text-slate-500 font-medium">Cabang Unit Kemitraan Aktif</span>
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
                <div class="lg:col-span-8 bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Katalog Harga Komoditas</h3>
                            <p class="text-xs text-slate-500 font-semibold mt-1">Pembaruan harian real-time sesuai fluktuasi pasar</p>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400"><i class="fas fa-search text-sm"></i></span>
                            <input type="text" id="trash-search" oninput="filterTrashTable()" placeholder="Cari jenis sampah..." class="pl-10 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 w-full sm:w-64 bg-slate-50 font-medium">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button onclick="filterCategory('All', this)" class="category-btn active-cat px-4 py-1.5 bg-green-600 text-white text-xs font-bold rounded-full transition-all">Semua Kategori</button>
                        <button onclick="filterCategory('Organik', this)" class="category-btn px-4 py-1.5 bg-slate-100 hover:bg-green-50 text-slate-700 text-xs font-bold rounded-full transition-all">Organik</button>
                        <button onclick="filterCategory('Anorganik', this)" class="category-btn px-4 py-1.5 bg-slate-100 hover:bg-green-50 text-slate-700 text-xs font-bold rounded-full transition-all">Anorganik</button>
                    </div>

                    <div class="overflow-x-auto border border-slate-100 rounded-2xl">
                        <table class="w-full text-left text-sm" id="trash-table">
                            <thead class="bg-slate-50 text-slate-500 font-bold text-xs uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="p-4">Jenis Sampah</th>
                                    <th class="p-4">Kategori</th>
                                    <th class="p-4">Harga / Kg</th>
                                    <th class="p-4 text-center">Hitung</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                                <tr class="hover:bg-slate-50/50 transition-colors" data-category="Anorganik">
                                    <td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">🥤</div><span class="font-bold text-slate-800">Botol Plastik PET</span></div></td>
                                    <td class="p-4"><span class="bg-blue-100 text-blue-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Anorganik</span></td>
                                    <td class="p-4 text-green-700 font-extrabold">Rp 4.500</td>
                                    <td class="p-4 text-center"><button onclick="addToCalc('Botol Plastik PET', 4500)" class="text-xs bg-green-50 hover:bg-green-600 text-green-700 hover:text-white px-3 py-1.5 rounded-lg transition-all font-bold">Pilih</button></td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition-colors" data-category="Anorganik">
                                    <td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">📦</div><span class="font-bold text-slate-800">Kardus Bekas Tebal</span></div></td>
                                    <td class="p-4"><span class="bg-blue-100 text-blue-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Anorganik</span></td>
                                    <td class="p-4 text-green-700 font-extrabold">Rp 3.200</td>
                                    <td class="p-4 text-center"><button onclick="addToCalc('Kardus Bekas Tebal', 3200)" class="text-xs bg-green-50 hover:bg-green-600 text-green-700 hover:text-white px-3 py-1.5 rounded-lg transition-all font-bold">Pilih</button></td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition-colors" data-category="Anorganik">
                                    <td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">📰</div><span class="font-bold text-slate-800">Kertas Koran / HVS</span></div></td>
                                    <td class="p-4"><span class="bg-blue-100 text-blue-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Anorganik</span></td>
                                    <td class="p-4 text-green-700 font-extrabold">Rp 2.800</td>
                                    <td class="p-4 text-center"><button onclick="addToCalc('Kertas Koran / HVS', 2800)" class="text-xs bg-green-50 hover:bg-green-600 text-green-700 hover:text-white px-3 py-1.5 rounded-lg transition-all font-bold">Pilih</button></td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition-colors" data-category="Anorganik">
                                    <td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">🥫</div><span class="font-bold text-slate-800">Kaleng Aluminium / Besi</span></div></td>
                                    <td class="p-4"><span class="bg-blue-100 text-blue-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Anorganik</span></td>
                                    <td class="p-4 text-green-700 font-extrabold">Rp 8.000</td>
                                    <td class="p-4 text-center"><button onclick="addToCalc('Kaleng Aluminium / Besi', 8000)" class="text-xs bg-green-50 hover:bg-green-600 text-green-700 hover:text-white px-3 py-1.5 rounded-lg transition-all font-bold">Pilih</button></td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition-colors" data-category="Organik">
                                    <td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">🍂</div><span class="font-bold text-slate-800">Daun Kering Kompos</span></div></td>
                                    <td class="p-4"><span class="bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Organik</span></td>
                                    <td class="p-4 text-green-700 font-extrabold">Rp 1.500</td>
                                    <td class="p-4 text-center"><button onclick="addToCalc('Daun Kering Kompos', 1500)" class="text-xs bg-green-50 hover:bg-green-600 text-green-700 hover:text-white px-3 py-1.5 rounded-lg transition-all font-bold">Pilih</button></td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition-colors" data-category="Anorganik">
                                    <td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">🔌</div><span class="font-bold text-slate-800">Elektronik Rusak</span></div></td>
                                    <td class="p-4"><span class="bg-blue-100 text-blue-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Anorganik</span></td>
                                    <td class="p-4 text-green-700 font-extrabold">Rp 12.000</td>
                                    <td class="p-4 text-center"><button onclick="addToCalc('Elektronik Rusak', 12000)" class="text-xs bg-green-50 hover:bg-green-600 text-green-700 hover:text-white px-3 py-1.5 rounded-lg transition-all font-bold">Pilih</button></td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition-colors" data-category="Anorganik">
                                    <td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">🛢️</div><span class="font-bold text-slate-800">Minyak Jelantah</span></div></td>
                                    <td class="p-4"><span class="bg-blue-100 text-blue-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Anorganik</span></td>
                                    <td class="p-4 text-green-700 font-extrabold">Rp 7.500</td>
                                    <td class="p-4 text-center"><button onclick="addToCalc('Minyak Jelantah', 7500)" class="text-xs bg-green-50 hover:bg-green-600 text-green-700 hover:text-white px-3 py-1.5 rounded-lg transition-all font-bold">Pilih</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Kalkulator -->
                <div class="lg:col-span-4 bg-white text-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80 space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="text-xl font-extrabold tracking-tight text-slate-900">Kalkulator Cuan</h3>
                        <p class="text-xs text-slate-500 mt-1">Prediksi total nominal dana tabungan Anda.</p>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Item Sampah</label>
                            <select id="calc-item" onchange="selectFromDropdown(this)" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 text-slate-700 font-semibold cursor-pointer">
                                <option value="" data-price="0">-- Pilih Jenis Sampah --</option>
                                <option value="Botol Plastik PET" data-price="4500">Botol Plastik PET (Rp 4.500/Kg)</option>
                                <option value="Kardus Bekas Tebal" data-price="3200">Kardus Bekas Tebal (Rp 3.200/Kg)</option>
                                <option value="Kertas Koran / HVS" data-price="2800">Kertas Koran / HVS (Rp 2.800/Kg)</option>
                                <option value="Kaleng Aluminium / Besi" data-price="8000">Kaleng Aluminium / Besi (Rp 8.000/Kg)</option>
                                <option value="Daun Kering Kompos" data-price="1500">Daun Kering Kompos (Rp 1.500/Kg)</option>
                                <option value="Elektronik Rusak" data-price="12000">Elektronik Rusak (Rp 12.000/Kg)</option>
                                <option value="Minyak Jelantah" data-price="7500">Minyak Jelantah (Rp 7.500/Kg)</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Harga / Kg</label>
                                <input type="text" id="calc-price" readonly value="Rp 0" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-green-600 font-extrabold focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Berat Est. (Kg)</label>
                                <input type="number" id="calc-weight" oninput="calculateCuan()" min="1" value="1" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 text-slate-800 font-extrabold">
                            </div>
                        </div>
                        <div class="pt-4 border-t border-slate-100 space-y-1">
                            <span class="text-xs text-slate-400 font-bold block">TOTAL ESTIMASI TABUNGAN</span>
                            <div class="flex items-baseline gap-1 text-amber-600">
                                <span class="text-lg font-extrabold">Rp</span>
                                <span id="calc-total" class="text-3xl font-extrabold tracking-tight">0</span>
                            </div>
                        </div>
                        <a href="{{ Route::has('register') ? route('register') : '#' }}" id="calc-cta" class="w-full bg-green-600 hover:bg-green-700 text-white font-extrabold py-4 rounded-xl shadow-lg shadow-green-600/10 transition-all text-xs flex items-center justify-center gap-2">
                            <i class="fas fa-calendar-check"></i>
                            <span>Simpan & Buat Pengajuan</span>
                        </a>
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
                        <li><i class="fas fa-phone text-green-500 mr-2"></i> +62 812-3456-7890</li>
                        <li><i class="fas fa-map-marker-alt text-green-500 mr-2"></i> Adiwerna, Kabupaten Tegal, Jawa Tengah</li>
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
            document.querySelectorAll('#trash-table tbody tr').forEach(row => {
                const name = row.querySelector('td span.font-bold')?.innerText.toLowerCase() || '';
                row.classList.toggle('hidden', !name.includes(val));
            });
        }

        function filterCategory(cat, btn) {
            document.querySelectorAll('.category-btn').forEach(b => {
                b.classList.remove('active-cat', 'bg-green-600', 'text-white');
                b.classList.add('bg-slate-100', 'text-slate-700');
            });
            btn.classList.add('active-cat', 'bg-green-600', 'text-white');
            btn.classList.remove('bg-slate-100', 'text-slate-700');
            document.querySelectorAll('#trash-table tbody tr').forEach(row => {
                const rowCat = row.getAttribute('data-category');
                row.classList.toggle('hidden', cat !== 'All' && rowCat !== cat);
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
