<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Cuanin') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('icon Cuanin.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-800">
    <div class="min-h-screen flex">

        <!-- PANEL KIRI — Branding & Info (hidden on mobile) -->
        <div class="hidden lg:flex lg:w-1/2 xl:w-5/12 bg-gradient-to-br from-green-600 to-green-800 flex-col justify-between p-12 relative overflow-hidden">
            <!-- Decorative circles -->
            <div class="absolute -top-20 -left-20 w-72 h-72 bg-white/5 rounded-full"></div>
            <div class="absolute bottom-20 -right-16 w-96 h-96 bg-white/5 rounded-full"></div>
            <div class="absolute top-1/2 left-1/3 w-48 h-48 bg-white/5 rounded-full -translate-y-1/2"></div>

            <!-- Logo -->
            <a href="/" class="flex items-center gap-3 relative z-10">
                <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center text-white">
                    <i class="fas fa-recycle text-xl"></i>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-white tracking-tight">Cuanin</span>
                    <span class="block text-[9px] text-green-200 font-bold tracking-widest uppercase">Digital Bank Sampah</span>
                </div>
            </a>

            <!-- Mid Content -->
            <div class="relative z-10 space-y-8">
                <div>
                    <h2 class="text-3xl xl:text-4xl font-extrabold text-white leading-tight">
                        Ubah Sampah Jadi<br>
                        <span class="text-green-200">Tabungan Digital</span>
                    </h2>
                    <p class="mt-4 text-green-100 text-sm leading-relaxed max-w-xs">
                        Platform bank sampah terpadu yang transparan, aman, dan langsung mencairkan saldo ke rekening atau e-wallet Anda.
                    </p>
                </div>

                <!-- Feature Points -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fas fa-calendar-alt text-sm"></i>
                        </div>
                        <span class="text-white text-sm font-semibold">Jadwal penjemputan sampah fleksibel</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fas fa-scale-balanced text-sm"></i>
                        </div>
                        <span class="text-white text-sm font-semibold">Timbangan digital terkalibrasi & transparan</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center text-white flex-shrink-0">
                            <i class="fas fa-money-bill-wave text-sm"></i>
                        </div>
                        <span class="text-white text-sm font-semibold">Tarik saldo ke bank & e-wallet favorit</span>
                    </div>
                </div>

                <!-- Mini Stats -->
                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-white/20">
                    <div>
                        <p class="text-xl font-extrabold text-white">1,500+</p>
                        <p class="text-xs text-green-200 font-medium">Nasabah Aktif</p>
                    </div>
                    <div>
                        <p class="text-xl font-extrabold text-white">12.4T</p>
                        <p class="text-xs text-green-200 font-medium">Kg Terdaur</p>
                    </div>
                    <div>
                        <p class="text-xl font-extrabold text-white">Rp150Jt</p>
                        <p class="text-xs text-green-200 font-medium">Cuan Disalurkan</p>
                    </div>
                </div>
            </div>

            <!-- Footer Panel -->
            <div class="relative z-10">
                <p class="text-green-300 text-xs font-medium">© {{ date('Y') }} Cuanin. Hak Cipta Dilindungi.</p>
            </div>
        </div>

        <!-- PANEL KANAN — Form Area -->
        <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-10 overflow-y-auto scrollbar-thin relative">
            <!-- Decorative Background Elements for Right Panel -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-green-50/50 rounded-full blur-3xl -z-10"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-slate-100/50 rounded-full blur-3xl -z-10"></div>

            <!-- Mobile Logo -->
            <div class="lg:hidden mb-12 transform hover:scale-105 transition-transform duration-500">
                <a href="/" class="flex flex-col items-center gap-4">
                    <div class="w-16 h-16 rounded-[2rem] bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center text-white shadow-2xl shadow-green-600/30 ring-4 ring-white">
                        <i class="fas fa-recycle text-3xl"></i>
                    </div>
                    <div class="text-center">
                        <span class="text-3xl font-black text-slate-900 tracking-tight">Cuanin</span>
                        <span class="block text-[9px] text-green-600 font-black uppercase tracking-[0.3em] mt-1">Digital Bank Sampah</span>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-[440px] px-2 sm:px-0">
                <div class="bg-white/80 backdrop-blur-3xl border border-white/50 rounded-[2.5rem] sm:rounded-[3rem] p-7 sm:p-10 shadow-[0_30px_70px_rgba(0,0,0,0.06)] ring-1 ring-slate-900/5 relative overflow-hidden">
                    <!-- Subtle Inner Shadow for Depth -->
                    <div class="absolute inset-0 border border-white/20 rounded-[inherit] pointer-events-none"></div>
                    {{ $slot }}
                </div>
            </div>

            <p class="mt-12 text-center">
                <a href="/" class="text-[11px] font-black uppercase tracking-widest text-slate-400 hover:text-green-600 transition-all flex items-center justify-center gap-2 group">
                    <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> Kembali ke Beranda
                </a>
            </p>
        </div>

    </div>
</body>
</html>
