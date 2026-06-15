@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <h2 class="text-[42px] leading-[52px] font-bold text-white">Riwayat Laporan</h2>
    <p class="text-sm text-gray-200 mt-2">Tracking status laporan kerusakan fasilitas kampus Anda.</p>

    <div class="mt-8 bg-[#070D1B] rounded-[18px] shadow-[0_4px_20px_rgba(0,0,0,0.25)] overflow-hidden">
        @if ($reports->isEmpty())
            <div class="p-10 text-center text-sm text-[#9CA3AF]">Belum ada riwayat laporan.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#10234D] text-white">
                        <tr>
                            <th class="p-4 text-sm font-semibold">Judul</th>
                            <th class="p-4 text-sm font-semibold">Lokasi</th>
                            <th class="p-4 text-sm font-semibold">Kategori</th>
                            <th class="p-4 text-sm font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($reports as $report)
                            <tr class="hover:bg-white/[0.03]">
                                <td class="p-4 text-sm font-semibold text-white">{{ $report->title }}</td>
                                <td class="p-4 text-sm text-[#9CA3AF]">{{ $report->location }}</td>
                                <td class="p-4 text-sm text-[#9CA3AF]">{{ $report->category?->name ?? '-' }}</td>
                                <td class="p-4"><x-status-badge :status="$report->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
