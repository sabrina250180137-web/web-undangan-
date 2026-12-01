@extends('layouts.app')

@section('title', 'Preview Template — ' . $template->name)

@section('content')
@php
    $thumbUrl = \App\Support\WeddingHelper::mediaUrl($template->thumbnail, 'images/default-cover.svg');
    $demoUrl = $template->demo_url ?: route('templates.demo', $template->slug);
    $user = auth()->user();
    $hasQuota = ($user->quota ?? 0) > 0;
@endphp

<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('customer.templates') }}" class="px-4 py-2 rounded-xl bg-[#FFFDF9] border border-[#E6DEC8] text-xs font-semibold text-[#1A3C34] hover:bg-[#E6DEC8] transition">
            ← Kembali ke Pilih Template
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl overflow-hidden shadow-sm">
            <img src="{{ $thumbUrl }}" alt="{{ $template->name }}" class="w-full h-80 object-cover">
            <div class="p-6">
                <h1 class="font-serif-display text-2xl font-bold text-[#1A3C34]">{{ $template->name }}</h1>
                <p class="text-sm text-[#5A6963] mt-2 leading-relaxed">{{ $template->description }}</p>
            </div>
        </div>

        <div class="lg:col-span-5 bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">Detail Desain</h2>
                <div class="text-xs space-y-2.5 text-[#5A6963]">
                    <div class="flex justify-between py-2 border-b border-[#E6DEC8]">
                        <span>Nama Template</span>
                        <strong class="text-[#182621]">{{ $template->name }}</strong>
                    </div>
                    <div class="flex justify-between py-2 border-b border-[#E6DEC8]">
                        <span>Font Judul</span>
                        <strong class="text-[#182621]">{{ $template->heading_font ?? 'Playfair Display' }}</strong>
                    </div>
                    <div class="flex justify-between py-2 border-b border-[#E6DEC8]">
                        <span>Font Teks</span>
                        <strong class="text-[#182621]">{{ $template->body_font ?? 'Plus Jakarta Sans' }}</strong>
                    </div>
                    <div class="flex justify-between py-2">
                        <span>Saldo Kuota Anda</span>
                        <strong class="text-[#1A3C34]">{{ $user->quota ?? 0 }}</strong>
                    </div>
                </div>
            </div>

            <div class="space-y-2.5">
                <a href="{{ $demoUrl }}" target="_blank" rel="noopener"
                   class="block w-full text-center py-3 rounded-xl border border-[#1A3C34] text-[#1A3C34] text-xs font-semibold hover:bg-[#1A3C34] hover:text-[#FAF7F2] transition">
                    👁 Buka Pratinjau Langsung (Demo)
                </a>
                @if($hasQuota)
                    <a href="{{ route('customer.invitations.create', $template->id) }}"
                       class="block w-full text-center py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition">
                        Gunakan Template Ini
                    </a>
                @else
                    <a href="{{ route('customer.templates') }}"
                       class="block w-full text-center py-3 rounded-xl bg-gray-200 text-gray-500 text-xs font-semibold">
                        Kuota 0 — Request Kuota Dahulu
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
