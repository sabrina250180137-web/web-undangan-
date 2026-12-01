<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa Tayang Berakhir — {{ $invitation->title ?? 'Undangan Digital' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#182621] flex items-center justify-center p-4" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="max-w-lg w-full bg-[#FFFDF9] border border-[#E6DEC8] rounded-3xl shadow-sm p-8 sm:p-10 text-center">
        <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-[#1A3C34] text-[#C5A059] flex items-center justify-center shadow-sm">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
            </svg>
        </div>

        <p class="text-xs uppercase tracking-[0.25em] text-[#C5A059] font-semibold mb-2">Pemberitahuan</p>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#1A3C34] mb-3" style="font-family: 'Playfair Display', serif;">
            Masa Tayang Undangan Telah Berakhir
        </h1>

        <p class="text-sm text-[#5A6963] leading-relaxed mb-5">
            Mohon maaf, masa tayang undangan pernikahan
            <strong class="text-[#182621]">{{ $invitation->title ?? (($invitation->groom_full_name ?? '') . ' & ' . ($invitation->bride_full_name ?? '')) }}</strong>
            selama 4 bulan telah berakhir.
        </p>

        <div class="rounded-2xl bg-[#FAF7F2] border border-[#E6DEC8] p-4 text-xs text-[#5A6963] mb-6 space-y-1">
            @if(!empty($invitation->expires_at))
                <p>Berakhir pada: <strong class="text-[#182621]">{{ \Carbon\Carbon::parse($invitation->expires_at)->translatedFormat('d F Y') }}</strong></p>
            @endif
            <p>Pemilik undangan dapat menghubungi Administrator untuk melakukan perpanjangan masa tayang.</p>
        </div>

        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-sm font-semibold transition">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>
