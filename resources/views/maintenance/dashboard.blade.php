@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <h2 class="text-[42px] leading-[52px] font-bold text-white">Dashboard Maintenance</h2>
    <p class="text-sm text-gray-200 mt-2">Pantau tugas aktif dan progres perbaikan fasilitas kampus.</p>

    <div class="mt-6 bg-[#070D1B] rounded-[18px] p-5 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
        <p class="text-sm font-semibold text-white">Kategori Tanggung Jawab</p>
        <div class="mt-3 flex flex-wrap gap-2">
            @forelse ($categories as $category)
                <span class="rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]">{{ $category->name }}</span>
            @empty
                <span class="text-sm text-[#9CA3AF]">Belum ada kategori yang ditugaskan.</span>
            @endforelse
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-10">
        @foreach ([
            ['label' => 'Tugas Aktif', 'value' => $reports->whereIn('status', ['verified', 'on_progress'])->count()],
            ['label' => 'On Progress', 'value' => $reports->where('status', 'on_progress')->count()],
            ['label' => 'Selesai', 'value' => $reports->where('status', 'completed')->count()],
        ] as $stat)
            <div class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <p class="text-sm text-[#9CA3AF]">{{ $stat['label'] }}</p>
                <p class="text-4xl font-bold text-white mt-3">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
