@extends('layouts.app')

@section('title', 'Buat Undangan Atas Nama Customer — Admin')
@section('page_title', 'Buat Undangan Atas Nama Customer')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 flex items-center justify-between">
        <div>
            <h2 class="font-serif-display text-2xl font-bold">Buat Undangan Atas Nama Customer</h2>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">Sistem otomatis membuat link undangan dan link Portal Generate Tamu ber-token unik tanpa login.</p>
        </div>
        <a href="{{ route('admin.invitations.index') }}" class="px-4 py-2 rounded-xl bg-white/15 text-xs font-semibold">← Kembali</a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.invitations.store') }}" method="POST" enctype="multipart/form-data" class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-5">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Pilih Customer Pemilik *</label>
                <select name="user_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected(old('user_id') == $c->id)>{{ $c->name }} ({{ $c->email }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Pilih Template *</label>
                <select name="template_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    @foreach($templates as $t)
                        <option value="{{ $t->id }}" @selected(old('template_id') == $t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Judul Undangan *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Pernikahan Budi & Ani" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Foto Thumbnail Sampul *</label>
                <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" required class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-3 border-t border-[#E6DEC8]">
            <div class="space-y-2.5">
                <h3 class="font-semibold text-sm text-[#1A3C34]">Mempelai Pria</h3>
                <input type="text" name="groom_full_name" value="{{ old('groom_full_name') }}" required placeholder="Nama Lengkap *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <input type="text" name="groom_nickname" value="{{ old('groom_nickname') }}" required placeholder="Nama Panggilan *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <input type="text" name="groom_father_name" value="{{ old('groom_father_name') }}" required placeholder="Nama Ayah *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <input type="text" name="groom_mother_name" value="{{ old('groom_mother_name') }}" required placeholder="Nama Ibu *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div class="space-y-2.5">
                <h3 class="font-semibold text-sm text-[#1A3C34]">Mempelai Wanita</h3>
                <input type="text" name="bride_full_name" value="{{ old('bride_full_name') }}" required placeholder="Nama Lengkap *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <input type="text" name="bride_nickname" value="{{ old('bride_nickname') }}" required placeholder="Nama Panggilan *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <input type="text" name="bride_father_name" value="{{ old('bride_father_name') }}" required placeholder="Nama Ayah *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <input type="text" name="bride_mother_name" value="{{ old('bride_mother_name') }}" required placeholder="Nama Ibu *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-3 border-t border-[#E6DEC8]">
            <div class="space-y-2.5">
                <h3 class="font-semibold text-sm text-[#1A3C34]">Akad Nikah</h3>
                <input type="datetime-local" name="akad_datetime" value="{{ old('akad_datetime') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <textarea name="akad_address" rows="2" required placeholder="Alamat Akad *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('akad_address') }}</textarea>
                <input type="url" name="akad_maps_url" value="{{ old('akad_maps_url') }}" required placeholder="Link Google Maps Akad *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div class="space-y-2.5">
                <h3 class="font-semibold text-sm text-[#1A3C34]">Resepsi</h3>
                <input type="datetime-local" name="reception_datetime" value="{{ old('reception_datetime') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <textarea name="reception_address" rows="2" required placeholder="Alamat Resepsi *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('reception_address') }}</textarea>
                <input type="url" name="reception_maps_url" value="{{ old('reception_maps_url') }}" required placeholder="Link Google Maps Resepsi *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Link Musik YouTube (Opsional)</label>
            <input type="url" name="youtube_music_url" value="{{ old('youtube_music_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.invitations.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold">Simpan &amp; Buat Token Tamu</button>
        </div>
    </form>
</div>
@endsection
