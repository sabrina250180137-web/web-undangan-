@extends('layouts.app')

@section('title', 'Daftar Akun — OurWedding')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl shadow-sm p-7 sm:p-9">
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 rounded-full text-[11px] uppercase tracking-widest bg-[#1A3C34]/10 text-[#1A3C34] font-semibold mb-2">Registrasi Mandiri</span>
            <h1 class="font-serif-display text-3xl font-bold text-[#1A3C34]">Buat Akun Customer</h1>
            <p class="text-xs text-[#5A6963] mt-1.5">Daftar untuk mulai membuat undangan pernikahan digital Anda.</p>
        </div>

        <div class="mb-5 p-3.5 rounded-xl bg-[#FAF7F2] border border-[#C5A059]/60 text-xs text-[#182621]">
            <strong class="text-[#1A3C34]">Catatan Kuota:</strong> Akun baru hasil registrasi mandiri memiliki <strong>saldo kuota awal 0</strong>. Setelah mendaftar, Anda dapat melakukan <em>Request Kuota via WhatsApp</em> ke Admin untuk membuat undangan.
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Masukkan nama lengkap"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="nama@email.com"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Nomor WhatsApp *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       placeholder="0812xxxxxxxx"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Password *</label>
                <input type="password" name="password" required
                       placeholder="Minimal 8 karakter"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1.5">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" required
                       placeholder="Ulangi password"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none focus:border-[#1A3C34]">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] font-semibold text-sm transition">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-[#5A6963]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#1A3C34] hover:underline">Login di sini</a>
        </p>
    </div>
</div>
@endsection
