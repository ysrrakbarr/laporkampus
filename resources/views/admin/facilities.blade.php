@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h2 class="text-[42px] leading-[52px] font-bold text-white">Manajemen Fasilitas</h2>
            <p class="text-sm text-gray-200 mt-2">Daftar fasilitas kampus yang digunakan dalam laporan kerusakan.</p>
        </div>
        <div class="rounded-xl bg-[#070D1B] px-5 py-3 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            <p class="text-xs text-[#9CA3AF]">Total Fasilitas</p>
            <p class="text-2xl font-bold text-white">{{ $facilities->count() }}</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 xl:grid-cols-2 gap-4">
        @forelse ($facilities as $facility)
            <article class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-white">{{ $facility->name }}</h3>
                        <p class="text-sm text-[#9CA3AF] mt-2 leading-relaxed">{{ $facility->description ?: 'Tidak ada deskripsi fasilitas.' }}</p>
                    </div>
                    <span class="rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]">
                        {{ $facility->reports->count() }} laporan
                    </span>
                </div>

                <div class="mt-5 rounded-xl bg-[#0A1020] p-4">
                    <p class="text-xs text-[#9CA3AF]">Lokasi</p>
                    <p class="text-sm text-white font-semibold mt-1">{{ $facility->location }}</p>
                </div>

                <div class="mt-5 border-t border-white/5 pt-5">
                    <p class="text-sm font-semibold text-white mb-3">Laporan Terbaru</p>
                    <div class="space-y-2">
                        @forelse ($facility->reports->sortByDesc('created_at')->take(3) as $report)
                            <div class="rounded-xl bg-[#0A1020] px-4 py-3">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $report->title }}</p>
                                        <p class="text-xs text-[#9CA3AF] mt-1">{{ $report->user?->name ?? '-' }} - {{ $report->category?->name ?? '-' }}</p>
                                    </div>
                                    <x-status-badge :status="$report->status" />
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-[#9CA3AF]">Belum ada laporan untuk fasilitas ini.</p>
                        @endforelse
                    </div>
                </div>
            </article>
        @empty
            <div class="xl:col-span-2 bg-[#070D1B] rounded-[18px] p-10 text-center shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <p class="text-sm text-[#9CA3AF]">Belum ada fasilitas.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
