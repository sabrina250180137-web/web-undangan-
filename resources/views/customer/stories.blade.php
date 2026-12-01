@extends('layouts.app')

@section('title', 'Love Story')

@section('content')
<div class="manage-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">OUR WEDDING</span>
            <h1>Love Story</h1>
            <p>Ceritakan perjalanan cinta kalian kepada para tamu.</p>
        </div>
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

    <div class="manage-card">
        <h2>+ Tambahkan Cerita</h2>

        <form action="{{ route('customer.invitations.stories.store', $invitation->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Judul Cerita</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Awal Pertemuan">

            <label>Tanggal Cerita</label>
            <input type="date" name="story_date" value="{{ old('story_date') }}">

            <label>Deskripsi Cerita</label>
            <textarea name="description" rows="4" placeholder="Tuliskan cerita perjalanan cinta kalian...">{{ old('description') }}</textarea>

            <label>Foto Cerita</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

            <button type="submit" class="btn-primary">Tambahkan Cerita</button>
        </form>
    </div>

    <h2 class="section-title">Cerita Perjalanan Cinta</h2>

    @forelse($stories as $story)
        <div class="manage-card">
            <div class="story-header">
                <div>
                    <h2>{{ $story->title }}</h2>
                    <small>{{ $story->story_date ? \Carbon\Carbon::parse($story->story_date)->format('d M Y') : 'Tanggal belum diatur' }}</small>
                </div>
            </div>

            @if($story->image)
                <img class="story-image" src="{{ asset('storage/'.$story->image) }}" alt="Foto cerita">
            @endif

            <p>{{ $story->description }}</p>

            <details>
                <summary>Edit Cerita</summary>
                <form action="{{ route('customer.invitations.stories.update', [$invitation->id, $story->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <label>Judul</label>
                    <input type="text" name="title" value="{{ $story->title }}" required>

                    <label>Tanggal</label>
                    <input type="date" name="story_date" value="{{ $story->story_date ? \Carbon\Carbon::parse($story->story_date)->format('Y-m-d') : '' }}">

                    <label>Deskripsi</label>
                    <textarea name="description" rows="4">{{ $story->description }}</textarea>

                    <label>Ganti Foto</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

                    <button class="btn-primary" type="submit">Simpan Perubahan</button>
                </form>
            </details>

            <form action="{{ route('customer.invitations.stories.destroy', [$invitation->id, $story->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus cerita ini?')">
                @csrf
                @method('DELETE')
                <button class="btn-delete" type="submit">Hapus Cerita</button>
            </form>
        </div>
    @empty
        <div class="empty-state">Belum ada cerita perjalanan cinta. Tambahkan cerita pertama kalian!</div>
    @endforelse
</div>
@endsection

@push('styles')
<style>
.manage-page{max-width:1000px;margin:auto;color:#56333e}
.page-heading h1{font:32px 'Playfair Display',serif;margin:8px 0}
.eyebrow{color:#b77b89;letter-spacing:3px;font-size:11px;font-weight:bold}
.page-heading p,.manage-card p{color:#98717c}
.manage-card{background:white;border:1px solid #f0dfe2;border-radius:18px;padding:24px;margin:18px 0;box-shadow:0 5px 20px #6c304010}
.manage-card h2,.section-title{font-family:'Playfair Display',serif}
.manage-card label{display:block;font-weight:600;margin:14px 0 7px}
.manage-card input,.manage-card textarea{width:100%;box-sizing:border-box;padding:12px;border:1px solid #ead6dc;border-radius:10px}
.btn-primary,.btn-delete{border:0;border-radius:9px;padding:11px 17px;margin-top:15px;cursor:pointer}
.btn-primary{background:#781f3c;color:white}
.btn-delete{background:#fde8e8;color:#a32b42}
.story-header{display:flex;justify-content:space-between}
.story-header small{color:#98717c}
.story-image{width:100%;max-height:280px;object-fit:cover;border-radius:13px;margin-top:15px}
details{margin-top:20px;padding-top:15px;border-top:1px solid #f0dfe2}
summary{cursor:pointer;color:#781f3c;font-weight:600}
.alert-success,.alert-error,.empty-state{padding:14px;border-radius:10px;margin:15px 0}
.alert-success{background:#e8f5ec;color:#27643a}
.alert-error{background:#fde8e8;color:#9c2525}
.empty-state{background:#fff5f6;color:#98717c}
</style>
@endpush
