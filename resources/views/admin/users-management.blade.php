<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Administration</p>
            <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Manajemen Pengguna</h2>
        </div>
    </x-slot>

    <div>
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h3 class="text-lg font-extrabold text-slate-800">Daftar Semua Pengguna</h3>
                <p class="text-sm text-slate-500 font-medium mt-0.5">{{ count($users) }} pengguna terdaftar di sistem</p>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Nama & Email</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">No HP</th>
                            <th class="px-6 py-4">Alamat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 font-medium">
                        @foreach($users as $user)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0
                                            @if($user->role == 'Admin') bg-red-500
                                            @elseif($user->role == 'Petugas') bg-blue-500
                                            @elseif($user->role == 'Mitra') bg-indigo-500
                                            @else bg-green-500 @endif">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800">{{ $user->name }}</div>
                                            <div class="text-xs text-slate-400">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wide
                                        @if($user->role == 'Admin') bg-red-100 text-red-800
                                        @elseif($user->role == 'Petugas') bg-blue-100 text-blue-800
                                        @elseif($user->role == 'Mitra') bg-indigo-100 text-indigo-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $user->no_hp ?? '—' }}</td>
                                <td class="px-6 py-4 text-slate-500 max-w-[200px] truncate">{{ Str::limit($user->alamat, 40) ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
