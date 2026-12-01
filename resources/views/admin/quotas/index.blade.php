@extends('layouts.app')

@section('title', 'Manajemen Kuota Customer — Admin')
@section('page_title', 'Manajemen Kuota Customer')

@section('content')
<div class="space-y-6">
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Atur Saldo Kuota Customer</h2>
                <p class="text-xs text-[#5A6963]">Tambah, kurangi, atau atur saldo kuota pembuatan undangan customer.</p>
            </div>
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari customer..." class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Cari</button>
                <a href="{{ route('admin.quotas.index') }}" class="px-3 py-2 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Reset</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">Customer</th>
                        <th class="py-3 px-3">Email</th>
                        <th class="py-3 px-3">Kuota Saat Ini</th>
                        <th class="py-3 px-3">Sesuaikan Kuota</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($customers as $customer)
                        <tr>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-[#182621]">{{ $customer->name }}</div>
                                <div class="text-[11px] text-[#5A6963]">{{ $customer->invitations_count }} undangan</div>
                            </td>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $customer->email }}</td>
                            <td class="py-3 px-3 font-serif-display text-xl font-bold text-[#1A3C34]">{{ $customer->quota ?? 0 }}</td>
                            <td class="py-3 px-3">
                                <form method="POST" action="{{ route('admin.quotas.update', $customer->id) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="action" class="px-2.5 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                                        <option value="add">+ Tambah</option>
                                        <option value="subtract">- Kurangi</option>
                                        <option value="set">= Atur Jadi</option>
                                    </select>
                                    <input type="number" name="amount" min="0" max="100000" required placeholder="Jumlah" class="w-24 px-2.5 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                                    <input type="text" name="description" placeholder="Keterangan (opsional)" class="w-40 px-2.5 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-xs text-[#5A6963]">Belum ada customer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $customers->links() }}</div>
    </div>

    {{-- Riwayat Perubahan Kuota --}}
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <h3 class="font-serif-display text-xl font-bold text-[#1A3C34]">Riwayat Perubahan Kuota</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[750px] text-xs">
                <thead>
                    <tr class="bg-[#FAF7F2] uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Customer</th>
                        <th class="py-3 px-3">Admin / Sumber</th>
                        <th class="py-3 px-3">Perubahan</th>
                        <th class="py-3 px-3">Sebelum</th>
                        <th class="py-3 px-3">Sesudah</th>
                        <th class="py-3 px-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($histories as $history)
                        <tr>
                            <td class="py-2.5 px-3">{{ $history->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-2.5 px-3 font-semibold">{{ $history->user?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $history->admin?->name ?? 'Customer (Pakai)' }}</td>
                            <td class="py-2.5 px-3 font-bold {{ $history->amount >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ $history->amount > 0 ? '+' : '' }}{{ $history->amount }}
                            </td>
                            <td class="py-2.5 px-3">{{ $history->quota_before }}</td>
                            <td class="py-2.5 px-3 font-bold">{{ $history->quota_after }}</td>
                            <td class="py-2.5 px-3 text-[#5A6963]">{{ $history->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-[#5A6963]">Belum ada riwayat perubahan kuota.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $histories->links() }}</div>
    </div>
</div>
@endsection
