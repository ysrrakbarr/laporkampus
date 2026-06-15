@extends('layouts.app')

@section('title', 'Daftar Akun - LaporKampus PNC')

@section('body_content')
<div class="flex-1 flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="flex flex-col items-center text-center mb-8">
            <div class="w-[42px] h-[42px] rounded-xl bg-[#10234D] flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.4-2.8 8.4-7 10-4.2-1.6-7-5.6-7-10V6l7-3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7l-4 6h3l-1 4 4-6h-3l1-4z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white">Buat Akun Pelapor</h1>
            <p class="text-sm text-[#E5E7EB] mt-2">LaporKampus PNC</p>
        </div>

        <div class="bg-[#070D1B] rounded-[18px] p-8 shadow-[0_10px_30px_rgba(0,0,0,0.35)]">
            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                </div>
                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">NIM</label>
                    <input type="text" name="nim" value="{{ old('nim') }}" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                </div>
                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                </div>
                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Password</label>
                    <input type="password" name="password" required class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                </div>
                <button type="submit" class="h-12 w-full rounded-xl bg-[#1E90FF] text-white font-semibold">Daftar</button>
            </form>
            <p class="text-center text-sm text-[#9CA3AF] mt-6">Sudah punya akun? <a href="{{ route('login') }}" class="text-[#1E90FF] font-semibold">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
