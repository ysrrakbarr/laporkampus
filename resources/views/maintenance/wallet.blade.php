@extends('layouts.dashboard_layout')

@php
    $formatRupiah = fn ($amount) => 'Rp '.number_format((int) $amount, 0, ',', '.');
@endphp

@section('dashboard_content')
<div>
    <div>
        <h2 class="text-[42px] leading-[52px] font-bold text-white">Dompet Maintenance</h2>
        <p class="text-sm text-gray-200 mt-2">Pantau pendapatan dari pekerjaan perbaikan yang sudah dibayar admin.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
        <div class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            <p class="text-sm text-[#9CA3AF]">Saldo Dibayar</p>
            <p class="text-4xl font-bold text-white mt-3">{{ $formatRupiah($paidTotal) }}</p>
        </div>
        <div class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            <p class="text-sm text-[#9CA3AF]">Menunggu Admin</p>
            <p class="text-4xl font-bold text-white mt-3">{{ $formatRupiah($pendingTotal) }}</p>
        </div>
    </div>

    <section class="mt-8 bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
        <h3 class="text-2xl font-semibold text-white">Data Pencairan</h3>
        <form action="{{ route('maintenance.wallet.payout') }}" method="POST" class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-5">
            @csrf
            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Metode</label>
                <input type="text" name="payout_method" value="{{ old('payout_method', Auth::user()->payout_method) }}" placeholder="Bank BNI / DANA / OVO" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white placeholder-[#9CA3AF] focus:outline-none focus:border-[#1E90FF]">
                @error('payout_method') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Nama Akun</label>
                <input type="text" name="payout_account_name" value="{{ old('payout_account_name', Auth::user()->payout_account_name) }}" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                @error('payout_account_name') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Nomor Rekening/E-Wallet</label>
                <input type="text" name="payout_account_number" value="{{ old('payout_account_number', Auth::user()->payout_account_number) }}" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                @error('payout_account_number') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="lg:col-span-3">
                <button type="submit" class="h-12 px-5 rounded-xl bg-[#1E90FF] text-white font-semibold hover:opacity-90 transition">Simpan Data Pencairan</button>
            </div>
        </form>
    </section>

    <section class="mt-8 bg-[#070D1B] rounded-[18px] shadow-[0_4px_20px_rgba(0,0,0,0.25)] overflow-hidden">
        <div class="p-6">
            <h3 class="text-2xl font-semibold text-white">Riwayat Pendapatan</h3>
        </div>
        @if ($payments->isEmpty())
            <div class="px-6 pb-8 text-sm text-[#9CA3AF]">Belum ada pendapatan tercatat.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#10234D] text-white">
                        <tr>
                            <th class="p-4 text-sm font-semibold">Laporan</th>
                            <th class="p-4 text-sm font-semibold">Kategori</th>
                            <th class="p-4 text-sm font-semibold">Material</th>
                            <th class="p-4 text-sm font-semibold">Jasa</th>
                            <th class="p-4 text-sm font-semibold">Total</th>
                            <th class="p-4 text-sm font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($payments as $payment)
                            <tr class="hover:bg-white/[0.03]">
                                <td class="p-4 text-sm text-white">{{ $payment->report?->title ?? '-' }}</td>
                                <td class="p-4 text-sm text-[#9CA3AF]">{{ $payment->report?->category?->name ?? '-' }}</td>
                                <td class="p-4 text-sm text-[#9CA3AF]">{{ $formatRupiah($payment->material_cost) }}</td>
                                <td class="p-4 text-sm text-[#9CA3AF]">{{ $formatRupiah($payment->service_fee) }}</td>
                                <td class="p-4 text-sm font-semibold text-white">{{ $formatRupiah($payment->total_amount) }}</td>
                                <td class="p-4">
                                    <span class="rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]">{{ ucfirst($payment->status) }}</span>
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
