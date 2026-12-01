@extends('layouts.app')

@section('title', $isEdit ? 'Edit Katalog — Admin' : 'Tambah Katalog — Admin')
@section('page_title', $isEdit ? 'Edit Item Katalog' : 'Tambah Item Katalog')

@section('content')
<div class="max-w-3xl mx-auto bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
    <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34] mb-4">{{ $isEdit ? 'Edit Katalog' : 'Tambah Katalog Baru' }}</h2>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $isEdit ? route('admin.catalogs.update', $catalog->id) : route('admin.catalogs.store') }}" class="space-y-4">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Judul Katalog *</label>
                <input type="text" name="title" value="{{ old('title', $catalog->title) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Hubungkan Template</label>
                <select name="template_id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="">-- Pilih Template --</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}" @selected(old('template_id', $catalog->template_id) == $template->id)>{{ $template->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">URL Demo</label>
                <input type="text" name="demo_url" value="{{ old('demo_url', $catalog->demo_url) }}" placeholder="/demo/ranah-minang-royal" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Urutan Tampilan *</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $catalog->sort_order ?? 0) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Gambar Katalog</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('description', $catalog->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-xs">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $catalog->exists ? $catalog->is_active : true))> Aktif ditampilkan di katalog publik
        </label>

        <div class="flex justify-between pt-2">
            <a href="{{ route('admin.catalogs.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Kembali</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Simpan Katalog</button>
        </div>
    </form>
</div>
@endsection
