@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h2 class="text-[42px] leading-[52px] font-bold text-white">Riwayat Laporan</h2>
            <p class="text-sm text-gray-200 mt-2">Jejak perubahan status laporan dari pelapor, admin, dan maintenance.</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="h-12 px-5 rounded-xl bg-[#111827] border border-white/10 text-white font-semibold inline-flex items-center justify-center">
            Manajemen Laporan
        </a>
    </div>

    <div class="mt-8 bg-[#070D1B] rounded-[18px] shadow-[0_4px_20px_rgba(0,0,0,0.25)] overflow-hidden">
        @if ($histories->isEmpty())
            <div class="p-10 text-center text-sm text-[#9CA3AF]">Belum ada riwayat status laporan.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#10234D] text-white">
                        <tr>
                            <th class="p-4 text-sm font-semibold">Waktu</th>
                            <th class="p-4 text-sm font-semibold">Laporan</th>
                            <th class="p-4 text-sm font-semibold">Kategori</th>
                            <th class="p-4 text-sm font-semibold">Status</th>
                            <th class="p-4 text-sm font-semibold">Dibuat Oleh</th>
                            <th class="p-4 text-sm font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($histories as $history)
                            <tr class="hover:bg-white/[0.03] align-top">
                                <td class="p-4 text-sm text-[#9CA3AF] whitespace-nowrap">
                                    {{ $history->created_at->translatedFormat('d F Y, H.i') }} WIB
                                </td>
                                <td class="p-4">
                                    <p class="text-sm font-semibold text-white">{{ $history->report?->title ?? 'Laporan dihapus' }}</p>
                                    <p class="text-xs text-[#9CA3AF] mt-1">{{ $history->report?->user?->name ?? '-' }} - {{ $history->report?->location ?? '-' }}</p>
                                </td>
                                <td class="p-4">
                                    <p class="text-sm text-white">{{ $history->report?->category?->name ?? '-' }}</p>
                                    <p class="text-xs text-[#9CA3AF] mt-1">{{ $history->report?->category?->maintenanceUser?->name ?? 'Belum ditugaskan' }}</p>
                                </td>
                                <td class="p-4"><x-status-badge :status="$history->status" /></td>
                                <td class="p-4 text-sm text-[#E5E7EB]">{{ $history->creator?->name ?? 'Sistem' }}</td>
                                <td class="p-4 text-sm text-[#9CA3AF] min-w-[220px]">{{ $history->note ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
