@extends('layouts.app')

@section('title', 'Pengaturan Akun — OurWedding')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl shadow-sm overflow-hidden">
        <div class="bg-[#1A3C34] text-[#FAF7F2] px-6 py-5">
            <h1 class="font-serif-display text-2xl font-bold">Pengaturan Akun</h1>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">Perbarui nama, email, nomor WhatsApp, dan password akun Anda.</p>
        </div>

        <form action="{{ route('customer.profile.update') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">Nomor WhatsApp *</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required placeholder="08xxxxxxxxxx"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>

            <div class="pt-3 border-t border-[#E6DEC8]">
                <h2 class="font-serif-display text-lg font-bold text-[#1A3C34]">Ganti Password</h2>
                <p class="text-xs text-[#5A6963] mb-3">Kosongkan kolom di bawah jika tidak ingin mengubah password.</p>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Password Lama (Wajib jika ganti password)</label>
                        <input type="password" name="current_password" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Password Baru</label>
                        <input type="password" name="password" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-3 flex items-center justify-between">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard') }}"
                   class="px-5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs font-semibold text-[#5A6963]">Kembali</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
