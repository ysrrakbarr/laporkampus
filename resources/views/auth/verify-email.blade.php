@extends('layouts.app')

@section('title', 'Verifikasi Email - LaporKampus PNC')

@section('body_content')
<div class="flex-1 flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-lg">
        <div class="flex flex-col items-center text-center mb-8">
            <div class="w-[42px] h-[42px] rounded-xl bg-[#10234D] flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.4-2.8 8.4-7 10-4.2-1.6-7-5.6-7-10V6l7-3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7l-4 6h3l-1 4 4-6h-3l1-4z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white">Verifikasi Email</h1>
            <p class="text-sm text-[#E5E7EB] mt-2">Cek email Anda untuk mengaktifkan akun LaporKampus PNC.</p>
        </div>

        <div class="bg-[#070D1B] rounded-[18px] p-8 shadow-[0_10px_30px_rgba(0,0,0,0.35)]">
            @if (session('status') === 'verification-link-sent')
                <div class="mb-5 rounded-xl border border-[#1E90FF]/30 bg-[#10234D] px-4 py-3 text-sm text-white">
                    Link verifikasi baru sudah dikirim ke alamat email Anda.
                </div>
            @endif

            <p class="text-sm text-[#E5E7EB] leading-relaxed">
                Sebelum masuk ke dashboard, silakan klik link verifikasi yang dikirim ke
                <span class="font-semibold text-white">{{ Auth::user()->email }}</span>.
                Jika email belum masuk, kirim ulang link verifikasi.
            </p>

            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                <form action="{{ route('verification.send') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="h-12 w-full rounded-xl bg-[#1E90FF] text-white font-semibold hover:opacity-90 transition">
                        Kirim Ulang
                    </button>
                </form>

                <form action="{{ route('logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="h-12 w-full rounded-xl bg-[#111827] border border-white/10 text-white font-semibold hover:bg-white/5 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
