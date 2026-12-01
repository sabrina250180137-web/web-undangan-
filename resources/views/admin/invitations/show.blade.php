@extends('layouts.app')

@section('title', 'Detail Undangan — Admin')
@section('page_title', 'Detail & Kelola Undangan')

@section('content')
<div class="space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-widest text-[#C5A059] font-semibold">Detail Undangan</span>
            <h2 class="font-serif-display text-2xl sm:text-3xl font-bold mt-1">{{ $invitation->title }}</h2>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">
                Pemilik: <strong>{{ $invitation->user?->name ?? '-' }}</strong> · Tema: {{ $invitation->template?->name ?? '-' }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('invitations.show', $invitation->slug) }}" target="_blank" class="px-4 py-2 rounded-xl bg-[#C5A059] text-[#182621] text-xs font-bold">👁 Lihat Undangan</a>
            <a href="{{ route('admin.invitations.export.xlsx', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">⬇ Excel (.xlsx)</a>
            <a href="{{ route('admin.invitations.export.pdf', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-white/15 text-[#FAF7F2] text-xs font-semibold">⬇ PDF</a>
            <a href="{{ route('admin.invitations.index') }}" class="px-4 py-2 rounded-xl bg-white/10 text-[#FAF7F2] text-xs font-semibold">← Kembali</a>
        </div>
    </div>

    {{-- LINK UNDANGAN & LINK GENERATE TAMU TANPA LOGIN (FR-PUB-01..04) --}}
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <h3 class="font-serif-display text-xl font-bold text-[#1A3C34]">Link Undangan &amp; Portal Generate Tamu (Tanpa Login)</h3>

        @php
            $invUrl = route('invitations.show', $invitation->slug);
            $portalUrl = $invitation->guest_token ? route('guest-portal.show', $invitation->guest_token) : null;
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] space-y-2">
                <div class="text-xs font-semibold text-[#5A6963]">Link Undangan Publik</div>
                <div class="flex gap-2">
                    <input type="text" value="{{ $invUrl }}" readonly class="flex-1 px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                    <button type="button" onclick="copyTextWithAlert(@json($invUrl), 'Link undangan')" class="px-3 py-2 rounded-lg bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Salin</button>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#5A6963]">Link Generate Tamu (Token Unik)</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $invitation->guest_token_active && $portalUrl ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-700' }}">
                        {{ $portalUrl ? ($invitation->guest_token_active ? 'Aktif' : 'Nonaktif') : 'Belum Dibuat' }}
                    </span>
                </div>
                @if($portalUrl)
                    <div class="flex gap-2">
                        <input type="text" value="{{ $portalUrl }}" readonly class="flex-1 px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                        <button type="button" onclick="copyTextWithAlert(@json($portalUrl), 'Link portal tamu')" class="px-3 py-2 rounded-lg bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Salin</button>
                    </div>
                @endif
                <div class="flex flex-wrap gap-2 pt-1">
                    <form action="{{ route('admin.invitations.token.regenerate', $invitation->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">↻ Regenerasi Token</button>
                    </form>
                    <form action="{{ route('admin.invitations.token.toggle', $invitation->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-[#E6DEC8] bg-white text-xs font-semibold text-[#182621]">
                            {{ $invitation->guest_token_active ? 'Nonaktifkan Token' : 'Aktifkan Token' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- PERPANJANG MASA TAYANG (TANPA KUOTA) & STATUS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
            <h3 class="font-serif-display text-xl font-bold text-[#1A3C34]">Perpanjang Masa Tayang (Tanpa Mengurangi Kuota)</h3>
            <p class="text-xs text-[#5A6963]">
                Berakhir saat ini: <strong class="text-[#182621]">{{ $invitation->expires_at ? $invitation->expires_at->format('d F Y, H:i') : 'Belum ditentukan' }}</strong>
            </p>
            <form action="{{ route('admin.invitations.renew', $invitation->id) }}" method="POST" class="flex flex-wrap gap-2">
                @csrf
                @method('PATCH')
                <select name="days" class="flex-1 px-3 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                    <option value="30">Tambah 30 Hari</option>
                    <option value="60">Tambah 60 Hari</option>
                    <option value="120" selected>Tambah 4 Bulan (120 Hari)</option>
                    <option value="180">Tambah 6 Bulan (180 Hari)</option>
                    <option value="365">Tambah 1 Tahun (365 Hari)</option>
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold">
                    ↻ Perpanjang Sekarang
                </button>
            </form>
        </div>

        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
            <h3 class="font-serif-display text-xl font-bold text-[#1A3C34]">Status Publikasi &amp; Hapus</h3>
            <form action="{{ route('admin.invitations.status', $invitation->id) }}" method="POST" class="flex gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="flex-1 px-3 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                    <option value="published" @selected($invitation->status === 'published')>Published</option>
                    <option value="draft" @selected($invitation->status === 'draft')>Draft</option>
                    <option value="expired" @selected($invitation->status === 'expired')>Expired</option>
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">Simpan Status</button>
            </form>

            <form action="{{ route('admin.invitations.destroy', $invitation->id) }}" method="POST"
                  class="js-confirm-delete pt-2 border-t border-[#E6DEC8] flex items-center justify-between"
                  data-confirm="Yakin ingin menghapus undangan {{ $invitation->title }}?">
                @csrf
                @method('DELETE')
                <span class="text-xs text-[#5A6963]">Hanya Admin yang dapat menghapus undangan.</span>
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">Hapus Undangan</button>
            </form>
        </div>
    </div>
</div>
@endsection
