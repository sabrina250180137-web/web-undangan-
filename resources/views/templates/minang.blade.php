@php
    $defaultPrimary = '#7A1C1C';
    $defaultSecondary = '#D4AF37';
    $defaultAccent = '#1C1917';
    $defaultBg = '#FAF7F2';
    $defaultText = '#182621';
    $defaultHeadingFont = 'Playfair Display';
    $defaultBodyFont = 'Plus Jakarta Sans';
    $defaultCoverAsset = 'images/minang-cover.svg';
    extract(\App\Support\WeddingHelper::prepareTemplateVars(get_defined_vars()));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('templates.partials.invitation-core-head')
    <style>
        .minang-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='30' viewBox='0 0 60 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 30 L15 6 L30 30 L45 6 L60 30' fill='none' stroke='%23D4AF37' stroke-opacity='0.14' stroke-width='1.5'/%3E%3C/svg%3E");
        }
        .minang-card {
            background: #FFFDF9;
            border: 1px solid color-mix(in srgb, var(--tpl-secondary) 55%, #E6DEC8);
            box-shadow: 0 10px 30px rgba(28, 25, 23, 0.06);
        }
        .minang-photo-frame {
            padding: 8px;
            border-radius: 24px 24px 12px 12px;
            background: linear-gradient(145deg, var(--tpl-secondary), var(--tpl-primary));
        }
    </style>
</head>
<body class="tpl-body cover-lock minang-pattern">
@include('templates.partials.demo-back-button')

{{-- SAMPUL DEPAN (COVER) --}}
<section id="invitation-cover" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="background: radial-gradient(circle at top, color-mix(in srgb, var(--tpl-primary) 92%, #000), #1C1917 85%);">
    <div class="relative max-w-lg w-full rounded-3xl p-6 sm:p-10 text-center text-[#FAF7F2] border-2 shadow-2xl my-auto"
         style="border-color: var(--tpl-secondary); background: linear-gradient(180deg, rgba(28,25,23,0.92), rgba(122,28,28,0.88));">

        @if($isDemoMode)
            <span class="inline-block mb-3 px-3 py-1 rounded-full text-[11px] font-semibold tracking-widest uppercase bg-[#FAF7F2]/15 text-[#FAF7F2] border border-white/20">
                Mode Demo · Ranah Minang Royal
            </span>
        @endif

        {{-- Inline SVG Siluet Atap Rumah Gadang (Bagonjong) --}}
        <div class="w-44 mx-auto mb-3 animate-float-slow">
            <svg viewBox="0 0 260 110" class="w-full h-auto" aria-hidden="true">
                <path d="M18,90 Q52,65 62,15 Q82,55 112,68 Q124,42 130,8 Q136,42 148,68 Q178,55 198,15 Q208,65 242,90 L220,94 L220,104 L40,104 L40,94 Z"
                      fill="#1C1917" stroke="var(--tpl-secondary)" stroke-width="2.8"/>
                <path d="M52,94 L208,94 M75,94 L75,104 M130,94 L130,104 M185,94 L185,104"
                      stroke="var(--tpl-secondary)" stroke-width="1.5" stroke-opacity="0.75"/>
            </svg>
        </div>

        <p class="text-[11px] uppercase tracking-[0.3em] mb-3" style="color: var(--tpl-secondary);">Baralek Gadang</p>

        <div class="w-32 h-32 mx-auto mb-4 rounded-full p-1 shadow-lg" style="background: linear-gradient(135deg, var(--tpl-secondary), var(--tpl-primary));">
            <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover rounded-full bg-[#1C1917]">
        </div>

        <h1 class="tpl-heading text-3xl sm:text-4xl font-bold leading-tight text-[#FAF7F2]">
            {{ $groomNick }} <span style="color: var(--tpl-secondary);">&amp;</span> {{ $brideNick }}
        </h1>

        @if(!empty($invitation->akad_datetime))
            <p class="text-xs tracking-widest uppercase mt-2 text-[#FAF7F2]/80">
                {{ \Carbon\Carbon::parse($invitation->akad_datetime)->translatedFormat('d F Y') }}
            </p>
        @endif

        @if(!empty($guestNameDisplay))
            <div class="mt-5 px-4 py-3 rounded-2xl bg-black/30 border border-[#D4AF37]/40">
                <p class="text-[11px] uppercase tracking-wider text-[#FAF7F2]/75">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                <p class="tpl-heading text-lg font-semibold mt-0.5" style="color: var(--tpl-secondary);">{{ $guestNameDisplay }}</p>
            </div>
        @endif

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
            <button type="button" onclick="openInvitation()"
                    class="w-full sm:w-auto px-7 py-3 rounded-full font-semibold text-sm shadow-lg transition hover:scale-[1.02]"
                    style="background: linear-gradient(135deg, var(--tpl-secondary), #F3D97C); color: #1C1917;">
                ✉ Buka Undangan
            </button>
            @if(!empty($youtubeId))
                <button type="button" onclick="toggleBackgroundMusic()"
                        class="w-full sm:w-auto px-5 py-3 rounded-full text-xs font-semibold border text-[#FAF7F2] hover:bg-white/10 transition"
                        style="border-color: var(--tpl-secondary);">
                    ♪ Putar / Jeda Musik
                </button>
            @endif
        </div>
    </div>
</section>

{{-- KONTEN UTAMA UNDANGAN --}}
<main id="invitation-main" class="hidden">

    {{-- HERO HEADER --}}
    <header class="relative py-16 sm:py-24 px-4 text-center text-[#FAF7F2] overflow-hidden"
            style="background: linear-gradient(160deg, #1C1917 0%, var(--tpl-primary) 65%, #3B0D0C 100%);">
        <div class="max-w-3xl mx-auto relative z-10">
            <svg viewBox="0 0 260 68" class="w-40 mx-auto mb-4" aria-hidden="true">
                <path d="M22,58 Q56,42 66,10 Q84,36 112,46 Q124,26 130,4 Q136,26 148,46 Q176,36 194,10 Q204,42 238,58 Z"
                      fill="none" stroke="var(--tpl-secondary)" stroke-width="2.2"/>
            </svg>
            <p class="text-xs uppercase tracking-[0.35em] mb-3" style="color: var(--tpl-secondary);">The Wedding Of</p>
            <h2 class="tpl-heading text-4xl sm:text-6xl font-bold mb-4">{{ $groomNick }} &amp; {{ $brideNick }}</h2>
            <p class="text-sm sm:text-base text-[#FAF7F2]/85 max-w-xl mx-auto leading-relaxed">
                "Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Ya Allah, perkenankanlah kami merangkai kasih dalam ikatan suci pernikahan."
            </p>

            {{-- COUNTDOWN TIMER (BRD #10) --}}
            <div class="mt-8 grid grid-cols-4 gap-2.5 sm:gap-4 max-w-md mx-auto">
                @foreach([['cd-days', 'Hari'], ['cd-hours', 'Jam'], ['cd-minutes', 'Menit'], ['cd-seconds', 'Detik']] as [$id, $lbl])
                    <div class="rounded-2xl py-3 px-2 bg-black/35 border" style="border-color: color-mix(in srgb, var(--tpl-secondary) 55%, transparent);">
                        <div id="{{ $id }}" class="tpl-heading text-2xl sm:text-3xl font-bold" style="color: var(--tpl-secondary);">00</div>
                        <div class="text-[11px] uppercase tracking-wider text-[#FAF7F2]/80 mt-0.5">{{ $lbl }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </header>

    {{-- PEMBATAS PUCUAK RABUANG --}}
    <div class="w-full overflow-hidden leading-none" style="color: var(--tpl-secondary);">
        <svg viewBox="0 0 1200 32" preserveAspectRatio="none" class="w-full h-6">
            <path d="M0,32 L30,4 L60,32 L90,4 L120,32 L150,4 L180,32 L210,4 L240,32 L270,4 L300,32 L330,4 L360,32 L390,4 L420,32 L450,4 L480,32 L510,4 L540,32 L570,4 L600,32 L630,4 L660,32 L690,4 L720,32 L750,4 L780,32 L810,4 L840,32 L870,4 L900,32 L930,4 L960,32 L990,4 L1020,32 L1050,4 L1080,32 L1110,4 L1140,32 L1170,4 L1200,32"
                  fill="none" stroke="currentColor" stroke-width="2"/>
        </svg>
    </div>

    {{-- MEMPELAI PRIA & WANITA (BRD #1, #2, #4) --}}
    <section class="py-16 px-4 sm:px-6 max-w-4xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Assalamu'alaikum Warahmatullahi Wabarakatuh</p>
        <h2 class="tpl-heading text-3xl sm:text-4xl font-bold mb-3" style="color: var(--tpl-primary);">Pasangan Mempelai</h2>
        <p class="text-sm text-[#5A6963] max-w-xl mx-auto mb-10">
            Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan akad nikah dan resepsi pernikahan putra-putri kami:
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
            {{-- Mempelai Pria --}}
            <div class="minang-card rounded-3xl p-6 sm:p-8 flex flex-col items-center">
                <div class="minang-photo-frame w-44 h-52 mb-5 shadow-md">
                    <img src="{{ $groomPhotoUrl }}" alt="{{ $invitation->groom_full_name ?? 'Mempelai Pria' }}"
                         class="w-full h-full object-cover rounded-2xl bg-[#FAF7F2]">
                </div>
                <span class="text-[11px] uppercase tracking-[0.2em] font-semibold mb-1" style="color: var(--tpl-secondary);">Marapulai</span>
                <h3 class="tpl-heading text-2xl font-bold" style="color: var(--tpl-primary);">{{ $invitation->groom_full_name ?? $groomNick }}</h3>
                @if(!empty($invitation->groom_nickname))
                    <p class="text-xs text-[#5A6963] mt-0.5">({{ $invitation->groom_nickname }})</p>
                @endif
                <div class="mt-4 pt-4 border-t border-[#E6DEC8] w-full text-sm text-[#5A6963]">
                    <p>Putra dari Bapak <strong class="text-[#182621]">{{ $invitation->groom_father_name ?: '-' }}</strong></p>
                    <p>&amp; Ibu <strong class="text-[#182621]">{{ $invitation->groom_mother_name ?: '-' }}</strong></p>
                </div>
            </div>

            {{-- Mempelai Wanita --}}
            <div class="minang-card rounded-3xl p-6 sm:p-8 flex flex-col items-center">
                <div class="minang-photo-frame w-44 h-52 mb-5 shadow-md">
                    <img src="{{ $bridePhotoUrl }}" alt="{{ $invitation->bride_full_name ?? 'Mempelai Wanita' }}"
                         class="w-full h-full object-cover rounded-2xl bg-[#FAF7F2]">
                </div>
                <span class="text-[11px] uppercase tracking-[0.2em] font-semibold mb-1" style="color: var(--tpl-secondary);">Anak Daro</span>
                <h3 class="tpl-heading text-2xl font-bold" style="color: var(--tpl-primary);">{{ $invitation->bride_full_name ?? $brideNick }}</h3>
                @if(!empty($invitation->bride_nickname))
                    <p class="text-xs text-[#5A6963] mt-0.5">({{ $invitation->bride_nickname }})</p>
                @endif
                <div class="mt-4 pt-4 border-t border-[#E6DEC8] w-full text-sm text-[#5A6963]">
                    <p>Putri dari Bapak <strong class="text-[#182621]">{{ $invitation->bride_father_name ?: '-' }}</strong></p>
                    <p>&amp; Ibu <strong class="text-[#182621]">{{ $invitation->bride_mother_name ?: '-' }}</strong></p>
                </div>
            </div>
        </div>
    </section>

    {{-- DETAIL AKAD NIKAH & RESEPSI (BRD #6, #7) --}}
    <section class="py-16 px-4 sm:px-6" style="background: color-mix(in srgb, var(--tpl-primary) 5%, #FAF7F2);">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-10">
                <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Rangkaian Acara</p>
                <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Waktu &amp; Tempat</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Akad Nikah --}}
                <div class="minang-card rounded-3xl p-7 text-center relative overflow-hidden">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl flex items-center justify-center text-xl text-[#FAF7F2]" style="background-color: var(--tpl-primary);">💍</div>
                    <h3 class="tpl-heading text-2xl font-bold mb-3" style="color: var(--tpl-primary);">Akad Nikah</h3>
                    @if(!empty($invitation->akad_datetime))
                        @php $akad = \Carbon\Carbon::parse($invitation->akad_datetime); @endphp
                        <p class="font-semibold text-[#182621]">{{ $akad->translatedFormat('l, d F Y') }}</p>
                        <p class="text-sm font-medium mt-1" style="color: var(--tpl-secondary);">Pukul {{ $akad->format('H:i') }} WIB - Selesai</p>
                    @else
                        <p class="text-sm text-[#5A6963]">Jadwal akan diinformasikan</p>
                    @endif
                    <p class="text-sm text-[#5A6963] mt-3 leading-relaxed">{{ $invitation->akad_address ?: 'Lokasi Akad Nikah' }}</p>
                    @if(!empty($invitation->akad_maps_url))
                        <button type="button"
                                data-maps-url="{{ $invitation->akad_maps_url }}"
                                data-maps-title="{{ $invitation->akad_address ?: 'Lokasi Akad Nikah' }}"
                                onclick="openMapsModal(this.dataset.mapsUrl, this.dataset.mapsTitle)"
                                class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-full text-xs font-semibold tpl-btn-primary cursor-pointer">
                            📍 Buka Google Maps
                        </button>
                    @endif
                </div>

                {{-- Resepsi --}}
                <div class="minang-card rounded-3xl p-7 text-center relative overflow-hidden">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl flex items-center justify-center text-xl text-[#FAF7F2]" style="background-color: var(--tpl-primary);">🏛️</div>
                    <h3 class="tpl-heading text-2xl font-bold mb-3" style="color: var(--tpl-primary);">Resepsi / Baralek</h3>
                    @if(!empty($invitation->reception_datetime))
                        @php $resepsi = \Carbon\Carbon::parse($invitation->reception_datetime); @endphp
                        <p class="font-semibold text-[#182621]">{{ $resepsi->translatedFormat('l, d F Y') }}</p>
                        <p class="text-sm font-medium mt-1" style="color: var(--tpl-secondary);">Pukul {{ $resepsi->format('H:i') }} WIB - Selesai</p>
                    @else
                        <p class="text-sm text-[#5A6963]">Jadwal akan diinformasikan</p>
                    @endif
                    <p class="text-sm text-[#5A6963] mt-3 leading-relaxed">{{ $invitation->reception_address ?: 'Lokasi Resepsi' }}</p>
                    @if(!empty($invitation->reception_maps_url))
                        <button type="button"
                                data-maps-url="{{ $invitation->reception_maps_url }}"
                                data-maps-title="{{ $invitation->reception_address ?: 'Lokasi Resepsi' }}"
                                onclick="openMapsModal(this.dataset.mapsUrl, this.dataset.mapsTitle)"
                                class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-full text-xs font-semibold tpl-btn-primary cursor-pointer">
                            📍 Buka Google Maps
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- CERITA CINTA / LOVE STORY (BRD #8 - Opsional) --}}
    @if($stories->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 max-w-3xl mx-auto">
            <div class="text-center mb-10">
                <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Kisah Kami</p>
                <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Cerita Cinta</h2>
            </div>

            <div class="space-y-5 relative before:absolute before:left-4 sm:before:left-1/2 before:top-0 before:bottom-0 before:w-0.5 before:bg-[#D4AF37]/40">
                @foreach($stories as $story)
                    <div class="relative pl-12 sm:pl-0 sm:grid sm:grid-cols-2 sm:gap-8 items-center">
                        <div class="hidden sm:block {{ $loop->odd ? 'text-right pr-4' : 'order-2 pl-4' }}">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#FFFDF9] border border-[#D4AF37]/60" style="color: var(--tpl-primary);">
                                {{ $story->period ?: ($story->story_date ? \Carbon\Carbon::parse($story->story_date)->translatedFormat('F Y') : 'Momen Spesial') }}
                            </span>
                        </div>
                        <span class="absolute left-2 sm:left-1/2 sm:-translate-x-1/2 top-4 w-4 h-4 rounded-full border-2 border-[#FAF7F2]" style="background-color: var(--tpl-primary);"></span>
                        <div class="minang-card rounded-2xl p-5 {{ $loop->odd ? '' : 'sm:order-1 sm:text-right' }}">
                            <span class="sm:hidden inline-block mb-1.5 text-[11px] font-semibold" style="color: var(--tpl-secondary);">
                                {{ $story->period ?: ($story->story_date ? \Carbon\Carbon::parse($story->story_date)->translatedFormat('F Y') : '') }}
                            </span>
                            <h3 class="tpl-heading text-lg font-bold" style="color: var(--tpl-primary);">{{ $story->title }}</h3>
                            @if(!empty($story->description))
                                <p class="text-sm text-[#5A6963] mt-1.5 leading-relaxed">{{ $story->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- GALERI FOTO (BRD #5 - Opsional, maks 10, lazy loading) --}}
    @if($galleries->isNotEmpty())
        <section class="py-16 px-4 sm:px-6" style="background: color-mix(in srgb, var(--tpl-primary) 5%, #FAF7F2);">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-10">
                    <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Potret Bahagia</p>
                    <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Galeri Momen</h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                    @foreach($galleries as $photo)
                        <div class="group rounded-2xl overflow-hidden border bg-[#FFFDF9] shadow-sm" style="border-color: color-mix(in srgb, var(--tpl-secondary) 45%, #E6DEC8);">
                            <div class="aspect-[4/5] overflow-hidden">
                                <img src="{{ \App\Support\WeddingHelper::mediaUrl($photo->image_path, 'images/gallery-1.svg') }}"
                                     alt="{{ $photo->caption ?: 'Galeri Pernikahan' }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </div>
                            @if(!empty($photo->caption))
                                <p class="px-3 py-2 text-xs text-center text-[#5A6963] truncate">{{ $photo->caption }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- DOMPET DIGITAL (BRD #9 - Opsional) --}}
    @if($wallets->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 max-w-4xl mx-auto text-center">
            <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Tanda Kasih</p>
            <h2 class="tpl-heading text-3xl sm:text-4xl font-bold mb-2" style="color: var(--tpl-primary);">Dompet Digital</h2>
            <p class="text-sm text-[#5A6963] max-w-lg mx-auto mb-8">Doa restu Anda merupakan karunia terindah. Bagi yang ingin memberikan tanda kasih secara digital:</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach($wallets as $wallet)
                    <div class="minang-card rounded-2xl p-6 text-left flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full text-xs font-bold text-[#FAF7F2]" style="background-color: var(--tpl-primary);">{{ $wallet->bank_name }}</span>
                                <span class="text-lg" style="color: var(--tpl-secondary);">❖</span>
                            </div>
                            <p class="text-xl font-bold tracking-wider mt-4 text-[#182621]">{{ $wallet->account_number }}</p>
                            <p class="text-xs text-[#5A6963] mt-1">a.n. <strong class="text-[#182621]">{{ $wallet->account_name }}</strong></p>
                        </div>
                        <button type="button" onclick="copyWalletNumber(@json($wallet->account_number), @json($wallet->bank_name))"
                                class="mt-4 w-full py-2.5 rounded-xl text-xs font-semibold border transition hover:opacity-90"
                                style="border-color: var(--tpl-primary); color: var(--tpl-primary); background: #FAF7F2;">
                            Salin Nomor Rekening
                        </button>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- RSVP & UCAPAN --}}
    @include('templates.partials.rsvp-wishes-block')

    {{-- PENUTUP --}}
    <footer class="py-12 px-4 text-center text-[#FAF7F2]" style="background: linear-gradient(180deg, var(--tpl-primary), #1C1917);">
        <p class="text-xs uppercase tracking-[0.25em] mb-2" style="color: var(--tpl-secondary);">Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
        <h3 class="tpl-heading text-2xl sm:text-3xl font-bold mb-2">{{ $groomNick }} &amp; {{ $brideNick }}</h3>
        <p class="text-xs text-[#FAF7F2]/75">Merupakan kehormatan &amp; kebahagiaan bagi kami atas kehadiran serta doa restu Anda.</p>
    </footer>
</main>

@include('templates.partials.invitation-core-scripts')
</body>
</html>
