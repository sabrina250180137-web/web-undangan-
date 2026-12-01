@extends('layouts.app')

@section('title', 'Musik Undangan')

@section('content')
<div class="manage-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">OUR WEDDING</span>
            <h1>Musik Undangan</h1>
            <p>Tambahkan musik untuk membuat undangan lebih berkesan.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="manage-card">
        <div class="music-icon">♫</div>
        <h2>Musik Pernikahan</h2>
        <p>Masukkan URL video YouTube yang ingin dijadikan musik undangan.</p>

        <form action="{{ route('customer.invitations.music.update', $invitation->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Link Musik YouTube</label>
            <input type="url" name="youtube_music_url"
                value="{{ old('youtube_music_url', $invitation->youtube_music_url) }}"
                placeholder="https://www.youtube.com/watch?v=...">

            <button type="submit" class="btn-primary">Simpan Musik</button>
        </form>

        @if($invitation->youtube_music_url)
            <div class="music-preview">
                <strong>Musik saat ini:</strong>
                <a href="{{ $invitation->youtube_music_url }}" target="_blank" rel="noopener">
                    Buka musik di YouTube ↗
                </a>
            </div>
        @else
            <div class="empty-state">Belum ada musik yang ditambahkan.</div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.manage-page{max-width:950px;margin:auto;color:#56333e}
.page-heading{margin-bottom:25px}
.eyebrow{color:#b77b89;letter-spacing:3px;font-size:11px;font-weight:bold}
.page-heading h1{font-family:'Playfair Display',serif;font-size:32px;margin:8px 0}
.page-heading p,.manage-card p{color:#98717c}
.manage-card{background:white;border:1px solid #f0dfe2;border-radius:20px;padding:30px;box-shadow:0 5px 20px #6c304010}
.manage-card h2{font-family:'Playfair Display',serif}
.music-icon{width:65px;height:65px;border-radius:50%;background:#f8e6eb;color:#781f3c;display:grid;place-items:center;font-size:35px}
.manage-card label{display:block;font-weight:600;margin:20px 0 8px}
.manage-card input{width:100%;padding:13px;border:1px solid #ead6dc;border-radius:10px;box-sizing:border-box}
.btn-primary{background:#781f3c;color:white;padding:12px 20px;border:0;border-radius:10px;margin-top:15px;cursor:pointer}
.music-preview,.empty-state{margin-top:25px;padding:15px;background:#fff6f7;border-radius:12px}
.music-preview a{display:block;color:#781f3c;margin-top:8px;overflow-wrap:anywhere}
.alert-success{background:#e8f5ec;color:#27643a;padding:13px;border-radius:10px;margin-bottom:18px}
.alert-error{background:#fde8e8;color:#9c2525;padding:13px;border-radius:10px;margin-bottom:18px}
</style>
@endpush
