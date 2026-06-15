@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <h2 class="text-[42px] leading-[52px] font-bold text-white">Manajemen Laporan</h2>
    <p class="text-sm text-gray-200 mt-2">Verifikasi laporan valid atau tolak laporan yang tidak sesuai.</p>

    <div class="mt-8 space-y-4">
        @forelse ($reports as $report)
            <div class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h3 class="text-xl font-semibold text-white">{{ $report->title }}</h3>
                            <x-status-badge :status="$report->status" />
                        </div>
                        <p class="text-sm text-[#9CA3AF] mt-2">{{ $report->description }}</p>
                        <p class="text-sm text-gray-300 mt-3">{{ $report->user?->name }} - {{ $report->location }} - {{ $report->category?->name }}</p>
                        <p class="text-sm text-[#9CA3AF] mt-2">Maintenance: {{ $report->category?->maintenanceUser?->name ?? 'Belum ditugaskan' }}</p>
                    </div>

                    @if ($report->status === 'pending')
                        <form action="{{ route('admin.reports.status', $report) }}" method="POST" class="min-w-[260px] space-y-3">
                            @csrf
                            @method('PATCH')
                            <textarea name="admin_note" rows="2" placeholder="Catatan admin" class="w-full bg-[#0A1020] border border-white/5 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#1E90FF]"></textarea>
                            <div class="grid grid-cols-2 gap-3">
                                <button name="status" value="verified" class="h-11 rounded-xl bg-[#1E90FF] text-white text-sm font-semibold">Verifikasi</button>
                                <button name="status" value="rejected" class="h-11 rounded-xl bg-[#111827] border border-white/10 text-white text-sm font-semibold">Tolak</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-[#070D1B] rounded-[18px] p-10 text-center text-sm text-[#9CA3AF]">Belum ada laporan masuk.</div>
        @endforelse
    </div>
</div>
@endsection
