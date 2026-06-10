<x-guest-layout>
    <!-- Header -->
    <div class="mb-10">
        <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 text-white rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-lg shadow-green-200">
            <i class="fas fa-user-plus"></i>
        </div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Daftar Nasabah</h1>
        <p class="text-xs font-bold text-slate-400 mt-2 uppercase tracking-widest">Buka Tabungan Ramah Ekologis Gratis</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Nama Lengkap -->
        <div class="space-y-2">
            <label for="name" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Nama Lengkap</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-green-500 transition-colors pointer-events-none">
                    <i class="fas fa-user text-sm"></i>
                </span>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    placeholder="Contoh: Ahmad Fauzi"
                    class="w-full pl-11 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-green-500/10 focus:border-green-500/50 focus:bg-white font-bold transition-all @error('name') border-red-400 bg-red-50 @enderror">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email -->
        <div class="space-y-2">
            <label for="email" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Alamat Email</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-green-500 transition-colors pointer-events-none">
                    <i class="fas fa-envelope text-sm"></i>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                    placeholder="nama@email.com"
                    class="w-full pl-11 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-green-500/10 focus:border-green-500/50 focus:bg-white font-bold transition-all @error('email') border-red-400 bg-red-50 @enderror">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password & Konfirmasi (Responsive Grid) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
            <div class="space-y-2">
                <label for="password" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Kata Sandi</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-300 group-focus-within:text-emerald-500 transition-colors pointer-events-none">
                        <i class="fas fa-lock text-sm"></i>
                    </span>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        placeholder="Min. 8 kar."
                        class="w-full pl-11 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500/50 focus:bg-white font-bold transition-all @error('password') border-red-400 bg-red-50 @enderror">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>
            <div class="space-y-2">
                <label for="password_confirmation" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Ulangi Sandi</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-300 group-focus-within:text-emerald-500 transition-colors pointer-events-none">
                        <i class="fas fa-shield-alt text-sm"></i>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Ulangi"
                        class="w-full pl-11 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500/50 focus:bg-white font-bold transition-all @error('password_confirmation') border-red-400 bg-red-50 @enderror">
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>
        </div>

        <!-- Syarat & Ketentuan -->
        <div class="flex items-start gap-3 pt-2 ml-1">
            <div class="relative flex items-center mt-0.5">
                <input type="checkbox" id="terms" required
                    class="w-5 h-5 rounded-lg border-slate-200 text-emerald-600 focus:ring-emerald-500/20 cursor-pointer transition-all">
            </div>
            <label for="terms" class="text-[10px] sm:text-[11px] text-slate-500 font-bold leading-relaxed cursor-pointer select-none">
                Saya menyetujui semua <span class="text-emerald-600 font-black">Ketentuan & Syarat Berlaku</span> pada platform Cuanin.
            </label>
        </div>

        <!-- Submit -->
        <button type="submit"
            class="w-full bg-slate-900 hover:bg-black text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-slate-200 active:scale-[0.98] flex items-center justify-center gap-3 uppercase tracking-[0.2em] text-[10px] sm:text-xs">
            Selesaikan Pendaftaran <i class="fas fa-check-circle text-[10px]"></i>
        </button>
    </form>

    <div class="mt-10 pt-8 border-t border-slate-100 text-center">
        <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-widest">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-700 font-black ml-1.5 transition-all">
                Masuk Sekarang
            </a>
        </p>
    </div>
</x-guest-layout>
