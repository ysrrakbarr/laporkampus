@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <h2 class="text-[42px] leading-[52px] font-bold text-white">Tugas Perbaikan</h2>
    <p class="text-sm text-gray-200 mt-2">Update progress perbaikan laporan yang sudah diverifikasi admin.</p>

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
                        <p class="text-sm text-gray-300 mt-3">{{ $report->location }} - {{ $report->category?->name }}</p>
                    </div>

                    <form action="{{ route('maintenance.tasks.status', $report) }}" method="POST" enctype="multipart/form-data" class="min-w-[280px] space-y-3">
                        @csrf
                        @method('PATCH')
                        <textarea name="maintenance_note" rows="2" placeholder="Catatan perbaikan" class="w-full bg-[#0A1020] border border-white/5 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#1E90FF]"></textarea>
                        <input type="file" name="image" class="block w-full text-xs text-[#E5E7EB] file:mr-3 file:h-10 file:border-0 file:rounded-xl file:bg-[#111827] file:px-4 file:text-white bg-[#0A1020] border border-white/5 rounded-xl">
                        <div class="grid grid-cols-2 gap-3">
                            <button name="status" value="on_progress" class="h-11 rounded-xl bg-[#1E90FF] text-white text-sm font-semibold">Progress</button>
                            <button name="status" value="completed" class="h-11 rounded-xl bg-[#111827] border border-white/10 text-white text-sm font-semibold">Selesai</button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-[#070D1B] rounded-[18px] p-10 text-center text-sm text-[#9CA3AF]">Belum ada tugas perbaikan aktif.</div>
        @endforelse
    </div>
</div>
@endsection
