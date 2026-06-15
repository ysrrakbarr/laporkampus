<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaporKampus PNC - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#1b253b] text-white">

    <nav class="bg-[#1e2738] px-8 py-5 border-b border-gray-800 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="bg-[#1e293b] p-2 rounded-lg shadow-md">
                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <div>
                <h1 class="font-bold text-sm tracking-wide">LaporKampus PNC</h1>
                <p class="text-[10px] text-gray-400">Politeknik Negeri Cilacap</p>
            </div>
        </div>

        <div class="hidden md:flex space-x-8 text-xs font-medium">
            <a href="{{ route('home') }}" class="text-white">Beranda</a>
            <a href="#" class="text-gray-400 hover:text-white transition">Cara Kerja</a>
            <a href="#" class="text-gray-400 hover:text-white transition">Laporan</a>
            <a href="#" class="text-gray-400 hover:text-white transition">Kontak</a>
        </div>

        <div class="flex items-center space-x-4 text-xs font-bold">
            <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition">MASUK</a>
            <a href="{{ route('register') }}" class="bg-[#189bf2] hover:bg-blue-500 text-white px-5 py-2 rounded-md transition">DAFTAR</a>
        </div>
    </nav>

    <section class="bg-gradient-to-b from-[#2f588d] to-[#1b253b] pt-24 pb-40 px-8">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold mb-2">Kampus Lebih Baik</h1>
            <h1 class="text-4xl md:text-5xl font-bold text-[#189bf2] mb-6">Dimulai Dari Anda</h1>
            <p class="text-gray-300 text-sm md:text-base max-w-md mb-8 leading-relaxed">
                Sistem pelaporan kerusakan fasilitas Politeknik Negeri Cilacap berbasis digital yang cepat, transparan dan terorganisir.
            </p>
            
            <div class="flex gap-4">
                <a href="{{ route('register') }}" class="inline-block bg-[#189bf2] hover:bg-blue-500 text-white px-6 py-3 rounded-lg text-sm font-bold transition shadow-lg text-center">
                    Daftar dan Laporkan
                </a>
                <a href="{{ route('login') }}" class="inline-block bg-[#24334f] hover:bg-[#2d4063] text-white px-8 py-3 rounded-lg text-sm font-bold transition text-center">
                    Masuk
                </a>
            </div>
        </div>
    </section>

    <section class="px-8 -mt-24 mb-20">
        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 px-4">
            
            <div class="bg-[#eceef3] text-[#121826] p-6 rounded-xl shadow-lg">
                <div class="flex justify-between items-start mb-6">
                    <div class="bg-[#cbd5e1] p-2.5 rounded-lg">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-right leading-tight text-sm">Temukan<br>Kerusakan</h3>
                </div>
                <p class="text-xs text-gray-600">Temukan fasilitas kampus PNC yang rusak atau perlu diperbaiki.</p>
            </div>

            <div class="bg-[#eceef3] text-[#121826] p-6 rounded-xl shadow-lg">
                <div class="flex justify-between items-start mb-6">
                    <div class="bg-[#cbd5e1] p-2.5 rounded-lg">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-right leading-tight text-sm">Buat<br>Laporan</h3>
                </div>
                <p class="text-xs text-gray-600">Isi formulir dengan deskripsi, lokasi, kategori, dan upload foto kerusakan.</p>
            </div>

            <div class="bg-[#eceef3] text-[#121826] p-6 rounded-xl shadow-lg">
                <div class="flex justify-between items-start mb-6">
                    <div class="bg-[#cbd5e1] p-2.5 rounded-lg">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="font-bold text-right leading-tight text-sm">Verifikasi<br>&nbsp;</h3> 
                </div>
                <p class="text-xs text-gray-600">Admin akan memverifikasi laporan anda dan memprosesnya</p>
            </div>

            <div class="bg-[#eceef3] text-[#121826] p-6 rounded-xl shadow-lg">
                <div class="flex justify-between items-start mb-6">
                    <div class="bg-[#cbd5e1] p-2.5 rounded-lg">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-right leading-tight text-sm">Perbaikan<br>&nbsp;</h3>
                </div>
                <p class="text-xs text-gray-600">Petugas Maintenance akan menindaklanjuti perbaikan fasilitas</p>
            </div>
        </div>
    </section>

    <footer class="bg-[#1e2738] border-t border-gray-700 py-12 px-8 mt-10">
        <div class="max-w-4xl mx-auto px-4 flex flex-col md:flex-row justify-between items-start gap-8">
            <div class="max-w-xs">
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-[#1e293b] p-2 rounded-lg shadow-md">
                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h1 class="font-bold text-sm tracking-wide">LaporKampus<br>PNC</h1>
                </div>
                <p class="text-xs text-gray-400 leading-relaxed">
                    Sistem pelaporan kerusakan fasilitas Politeknik Negeri Cilacap untuk mewujudkan lingkungan belajar yang aman dan nyaman.
                </p>
            </div>
            
            <div class="text-xs text-gray-400 leading-relaxed">
                <h3 class="text-white font-bold text-sm mb-4">Kontak</h3>
                <p>laporkampus@pnc.ac.id</p>
                <p>(0282) 533329</p>
                <p>Jl. Dr. Soetomo No.1, Cilacap</p>
            </div>
        </div>
    </footer>

</body>
</html>