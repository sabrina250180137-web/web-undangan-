@php
    $defaultPrimary = '#5C162E';
    $defaultSecondary = '#E0B453';
    $defaultAccent = '#143D33';
    $defaultBg = '#FDF8F0';
    $defaultText = '#182621';
    $defaultHeadingFont = 'Playfair Display';
    $defaultBodyFont = 'Plus Jakarta Sans';
    $defaultCoverAsset = 'images/palembang-cover.svg';
    extract(\App\Support\WeddingHelper::prepareTemplateVars(get_defined_vars()));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('templates.partials.invitation-core-head')
    <style>
        .songket-bg {
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolygon points='20,4 36,20 20,36 4,20' fill='none' stroke='%23E0B453' stroke-opacity='0.14' stroke-width='1'/%3E%3Ccircle cx='20' cy='20' r='2.5' fill='%23E0B453' fill-opacity='0.15'/%3E%3C/svg%3E");
        }
        .palembang-double-border {
            background: #FFFDF9;
            border: 2px solid var(--tpl-secondary);
            box-shadow: inset 0 0 0 4px #FFFDF9, inset 0 0 0 5.5px color-mix(in srgb, var(--tpl-secondary) 60%, transparent), 0 10px 28px rgba(92, 22, 46, 0.08);
        }
        .gold-gradient-text {
            background: linear-gradient(90deg, #C8922E, #F7DE8A, #D4A13E);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="tpl-body cover-lock songket-bg">
@include('templates.partials.demo-back-button')

{{-- SAMPUL DEPAN (COVER) --}}
<section id="invitation-cover" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="background: radial-gradient(circle at top, var(--tpl-primary) 0%, #2B0B19 55%, var(--tpl-accent) 100%);">
    <div class="relative max-w-lg w-full rounded-3xl p-6 sm:p-10 text-center text-[#FDF8F0] border-2 shadow-2xl my-auto"
         style="border-color: var(--tpl-secondary); background: linear-gradient(170deg, rgba(92,22,46,0.92), rgba(20,61,51,0.94)); box-shadow: inset 0 0 0 6px rgba(224,180,83,0.18);">

        @if($isDemoMode)
            <span class="inline-block mb-3 px-3 py-1 rounded-full text-[11px] font-semibold tracking-widest uppercase bg-[#FAF7F2]/15 text-[#FAF7F2] border border-white/20">
                Mode Demo · Songket Sriwijaya
            </span>
        @endif

        {{-- Siluet Atap Rumah Limas Inline SVG --}}
        <div class="w-44 mx-auto mb-3 animate-float-slow">
            <svg viewBox="0 0 260 110" class="w-full h-auto" aria-hidden="true">
                <path d="M130,14 L220,68 L206,74 L236,92 L24,92 L54,74 L40,68 Z"
                      fill="#1B0A12" stroke="var(--tpl-secondary)" stroke-width="2.5"/>
                <path d="M112,14 Q130,0 148,14" fill="none" stroke="var(--tpl-secondary)" stroke-width="2.5"/>
                <rect x="44" y="92" width="172" height="12" fill="#143D33" stroke="var(--tpl-secondary)" stroke-width="1.5"/>
            </svg>
        </div>

        <p class="text-[11px] uppercase tracking-[0.32em] mb-3" style="color: var(--tpl-secondary);">Bumi Sriwijaya Wedding</p>

        <div class="w-32 h-32 mx-auto mb-4 rounded-2xl rotate-3 p-1 shadow-xl" style="background: linear-gradient(135deg, var(--tpl-secondary), var(--tpl-primary));">
            <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover rounded-xl -rotate-3 bg-[#143D33]">
        </div>

        <h1 class="tpl-heading text-3xl sm:text-5xl font-bold leading-tight gold-gradient-text">
            {{ $groomNick }} &amp; {{ $brideNick }}
        </h1>

        @if(!empty($invitation->akad_datetime))
            <p class="text-xs tracking-widest uppercase mt-2 text-[#FDF8F0]/80">
                {{ \Carbon\Carbon::parse($invitation->akad_datetime)->translatedFormat('d F Y') }}
            </p>
        @endif

        @if(!empty($guestNameDisplay))
            <div class="mt-5 px-4 py-3 rounded-2xl bg-black/30 border border-[#E0B453]/45">
                <p class="text-[11px] uppercase tracking-wider text-[#FDF8F0]/75">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                <p class="tpl-heading text-lg font-semibold mt-0.5" style="color: var(--tpl-secondary);">{{ $guestNameDisplay }}</p>
            </div>
        @endif

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
            <button type="button" onclick="openInvitation()"
                    class="w-full sm:w-auto px-7 py-3 rounded-full font-semibold text-sm shadow-lg transition hover:scale-[1.02]"
                    style="background: linear-gradient(135deg, var(--tpl-secondary), #F7DF92); color: #182621;">
                ✉ Buka Undangan
            </button>
            @if(!empty($youtubeId))
                <button type="button" onclick="toggleBackgroundMusic()"
                        class="w-full sm:w-auto px-5 py-3 rounded-full text-xs font-semibold border text-[#FDF8F0] hover:bg-white/10 transition"
                        style="border-color: var(--tpl-secondary);">
                    ♪ Putar / Jeda Musik
                </button>
            @endif
        </div>
    </div>
</section>

{{-- KONTEN UTAMA --}}
<main id="invitation-main" class="hidden">

    <header class="py-16 sm:py-24 px-4 text-center text-[#FDF8F0]"
            style="background: linear-gradient(155deg, var(--tpl-primary) 0%, #2C0B1B 52%, var(--tpl-accent) 100%);">
        <div class="max-w-3xl mx-auto">
            <svg viewBox="0 0 260 66" class="w-40 mx-auto mb-3" aria-hidden="true">
                <path d="M130,8 L210,48 L195,52 L224,62 L36,62 L65,52 L50,48 Z"
                      fill="none" stroke="var(--tpl-secondary)" stroke-width="2"/>
            </svg>
            <p class="text-xs uppercase tracking-[0.35em] mb-2" style="color: var(--tpl-secondary);">Walimatul Ursy</p>
            <h2 class="tpl-heading text-4xl sm:text-6xl font-bold mb-4 gold-gradient-text">{{ $groomNick }} &amp; {{ $brideNick }}</h2>
            <p class="text-sm sm:text-base text-[#FDF8F0]/85 max-w-xl mx-auto leading-relaxed">
                "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup agar kamu cenderung dan merasa tenteram kepadanya."
            </p>

            <div class="mt-8 grid grid-cols-4 gap-2.5 sm:gap-4 max-w-md mx-auto">
                @foreach([['cd-days', 'Hari'], ['cd-hours', 'Jam'], ['cd-minutes', 'Menit'], ['cd-seconds', 'Detik']] as [$id, $lbl])
                    <div class="rounded-2xl py-3 px-2 bg-black/30 border" style="border-color: color-mix(in srgb, var(--tpl-secondary) 60%, transparent);">
                        <div id="{{ $id }}" class="tpl-heading text-2xl sm:text-3xl font-bold" style="color: var(--tpl-secondary);">00</div>
                        <div class="text-[11px] uppercase tracking-wider text-[#FDF8F0]/80 mt-0.5">{{ $lbl }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </header>

    {{-- MEMPELAI --}}
    <section class="py-16 px-4 sm:px-6 max-w-4xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Assalamu'alaikum Warahmatullahi Wabarakatuh</p>
        <h2 class="tpl-heading text-3xl sm:text-4xl font-bold mb-3" style="color: var(--tpl-primary);">Mempelai Pengantin</h2>
        <p class="text-sm text-[#5A6963] max-w-xl mx-auto mb-10">
            Dengan penuh rasa syukur kehadirat Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan kami:
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="palembang-double-border rounded-3xl p-7 flex flex-col items-center">
                <div class="w-44 h-52 mb-5 rounded-2xl p-1.5 shadow-md" style="background: linear-gradient(135deg, var(--tpl-secondary), var(--tpl-accent));">
                    <img src="{{ $groomPhotoUrl }}" alt="{{ $invitation->groom_full_name ?? 'Mempelai Pria' }}" class="w-full h-full object-cover rounded-xl">
                </div>
                <span class="text-[11px] uppercase tracking-[0.22em] font-semibold mb-1" style="color: var(--tpl-secondary);">Pengantin Pria</span>
                <h3 class="tpl-heading text-2xl font-bold" style="color: var(--tpl-primary);">{{ $invitation->groom_full_name ?? $groomNick }}</h3>
                @if(!empty($invitation->groom_nickname))
                    <p class="text-xs text-[#5A6963]">({{ $invitation->groom_nickname }})</p>
                @endif
                <div class="mt-4 pt-4 border-t border-[#E6DEC8] w-full text-sm text-[#5A6963]">
                    <p>Putra dari Bapak <strong class="text-[#182621]">{{ $invitation->groom_father_name ?: '-' }}</strong></p>
                    <p>&amp; Ibu <strong class="text-[#182621]">{{ $invitation->groom_mother_name ?: '-' }}</strong></p>
                </div>
            </div>

            <div class="palembang-double-border rounded-3xl p-7 flex flex-col items-center">
                <div class="w-44 h-52 mb-5 rounded-2xl p-1.5 shadow-md" style="background: linear-gradient(135deg, var(--tpl-secondary), var(--tpl-primary));">
                    <img src="{{ $bridePhotoUrl }}" alt="{{ $invitation->bride_full_name ?? 'Mempelai Wanita' }}" class="w-full h-full object-cover rounded-xl">
                </div>
                <span class="text-[11px] uppercase tracking-[0.22em] font-semibold mb-1" style="color: var(--tpl-secondary);">Pengantin Wanita</span>
                <h3 class="tpl-heading text-2xl font-bold" style="color: var(--tpl-primary);">{{ $invitation->bride_full_name ?? $brideNick }}</h3>
                @if(!empty($invitation->bride_nickname))
                    <p class="text-xs text-[#5A6963]">({{ $invitation->bride_nickname }})</p>
                @endif
                <div class="mt-4 pt-4 border-t border-[#E6DEC8] w-full text-sm text-[#5A6963]">
                    <p>Putri dari Bapak <strong class="text-[#182621]">{{ $invitation->bride_father_name ?: '-' }}</strong></p>
                    <p>&amp; Ibu <strong class="text-[#182621]">{{ $invitation->bride_mother_name ?: '-' }}</strong></p>
                </div>
            </div>
        </div>
    </section>

    {{-- ACARA DENGAN KARTU DOUBLE GOLD BORDER --}}
    <section class="py-16 px-4 sm:px-6" style="background: color-mix(in srgb, var(--tpl-primary) 5%, #FDF8F0);">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-10">
                <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Save The Date</p>
                <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Akad Nikah &amp; Resepsi</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="palembang-double-border rounded-3xl p-7 text-center">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full flex items-center justify-center text-xl text-[#FDF8F0]" style="background-color: var(--tpl-accent);">💍</div>
                    <h3 class="tpl-heading text-2xl font-bold mb-3" style="color: var(--tpl-primary);">Akad Nikah</h3>
                    @if(!empty($invitation->akad_datetime))
                        @php $akad = \Carbon\Carbon::parse($invitation->akad_datetime); @endphp
                        <p class="font-semibold text-[#182621]">{{ $akad->translatedFormat('l, d F Y') }}</p>
                        <p class="text-sm font-semibold mt-1" style="color: var(--tpl-secondary);">Pukul {{ $akad->format('H:i') }} WIB - Selesai</p>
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
                            📍 Lihat Google Maps
                        </button>
                    @endif
                </div>

                <div class="palembang-double-border rounded-3xl p-7 text-center">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full flex items-center justify-center text-xl text-[#FDF8F0]" style="background-color: var(--tpl-primary);">✨</div>
                    <h3 class="tpl-heading text-2xl font-bold mb-3" style="color: var(--tpl-primary);">Resepsi Pernikahan</h3>
                    @if(!empty($invitation->reception_datetime))
                        @php $resepsi = \Carbon\Carbon::parse($invitation->reception_datetime); @endphp
                        <p class="font-semibold text-[#182621]">{{ $resepsi->translatedFormat('l, d F Y') }}</p>
                        <p class="text-sm font-semibold mt-1" style="color: var(--tpl-secondary);">Pukul {{ $resepsi->format('H:i') }} WIB - Selesai</p>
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
                            📍 Lihat Google Maps
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- CERITA CINTA --}}
    @if($stories->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 max-w-3xl mx-auto">
            <div class="text-center mb-10">
                <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Untaian Kisah</p>
                <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Cerita Cinta</h2>
            </div>
            <div class="space-y-4">
                @foreach($stories as $story)
                    <div class="palembang-double-border rounded-2xl p-6">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold text-[#FDF8F0] mb-2" style="background-color: var(--tpl-accent);">
                            {{ $story->period ?: ($story->story_date ? \Carbon\Carbon::parse($story->story_date)->translatedFormat('F Y') : 'Momen Kami') }}
                        </span>
                        <h3 class="tpl-heading text-xl font-bold" style="color: var(--tpl-primary);">{{ $story->title }}</h3>
                        @if(!empty($story->description))
                            <p class="text-sm text-[#5A6963] mt-1.5 leading-relaxed">{{ $story->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- GALERI --}}
    @if($galleries->isNotEmpty())
        <section class="py-16 px-4 sm:px-6" style="background: color-mix(in srgb, var(--tpl-primary) 5%, #FDF8F0);">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-10">
                    <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Galeri Momen</p>
                    <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Potret Kebahagiaan</h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                    @foreach($galleries as $photo)
                        <div class="palembang-double-border rounded-2xl overflow-hidden group">
                            <div class="aspect-[4/5] overflow-hidden">
                                <img src="{{ \App\Support\WeddingHelper::mediaUrl($photo->image_path, 'images/gallery-3.svg') }}"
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

    {{-- DOMPET DIGITAL --}}
    @if($wallets->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 max-w-4xl mx-auto text-center">
            <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Hadiah Pernikahan</p>
            <h2 class="tpl-heading text-3xl sm:text-4xl font-bold mb-2" style="color: var(--tpl-primary);">Dompet Digital</h2>
            <p class="text-sm text-[#5A6963] max-w-lg mx-auto mb-8">Doa restu Bapak/Ibu/Saudara/i sudah lebih dari cukup bagi kami. Apabila berkenan memberikan tanda kasih:</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach($wallets as $wallet)
                    <div class="palembang-double-border rounded-2xl p-6 text-left">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full text-xs font-bold text-[#FDF8F0]" style="background-color: var(--tpl-accent);">{{ $wallet->bank_name }}</span>
                            <span style="color: var(--tpl-secondary);">◆</span>
                        </div>
                        <p class="text-xl font-bold tracking-wider mt-4 text-[#182621]">{{ $wallet->account_number }}</p>
                        <p class="text-xs text-[#5A6963] mt-1">a.n. <strong class="text-[#182621]">{{ $wallet->account_name }}</strong></p>
                        <button type="button" onclick="copyWalletNumber(@json($wallet->account_number), @json($wallet->bank_name))"
                                class="mt-4 w-full py-2.5 rounded-xl text-xs font-semibold border transition hover:opacity-90"
                                style="border-color: var(--tpl-primary); color: var(--tpl-primary); background: #FDF8F0;">
                            Salin Nomor Rekening
                        </button>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- RSVP & UCAPAN --}}
    @include('templates.partials.rsvp-wishes-block')

    <footer class="py-12 px-4 text-center text-[#FDF8F0]" style="background: linear-gradient(180deg, var(--tpl-accent), var(--tpl-primary));">
        <p class="text-xs uppercase tracking-[0.25em] mb-2" style="color: var(--tpl-secondary);">Terima Kasih</p>
        <h3 class="tpl-heading text-3xl font-bold gold-gradient-text mb-2">{{ $groomNick }} &amp; {{ $brideNick }}</h3>
        <p class="text-xs text-[#FDF8F0]/80">Atas doa restu dan kehadiran Anda di hari bahagia kami.</p>
    </footer>
</main>

@include('templates.partials.invitation-core-scripts')
</body>
</html>
