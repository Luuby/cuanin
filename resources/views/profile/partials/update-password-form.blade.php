<section>
    <header>
        <h2 class="text-xl font-black text-slate-800 tracking-tight">
            Keamanan Akun
        </h2>

        <p class="mt-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
            Pastikan akun Anda menggunakan kata sandi yang kuat dan acak.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-8 space-y-6">
        @csrf
        @method('put')

        <div class="space-y-2">
            <label for="update_password_current_password" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Kata Sandi Saat Ini</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-green-500 transition-colors pointer-events-none">
                    <i class="fas fa-key text-sm"></i>
                </span>
                <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                    class="w-full pl-11 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-green-500/10 focus:border-green-500/50 focus:bg-white font-bold transition-all">
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
        </div>

        <div class="space-y-2">
            <label for="update_password_password" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Kata Sandi Baru</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-green-500 transition-colors pointer-events-none">
                    <i class="fas fa-lock text-sm"></i>
                </span>
                <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                    class="w-full pl-11 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-green-500/10 focus:border-green-500/50 focus:bg-white font-bold transition-all">
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
        </div>

        <div class="space-y-2">
            <label for="update_password_password_confirmation" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Konfirmasi Sandi Baru</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-green-500 transition-colors pointer-events-none">
                    <i class="fas fa-shield-alt text-sm"></i>
                </span>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                    class="w-full pl-11 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-green-500/10 focus:border-green-500/50 focus:bg-white font-bold transition-all">
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-black py-4 px-10 rounded-2xl transition-all shadow-xl shadow-slate-200 text-xs uppercase tracking-widest active:scale-[0.98]">
                Perbarui Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-[10px] font-black text-green-600 uppercase tracking-widest"
                >Berhasil Disimpan!</p>
            @endif
        </div>
    </form>
</section>
