@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <h2 class="text-[42px] leading-[52px] font-bold text-white">Dashboard Admin</h2>
    <p class="text-sm text-gray-200 mt-2">Statistik laporan dan aktivitas terbaru fasilitas kampus.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mt-10">
        @foreach ([
            ['label' => 'Total Laporan', 'value' => $reports->count()],
            ['label' => 'Pending', 'value' => $reports->where('status', 'pending')->count()],
            ['label' => 'Completed', 'value' => $reports->where('status', 'completed')->count()],
            ['label' => 'Total User', 'value' => $users->count()],
        ] as $stat)
            <div class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <p class="text-sm text-[#9CA3AF]">{{ $stat['label'] }}</p>
                <p class="text-4xl font-bold text-white mt-3">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-10 bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
        <h3 class="text-2xl font-semibold text-white">Activity Terbaru</h3>
        <div class="mt-6 space-y-3">
            @forelse ($reports->take(6) as $report)
                <div class="rounded-xl bg-[#0A1020] p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                        <p class="font-semibold text-white">{{ $report->title }}</p>
                        <p class="text-sm text-[#9CA3AF] mt-1">{{ $report->user?->name }} - {{ $report->location }}</p>
                    </div>
                    <x-status-badge :status="$report->status" />
                </div>
            @empty
                <p class="text-sm text-[#9CA3AF]">Belum ada aktivitas laporan.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
