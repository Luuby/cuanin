<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Cuanin') }} — Admin Panel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        <link rel="icon" type="image/png" href="{{ asset('icon Cuanin.png') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { 
                font-family: 'Plus Jakarta Sans', sans-serif; 
                background-color: #f8fafc;
                color: #0f172a;
            }
            .sidebar-glass {
                background: rgba(15, 23, 42, 0.97);
                backdrop-filter: blur(24px);
            }
            @keyframes fadeSlideUp {
                from { opacity: 0; transform: translateY(10px); }
                to   { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in { animation: fadeSlideUp 0.4s ease both; }
            .custom-scrollbar::-webkit-scrollbar { width: 4px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        </style>
    </head>
    <body class="antialiased bg-slate-50 min-h-screen selection:bg-emerald-100 selection:text-emerald-900 custom-scrollbar" x-data="{ sidebarOpen: false }">
        @include('layouts.sidebar')

        <div class="sm:ml-72 min-h-screen flex flex-col">
            <!-- Top Mobile Nav -->
            <div class="sm:hidden flex items-center justify-between px-5 py-4 bg-white border-b border-slate-100 sticky top-0 z-40 shadow-sm">
                <div class="flex items-center gap-2.5">
                    <x-application-logo class="h-8 w-auto text-emerald-600" />
                    <span class="font-extrabold tracking-tight text-slate-900">Cuanin</span>
                </div>
                <button @click="sidebarOpen = !sidebarOpen" 
                    class="p-2 text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-slate-100 sticky top-0 z-30 px-5 sm:px-6 py-5 lg:px-10">
                    <div class="max-w-7xl mx-auto">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-10 flex-1">
                <div class="max-w-7xl mx-auto">
                    <!-- Session Feedback -->
                    @if(session('success'))
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 mb-8 rounded-2xl flex items-center gap-3 animate-fade-in" 
                            x-data="{ show: true }" x-show="show">
                            <div class="w-8 h-8 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 font-extrabold text-sm flex-shrink-0">✓</div>
                            <p class="text-sm font-semibold flex-1">{{ session('success') }}</p>
                            <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 transition-colors text-lg leading-none">&times;</button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-800 p-4 mb-8 rounded-2xl flex items-center gap-3 animate-fade-in" 
                            x-data="{ show: true }" x-show="show">
                            <div class="w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center text-red-600 font-extrabold text-sm flex-shrink-0">!</div>
                            <p class="text-sm font-semibold flex-1">{{ session('error') }}</p>
                            <button @click="show = false" class="text-red-400 hover:text-red-600 transition-colors text-lg leading-none">&times;</button>
                        </div>
                    @endif
                    
                    <div class="animate-fade-in">
                        {{ $slot }}
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="px-5 sm:px-6 lg:px-10 py-5 border-t border-slate-100 bg-white">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-md bg-green-600 flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                        </div>
                        <p class="text-slate-400 font-semibold text-xs">© {{ date('Y') }} Cuanin Enterprise — Memberi makna pada setiap sampah.</p>
                    </div>
                    <div class="flex gap-5 text-[10px] font-extrabold text-slate-300 uppercase tracking-widest">
                        <a href="#" class="hover:text-green-600 transition-colors">Support</a>
                        <a href="#" class="hover:text-green-600 transition-colors">Docs</a>
                    </div>
                </div>
            </footer>
        </div>
        @stack('scripts')
    </body>
</html>
