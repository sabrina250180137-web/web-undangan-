@extends('layouts.app')

@section('title', 'Tambah User — Admin')
@section('page_title', 'Tambah User Baru')

@section('content')
<div class="max-w-xl mx-auto bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
    <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34] mb-4">Tambah User</h2>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.customers.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold mb-1">Nama Lengkap *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Nomor WhatsApp *</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1">Role *</label>
                <select name="role" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="customer">Customer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Kuota Awal *</label>
                <input type="number" name="quota" min="0" value="{{ old('quota', 0) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Password * (min 8 karakter)</label>
            <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>
        <label class="flex items-center gap-2 text-xs">
            <input type="checkbox" name="is_active" value="1" checked> Akun Aktif
        </label>
        <div class="flex justify-between pt-2">
            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Simpan User</button>
        </div>
    </form>
</div>
@endsection
