@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h2 class="text-[42px] leading-[52px] font-bold text-white">Manajemen User</h2>
            <p class="text-sm text-gray-200 mt-2">Daftar akun admin, maintenance, dan pelapor LaporKampus PNC.</p>
        </div>
        <div class="rounded-xl bg-[#070D1B] px-5 py-3 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            <p class="text-xs text-[#9CA3AF]">Total User</p>
            <p class="text-2xl font-bold text-white">{{ $users->count() }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
        @foreach ([
            ['label' => 'Admin', 'value' => $users->where('role', 'admin')->count()],
            ['label' => 'Maintenance', 'value' => $users->where('role', 'maintenance')->count()],
            ['label' => 'Pelapor', 'value' => $users->where('role', 'user')->count()],
        ] as $stat)
            <div class="bg-[#070D1B] rounded-[18px] p-5 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <p class="text-sm text-[#9CA3AF]">{{ $stat['label'] }}</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 bg-[#070D1B] rounded-[18px] shadow-[0_4px_20px_rgba(0,0,0,0.25)] overflow-hidden">
        @if ($users->isEmpty())
            <div class="p-10 text-center text-sm text-[#9CA3AF]">Belum ada user.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#10234D] text-white">
                        <tr>
                            <th class="p-4 text-sm font-semibold">Nama</th>
                            <th class="p-4 text-sm font-semibold">Email</th>
                            <th class="p-4 text-sm font-semibold">Role</th>
                            <th class="p-4 text-sm font-semibold">NIM/ID</th>
                            <th class="p-4 text-sm font-semibold">Tanggung Jawab</th>
                            <th class="p-4 text-sm font-semibold">Status Email</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($users as $user)
                            <tr class="hover:bg-white/[0.03] align-top">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-[#4C7EDB] text-white flex items-center justify-center font-semibold shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-white">{{ $user->name }}</p>
                                            <p class="text-xs text-[#9CA3AF] mt-1">{{ $user->reports->count() }} laporan dibuat</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-sm text-[#E5E7EB]">{{ $user->email }}</td>
                                <td class="p-4">
                                    <span class="rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm text-[#9CA3AF]">{{ $user->nim ?: '-' }}</td>
                                <td class="p-4 min-w-[240px]">
                                    @if ($user->role === 'maintenance')
                                        <div class="flex flex-wrap gap-2">
                                            @forelse ($user->maintenanceCategories as $category)
                                                <span class="rounded-full bg-[#0A1020] border border-white/10 px-3 py-1 text-xs text-[#E5E7EB]">{{ $category->name }}</span>
                                            @empty
                                                <span class="text-sm text-[#9CA3AF]">Belum ada kategori.</span>
                                            @endforelse
                                        </div>
                                    @elseif ($user->role === 'admin')
                                        <span class="text-sm text-[#9CA3AF]">Mengelola sistem</span>
                                    @else
                                        <span class="text-sm text-[#9CA3AF]">Pelapor kerusakan fasilitas</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @if ($user->hasVerifiedEmail())
                                        <span class="rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]">Terverifikasi</span>
                                    @else
                                        <span class="rounded-full border border-white/10 bg-[#111827] px-3 py-1 text-xs font-semibold text-[#9CA3AF]">Belum Verifikasi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
