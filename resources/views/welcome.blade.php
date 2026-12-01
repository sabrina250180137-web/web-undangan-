@extends('layouts.app')

@section('title', ($siteName ?? 'OurWedding') . ' — Undangan Pernikahan Digital Adat Nusantara')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-[#002215] via-[#00311E] to-[#004229] text-[#FEF7E5] py-16 sm:py-24 px-4">
    {{-- Ambient decorative glow orbs --}}
    <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#FEF7E5]/10 blur-3xl animate-pulse"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-[#FEF7E5]/10 blur-3xl animate-pulse" style="animation-delay: 1.2s;"></div>

    {{-- Colorful Botanical Floral Corner Bouquets (Top-Left & Bottom-Right) --}}
    <svg class="pointer-events-none absolute -top-4 -left-4 w-56 sm:w-80 h-auto opacity-90" viewBox="0 0 240 240" fill="none" aria-hidden="true">
        <path d="M15,210 C35,140 85,75 180,25" stroke="#88A87E" stroke-width="2" stroke-linecap="round"/>
        <path d="M40,165 C20,130 35,95 70,105 C65,135 55,155 40,165 Z" fill="#4A7C59" fill-opacity="0.75" stroke="#88A87E" stroke-width="1.2"/>
        <path d="M85,115 C70,80 95,50 125,65 C115,95 100,110 85,115 Z" fill="#5E8C6A" fill-opacity="0.75" stroke="#A3C49A" stroke-width="1.2"/>
        <path d="M95,125 C130,110 165,125 150,155 C120,150 105,138 95,125 Z" fill="#4A7C59" fill-opacity="0.7" stroke="#88A87E" stroke-width="1.2"/>
        {{-- Pink Rose --}}
        <circle cx="55" cy="65" r="16" fill="#E88D9E" fill-opacity="0.85" stroke="#F7C5CE" stroke-width="1.2"/>
        <circle cx="55" cy="65" r="9" fill="#D46A7E" fill-opacity="0.9"/>
        <circle cx="55" cy="65" r="4" fill="#FDE2E7"/>
        {{-- Gold Blossom --}}
        <circle cx="135" cy="42" r="12" fill="#E6C27A" fill-opacity="0.9" stroke="#FEF7E5" stroke-width="1.2"/>
        <circle cx="135" cy="42" r="4.5" fill="#9A742B"/>
        {{-- Cream Flower --}}
        <circle cx="172" cy="78" r="9" fill="#FEF7E5" fill-opacity="0.85" stroke="#E6C27A" stroke-width="1"/>
        <circle cx="172" cy="78" r="3" fill="#E88D9E"/>
    </svg>
    <svg class="pointer-events-none absolute -bottom-4 -right-4 w-56 sm:w-80 h-auto opacity-90 rotate-180" viewBox="0 0 240 240" fill="none" aria-hidden="true">
        <path d="M15,210 C35,140 85,75 180,25" stroke="#88A87E" stroke-width="2" stroke-linecap="round"/>
        <path d="M40,165 C20,130 35,95 70,105 C65,135 55,155 40,165 Z" fill="#4A7C59" fill-opacity="0.75" stroke="#88A87E" stroke-width="1.2"/>
        <path d="M85,115 C70,80 95,50 125,65 C115,95 100,110 85,115 Z" fill="#5E8C6A" fill-opacity="0.75" stroke="#A3C49A" stroke-width="1.2"/>
        <path d="M95,125 C130,110 165,125 150,155 C120,150 105,138 95,125 Z" fill="#4A7C59" fill-opacity="0.7" stroke="#88A87E" stroke-width="1.2"/>
        <circle cx="55" cy="65" r="16" fill="#E88D9E" fill-opacity="0.85" stroke="#F7C5CE" stroke-width="1.2"/>
        <circle cx="55" cy="65" r="9" fill="#D46A7E" fill-opacity="0.9"/>
        <circle cx="55" cy="65" r="4" fill="#FDE2E7"/>
        <circle cx="135" cy="42" r="12" fill="#E6C27A" fill-opacity="0.9" stroke="#FEF7E5" stroke-width="1.2"/>
        <circle cx="135" cy="42" r="4.5" fill="#9A742B"/>
        <circle cx="172" cy="78" r="9" fill="#FEF7E5" fill-opacity="0.85" stroke="#E6C27A" stroke-width="1"/>
        <circle cx="172" cy="78" r="3" fill="#E88D9E"/>
    </svg>

    <div class="max-w-5xl mx-auto text-center relative z-10 px-4 py-8 sm:py-12 rounded-3xl border border-[#FEF7E5]/15 bg-[#00311E]/40 backdrop-blur-md shadow-2xl">
        <span class="inline-flex items-center gap-2 px-5 py-1.5 rounded-full text-xs uppercase tracking-[0.25em] border border-[#FEF7E5]/40 text-[#FEF7E5] bg-[#FEF7E5]/10 shadow-sm mb-6">
            ❀ Koleksi Eksklusif Adat Nusantara ❀
        </span>

        <h1 class="font-serif text-4xl sm:text-6xl font-bold leading-tight max-w-4xl mx-auto tracking-tight">
            Abadikan Momen Suci dalam <span class="block sm:inline bg-gradient-to-r from-[#FEF7E5] via-[#F3E2B8] to-[#FEF7E5] bg-clip-text text-transparent italic font-semibold">Keanggunan Tradisi</span>
        </h1>

        <p class="mt-5 text-sm sm:text-base text-[#FEF7E5]/85 max-w-2xl mx-auto leading-relaxed">
            Platform undangan pernikahan digital dengan sentuhan budaya Minang, Jawa, dan Palembang. Dilengkapi manajemen tamu personal, RSVP, ucapan, dompet digital, dan musik latar.
        </p>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3.5">
            <a href="#katalog" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-[#FEF7E5] hover:bg-white text-[#00311E] font-bold text-sm transition-all duration-300 shadow-lg hover:-translate-y-1">
                Jelajahi Katalog Tema
            </a>
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard') }}"
                   class="w-full sm:w-auto px-7 py-3.5 rounded-xl border border-[#FEF7E5]/45 bg-[#00311E]/50 hover:bg-[#FEF7E5]/15 backdrop-blur-sm text-[#FEF7E5] font-semibold text-sm transition-all duration-300 hover:-translate-y-1">
                    Masuk ke Dashboard →
                </a>
            @else
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl border border-[#FEF7E5]/45 bg-[#00311E]/50 hover:bg-[#FEF7E5]/15 backdrop-blur-sm text-[#FEF7E5] font-semibold text-sm transition-all duration-300 hover:-translate-y-1">
                    Buat Akun Gratis
                </a>
            @endauth
        </div>
    </div>
</section>

{{-- KATALOG PUBLIK --}}
<div class="bg-[#FEF7E5]">
<section id="katalog" class="py-16 sm:py-20 px-4 max-w-7xl mx-auto">
    <div class="text-center mb-12">
        <span class="text-xs uppercase tracking-[0.25em] text-[#00311E]/75 font-semibold">❀ Katalog Undangan ❀</span>
        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#00311E] mt-2">Pilihan Template Adat &amp; Elegan</h2>
        <p class="text-sm text-[#00311E]/75 mt-2 max-w-xl mx-auto">
            Pratinjau langsung setiap tema sebelum memesan. Pesan kuota pembuatan undangan langsung melalui WhatsApp Admin.
        </p>
    </div>

    @php
        $items = $catalogs->isNotEmpty() ? $catalogs : $templates;
    @endphp

    @if($items->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($items as $item)
                @php
                    $isCatalog = $item instanceof \App\Models\Catalog;
                    $title = $isCatalog ? $item->title : $item->name;
                    $desc = $item->description ?? 'Desain undangan pernikahan digital responsif dan elegan.';
                    $img = $isCatalog
                        ? ($item->image ?: $item->template?->thumbnail)
                        : $item->thumbnail;
                    $imgUrl = \App\Support\WeddingHelper::mediaUrl($img, 'images/default-cover.svg');
                    $tplSlug = $isCatalog ? ($item->template?->slug ?: $item->slug) : $item->slug;
                    $demoUrl = $item->demo_url ?: ($tplSlug ? route('templates.demo', $tplSlug) : '#');
                    $waMsg = "Halo Admin {$siteName}, saya tertarik memesan tema undangan \"{$title}\". Mohon informasi pemesanan kuota undangan.";
                    $waLink = \App\Support\WeddingHelper::whatsappUrl($adminWhatsapp, $waMsg);
                @endphp

                <article class="group bg-[#FFFDF9] border border-[#E6DEC8] hover:border-[#C5A059] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5 flex flex-col">
                    <div class="aspect-[4/3] bg-gradient-to-br from-[#1A3C34]/10 to-[#C5A059]/15 overflow-hidden relative">
                        <img src="{{ $imgUrl }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @if($isCatalog && $item->template)
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-semibold bg-gradient-to-r from-[#1A3C34] to-[#2B5B4E] text-[#FAF7F2] shadow-md">
                                {{ $item->template->name }}
                            </span>
                        @endif
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif-display text-xl font-bold text-[#1A3C34]">{{ $title }}</h3>
                            <p class="text-sm text-[#5A6963] mt-2 leading-relaxed line-clamp-3">{{ $desc }}</p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[#E6DEC8] flex items-center gap-2.5">
                            <a href="{{ $demoUrl }}" target="_blank" rel="noopener"
                               class="flex-1 text-center py-2.5 px-3 rounded-xl border border-[#1A3C34] text-[#1A3C34] hover:bg-[#1A3C34] hover:text-[#FAF7F2] text-xs font-semibold transition">
                                👁 Demo Tema
                            </a>
                            <a href="{{ $waLink }}" target="_blank" rel="noopener"
                               class="flex-1 text-center py-2.5 px-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition">
                                💬 Pesan via WA
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-10 text-center text-[#5A6963]">
            Belum ada katalog tema aktif saat ini.
        </div>
    @endif
</section>
</div>

{{-- ALUR PENGGUNAAN --}}
<section class="py-16 px-4 bg-[#00311E] text-[#FEF7E5] border-t border-[#FEF7E5]/15 relative overflow-hidden">
    <div class="max-w-6xl mx-auto relative z-10">
        <div class="text-center mb-12">
            <span class="text-xs uppercase tracking-[0.25em] text-[#FEF7E5]/75 font-semibold">❀ Cara Kerja ❀</span>
            <h2 class="font-serif-display text-3xl font-bold text-[#FEF7E5] mt-2">3 Langkah Mudah Membuat Undangan</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 rounded-2xl bg-[#FEF7E5]/10 backdrop-blur-sm border border-[#FEF7E5]/20 hover:border-[#FEF7E5]/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5">
                <div class="w-11 h-11 rounded-xl bg-[#FEF7E5] text-[#00311E] font-serif-display font-bold flex items-center justify-center mb-4 shadow-sm">01</div>
                <h3 class="font-serif-display text-lg font-bold text-[#FEF7E5]">Daftar &amp; Request Kuota</h3>
                <p class="text-sm text-[#FEF7E5]/80 mt-2 leading-relaxed">Buat akun customer (kuota awal 0), lalu hubungi Admin via WhatsApp untuk pengisian kuota undangan.</p>
            </div>
            <div class="p-6 rounded-2xl bg-[#FEF7E5]/10 backdrop-blur-sm border border-[#FEF7E5]/20 hover:border-[#FEF7E5]/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5">
                <div class="w-11 h-11 rounded-xl bg-[#FEF7E5] text-[#00311E] font-serif-display font-bold flex items-center justify-center mb-4 shadow-sm">02</div>
                <h3 class="font-serif-display text-lg font-bold text-[#FEF7E5]">Pilih Tema &amp; Isi Data</h3>
                <p class="text-sm text-[#FEF7E5]/80 mt-2 leading-relaxed">Pilih tema adat Nusantara, lengkapi profil mempelai, jadwal akad &amp; resepsi, galeri, cerita cinta, serta dompet digital.</p>
            </div>
            <div class="p-6 rounded-2xl bg-[#FEF7E5]/10 backdrop-blur-sm border border-[#FEF7E5]/20 hover:border-[#FEF7E5]/50 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5">
                <div class="w-11 h-11 rounded-xl bg-[#FEF7E5] text-[#00311E] font-serif-display font-bold flex items-center justify-center mb-4 shadow-sm">03</div>
                <h3 class="font-serif-display text-lg font-bold text-[#FEF7E5]">Sebar Link &amp; Pantau RSVP</h3>
                <p class="text-sm text-[#FEF7E5]/80 mt-2 leading-relaxed">Kirim link personal ke setiap tamu via WhatsApp, pantau kehadiran &amp; ucapan, serta unduh rekap Excel/PDF.</p>
            </div>
        </div>
    </div>
</section>
@endsection
