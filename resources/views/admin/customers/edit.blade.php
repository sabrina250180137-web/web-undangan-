@extends('layouts.app')

@section('title', 'Edit User — Admin')
@section('page_title', 'Edit User & Reset Password')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34] mb-4">Edit Data User</h2>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold mb-1">Nomor WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Role</label>
                    <select name="role" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                        <option value="customer" @selected($customer->role === 'customer')>Customer</option>
                        <option value="admin" @selected($customer->role === 'admin')>Admin</option>
                    </select>
                </div>
            </div>
            <label class="flex items-center gap-2 text-xs">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $customer->is_active))> Akun Aktif
            </label>
            <div class="flex justify-between pt-2">
                <a href="{{ route('admin.customers.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Kembali</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <h3 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-1">Reset Password User</h3>
        <p class="text-xs text-[#5A6963] mb-4">Atur ulang password untuk akun {{ $customer->email }}.</p>
        <form action="{{ route('admin.customers.reset-password', $customer->id) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
            @csrf
            @method('PUT')
            <input type="password" name="new_password" required minlength="8" placeholder="Password baru (min 8 karakter)"
                   class="flex-1 px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#2D5A4C] hover:bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
