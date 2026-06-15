@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h2 class="text-[42px] leading-[52px] font-bold text-white">Riwayat Pekerjaan</h2>
            <p class="text-sm text-gray-200 mt-2">Daftar laporan perbaikan yang sudah diselesaikan maintenance.</p>
        </div>
        <a href="{{ route('maintenance.tasks.index') }}" class="h-12 px-5 rounded-xl bg-[#111827] border border-white/10 text-white font-semibold inline-flex items-center justify-center">
            Tugas Aktif
        </a>
    </div>

    <div class="mt-8 space-y-4">
        @forelse ($reports as $report)
            <article class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <h3 class="text-xl font-semibold text-white">{{ $report->title }}</h3>
                            <x-status-badge :status="$report->status" />
                        </div>

                        <p class="text-sm text-[#9CA3AF] mt-3 leading-relaxed">{{ $report->description }}</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-5">
                            <div class="rounded-xl bg-[#0A1020] p-4">
                                <p class="text-xs text-[#9CA3AF]">Pelapor</p>
                                <p class="text-sm text-white font-semibold mt-1">{{ $report->user?->name ?? '-' }}</p>
                            </div>
                            <div class="rounded-xl bg-[#0A1020] p-4">
                                <p class="text-xs text-[#9CA3AF]">Kategori</p>
                                <p class="text-sm text-white font-semibold mt-1">{{ $report->category?->name ?? '-' }}</p>
                            </div>
                            <div class="rounded-xl bg-[#0A1020] p-4">
                                <p class="text-xs text-[#9CA3AF]">Fasilitas</p>
                                <p class="text-sm text-white font-semibold mt-1">{{ $report->facility?->name ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl bg-[#0A1020] p-4">
                            <p class="text-xs text-[#9CA3AF]">Lokasi</p>
                            <p class="text-sm text-white mt-1">{{ $report->location }}</p>
                        </div>
                    </div>

                    <div class="xl:w-[320px] shrink-0 rounded-xl bg-[#0A1020] p-4">
                        <p class="text-sm font-semibold text-white">Catatan Perbaikan</p>
                        <p class="text-sm text-[#9CA3AF] mt-2 leading-relaxed">
                            {{ $report->maintenance_note ?: 'Tidak ada catatan perbaikan.' }}
                        </p>
                        <p class="text-xs text-[#9CA3AF] mt-4">
                            Selesai diperbarui {{ $report->updated_at->translatedFormat('d F Y, H.i') }} WIB
                        </p>
                    </div>
                </div>

                @if ($report->histories->isNotEmpty())
                    <div class="mt-5 border-t border-white/5 pt-5">
                        <p class="text-sm font-semibold text-white mb-3">Aktivitas Status</p>
                        <div class="space-y-2">
                            @foreach ($report->histories->sortByDesc('created_at')->take(4) as $history)
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 rounded-xl bg-[#0A1020] px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <x-status-badge :status="$history->status" />
                                        <p class="text-sm text-[#E5E7EB]">{{ $history->note ?: 'Status diperbarui.' }}</p>
                                    </div>
                                    <p class="text-xs text-[#9CA3AF]">{{ $history->created_at->translatedFormat('d F Y, H.i') }} WIB</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>
        @empty
            <div class="bg-[#070D1B] rounded-[18px] p-10 text-center shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <p class="text-sm text-[#9CA3AF]">Belum ada pekerjaan yang selesai.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
