@extends('layouts.app')

@section('title', 'Detail User — Admin')
@section('page_title', 'Detail User & Riwayat Kuota')

@section('content')
<div class="space-y-6">
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">{{ $customer->name }}</h2>
            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#1A3C34]">← Kembali</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            <div class="p-3 rounded-xl bg-[#FAF7F2]"><span class="text-xs text-[#5A6963] block">Email</span><strong>{{ $customer->email }}</strong></div>
            <div class="p-3 rounded-xl bg-[#FAF7F2]"><span class="text-xs text-[#5A6963] block">WhatsApp</span><strong>{{ $customer->phone ?: '-' }}</strong></div>
            <div class="p-3 rounded-xl bg-[#FAF7F2]"><span class="text-xs text-[#5A6963] block">Saldo Kuota</span><strong class="text-[#1A3C34]">{{ $customer->quota ?? 0 }}</strong></div>
            <div class="p-3 rounded-xl bg-[#FAF7F2]"><span class="text-xs text-[#5A6963] block">Status</span><strong>{{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}</strong></div>
        </div>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <h3 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-3">Undangan Milik User ({{ $customer->invitations->count() }})</h3>
        <div class="space-y-2">
            @forelse($customer->invitations as $inv)
                <div class="p-3 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] flex items-center justify-between text-xs">
                    <div>
                        <strong class="text-sm text-[#182621]">{{ $inv->title }}</strong>
                        <span class="block text-[#5A6963]">Tema: {{ $inv->template?->name ?? '-' }} · Berakhir: {{ $inv->expires_at?->format('d M Y') ?? '-' }}</span>
                    </div>
                    <a href="{{ route('admin.invitations.detail', $inv->id) }}" class="px-3 py-1.5 rounded-lg bg-[#1A3C34] text-[#FAF7F2] font-semibold">Detail</a>
                </div>
            @empty
                <p class="text-xs text-[#5A6963]">User belum memiliki undangan.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <h3 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-3">Riwayat Perubahan Kuota</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#FAF7F2] uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Admin</th>
                        <th class="py-2.5 px-3">Perubahan</th>
                        <th class="py-2.5 px-3">Sebelum → Sesudah</th>
                        <th class="py-2.5 px-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($customer->quotaHistories as $h)
                        <tr>
                            <td class="py-2.5 px-3">{{ $h->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-2.5 px-3">{{ $h->admin?->name ?? 'Sistem' }}</td>
                            <td class="py-2.5 px-3 font-bold">{{ $h->amount > 0 ? '+' : '' }}{{ $h->amount }}</td>
                            <td class="py-2.5 px-3">{{ $h->quota_before }} → {{ $h->quota_after }}</td>
                            <td class="py-2.5 px-3">{{ $h->description }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-[#5A6963]">Belum ada riwayat kuota.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
