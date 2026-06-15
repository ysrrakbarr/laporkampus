@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div class="max-w-4xl">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h2 class="text-[42px] leading-[52px] font-bold text-white">Profil Maintenance</h2>
            <p class="text-sm text-gray-200 mt-2">Kelola akun petugas dan ubah password login.</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 xl:grid-cols-[1fr_1.2fr] gap-5">
        <section class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-[#4C7EDB] text-white flex items-center justify-center font-semibold text-xl">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-white">{{ Auth::user()->name }}</h3>
                    <p class="text-sm text-[#9CA3AF] mt-1">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div class="mt-6 rounded-xl bg-[#0A1020] p-4">
                <p class="text-sm font-semibold text-white">Kategori Tanggung Jawab</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @forelse ($categories as $category)
                        <span class="rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]">{{ $category->name }}</span>
                    @empty
                        <span class="text-sm text-[#9CA3AF]">Belum ada kategori yang ditugaskan.</span>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            <h3 class="text-2xl font-semibold text-white">Ubah Password</h3>

            <form action="{{ route('maintenance.profile.password') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Password Lama</label>
                    <input type="password" name="current_password" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                    @error('current_password') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Password Baru</label>
                    <input type="password" name="password" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                    @error('password') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                </div>

                <button type="submit" class="h-12 px-5 rounded-xl bg-[#1E90FF] text-white font-semibold hover:opacity-90 transition">
                    Simpan Password
                </button>
            </form>
        </section>
    </div>
</div>
@endsection
