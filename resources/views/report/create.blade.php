@extends('layouts.dashboard_layout')

@section('dashboard_content')
<div class="max-w-4xl">
    <h2 class="text-[42px] leading-[52px] font-bold text-white">Buat Laporan</h2>
    <p class="text-sm text-gray-200 mt-2">Isi detail kerusakan fasilitas agar admin dapat memverifikasi laporan.</p>

    <div class="mt-8 bg-[#070D1B] rounded-[18px] p-6 md:p-8 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
        <form action="{{ route('user.reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Judul Laporan</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: AC Ruang I 3.5 bocor" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white placeholder-[#9CA3AF] focus:outline-none focus:border-[#1E90FF]">
                @error('title') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Deskripsi Kerusakan</label>
                <textarea name="description" rows="5" placeholder="Jelaskan kondisi kerusakan secara singkat dan jelas." class="w-full bg-[#0A1020] border border-white/5 rounded-xl px-4 py-3 text-white placeholder-[#9CA3AF] focus:outline-none focus:border-[#1E90FF]">{{ old('description') }}</textarea>
                @error('description') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Kategori</label>
                    <select name="category_id" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Fasilitas</label>
                    <select name="facility_id" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white focus:outline-none focus:border-[#1E90FF]">
                        <option value="">Pilih fasilitas</option>
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->id }}" @selected(old('facility_id') == $facility->id)>{{ $facility->name }} - {{ $facility->location }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Lokasi Detail</label>
                <input type="text" name="location" value="{{ old('location') }}" placeholder="Contoh: Gedung Kuliah Terpadu, Lantai 3, Ruang I 3.5" class="w-full h-12 bg-[#0A1020] border border-white/5 rounded-xl px-4 text-white placeholder-[#9CA3AF] focus:outline-none focus:border-[#1E90FF]">
                @error('location') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-[#E5E7EB] font-semibold mb-2">Foto Kerusakan</label>
                <input type="file" name="image" class="block w-full text-sm text-[#E5E7EB] file:mr-4 file:h-12 file:border-0 file:rounded-xl file:bg-[#1E90FF] file:px-5 file:text-white file:font-semibold bg-[#0A1020] border border-white/5 rounded-xl">
                @error('image') <p class="text-sm text-red-300 mt-2">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="h-12 w-full rounded-xl bg-[#1E90FF] text-white font-semibold hover:opacity-90 transition">Kirim Laporan</button>
        </form>
    </div>
</div>
@endsection
