@extends('layouts.app')

@section('title', 'Detail Acara')

@section('content')
<div class="manage-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">OUR WEDDING</span>
            <h1>Detail Acara</h1>
            <p>Atur informasi akad dan resepsi pernikahanmu.</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="btn-light">← Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('customer.invitations.events.update', $invitation->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="manage-card">
            <h2>💍 Acara Akad Nikah</h2>

            <label>Tanggal dan Waktu Akad</label>
            <input type="datetime-local" name="akad_datetime"
                value="{{ old('akad_datetime', $invitation->akad_datetime ? \Carbon\Carbon::parse($invitation->akad_datetime)->format('Y-m-d\TH:i') : '') }}">

            <label>Alamat Akad</label>
            <textarea name="akad_address" rows="3">{{ old('akad_address', $invitation->akad_address) }}</textarea>

            <label>Link Google Maps Akad</label>
            <input type="url" name="akad_maps_url"
                value="{{ old('akad_maps_url', $invitation->akad_maps_url) }}"
                placeholder="https://maps.google.com/...">
        </div>

        <div class="manage-card">
            <h2>🌹 Acara Resepsi</h2>

            <label>Tanggal dan Waktu Resepsi</label>
            <input type="datetime-local" name="reception_datetime"
                value="{{ old('reception_datetime', $invitation->reception_datetime ? \Carbon\Carbon::parse($invitation->reception_datetime)->format('Y-m-d\TH:i') : '') }}">

            <label>Alamat Resepsi</label>
            <textarea name="reception_address" rows="3">{{ old('reception_address', $invitation->reception_address) }}</textarea>

            <label>Link Google Maps Resepsi</label>
            <input type="url" name="reception_maps_url"
                value="{{ old('reception_maps_url', $invitation->reception_maps_url) }}"
                placeholder="https://maps.google.com/...">
        </div>

        <button type="submit" class="btn-primary">Simpan Detail Acara</button>
    </form>
</div>
@endsection

@push('styles')
<style>
.manage-page{max-width:1000px;margin:auto;color:#56333e}
.page-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;gap:15px}
.eyebrow{color:#b77b89;letter-spacing:3px;font-size:11px;font-weight:bold}
.page-heading h1{font-family:'Playfair Display',serif;font-size:32px;margin:8px 0}
.page-heading p{color:#98717c;margin:0}
.manage-card{background:#fff;border:1px solid #f0dfe2;border-radius:18px;padding:25px;margin-bottom:20px;box-shadow:0 5px 20px #6c304010}
.manage-card h2{font-family:'Playfair Display',serif;margin:0 0 20px}
.manage-card label{display:block;font-weight:600;margin:15px 0 7px}
.manage-card input,.manage-card textarea{width:100%;padding:12px;border:1px solid #ead6dc;border-radius:10px;background:#fffafa;box-sizing:border-box;font:inherit}
.btn-primary,.btn-light{display:inline-block;border:0;border-radius:10px;padding:12px 20px;text-decoration:none;cursor:pointer;font-weight:600}
.btn-primary{background:#781f3c;color:white}
.btn-light{background:#f4e5e8;color:#781f3c}
.alert-success,.alert-error{padding:13px;border-radius:10px;margin-bottom:18px}
.alert-success{background:#e8f5ec;color:#27643a}
.alert-error{background:#fde8e8;color:#9c2525}
@media(max-width:600px){.page-heading{align-items:flex-start;flex-direction:column}.page-heading h1{font-size:26px}}
</style>
@endpush
