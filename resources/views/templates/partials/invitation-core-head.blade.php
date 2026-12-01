@php
    $tpl = $invitation->template ?? $template ?? null;
    $custom = is_array($tpl?->custom_settings) ? $tpl->custom_settings : [];
    $primaryColor = $tpl?->primary_color ?: ($defaultPrimary ?? '#1A3C34');
    $secondaryColor = $tpl?->secondary_color ?: ($defaultSecondary ?? '#C5A059');
    $accentColor = $custom['accent_color'] ?? ($defaultAccent ?? '#1A3C34');
    $bgColor = $custom['bg_color'] ?? ($defaultBg ?? '#FAF7F2');
    $textColor = $custom['text_color'] ?? ($defaultText ?? '#182621');
    $headingFont = $tpl?->heading_font ?: ($defaultHeadingFont ?? 'Playfair Display');
    $bodyFont = $tpl?->body_font ?: ($defaultBodyFont ?? 'Plus Jakarta Sans');

    $groomNick = $invitation->groom_nickname ?: ($invitation->groom_full_name ?? 'Mempelai Pria');
    $brideNick = $invitation->bride_nickname ?: ($invitation->bride_full_name ?? 'Mempelai Wanita');
    $coupleTitle = $invitation->title ?: ($groomNick . ' & ' . $brideNick);

    $coverImgUrl = \App\Support\WeddingHelper::mediaUrl($invitation->thumbnail_path ?? null, $defaultCoverAsset ?? 'images/default-cover.svg');
    $groomPhotoUrl = !empty($invitation->groom_photo)
        ? \App\Support\WeddingHelper::mediaUrl($invitation->groom_photo, 'images/default-groom.svg')
        : (!empty($invitation->couple_photo) ? \App\Support\WeddingHelper::mediaUrl($invitation->couple_photo, 'images/default-groom.svg') : \App\Support\WeddingHelper::mediaUrl(null, 'images/default-groom.svg'));
    $bridePhotoUrl = !empty($invitation->bride_photo)
        ? \App\Support\WeddingHelper::mediaUrl($invitation->bride_photo, 'images/default-bride.svg')
        : (!empty($invitation->couple_photo) ? \App\Support\WeddingHelper::mediaUrl($invitation->couple_photo, 'images/default-bride.svg') : \App\Support\WeddingHelper::mediaUrl(null, 'images/default-bride.svg'));

    $youtubeId = \App\Support\WeddingHelper::extractYoutubeId($invitation->youtube_music_url ?? null);

    $eventDateTarget = $invitation->akad_datetime ?? $invitation->reception_datetime ?? now()->addDays(30);
    $countdownIso = \Carbon\Carbon::parse($eventDateTarget)->toIso8601String();

    $galleries = collect($invitation->galleries ?? [])->where('is_active', true)->take(10);
    $stories = collect($invitation->stories ?? [])->sortBy('sort_order');
    $wallets = collect($invitation->wallets ?? [])->where('is_active', true)->sortBy('sort_order');
    $wishes = collect($visibleWishes ?? ($invitation->wishes ?? []))->where('is_visible', true)->sortByDesc('id');

    $isDemoMode = $isDemo ?? false;
    $guestObj = $guest ?? null;
    $guestNameDisplay = $guestObj?->name ?? ($guestName ?? null);
    $existingPersonalWish = $existingPersonalWish ?? null;
    $existingPersonalRsvp = $existingPersonalRsvp ?? null;

    $ogDesc = "Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Anda ke pernikahan {$groomNick} & {$brideNick}.";
@endphp

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $coupleTitle }} — Undangan Pernikahan Digital</title>
<meta name="description" content="{{ $ogDesc }}">
<meta property="og:type" content="website">
<meta property="og:title" content="Undangan Pernikahan {{ $coupleTitle }}">
<meta property="og:description" content="{{ $ogDesc }}">
<meta property="og:image" content="{{ $coverImgUrl }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary_large_image">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    @keyframes pageFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .tpl-body {
        animation: pageFadeIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    :root {
        --tpl-primary: {{ $primaryColor }};
        --tpl-secondary: {{ $secondaryColor }};
        --tpl-accent: {{ $accentColor }};
        --tpl-bg: {{ $bgColor }};
        --tpl-text: {{ $textColor }};
        --tpl-heading-font: '{{ $headingFont }}', 'Playfair Display', Georgia, serif;
        --tpl-body-font: '{{ $bodyFont }}', 'Plus Jakarta Sans', system-ui, sans-serif;
    }
    html { scroll-behavior: smooth; }
    body.tpl-body {
        background-color: var(--tpl-bg);
        color: var(--tpl-text);
        font-family: var(--tpl-body-font);
        overflow-x: hidden;
    }
    .tpl-heading {
        font-family: var(--tpl-heading-font);
    }
    .tpl-primary-bg { background-color: var(--tpl-primary); }
    .tpl-primary-text { color: var(--tpl-primary); }
    .tpl-secondary-text { color: var(--tpl-secondary); }
    .tpl-secondary-border { border-color: var(--tpl-secondary); }
    .tpl-btn-primary {
        background-color: var(--tpl-primary);
        color: #FAF7F2;
        transition: all .25s ease;
    }
    .tpl-btn-primary:hover {
        filter: brightness(0.9);
        transform: translateY(-1px);
    }
    .cover-lock { overflow: hidden; height: 100vh; }
    @keyframes floatSlow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }
    .animate-float-slow { animation: floatSlow 4s ease-in-out infinite; }
</style>
