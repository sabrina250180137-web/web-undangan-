@extends('layouts.app')

@section('title', 'Semua Undangan — Admin')
@section('page_title', 'Semua Undangan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Semua Undangan</h2>
            <p class="text-xs text-[#5A6963] mt-1">Kelola undangan customer, buat undangan atas nama customer (ber-token tamu), perpanjang masa tayang, atau hapus.</p>
        </div>
        <a href="{{ route('admin.invitations.create') }}" class="px-5 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition text-center">
            + Buat Undangan Atas Nama Customer
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Total Undangan</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">{{ $totalInvitations }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Published</span>
            <div class="font-serif-display text-2xl font-bold text-emerald-700 mt-1">{{ $publishedCount }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Draft</span>
            <div class="font-serif-display text-2xl font-bold text-amber-700 mt-1">{{ $draftCount }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Expired</span>
            <div class="font-serif-display text-2xl font-bold text-red-700 mt-1">{{ $expiredCount }}</div>
        </div>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <form action="{{ route('admin.invitations.index') }}" method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul, pengantin, slug, atau customer..."
                   class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <option value="">Semua Status</option>
                <option value="published" @selected($status === 'published')>Published</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
                <option value="expired" @selected($status === 'expired')>Expired</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Cari</button>
            <a href="{{ route('admin.invitations.index') }}" class="px-4 py-2 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[920px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Undangan &amp; Tema</th>
                        <th class="py-3 px-3">Customer</th>
                        <th class="py-3 px-3">Masa Tayang</th>
                        <th class="py-3 px-3">Token Tamu</th>
                        <th class="py-3 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($invitations as $index => $invitation)
                        <tr>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $invitations->firstItem() + $index }}</td>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-[#182621]">{{ $invitation->title }}</div>
                                <div class="text-xs text-[#5A6963]">{{ $invitation->template?->name ?? '-' }} · <code>{{ $invitation->slug }}</code></div>
                            </td>
                            <td class="py-3 px-3 text-xs">
                                <div class="font-semibold">{{ $invitation->user?->name ?? '-' }}</div>
                                <div class="text-[#5A6963]">{{ $invitation->user?->email ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 text-xs">
                                @if($invitation->isExpired())
                                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 font-semibold">Berakhir</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold">{{ ucfirst($invitation->status) }}</span>
                                @endif
                                <div class="text-[11px] text-[#5A6963] mt-1">s.d. {{ $invitation->expires_at?->format('d M Y') ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 text-xs">
                                @if($invitation->guest_token)
                                    <span class="px-2 py-0.5 rounded-full font-semibold {{ $invitation->guest_token_active ? 'bg-[#1A3C34]/10 text-[#1A3C34]' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $invitation->guest_token_active ? 'Token Aktif' : 'Nonaktif' }}
                                    </span>
                                @else
                                    <span class="text-[#5A6963]">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap gap-1.5">
                                    <a href="{{ route('admin.invitations.detail', $invitation->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Detail &amp; Kelola</a>
                                    <a href="{{ route('invitations.show', $invitation->slug) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg border border-[#E6DEC8] text-xs font-semibold text-[#182621]">Lihat</a>
                                    <form action="{{ route('admin.invitations.destroy', $invitation->id) }}" method="POST"
                                          class="js-confirm-delete inline" data-confirm="Hapus undangan {{ $invitation->title }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-sm text-[#5A6963]">Belum ada data undangan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $invitations->links() }}</div>
    </div>
</div>
@endsection
