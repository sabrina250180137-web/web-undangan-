@extends('layouts.app')

@section('title', 'Detail Undangan — ' . $invitation->title)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-widest text-[#C5A059] font-semibold">Detail Undangan</span>
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold mt-1">{{ $invitation->title }}</h1>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">
                Tema: {{ $invitation->template?->name ?? '-' }} ·
                @if($invitation->isExpired())
                    <span class="text-red-300 font-semibold">Masa Tayang Berakhir</span>
                @elseif($invitation->expires_at)
                    <span>Aktif s.d. {{ $invitation->expires_at->format('d F Y') }}</span>
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('invitations.show', $invitation->slug) }}" target="_blank" class="px-4 py-2 rounded-xl bg-[#C5A059] text-[#182621] text-xs font-bold">👁 Pratinjau</a>
            <a href="{{ route('customer.invitations.edit', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-white/15 text-[#FAF7F2] text-xs font-semibold hover:bg-white/25">✎ Edit</a>
            <a href="{{ route('customer.invitations.guests', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-white/15 text-[#FAF7F2] text-xs font-semibold hover:bg-white/25">👥 Tamu ({{ $invitation->guests->count() }})</a>
            <a href="{{ route('customer.invitations.rsvps', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-white/15 text-[#FAF7F2] text-xs font-semibold hover:bg-white/25">📩 RSVP &amp; Ekspor</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-3 text-sm">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">Informasi Mempelai</h2>
            <div class="flex justify-between py-1.5 border-b border-[#E6DEC8]/60"><span class="text-[#5A6963]">Mempelai Pria</span><strong>{{ $invitation->groom_full_name }} ({{ $invitation->groom_nickname }})</strong></div>
            <div class="flex justify-between py-1.5 border-b border-[#E6DEC8]/60"><span class="text-[#5A6963]">Orang Tua Pria</span><strong>{{ $invitation->groom_father_name }} &amp; {{ $invitation->groom_mother_name }}</strong></div>
            <div class="flex justify-between py-1.5 border-b border-[#E6DEC8]/60"><span class="text-[#5A6963]">Mempelai Wanita</span><strong>{{ $invitation->bride_full_name }} ({{ $invitation->bride_nickname }})</strong></div>
            <div class="flex justify-between py-1.5 border-b border-[#E6DEC8]/60"><span class="text-[#5A6963]">Orang Tua Wanita</span><strong>{{ $invitation->bride_father_name }} &amp; {{ $invitation->bride_mother_name }}</strong></div>
            <div class="flex justify-between py-1.5"><span class="text-[#5A6963]">Slug URL</span><code class="text-xs bg-[#FAF7F2] px-2 py-0.5 rounded border border-[#E6DEC8]">{{ $invitation->slug }}</code></div>
        </div>

        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-3 text-sm">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">Waktu, Lokasi &amp; Kelengkapan</h2>
            <div>
                <div class="text-xs text-[#5A6963]">Akad Nikah</div>
                <strong>{{ $invitation->akad_datetime ? $invitation->akad_datetime->translatedFormat('d F Y, H:i') : '-' }}</strong>
                <p class="text-xs text-[#5A6963]">{{ $invitation->akad_address }}</p>
            </div>
            <div>
                <div class="text-xs text-[#5A6963]">Resepsi</div>
                <strong>{{ $invitation->reception_datetime ? $invitation->reception_datetime->translatedFormat('d F Y, H:i') : '-' }}</strong>
                <p class="text-xs text-[#5A6963]">{{ $invitation->reception_address }}</p>
            </div>
            <div class="pt-2 flex flex-wrap gap-2 text-xs">
                <a href="{{ route('customer.invitations.gallery', $invitation->id) }}" class="px-3 py-1.5 rounded-lg bg-[#FAF7F2] border border-[#E6DEC8] font-semibold text-[#1A3C34]">Galeri ({{ $invitation->galleries->count() }}/10)</a>
                <a href="{{ route('customer.invitations.share', $invitation->id) }}" class="px-3 py-1.5 rounded-lg bg-[#FAF7F2] border border-[#E6DEC8] font-semibold text-[#1A3C34]">Bagikan Link</a>
            </div>
        </div>
    </div>

    <div>
        <a href="{{ route('customer.invitations.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-[#FFFDF9] border border-[#E6DEC8] text-xs font-semibold text-[#1A3C34]">← Kembali ke Undangan Saya</a>
    </div>
</div>
@endsection
