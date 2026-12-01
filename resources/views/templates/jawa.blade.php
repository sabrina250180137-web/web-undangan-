@php
    $defaultPrimary = '#4A2E1B';
    $defaultSecondary = '#C5A059';
    $defaultAccent = '#1A3C34';
    $defaultBg = '#FAF5EB';
    $defaultText = '#182621';
    $defaultHeadingFont = 'Cormorant Garamond';
    $defaultBodyFont = 'Plus Jakarta Sans';
    $defaultCoverAsset = 'images/jawa-cover.svg';
    extract(\App\Support\WeddingHelper::prepareTemplateVars(get_defined_vars()));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('templates.partials.invitation-core-head')
    <style>
        .jawa-kawung {
            background-image: url("data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='24' cy='24' r='10' fill='none' stroke='%23C5A059' stroke-opacity='0.14' stroke-width='1'/%3E%3Ccircle cx='0' cy='0' r='10' fill='none' stroke='%23C5A059' stroke-opacity='0.14' stroke-width='1'/%3E%3Ccircle cx='48' cy='0' r='10' fill='none' stroke='%23C5A059' stroke-opacity='0.14' stroke-width='1'/%3E%3Ccircle cx='0' cy='48' r='10' fill='none' stroke='%23C5A059' stroke-opacity='0.14' stroke-width='1'/%3E%3Ccircle cx='48' cy='48' r='10' fill='none' stroke='%23C5A059' stroke-opacity='0.14' stroke-width='1'/%3E%3C/svg%3E");
        }
        .jawa-arch-frame {
            border-radius: 140px 140px 20px 20px;
            border: 3px solid var(--tpl-secondary);
            padding: 6px;
            background: #FFFDF9;
        }
        .jawa-card {
            background: #FFFDF9;
            border: 1px solid color-mix(in srgb, var(--tpl-secondary) 50%, #E6DEC8);
            box-shadow: 0 8px 28px rgba(74, 46, 27, 0.06);
        }
    </style>
</head>
<body class="tpl-body cover-lock jawa-kawung">
@include('templates.partials.demo-back-button')

{{-- SAMPUL DEPAN (COVER) --}}
<section id="invitation-cover" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="background: radial-gradient(circle at center, var(--tpl-accent) 0%, #12241E 60%, #2B1A0E 100%);">
    <div class="relative max-w-lg w-full rounded-[32px] p-6 sm:p-10 text-center text-[#FAF5EB] border shadow-2xl my-auto"
         style="border-color: var(--tpl-secondary); background: rgba(26, 60, 52, 0.92);">

        @if($isDemoMode)
            <span class="inline-block mb-3 px-3 py-1 rounded-full text-[11px] font-semibold tracking-widest uppercase bg-[#FAF7F2]/15 text-[#FAF7F2] border border-white/20">
                Mode Demo · Keraton Mataram Heritage
            </span>
        @endif

        {{-- Gunungan Wayang Inline SVG --}}
        <div class="w-28 mx-auto mb-3 animate-float-slow">
            <svg viewBox="0 0 180 220" class="w-full h-auto" aria-hidden="true">
                <path d="M90,10 C138,70 166,126 170,185 C140,196 115,204 90,214 C65,204 40,196 10,185 C14,126 42,70 90,10 Z"
                      fill="#2B1A0E" fill-opacity="0.75" stroke="var(--tpl-secondary)" stroke-width="3"/>
                <path d="M90,34 L90,196 M58,136 Q90,106 122,136 M40,166 Q90,130 140,166"
                      fill="none" stroke="var(--tpl-secondary)" stroke-width="1.8"/>
                <circle cx="90" cy="92" r="14" fill="none" stroke="var(--tpl-secondary)" stroke-width="2"/>
            </svg>
        </div>

        <p class="text-[11px] uppercase tracking-[0.32em] mb-3" style="color: var(--tpl-secondary);">Pawiwahan Ageng</p>

        <div class="w-28 h-36 mx-auto mb-4 jawa-arch-frame shadow-lg overflow-hidden">
            <img src="{{ $coverImgUrl }}" alt="{{ $coupleTitle }}" class="w-full h-full object-cover rounded-t-[120px] rounded-b-xl">
        </div>

        <h1 class="tpl-heading text-4xl sm:text-5xl font-bold italic leading-tight text-[#FAF5EB]">
            {{ $groomNick }} <span class="not-italic" style="color: var(--tpl-secondary);">&amp;</span> {{ $brideNick }}
        </h1>

        @if(!empty($invitation->akad_datetime))
            <p class="text-xs tracking-widest uppercase mt-2 text-[#FAF5EB]/80">
                {{ \Carbon\Carbon::parse($invitation->akad_datetime)->translatedFormat('d F Y') }}
            </p>
        @endif

        @if(!empty($guestNameDisplay))
            <div class="mt-5 px-4 py-3 rounded-2xl bg-black/25 border border-[#C5A059]/45">
                <p class="text-[11px] uppercase tracking-wider text-[#FAF5EB]/75">Katur Dhumateng Bapak/Ibu/Saudara/i</p>
                <p class="tpl-heading text-xl font-semibold mt-0.5" style="color: var(--tpl-secondary);">{{ $guestNameDisplay }}</p>
            </div>
        @endif

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
            <button type="button" onclick="openInvitation()"
                    class="w-full sm:w-auto px-7 py-3 rounded-full font-semibold text-sm shadow-lg transition hover:scale-[1.02]"
                    style="background-color: var(--tpl-secondary); color: #182621;">
                ✉ Buka Undangan
            </button>
            @if(!empty($youtubeId))
                <button type="button" onclick="toggleBackgroundMusic()"
                        class="w-full sm:w-auto px-5 py-3 rounded-full text-xs font-semibold border text-[#FAF5EB] hover:bg-white/10 transition"
                        style="border-color: var(--tpl-secondary);">
                    ♪ Putar / Jeda Musik
                </button>
            @endif
        </div>
    </div>
</section>

{{-- KONTEN UTAMA --}}
<main id="invitation-main" class="hidden">

    {{-- HERO --}}
    <header class="py-16 sm:py-24 px-4 text-center text-[#FAF5EB]"
            style="background: linear-gradient(155deg, var(--tpl-accent) 0%, #122B25 55%, var(--tpl-primary) 100%);">
        <div class="max-w-3xl mx-auto">
            <div class="w-16 mx-auto mb-3">
                <svg viewBox="0 0 180 220" class="w-full h-auto" aria-hidden="true">
                    <path d="M90,10 C138,70 166,126 170,185 C140,196 115,204 90,214 C65,204 40,196 10,185 C14,126 42,70 90,10 Z"
                          fill="none" stroke="var(--tpl-secondary)" stroke-width="4"/>
                    <path d="M90,38 L90,192" stroke="var(--tpl-secondary)" stroke-width="2.5"/>
                </svg>
            </div>
            <p class="text-xs uppercase tracking-[0.32em] mb-2" style="color: var(--tpl-secondary);">The Wedding Of</p>
            <h2 class="tpl-heading text-5xl sm:text-6xl font-bold italic mb-4">{{ $groomNick }} &amp; {{ $brideNick }}</h2>
            <p class="text-sm sm:text-base text-[#FAF5EB]/85 max-w-xl mx-auto leading-relaxed">
                "Mugi Gusti Allah tansah paring berkah lan rahmat dhumateng palakrama punika, dadosa kulawarga ingkang sakinah, mawaddah, warahmah."
            </p>

            <div class="mt-8 grid grid-cols-4 gap-2.5 sm:gap-4 max-w-md mx-auto">
                @foreach([['cd-days', 'Hari'], ['cd-hours', 'Jam'], ['cd-minutes', 'Menit'], ['cd-seconds', 'Detik']] as [$id, $lbl])
                    <div class="rounded-2xl py-3 px-2 bg-black/25 border" style="border-color: color-mix(in srgb, var(--tpl-secondary) 55%, transparent);">
                        <div id="{{ $id }}" class="tpl-heading text-2xl sm:text-3xl font-bold" style="color: var(--tpl-secondary);">00</div>
                        <div class="text-[11px] uppercase tracking-wider text-[#FAF5EB]/80 mt-0.5">{{ $lbl }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </header>

    {{-- MEMPELAI --}}
    <section class="py-16 px-4 sm:px-6 max-w-4xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Assalamu'alaikum Warahmatullahi Wabarakatuh</p>
        <h2 class="tpl-heading text-3xl sm:text-4xl font-bold mb-3" style="color: var(--tpl-primary);">Mempelai Berbahagia</h2>
        <p class="text-sm text-[#5A6963] max-w-xl mx-auto mb-10">
            Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan putra-putri kami:
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="jawa-card rounded-3xl p-7 flex flex-col items-center">
                <div class="jawa-arch-frame w-44 h-56 mb-5 shadow-sm overflow-hidden">
                    <img src="{{ $groomPhotoUrl }}" alt="{{ $invitation->groom_full_name ?? 'Mempelai Pria' }}"
                         class="w-full h-full object-cover rounded-t-[120px] rounded-b-xl">
                </div>
                <span class="text-[11px] uppercase tracking-[0.22em] font-semibold mb-1" style="color: var(--tpl-secondary);">Putra Kakung</span>
                <h3 class="tpl-heading text-3xl font-bold" style="color: var(--tpl-primary);">{{ $invitation->groom_full_name ?? $groomNick }}</h3>
                @if(!empty($invitation->groom_nickname))
                    <p class="text-xs text-[#5A6963]">({{ $invitation->groom_nickname }})</p>
                @endif
                <div class="mt-4 pt-4 border-t border-[#E6DEC8] w-full text-sm text-[#5A6963]">
                    <p>Putra dari Bapak <strong class="text-[#182621]">{{ $invitation->groom_father_name ?: '-' }}</strong></p>
                    <p>&amp; Ibu <strong class="text-[#182621]">{{ $invitation->groom_mother_name ?: '-' }}</strong></p>
                </div>
            </div>

            <div class="jawa-card rounded-3xl p-7 flex flex-col items-center">
                <div class="jawa-arch-frame w-44 h-56 mb-5 shadow-sm overflow-hidden">
                    <img src="{{ $bridePhotoUrl }}" alt="{{ $invitation->bride_full_name ?? 'Mempelai Wanita' }}"
                         class="w-full h-full object-cover rounded-t-[120px] rounded-b-xl">
                </div>
                <span class="text-[11px] uppercase tracking-[0.22em] font-semibold mb-1" style="color: var(--tpl-secondary);">Putri Pinang</span>
                <h3 class="tpl-heading text-3xl font-bold" style="color: var(--tpl-primary);">{{ $invitation->bride_full_name ?? $brideNick }}</h3>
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

    {{-- DIVIDER GUNUNGAN KECIL --}}
    <div class="flex items-center justify-center gap-4 max-w-md mx-auto px-4">
        <div class="h-px flex-1" style="background-color: var(--tpl-secondary);"></div>
        <span class="text-xl" style="color: var(--tpl-secondary);">❖</span>
        <div class="h-px flex-1" style="background-color: var(--tpl-secondary);"></div>
    </div>

    {{-- AKAD & RESEPSI --}}
    <section class="py-16 px-4 sm:px-6 max-w-4xl mx-auto">
        <div class="text-center mb-10">
            <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Jadwal Prosesi</p>
            <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Akad Nikah &amp; Panggih / Resepsi</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="jawa-card rounded-3xl p-7 text-center">
                <span class="inline-block px-4 py-1 rounded-full text-xs font-semibold mb-3 text-[#FAF7F2]" style="background-color: var(--tpl-accent);">Akad Nikah</span>
                @if(!empty($invitation->akad_datetime))
                    @php $akad = \Carbon\Carbon::parse($invitation->akad_datetime); @endphp
                    <p class="tpl-heading text-2xl font-bold" style="color: var(--tpl-primary);">{{ $akad->translatedFormat('l, d F Y') }}</p>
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
                        📍 Petunjuk Lokasi
                    </button>
                @endif
            </div>

            <div class="jawa-card rounded-3xl p-7 text-center">
                <span class="inline-block px-4 py-1 rounded-full text-xs font-semibold mb-3 text-[#FAF7F2]" style="background-color: var(--tpl-primary);">Resepsi Pernikahan</span>
                @if(!empty($invitation->reception_datetime))
                    @php $resepsi = \Carbon\Carbon::parse($invitation->reception_datetime); @endphp
                    <p class="tpl-heading text-2xl font-bold" style="color: var(--tpl-primary);">{{ $resepsi->translatedFormat('l, d F Y') }}</p>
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
                        📍 Petunjuk Lokasi
                    </button>
                @endif
            </div>
        </div>
    </section>

    {{-- CERITA CINTA --}}
    @if($stories->isNotEmpty())
        <section class="py-16 px-4 sm:px-6" style="background: color-mix(in srgb, var(--tpl-accent) 5%, #FAF5EB);">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-10">
                    <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Jejak Langkah</p>
                    <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Cerita Cinta</h2>
                </div>
                <div class="space-y-4">
                    @foreach($stories as $story)
                        <div class="jawa-card rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="sm:w-40 shrink-0">
                                <span class="inline-block px-3 py-1 rounded-lg text-xs font-semibold text-[#FAF7F2]" style="background-color: var(--tpl-accent);">
                                    {{ $story->period ?: ($story->story_date ? \Carbon\Carbon::parse($story->story_date)->translatedFormat('F Y') : 'Kisah Kami') }}
                                </span>
                            </div>
                            <div class="flex-1">
                                <h3 class="tpl-heading text-xl font-bold" style="color: var(--tpl-primary);">{{ $story->title }}</h3>
                                @if(!empty($story->description))
                                    <p class="text-sm text-[#5A6963] mt-1 leading-relaxed">{{ $story->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- GALERI FOTO --}}
    @if($galleries->isNotEmpty())
        <section class="py-16 px-4 sm:px-6 max-w-5xl mx-auto">
            <div class="text-center mb-10">
                <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Dokumentasi</p>
                <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">Galeri Foto</h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach($galleries as $photo)
                    <div class="jawa-card rounded-2xl overflow-hidden group">
                        <div class="aspect-[4/5] overflow-hidden">
                            <img src="{{ \App\Support\WeddingHelper::mediaUrl($photo->image_path, 'images/gallery-2.svg') }}"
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
        </section>
    @endif

    {{-- DOMPET DIGITAL --}}
    @if($wallets->isNotEmpty())
        <section class="py-16 px-4 sm:px-6" style="background: color-mix(in srgb, var(--tpl-accent) 5%, #FAF5EB);">
            <div class="max-w-4xl mx-auto text-center">
                <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Tali Asih</p>
                <h2 class="tpl-heading text-3xl sm:text-4xl font-bold mb-2" style="color: var(--tpl-primary);">Dompet Digital</h2>
                <p class="text-sm text-[#5A6963] max-w-lg mx-auto mb-8">Tanpa mengurangi rasa hormat, bagi keluarga dan sahabat yang hendak mengirimkan tanda kasih:</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach($wallets as $wallet)
                        <div class="jawa-card rounded-2xl p-6 text-left">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-lg text-xs font-bold text-[#FAF7F2]" style="background-color: var(--tpl-accent);">{{ $wallet->bank_name }}</span>
                                <span style="color: var(--tpl-secondary);">❦</span>
                            </div>
                            <p class="text-xl font-bold tracking-wider mt-4 text-[#182621]">{{ $wallet->account_number }}</p>
                            <p class="text-xs text-[#5A6963] mt-1">a.n. <strong class="text-[#182621]">{{ $wallet->account_name }}</strong></p>
                            <button type="button" onclick="copyWalletNumber(@json($wallet->account_number), @json($wallet->bank_name))"
                                    class="mt-4 w-full py-2.5 rounded-xl text-xs font-semibold border transition hover:bg-[#FAF5EB]"
                                    style="border-color: var(--tpl-primary); color: var(--tpl-primary);">
                                Salin Nomor Rekening
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- RSVP & UCAPAN --}}
    @include('templates.partials.rsvp-wishes-block')

    <footer class="py-12 px-4 text-center text-[#FAF5EB]" style="background: linear-gradient(180deg, var(--tpl-accent), var(--tpl-primary));">
        <p class="text-xs uppercase tracking-[0.25em] mb-2" style="color: var(--tpl-secondary);">Matur Nuwun</p>
        <h3 class="tpl-heading text-3xl font-bold italic mb-2">{{ $groomNick }} &amp; {{ $brideNick }}</h3>
        <p class="text-xs text-[#FAF5EB]/80">Atas rawuh lan donga pangestu panjenengan sedaya, kula aturaken agunging panuwun.</p>
    </footer>
</main>

@include('templates.partials.invitation-core-scripts')
</body>
</html>
