@extends('layouts.dashboard_layout')

@php
    $formatRupiah = fn ($amount) => 'Rp '.number_format((int) $amount, 0, ',', '.');
    $snapJsUrl = config('services.midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp

@push('scripts')
    <script>
        const syncPayment = async (url) => {
            await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            });
        };

        document.querySelectorAll('[data-sync-payment]').forEach((button) => {
            button.addEventListener('click', async () => {
                button.disabled = true;
                await syncPayment(button.dataset.syncPayment);
                window.location.reload();
            });
        });
    </script>

    @if (config('services.midtrans.client_key'))
        <script src="{{ $snapJsUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            document.querySelectorAll('[data-snap-token]').forEach((button) => {
                button.addEventListener('click', () => {
                    window.snap.pay(button.dataset.snapToken, {
                        onSuccess: async () => {
                            await syncPayment(button.dataset.syncUrl);
                            window.location.reload();
                        },
                        onPending: async () => {
                            await syncPayment(button.dataset.syncUrl);
                            window.location.reload();
                        },
                        onError: () => window.location.reload(),
                        onClose: () => window.location.reload(),
                    });
                });
            });
        </script>
    @endif
@endpush

@section('dashboard_content')
<div>
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h2 class="text-[42px] leading-[52px] font-bold text-white">Pembayaran Maintenance</h2>
            <p class="text-sm text-gray-200 mt-2">Input biaya material dan jasa untuk pekerjaan yang sudah selesai.</p>
        </div>
        <div class="rounded-xl bg-[#070D1B] px-5 py-3 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            <p class="text-xs text-[#9CA3AF]">Total Dibayar</p>
            <p class="text-2xl font-bold text-white">{{ $formatRupiah($payments->where('status', 'paid')->sum('total_amount')) }}</p>
        </div>
    </div>

    <section class="mt-8">
        <h3 class="text-2xl font-semibold text-white">Menunggu Pembayaran</h3>
        <div class="mt-4 space-y-4">
            @forelse ($completedReportsWithoutPayment as $report)
                <article class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                    <div class="grid grid-cols-1 xl:grid-cols-[1fr_360px] gap-5">
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h4 class="text-xl font-semibold text-white">{{ $report->title }}</h4>
                                <x-status-badge :status="$report->status" />
                                @if ($report->payment)
                                    <span class="rounded-full border border-white/10 bg-[#111827] px-3 py-1 text-xs font-semibold text-[#9CA3AF]">Menunggu nominal</span>
                                @endif
                            </div>
                            <p class="text-sm text-[#9CA3AF] mt-2">{{ $report->description }}</p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-5">
                                <div class="rounded-xl bg-[#0A1020] p-4">
                                    <p class="text-xs text-[#9CA3AF]">Teknisi</p>
                                    <p class="text-sm text-white font-semibold mt-1">{{ $report->category?->maintenanceUser?->name ?? '-' }}</p>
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
                        </div>

                        <form action="{{ route('admin.payments.store', $report) }}" method="POST" class="rounded-xl bg-[#0A1020] p-4 space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs text-[#E5E7EB] font-semibold mb-2">Biaya Material</label>
                                <input type="number" min="0" name="material_cost" value="{{ old('material_cost', $report->payment?->material_cost ?? 0) }}" class="w-full h-11 bg-[#070D1B] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                            </div>
                            <div>
                                <label class="block text-xs text-[#E5E7EB] font-semibold mb-2">Jasa Teknisi</label>
                                <input type="number" min="0" name="service_fee" value="{{ old('service_fee', $report->payment?->service_fee ?? 0) }}" class="w-full h-11 bg-[#070D1B] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                            </div>
                            <div>
                                <label class="block text-xs text-[#E5E7EB] font-semibold mb-2">Catatan Pembayaran</label>
                                <textarea name="note" rows="2" class="w-full bg-[#070D1B] border border-white/5 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#1E90FF]">{{ old('note', $report->payment?->note) }}</textarea>
                            </div>
                            <button type="submit" class="h-11 w-full rounded-xl bg-[#1E90FF] text-white text-sm font-semibold hover:opacity-90 transition">
                                Proses Pembayaran
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="bg-[#070D1B] rounded-[18px] p-10 text-center shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                    <p class="text-sm text-[#9CA3AF]">Belum ada pekerjaan selesai yang menunggu pembayaran.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="mt-10 bg-[#070D1B] rounded-[18px] shadow-[0_4px_20px_rgba(0,0,0,0.25)] overflow-hidden">
        <div class="p-6">
            <h3 class="text-2xl font-semibold text-white">Riwayat Pembayaran</h3>
        </div>
        @if ($payments->isEmpty())
            <div class="px-6 pb-8 text-sm text-[#9CA3AF]">Belum ada pembayaran tercatat.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#10234D] text-white">
                        <tr>
                            <th class="p-4 text-sm font-semibold">Waktu</th>
                            <th class="p-4 text-sm font-semibold">Laporan</th>
                            <th class="p-4 text-sm font-semibold">Teknisi</th>
                            <th class="p-4 text-sm font-semibold">Material</th>
                            <th class="p-4 text-sm font-semibold">Jasa</th>
                            <th class="p-4 text-sm font-semibold">Total</th>
                            <th class="p-4 text-sm font-semibold">Status</th>
                            <th class="p-4 text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($payments as $payment)
                            <tr class="hover:bg-white/[0.03]">
                                <td class="p-4 text-sm text-[#9CA3AF] whitespace-nowrap">{{ $payment->paid_at?->translatedFormat('d F Y, H.i') ?? '-' }} WIB</td>
                                <td class="p-4 text-sm text-white">{{ $payment->report?->title ?? '-' }}</td>
                                <td class="p-4 text-sm text-[#E5E7EB]">{{ $payment->maintenanceUser?->name ?? '-' }}</td>
                                <td class="p-4 text-sm text-[#9CA3AF]">{{ $formatRupiah($payment->material_cost) }}</td>
                                <td class="p-4 text-sm text-[#9CA3AF]">{{ $formatRupiah($payment->service_fee) }}</td>
                                <td class="p-4 text-sm font-semibold text-white">{{ $formatRupiah($payment->total_amount) }}</td>
                                <td class="p-4">
                                    <span class="rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]">{{ ucfirst($payment->status) }}</span>
                                </td>
                                <td class="p-4">
                                    @if ($payment->status !== 'paid' && $payment->snap_token)
                                        <button type="button" data-snap-token="{{ $payment->snap_token }}" data-sync-url="{{ route('admin.payments.sync', $payment) }}" class="h-10 px-4 rounded-xl bg-[#1E90FF] text-white text-xs font-semibold hover:opacity-90 transition">
                                            Bayar via Midtrans
                                        </button>
                                        <button type="button" data-sync-payment="{{ route('admin.payments.sync', $payment) }}" class="mt-2 h-10 px-4 rounded-xl bg-[#111827] border border-white/10 text-white text-xs font-semibold hover:bg-white/5 transition">
                                            Sinkronkan
                                        </button>
                                    @elseif ($payment->snap_redirect_url && $payment->status !== 'paid')
                                        <a href="{{ $payment->snap_redirect_url }}" target="_blank" class="h-10 px-4 rounded-xl bg-[#1E90FF] text-white text-xs font-semibold inline-flex items-center">
                                            Bayar
                                        </a>
                                        <button type="button" data-sync-payment="{{ route('admin.payments.sync', $payment) }}" class="mt-2 h-10 px-4 rounded-xl bg-[#111827] border border-white/10 text-white text-xs font-semibold hover:bg-white/5 transition">
                                            Sinkronkan
                                        </button>
                                    @else
                                        <span class="text-xs text-[#9CA3AF]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
