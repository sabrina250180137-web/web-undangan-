@extends('layouts.app')

@section('title', 'Manajemen User — Admin')
@section('page_title', 'Manajemen User')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Daftar Pengguna Sistem</h2>
            <p class="text-xs text-[#5A6963] mt-1">Kelola akun customer dan admin, aktif/nonaktifkan akun, reset password, dan kuota.</p>
        </div>
        <a href="{{ route('admin.customers.create') }}" class="px-5 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition text-center">
            + Tambah User Baru
        </a>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, atau nomor WA..."
                   class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            <select name="role" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <option value="">Semua Role</option>
                <option value="customer" @selected(($role ?? '') === 'customer')>Customer</option>
                <option value="admin" @selected(($role ?? '') === 'admin')>Admin</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Cari</button>
            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[850px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Nama &amp; Kontak</th>
                        <th class="py-3 px-3">Role</th>
                        <th class="py-3 px-3">Kuota</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($customers as $index => $customer)
                        <tr>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $customers->firstItem() + $index }}</td>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-[#182621]">{{ $customer->name }}</div>
                                <div class="text-xs text-[#5A6963]">{{ $customer->email }} · {{ $customer->phone ?: '-' }}</div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $customer->role === 'admin' ? 'bg-[#1A3C34] text-[#FAF7F2]' : 'bg-[#FAF7F2] border border-[#E6DEC8] text-[#182621]' }}">
                                    {{ ucfirst($customer->role) }}
                                </span>
                            </td>
                            <td class="py-3 px-3 font-bold text-[#1A3C34]">{{ $customer->quota ?? 0 }}</td>
                            <td class="py-3 px-3">
                                <form action="{{ route('admin.customers.toggle-active', $customer->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $customer->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap gap-1.5">
                                    <a href="{{ route('admin.customers.show', $customer->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#FAF7F2] border border-[#E6DEC8] text-xs font-semibold text-[#1A3C34]">Detail</a>
                                    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">Edit</a>
                                    <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST"
                                          class="js-confirm-delete inline" data-confirm="Yakin ingin menghapus user {{ $customer->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-sm text-[#5A6963]">Tidak ada user ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $customers->links() }}</div>
    </div>
</div>
@endsection
