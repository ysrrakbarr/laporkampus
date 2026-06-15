@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div class="max-w-3xl">
    <div class="mb-8">
        <h2 class="text-[42px] leading-[52px] font-bold text-white">Profil</h2>
        <p class="text-sm text-gray-200 mt-2">Kelola data akun LaporKampus PNC Anda.</p>
    </div>

    <div class="bg-[#070D1B] p-8 rounded-[18px] shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
        <div class="flex items-center gap-4 mb-8 pb-6 border-b border-white/5">
            <div class="w-12 h-12 bg-[#0D1B35] rounded-[10px] flex items-center justify-center font-bold text-base text-[#1E90FF] shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="text-base font-semibold text-white">{{ Auth::user()->name }}</h3>
                <p class="text-xs text-[#9CA3AF] mt-1">{{ ucfirst(Auth::user()->role) }} LaporKampus PNC</p>
            </div>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                @error('name') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">NIM</label>
                <input type="text" name="nim" value="{{ old('nim', Auth::user()->nim) }}" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                @error('nim') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                @error('email') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="h-12 w-full rounded-xl bg-[#1E90FF] text-white font-semibold hover:opacity-90 transition">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
