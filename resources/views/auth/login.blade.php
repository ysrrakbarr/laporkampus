@extends('layouts.app')

@section('title', 'Masuk Akun - LaporKampus PNC')

@section('body_content')
<div class="flex-1 flex flex-col items-center justify-center px-4 w-full min-h-[85vh]">

    <div class="flex flex-col items-center mb-8">
        
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-[#132342] flex items-center justify-center shadow-lg border border-white/5">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.4-2.8 8.4-7 10-4.2-1.6-7-5.6-7-10V6l7-3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7l-4 6h3l-1 4 4-6h-3l1-4z" />
                </svg>
            </div>
            <h1 class="text-white text-[22px] font-bold tracking-wide">
                LaporKampus PNC
            </h1>
        </div>

        <h2 class="text-white text-xl font-bold">
            Masuk Akun
        </h2>
    </div>

    <div class="w-full max-w-md bg-[#161d2b] rounded-[2rem] p-8 sm:p-10 shadow-2xl shadow-black/40 border border-white/5">

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-white text-sm font-semibold mb-2">
                    Email
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    
                    <input type="email" name="email" placeholder="nama.stu@pnc.ac.id" required
                        class="w-full h-12 bg-[#0f1520] border border-transparent focus:border-[#38bdf8] rounded-xl pl-12 pr-4 text-white placeholder-gray-500 focus:outline-none transition-colors text-sm">
                </div>
            </div>

            <div>
                <label class="block text-white text-sm font-semibold mb-2">
                    Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                    </div>
                    
                    <input type="password" name="password" placeholder="Min 6 karakter" required
                        class="w-full h-12 bg-[#0f1520] border border-transparent focus:border-[#38bdf8] rounded-xl pl-12 pr-4 text-white placeholder-gray-500 focus:outline-none transition-colors text-sm">
                </div>
            </div>

            <button type="submit"
                class="w-full h-12 bg-[#38bdf8] hover:bg-[#0ea5e9] rounded-xl text-[#08111f] font-extrabold text-base transition-colors mt-6 shadow-lg shadow-sky-500/10">
                Masuk
            </button>
        </form>

        <div class="text-center mt-6">
            <p class="text-gray-400 text-xs italic">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#38bdf8] hover:underline not-italic font-medium ml-1">
                    Daftar
                </a>
            </p>
        </div>

    </div>
</div>
@endsection
