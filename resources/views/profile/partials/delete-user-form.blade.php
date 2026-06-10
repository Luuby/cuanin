<section class="space-y-6">
    <header>
        <h2 class="text-xl font-black text-rose-600 tracking-tight">
            Hapus Akun
        </h2>

        <p class="mt-2 text-[10px] font-bold text-rose-400 uppercase tracking-widest leading-relaxed">
            Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.
        </p>
    </header>

    <div class="mt-6">
        <button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="bg-rose-600 hover:bg-rose-700 text-white font-black py-4 px-10 rounded-2xl transition-all shadow-xl shadow-rose-200 text-xs uppercase tracking-widest active:scale-[0.98]"
        >Hapus Akun Permanen</button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 sm:p-10 bg-white rounded-[2.5rem] overflow-hidden">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-black text-slate-900 tracking-tighter">
                Apakah Anda yakin?
            </h2>

            <p class="mt-3 text-xs font-medium text-slate-500 leading-relaxed">
                Tindakan ini tidak dapat dibatalkan. Seluruh data tabungan dan riwayat transaksi Anda akan hilang selamanya. Silakan masukkan kata sandi Anda untuk konfirmasi.
            </p>

            <div class="mt-8 space-y-2">
                <label for="password" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Konfirmasi Kata Sandi</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-rose-500 transition-colors pointer-events-none">
                        <i class="fas fa-lock text-sm"></i>
                    </span>
                    <input id="password" name="password" type="password" placeholder="Masukkan kata sandi Anda"
                        class="w-full pl-11 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500/50 focus:bg-white font-bold transition-all">
                </div>
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
            </div>

            <div class="mt-10 flex flex-col sm:flex-row justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="order-2 sm:order-1 px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 transition-all">
                    Batal
                </button>

                <button type="submit" class="order-1 sm:order-2 bg-rose-600 hover:bg-rose-700 text-white font-black py-4 px-10 rounded-2xl transition-all shadow-xl shadow-rose-200 text-[10px] uppercase tracking-widest active:scale-[0.98]">
                    Hapus Akun Sekarang
                </button>
            </div>
        </form>
    </x-modal>
</section>
