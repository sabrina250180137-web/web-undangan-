@extends('layouts.app')

@section('title', 'Bagikan Undangan — ' . $invitation->title)

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-7 shadow-sm text-center space-y-5">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-[#1A3C34] text-[#C5A059] flex items-center justify-center text-2xl">💌</div>
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Bagikan Undangan</h1>
            <p class="text-xs text-[#5A6963] mt-1">Gunakan link umum di bawah atau kelola tamu untuk link personal.</p>
        </div>

        <div class="flex gap-2">
            <input type="text" value="{{ $link }}" readonly class="flex-1 px-3 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            <button type="button" onclick="copyTextWithAlert(@json($link), 'Link undangan')" class="px-4 py-2.5 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Salin</button>
        </div>

        <div class="flex flex-col gap-2.5">
            <a href="{{ \App\Support\WeddingHelper::whatsappUrl('', 'Halo, silakan buka undangan pernikahan kami melalui tautan berikut: ' . $link) }}" target="_blank" rel="noopener"
               class="py-3 rounded-xl bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">
                💬 Bagikan via WhatsApp
            </a>
            <a href="{{ route('customer.invitations.guests', $invitation->id) }}" class="py-3 rounded-xl border border-[#1A3C34] text-[#1A3C34] text-xs font-semibold">
                👥 Kelola Link Personal Tamu
            </a>
            <a href="{{ $link }}" target="_blank" class="py-2.5 text-xs text-[#5A6963] hover:underline">Buka Halaman Undangan ↗</a>
        </div>
    </div>
</div>
@endsection
