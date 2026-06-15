@props(['status'])

@php
    $labels = [
        'pending' => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
        'on_progress' => 'Sedang Diperbaiki',
        'completed' => 'Selesai',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex w-fit rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]']) }}>
    {{ $labels[$status] ?? $status }}
</span>
