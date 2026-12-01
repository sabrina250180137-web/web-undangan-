@extends('layouts.app')

@section('title', 'Lupa Password — OurWedding')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl shadow-sm p-7 sm:p-9">
        <div class="text-center mb-6">
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold text-[#1A3C34]">Lupa Password</h1>
            <p class="text-xs text-[#5A6963] mt-1.5">Masukkan email terdaftar untuk menerima tautan reset password.</p>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="nama@email.com"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] font-semibold text-sm transition">
                Kirim Link Reset Password
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-[#5A6963]">
            <a href="{{ route('login') }}" class="font-semibold text-[#1A3C34] hover:underline">← Kembali ke Halaman Login</a>
        </p>
    </div>
</div>
@endsection
