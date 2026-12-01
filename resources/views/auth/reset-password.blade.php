@extends('layouts.app')

@section('title', 'Reset Password — OurWedding')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl shadow-sm p-7 sm:p-9">
        <div class="text-center mb-6">
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold text-[#1A3C34]">Atur Password Baru</h1>
            <p class="text-xs text-[#5A6963] mt-1.5">Buat password baru minimal 8 karakter untuk akun Anda.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Password Baru</label>
                <input type="password" name="password" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] font-semibold text-sm transition">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection
