@extends('layouts.app')

@section('title', 'Login — OurWedding')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl shadow-sm p-7 sm:p-9">
        <div class="text-center mb-7">
            <span class="inline-block px-3 py-1 rounded-full text-[11px] uppercase tracking-widest bg-[#1A3C34]/10 text-[#1A3C34] font-semibold mb-2">Selamat Datang Kembali</span>
            <h1 class="font-serif-display text-3xl font-bold text-[#1A3C34]">Masuk Akun</h1>
            <p class="text-xs text-[#5A6963] mt-1.5">Kelola undangan pernikahan digital, daftar tamu, dan RSVP Anda.</p>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold text-[#182621]">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#2D5A4C] hover:text-[#1A3C34]">Lupa Password?</a>
                </div>
                <input type="password" name="password" required
                       placeholder="Masukkan password"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="rounded border-[#E6DEC8] text-[#1A3C34]">
                <label for="remember" class="text-xs text-[#5A6963]">Ingat saya</label>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] font-semibold text-sm transition">
                Login Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-[#5A6963]">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-[#1A3C34] hover:underline">Daftar Akun Customer</a>
        </p>
    </div>
</div>
@endsection
