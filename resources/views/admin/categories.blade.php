@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div>
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h2 class="text-[42px] leading-[52px] font-bold text-white">Manajemen Kategori</h2>
            <p class="text-sm text-gray-200 mt-2">Daftar kategori kerusakan dan petugas maintenance penanggung jawab.</p>
        </div>
        <div class="rounded-xl bg-[#070D1B] px-5 py-3 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            <p class="text-xs text-[#9CA3AF]">Total Kategori</p>
            <p class="text-2xl font-bold text-white">{{ $categories->count() }}</p>
        </div>
    </div>

    @error('category_delete')
        <div class="mt-6 rounded-xl bg-[#070D1B] border border-red-400/30 px-5 py-4 text-sm text-red-200 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
            {{ $message }}
        </div>
    @enderror

    <section class="mt-8 bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
        <h3 class="text-2xl font-semibold text-white">Tambah Kategori</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-5">
            @csrf

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Elektronik" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white placeholder-[#9CA3AF] focus:outline-none focus:border-[#1E90FF]">
                @error('name') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Email Maintenance</label>
                <input type="email" name="maintenance_email" value="{{ old('maintenance_email') }}" placeholder="maintenance.kategori@pnc.ac.id" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white placeholder-[#9CA3AF] focus:outline-none focus:border-[#1E90FF]">
                @error('maintenance_email') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="lg:col-span-2">
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Deskripsi</label>
                <textarea name="description" rows="4" placeholder="Jelaskan jenis kerusakan yang masuk kategori ini." class="w-full bg-[#0A1020] border border-white/5 rounded-xl px-4 py-3 text-white placeholder-[#9CA3AF] focus:outline-none focus:border-[#1E90FF]">{{ old('description') }}</textarea>
                @error('description') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="lg:col-span-2">
                <button type="submit" class="h-12 px-5 rounded-xl bg-[#1E90FF] text-white font-semibold hover:opacity-90 transition">
                    Tambah Kategori
                </button>
            </div>
        </form>
    </section>

    <div class="mt-8 grid grid-cols-1 xl:grid-cols-2 gap-4">
        @forelse ($categories as $category)
            <article class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-white">{{ $category->name }}</h3>
                        <p class="text-sm text-[#9CA3AF] mt-2 leading-relaxed">{{ $category->description ?: 'Tidak ada deskripsi kategori.' }}</p>
                    </div>
                    <span class="rounded-full border border-[#1E90FF]/25 bg-[#10234D] px-3 py-1 text-xs font-semibold text-[#1E90FF]">
                        {{ $category->reports->count() }} laporan
                    </span>
                </div>

                <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="rounded-xl bg-[#0A1020] p-4">
                        <p class="text-xs text-[#9CA3AF]">Maintenance</p>
                        <p class="text-sm text-white font-semibold mt-1">{{ $category->maintenanceUser?->name ?? 'Belum ditugaskan' }}</p>
                    </div>
                    <div class="rounded-xl bg-[#0A1020] p-4">
                        <p class="text-xs text-[#9CA3AF]">Email Petugas</p>
                        <p class="text-sm text-white font-semibold mt-1">{{ $category->maintenanceUser?->email ?? '-' }}</p>
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Kategori yang sudah dipakai laporan tidak akan bisa dihapus.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="h-10 px-4 rounded-xl bg-[#111827] border border-red-400/30 text-red-200 text-sm font-semibold hover:bg-red-500/10 transition">
                            Hapus Kategori
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="xl:col-span-2 bg-[#070D1B] rounded-[18px] p-10 text-center shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                <p class="text-sm text-[#9CA3AF]">Belum ada kategori.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
