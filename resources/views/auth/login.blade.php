<x-guest-layout>
    <!-- Header -->
    <div class="mb-8">
        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-xl mb-4 shadow-md">
            <i class="fas fa-sign-in-alt"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Masuk Akun Cuanin</h1>
        <p class="text-sm text-slate-500 mt-1">Lanjutkan pengelolaan sampah & pantau tabungan Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Email / No Handphone</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                    <i class="fas fa-envelope text-sm"></i>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="Contoh: ahmad@gmail.com"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent font-medium transition-all @error('email') border-red-400 bg-red-50 @enderror">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-400">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-green-600 hover:text-green-700 font-bold transition-colors">
                        Lupa Sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                    <i class="fas fa-lock text-sm"></i>
                </span>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent font-medium transition-all @error('password') border-red-400 bg-red-50 @enderror">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" name="remember"
                class="w-4 h-4 rounded border-slate-300 text-green-600 focus:ring-green-500 cursor-pointer">
            <label for="remember_me" class="text-sm text-slate-500 font-semibold cursor-pointer select-none">
                Ingat perangkat saya
            </label>
        </div>

        <!-- Submit -->
        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 active:bg-green-800 text-white font-extrabold py-3.5 rounded-xl transition-all shadow-lg shadow-green-600/10 text-sm flex items-center justify-center gap-2">
            <i class="fas fa-sign-in-alt"></i>
            Masuk Akun
        </button>
    </form>

    @if (Route::has('register'))
        <div class="mt-6 text-center text-sm font-semibold text-slate-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-green-600 hover:text-green-700 font-bold ml-1 transition-colors">
                Daftar Baru
            </a>
        </div>
    @endif
</x-guest-layout>
