<x-guest-layout>
    <!-- Header -->
    <div class="mb-8">
        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-xl mb-4 shadow-md">
            <i class="fas fa-user-plus"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Form Pendaftaran Nasabah</h1>
        <p class="text-sm text-slate-500 mt-1">Dapatkan rekening tabungan ramah ekologis instan gratis hari ini.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Nama Lengkap -->
        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Nama Lengkap</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                    <i class="fas fa-user text-sm"></i>
                </span>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent font-medium transition-all @error('name') border-red-400 bg-red-50 @enderror">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Alamat Email</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                    <i class="fas fa-envelope text-sm"></i>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                    placeholder="ahmad@gmail.com"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent font-medium transition-all @error('email') border-red-400 bg-red-50 @enderror">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password & Konfirmasi (2 kolom) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                        <i class="fas fa-lock text-sm"></i>
                    </span>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        placeholder="Min. 8 karakter"
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent font-medium transition-all @error('password') border-red-400 bg-red-50 @enderror">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Ulangi Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                        <i class="fas fa-shield-alt text-sm"></i>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent font-medium transition-all @error('password_confirmation') border-red-400 bg-red-50 @enderror">
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
            </div>
        </div>

        <!-- Syarat & Ketentuan -->
        <div class="flex items-start gap-2.5 pt-1">
            <input type="checkbox" id="terms" required
                class="w-4 h-4 rounded border-slate-300 text-green-600 focus:ring-green-500 mt-0.5 cursor-pointer flex-shrink-0">
            <label for="terms" class="text-xs text-slate-500 font-semibold leading-relaxed cursor-pointer">
                Saya menyetujui semua <span class="text-green-600 font-bold">Ketentuan & Syarat Berlaku</span> pada platform Cuanin Bank Sampah Digital.
            </label>
        </div>

        <!-- Submit -->
        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 active:bg-green-800 text-white font-extrabold py-3.5 rounded-xl transition-all shadow-lg shadow-green-600/10 text-sm flex items-center justify-center gap-2">
            <i class="fas fa-user-plus"></i>
            Selesaikan Pendaftaran
        </button>
    </form>

    <div class="mt-6 text-center text-sm font-semibold text-slate-400">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-bold ml-1 transition-colors">
            Masuk Sekarang
        </a>
    </div>
</x-guest-layout>
