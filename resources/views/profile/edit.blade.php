<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <!-- Header Section -->
            <div class="mb-10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Akun Pengguna</p>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Pengaturan Profil</h2>
            </div>

            <!-- Profile Info Section -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-[2.5rem] p-8 sm:p-10 shadow-[0_20px_50px_rgba(0,0,0,0.04)] ring-1 ring-slate-900/5 transition-all hover:shadow-[0_30px_70px_rgba(0,0,0,0.06)] group">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Password Section -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-[2.5rem] p-8 sm:p-10 shadow-[0_20px_50px_rgba(0,0,0,0.04)] ring-1 ring-slate-900/5 transition-all hover:shadow-[0_30px_70px_rgba(0,0,0,0.06)] group">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Danger Zone Section -->
            <div class="bg-rose-50/30 backdrop-blur-xl border border-rose-100 rounded-[2.5rem] p-8 sm:p-10 shadow-[0_20px_50px_rgba(255,0,0,0.02)] ring-1 ring-rose-500/5 transition-all hover:shadow-[0_30px_70px_rgba(255,0,0,0.04)] group">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
