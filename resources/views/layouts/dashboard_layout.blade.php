@extends('layouts.app')

@php
    $role = Auth::user()->role ?? 'user';
    $navItems = match ($role) {
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'grid'],
            ['label' => 'Laporan', 'route' => 'admin.reports.index', 'icon' => 'report'],
            ['label' => 'Riwayat', 'route' => 'admin.history.index', 'icon' => 'report'],
            ['label' => 'Pembayaran', 'route' => 'admin.payments.index', 'icon' => 'plus'],
            ['label' => 'Kategori', 'route' => 'admin.categories.index', 'icon' => 'plus'],
            ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'grid'],
            ['label' => 'User', 'route' => 'admin.users.index', 'icon' => 'user'],
        ],
        'maintenance' => [
            ['label' => 'Dashboard', 'route' => 'maintenance.dashboard', 'icon' => 'grid'],
            ['label' => 'Tugas Perbaikan', 'route' => 'maintenance.tasks.index', 'icon' => 'report'],
            ['label' => 'Riwayat', 'route' => 'maintenance.history.index', 'icon' => 'report'],
            ['label' => 'Dompet', 'route' => 'maintenance.wallet.index', 'icon' => 'plus'],
            ['label' => 'Profil', 'route' => 'maintenance.profile', 'icon' => 'user'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'user.dashboard', 'icon' => 'grid'],
            ['label' => 'Buat Laporan', 'route' => 'user.reports.create', 'icon' => 'plus'],
            ['label' => 'Riwayat Laporan', 'route' => 'user.reports.index', 'icon' => 'report'],
            ['label' => 'Profil', 'route' => 'user.profile', 'icon' => 'user'],
        ],
    };
@endphp

@section('body_content')
<div class="min-h-screen lg:flex">
    <aside class="lg:fixed lg:inset-y-0 lg:left-0 lg:w-[290px] bg-[#0B101B] border-b lg:border-b-0 lg:border-r border-white/5 px-7 py-7 flex lg:flex-col justify-between gap-5">
        <div class="min-w-0">
            <div class="flex items-center gap-3 lg:mb-8">
                <div class="w-[38px] h-[38px] rounded-lg bg-[#1E3A70] flex items-center justify-center shrink-0">
                    <svg class="w-[18px] h-[18px] text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 4.5l6 2.4v4.4c0 3.8-2.4 7.1-6 8.4-3.6-1.3-6-4.6-6-8.4V6.9l6-2.4z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12.7 8.2l-3 4.3h2.4l-.8 3.3 3-4.3h-2.4l.8-3.3z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h1 class="text-[13px] font-semibold text-white leading-tight">LaporKampus PNC</h1>
                    <p class="text-[11px] text-[#9CA3AF] truncate mt-0.5">Politeknik Negeri Cilacap</p>
                </div>
            </div>

            <nav class="hidden lg:block space-y-2">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="h-[42px] rounded-[10px] px-3 flex items-center gap-5 text-[13px] transition {{ request()->routeIs($item['route']) ? 'bg-[#172541] text-[#1E90FF] border border-[#29436E]' : 'text-white hover:bg-white/5' }}">
                        @if ($item['icon'] === 'grid')
                            <svg class="w-[17px] h-[17px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5h4v4H5V5zm10 0h4v4h-4V5zM5 15h4v4H5v-4zm10 0h4v4h-4v-4z" />
                            </svg>
                        @elseif ($item['icon'] === 'plus')
                            <svg class="w-[17px] h-[17px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="8.5" stroke-width="1.8" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8.5v7M8.5 12h7" />
                            </svg>
                        @elseif ($item['icon'] === 'report')
                            <svg class="w-[17px] h-[17px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 4.5h7l3 3v12H7a2 2 0 01-2-2v-11a2 2 0 012-2z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 4.5v4h4M8.5 12h4M8.5 15h3" />
                                <circle cx="16.5" cy="16.5" r="2.5" stroke-width="1.6" />
                            </svg>
                        @else
                            <svg class="w-[17px] h-[17px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a4 4 0 100-8 4 4 0 000 8zM5 20a7 7 0 0114 0" />
                            </svg>
                        @endif
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="hidden lg:flex bg-[#172541] border border-[#29436E] rounded-xl p-2 items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-[38px] h-[38px] rounded-lg bg-[#4C7EDB] text-white flex items-center justify-center font-semibold shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[9px] text-white/80 truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-9 h-9 rounded-xl text-red-500 hover:bg-white/10" title="Logout">
                    <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17l5-5-5-5M20 12H9m2 8H6a2 2 0 01-2-2V6a2 2 0 012-2h5" />
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 lg:ml-[290px] p-6 lg:p-10">
        @if (session('success'))
            <div class="mb-6 rounded-xl bg-[#070D1B] border border-[#1E90FF]/30 px-5 py-4 text-sm text-white shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                {{ session('success') }}
            </div>
        @endif

        @yield('dashboard_content')
    </main>
</div>
@endsection
