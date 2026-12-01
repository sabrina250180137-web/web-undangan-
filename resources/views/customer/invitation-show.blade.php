@extends('layouts.app')

@section('title', 'Undangan Pernikahan')

@section('content')

<style>
    .wedding-page {
        background: #fff7f8;
        padding: 45px 15px;
        min-height: 100vh;
    }

    .wedding-card {
        max-width: 850px;
        margin: auto;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        text-align: center;
        box-shadow: 0 5px 25px rgba(90, 20, 40, .10);
    }

    .wedding-header {
        background: linear-gradient(135deg, #64152d, #a13b59);
        color: white;
        padding: 65px 20px;
    }

    .wedding-header h1 {
        font-family: Georgia, serif;
        font-size: 38px;
        margin-bottom: 15px;
    }

    .wedding-content {
        padding: 40px 25px;
    }

    .wedding-content h2 {
        color: #801d3b;
        font-family: Georgia, serif;
        margin-bottom: 15px;
    }

    .wedding-content p {
        color: #704b57;
        line-height: 1.8;
    }

    .wedding-section {
        padding: 30px 15px;
        border-bottom: 1px solid #f3dce3;
    }

    .wedding-button {
        display: inline-block;
        background: #801d3b;
        color: white;
        padding: 11px 25px;
        border-radius: 25px;
        text-decoration: none;
        margin-top: 12px;
    }

    .wedding-button:hover {
        background: #a13b59;
        color: white;
    }

    .wedding-footer {
        background: #64152d;
        color: white;
        padding: 25px;
    }
</style>

<div class="wedding-page">

    <div class="wedding-card">

        <div class="wedding-header">
            <p>The Wedding Of</p>

            <h1>
                {{ $invitation->groom_nickname ?: $invitation->groom_full_name }}
                &
                {{ $invitation->bride_nickname ?: $invitation->bride_full_name }}
            </h1>

            <p>Dengan penuh cinta, kami mengundang Anda</p>
        </div>

        <div class="wedding-content">

            <div class="wedding-section">
                <h2>Assalamu'alaikum Wr. Wb.</h2>

                <p>
                    Dengan memohon rahmat dan ridho Allah SWT,
                    kami bermaksud menyelenggarakan pernikahan putra-putri kami.
                    Merupakan suatu kehormatan bagi kami apabila
                    Bapak/Ibu/Saudara/i berkenan hadir.
                </p>
            </div>

            <div class="wedding-section">
                <h2>Mempelai Pria</h2>

                <h3>{{ $invitation->groom_full_name }}</h3>

                <p>
                    Putra dari
                    {{ $invitation->groom_father_name ?: '-' }}
                    dan
                    {{ $invitation->groom_mother_name ?: '-' }}
                </p>
            </div>

            <div class="wedding-section">
                <h2>&</h2>

                <h2>Mempelai Wanita</h2>

                <h3>{{ $invitation->bride_full_name }}</h3>

                <p>
                    Putri dari
                    {{ $invitation->bride_father_name ?: '-' }}
                    dan
                    {{ $invitation->bride_mother_name ?: '-' }}
                </p>
            </div>

            <div class="wedding-section">
                <h2>Akad Nikah</h2>

                @if($invitation->akad_datetime)
                    <p>
                        Tanggal:
                        {{ $invitation->akad_datetime->format('d-m-Y') }}
                    </p>

                    <p>
                        Waktu:
                        {{ $invitation->akad_datetime->format('H:i') }} WIB
                    </p>
                @endif

                <p>
                    Lokasi: {{ $invitation->akad_address ?: 'Belum diisi' }}
                </p>

                @if($invitation->akad_maps_url)
                    <a href="{{ $invitation->akad_maps_url }}"
                       target="_blank"
                       rel="noopener"
                       class="wedding-button">
                        Lihat Lokasi Akad
                    </a>
                @endif
            </div>

            <div class="wedding-section">
                <h2>Resepsi Pernikahan</h2>

                @if($invitation->reception_datetime)
                    <p>
                        Tanggal:
                        {{ $invitation->reception_datetime->format('d-m-Y') }}
                    </p>

                    <p>
                        Waktu:
                        {{ $invitation->reception_datetime->format('H:i') }} WIB
                    </p>
                @endif

                <p>
                    Lokasi:
                    {{ $invitation->reception_address ?: 'Belum diisi' }}
                </p>

                @if($invitation->reception_maps_url)
                    <a href="{{ $invitation->reception_maps_url }}"
                       target="_blank"
                       rel="noopener"
                       class="wedding-button">
                        Lihat Lokasi Resepsi
                    </a>
                @endif
            </div>

            @if($invitation->youtube_music_url)
                <div class="wedding-section">
                    <h2>Musik Pernikahan</h2>

                    <a href="{{ $invitation->youtube_music_url }}"
                       target="_blank"
                       rel="noopener"
                       class="wedding-button">
                        Dengarkan Musik
                    </a>
                </div>
            @endif

            <div class="wedding-section">
                <h2>Terima Kasih</h2>

                <p>
                    Merupakan kebahagiaan bagi kami atas kehadiran
                    dan doa restu yang diberikan.
                </p>
            </div>

        </div>

        <div class="wedding-footer">
            <p>Made with Love by OurWedding ♥</p>
        </div>

    </div>

</div>

@endsection
