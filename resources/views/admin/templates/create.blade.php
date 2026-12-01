@extends('layouts.app')

@section('title', 'Tambah Template — Admin')
@section('page_title', 'Tambah Template Baru')

@section('content')
<div class="max-w-3xl mx-auto bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
    <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34] mb-4">Tambah Template Undangan</h2>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Nama Template *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Basis Ornamen Adat</label>
                <select name="theme_key" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="minang">Adat Minang (Rumah Gadang)</option>
                    <option value="jawa" selected>Adat Jawa (Gunungan Wayang)</option>
                    <option value="palembang">Adat Palembang (Rumah Limas)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Warna Utama *</label>
                <input type="color" name="primary_color" value="{{ old('primary_color', '#1A3C34') }}" class="w-full h-11 rounded-xl border border-[#E6DEC8] p-1">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Warna Sekunder / Emas *</label>
                <input type="color" name="secondary_color" value="{{ old('secondary_color', '#C5A059') }}" class="w-full h-11 rounded-xl border border-[#E6DEC8] p-1">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Heading Font</label>
                <select name="heading_font" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="Playfair Display">Playfair Display</option>
                    <option value="Cormorant Garamond">Cormorant Garamond</option>
                    <option value="Georgia">Georgia</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Body Font</label>
                <select name="body_font" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="Plus Jakarta Sans">Plus Jakarta Sans</option>
                    <option value="Inter">Inter</option>
                    <option value="Lato">Lato</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Link Demo (Opsional)</label>
                <input type="text" name="demo_url" value="{{ old('demo_url') }}" placeholder="/demo/nama-template" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Urutan Tampilan</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', 0) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Thumbnail Template</label>
            <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>

        <label class="flex items-center gap-2 text-xs">
            <input type="checkbox" name="is_active" value="1" checked> Aktifkan template agar dapat dipilih customer
        </label>

        <div class="flex justify-between pt-2">
            <a href="{{ route('admin.templates.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Simpan Template</button>
        </div>
    </form>
</div>
@endsection
