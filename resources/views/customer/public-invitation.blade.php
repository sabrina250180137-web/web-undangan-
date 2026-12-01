<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invitation->title }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Georgia, 'Times New Roman', serif;
            background: #fff7f8;
            color: #633d49;
            text-align: center;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #fce4ec, #fff7f8, #e8f3e8);
        }

        .photo {
            width: 230px;
            height: 280px;
            object-fit: cover;
            border-radius: 120px 120px 15px 15px;
            margin: 25px 0;
            border: 5px solid white;
            box-shadow: 0 8px 25px rgba(0,0,0,.12);
        }

        .eyebrow {
            letter-spacing: 4px;
            font-size: 12px;
            text-transform: uppercase;
        }

        h1 {
            font-size: clamp(32px, 7vw, 55px);
            margin: 20px 0;
            color: #914f67;
            font-weight: normal;
        }

        .names {
            font-size: 24px;
            line-height: 1.8;
            margin: 15px 0;
        }

        .section {
            padding: 65px 20px;
            max-width: 800px;
            margin: auto;
        }

        .section h2 {
            color: #914f67;
            font-size: 30px;
            margin-bottom: 25px;
            font-weight: normal;
        }

        .info {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin: 15px 0;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
            line-height: 1.8;
        }

        .info h3 {
            color: #914f67;
            margin-bottom: 10px;
        }

        .footer {
            background: #f3dce4;
            padding: 30px 15px;
            line-height: 1.8;
        }

        a {
            color: #914f67;
        }
    </style>
</head>
<body>

    <section class="hero">
        <p class="eyebrow">The Wedding Of</p>

        @if($invitation->couple_photo)
            <img
                class="photo"
                src="{{ asset('storage/' . $invitation->couple_photo) }}"
                alt="Foto pasangan"
            >
        @elseif($invitation->thumbnail_path)
            <img
                class="photo"
                src="{{ asset('storage/' . $invitation->thumbnail_path) }}"
                alt="Foto undangan"
            >
        @endif

        <h1>{{ $invitation->title }}</h1>

        <div class="names">
            {{ $invitation->groom_full_name }}
            <br>
            &
            <br>
            {{ $invitation->bride_full_name }}
        </div>

        <p>Dengan penuh kebahagiaan, kami mengundang Anda.</p>
    </section>

    <section class="section">
        <h2>Assalamu'alaikum</h2>
        <p>
            Dengan memohon rahmat dan ridho Allah SWT,
            kami bermaksud menyelenggarakan pernikahan kami.
            Merupakan suatu kehormatan bagi kami apabila
            Bapak/Ibu/Saudara/i berkenan hadir.
        </p>
    </section>

    <section class="section">
        <h2>Mempelai</h2>

        <div class="info">
            <h3>{{ $invitation->groom_full_name }}</h3>
            @if($invitation->groom_nickname)
                <p>{{ $invitation->groom_nickname }}</p>
            @endif
            @if($invitation->groom_father_name)
                <p>Putra dari {{ $invitation->groom_father_name }}</p>
            @endif
            @if($invitation->groom_mother_name)
                <p>dan {{ $invitation->groom_mother_name }}</p>
            @endif
        </div>

        <div class="info">
            <h3>{{ $invitation->bride_full_name }}</h3>
            @if($invitation->bride_nickname)
                <p>{{ $invitation->bride_nickname }}</p>
            @endif
            @if($invitation->bride_father_name)
                <p>Putri dari {{ $invitation->bride_father_name }}</p>
            @endif
            @if($invitation->bride_mother_name)
                <p>dan {{ $invitation->bride_mother_name }}</p>
            @endif
        </div>
    </section>

    <section class="section">
        <h2>Waktu dan Tempat</h2>

        @if($invitation->akad_datetime || $invitation->akad_address)
            <div class="info">
                <h3>Akad Nikah</h3>

                @if($invitation->akad_datetime)
                    <p>{{ \Carbon\Carbon::parse($invitation->akad_datetime)->translatedFormat('l, d F Y - H:i') }}</p>
                @endif

                @if($invitation->akad_address)
                    <p>{{ $invitation->akad_address }}</p>
                @endif

                @if($invitation->akad_maps_url)
                    <p><a href="{{ $invitation->akad_maps_url }}" target="_blank">Lihat Lokasi</a></p>
                @endif
            </div>
        @endif

        @if($invitation->reception_datetime || $invitation->reception_address)
            <div class="info">
                <h3>Resepsi</h3>

                @if($invitation->reception_datetime)
                    <p>{{ \Carbon\Carbon::parse($invitation->reception_datetime)->translatedFormat('l, d F Y - H:i') }}</p>
                @endif

                @if($invitation->reception_address)
                    <p>{{ $invitation->reception_address }}</p>
                @endif

                @if($invitation->reception_maps_url)
                    <p><a href="{{ $invitation->reception_maps_url }}" target="_blank">Lihat Lokasi</a></p>
                @endif
            </div>
        @endif
    </section>

    <footer class="footer">
        <p>Merupakan suatu kebahagiaan bagi kami atas kehadiran dan doa restu Anda.</p>
        <p>{{ $invitation->groom_full_name }} & {{ $invitation->bride_full_name }}</p>
        <p>Terima kasih ❤️</p>
    </footer>

</body>
</html>
