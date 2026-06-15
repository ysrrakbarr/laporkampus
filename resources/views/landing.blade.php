@extends('layouts.app')

@section('title', 'LaporKampus PNC - Sistem Pelaporan Fasilitas')

@section('body_content')
<header class="bg-[#020817] border-b border-[#1E90FF]/40">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-4 flex items-center justify-between gap-6">
        <div class="flex items-center gap-3">
            <div class="w-[42px] h-[42px] rounded-xl bg-[#10234D] flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.4-2.8 8.4-7 10-4.2-1.6-7-5.6-7-10V6l7-3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7l-4 6h3l-1 4 4-6h-3l1-4z" />
                </svg>
            </div>
            <div>
                <h1 class="text-white text-base font-semibold leading-tight">LaporKampus PNC</h1>
                <p class="text-xs text-[#9CA3AF]">Politeknik Negeri Cilacap</p>
            </div>
        </div>

        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-300">
            <a href="#beranda" class="text-white">Beranda</a>
            <a href="#cara-kerja" class="hover:text-white transition">Cara Kerja</a>
            <a href="#kontak" class="hover:text-white transition">Kontak</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="h-11 px-5 rounded-xl border border-white/10 bg-[#111827] text-white text-sm font-semibold inline-flex items-center">Masuk</a>
            <a href="{{ route('register') }}" class="h-11 px-5 rounded-xl bg-[#1E90FF] text-white text-sm font-semibold inline-flex items-center">Daftar</a>
        </div>
    </div>
</header>

<main id="beranda" class="flex-1">
    <section class="max-w-7xl mx-auto px-6 lg:px-10 pt-20 pb-16">
        <div class="max-w-3xl">
            <h2 class="text-[42px] md:text-6xl leading-tight font-bold text-white">Kampus Lebih Baik Dimulai Dari Anda</h2>
            <p class="mt-6 text-lg text-[#E5E7EB] leading-relaxed max-w-2xl">
                Sistem pelaporan kerusakan fasilitas Politeknik Negeri Cilacap yang cepat, transparan, dan terorganisir untuk lingkungan kampus yang lebih aman.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('register') }}" class="h-12 px-6 rounded-xl bg-[#1E90FF] text-white font-semibold inline-flex items-center">Daftar dan Laporkan</a>
                <a href="{{ route('login') }}" class="h-12 px-6 rounded-xl bg-[#111827] border border-white/10 text-white font-semibold inline-flex items-center">Masuk</a>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="max-w-7xl mx-auto px-6 lg:px-10 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ([
                ['title' => 'Temukan Kerusakan', 'body' => 'Identifikasi fasilitas kampus yang rusak atau membutuhkan perbaikan.'],
                ['title' => 'Buat Laporan', 'body' => 'Isi judul, deskripsi, lokasi, kategori, dan unggah foto kerusakan.'],
                ['title' => 'Verifikasi', 'body' => 'Admin meninjau laporan dan menentukan tindak lanjut yang tepat.'],
                ['title' => 'Perbaikan', 'body' => 'Petugas maintenance memperbarui progress hingga laporan selesai.'],
            ] as $index => $step)
                <article class="bg-[#070D1B] rounded-[18px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                    <div class="w-[38px] h-[38px] rounded-[10px] bg-[#0D1B35] text-[#1E90FF] flex items-center justify-center font-bold">{{ $index + 1 }}</div>
                    <h3 class="text-2xl font-semibold text-white mt-6">{{ $step['title'] }}</h3>
                    <p class="text-sm text-[#9CA3AF] mt-3 leading-relaxed">{{ $step['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</main>

<footer id="kontak" class="bg-[#020817] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 flex flex-col md:flex-row justify-between gap-8">
        <div>
            <p class="text-white font-semibold">LaporKampus PNC</p>
            <p class="text-sm text-[#9CA3AF] max-w-md mt-3 leading-relaxed">Sistem pelaporan kerusakan fasilitas untuk mewujudkan lingkungan belajar yang aman dan nyaman.</p>
        </div>
        <div class="text-sm text-[#9CA3AF] space-y-1">
            <p class="text-white font-semibold mb-2">Kontak</p>
            <p>laporkampus@pnc.ac.id</p>
            <p>(0282) 533329</p>
            <p>Jl. Dr. Soetomo No.1, Cilacap</p>
        </div>
    </div>
</footer>
@endsection
