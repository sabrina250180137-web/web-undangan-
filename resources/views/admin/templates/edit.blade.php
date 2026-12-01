@extends('layouts.app')

@section('title', 'Edit & Kustomisasi Template — Admin')
@section('page_title', 'Edit & Kustomisasi Template')

@section('content')
@php
    $custom = is_array($template->custom_settings) ? $template->custom_settings : [];
    $themeKey = $custom['theme'] ?? $template->resolveThemeKey();
@endphp
<div class="max-w-3xl mx-auto bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
    <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34] mb-1">Edit &amp; Kustomisasi Template</h2>
    <p class="text-xs text-[#5A6963] mb-5">Perubahan warna dan font akan langsung diterapkan pada undangan yang menggunakan template ini (hanya Admin yang memiliki akses ini).</p>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.templates.update', $template->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Nama Template *</label>
                <input type="text" name="name" value="{{ old('name', $template->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Basis Ornamen Adat</label>
                <select name="theme_key" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="minang" @selected($themeKey === 'minang')>Adat Minang (Rumah Gadang)</option>
                    <option value="jawa" @selected($themeKey === 'jawa')>Adat Jawa (Gunungan Wayang)</option>
                    <option value="palembang" @selected($themeKey === 'palembang')>Adat Palembang (Rumah Limas)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Warna Utama</label>
                <input type="color" name="primary_color" value="{{ old('primary_color', $template->primary_color) }}" class="w-full h-11 rounded-xl border border-[#E6DEC8] p-1">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Warna Sekunder / Emas</label>
                <input type="color" name="secondary_color" value="{{ old('secondary_color', $template->secondary_color) }}" class="w-full h-11 rounded-xl border border-[#E6DEC8] p-1">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Warna Latar (Background)</label>
                <input type="color" name="bg_color" value="{{ old('bg_color', $custom['bg_color'] ?? '#FAF7F2') }}" class="w-full h-11 rounded-xl border border-[#E6DEC8] p-1">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Warna Aksen</label>
                <input type="color" name="accent_color" value="{{ old('accent_color', $custom['accent_color'] ?? '#1A3C34') }}" class="w-full h-11 rounded-xl border border-[#E6DEC8] p-1">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Heading Font</label>
                <select name="heading_font" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="Playfair Display" @selected($template->heading_font === 'Playfair Display')>Playfair Display</option>
                    <option value="Cormorant Garamond" @selected($template->heading_font === 'Cormorant Garamond')>Cormorant Garamond</option>
                    <option value="Georgia" @selected($template->heading_font === 'Georgia')>Georgia</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Body Font</label>
                <select name="body_font" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="Plus Jakarta Sans" @selected($template->body_font === 'Plus Jakarta Sans')>Plus Jakarta Sans</option>
                    <option value="Inter" @selected($template->body_font === 'Inter')>Inter</option>
                    <option value="Lato" @selected($template->body_font === 'Lato')>Lato</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Link Demo</label>
                <input type="text" name="demo_url" value="{{ old('demo_url', $template->demo_url) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Urutan Tampilan</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $template->sort_order) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('description', $template->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Ganti Thumbnail (Opsional)</label>
            <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>

        <label class="flex items-center gap-2 text-xs">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->is_active))> Template aktif
        </label>

        <div class="flex justify-between pt-2">
            <a href="{{ route('admin.templates.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Kembali</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
