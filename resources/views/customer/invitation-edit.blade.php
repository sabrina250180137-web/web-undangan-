@extends('layouts.app')

@section('title', 'Edit Undangan — ' . $invitation->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold">Edit Undangan</h1>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">Perbarui detail undangan Anda. Slug URL bersifat permanen dan tidak dapat diubah.</p>
        </div>
        <a href="{{ route('customer.invitations.detail', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-white/10 text-xs font-semibold text-[#FAF7F2] hover:bg-white/20 text-center">← Detail Undangan</a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('customer.invitations.update', $invitation->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- 1. Informasi & Template (Slug Readonly, hanya Template Aktif tanpa ubah warna/font) --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">1. Informasi Undangan &amp; Template</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold mb-1">Judul Undangan *</label>
                    <input type="text" name="title" value="{{ old('title', $invitation->title) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Slug URL (Permanen / Tidak Dapat Diubah)</label>
                    <input type="text" name="slug" value="{{ $invitation->slug }}" readonly
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-gray-100 text-[#5A6963] text-sm cursor-not-allowed">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">Pilih Template Aktif *</label>
                <select name="template_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    @foreach($templates as $tpl)
                        <option value="{{ $tpl->id }}" @selected(old('template_id', $invitation->template_id) == $tpl->id)>{{ $tpl->name }}</option>
                    @endforeach
                </select>
                <p class="text-[11px] text-[#5A6963] mt-1">Warna &amp; font template dikelola oleh Administrator.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">Ganti Foto Thumbnail Sampul (Opsional)</label>
                <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="w-full px-3.5 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        {{-- 2. Data Kedua Mempelai --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">2. Data Kedua Mempelai &amp; Orang Tua</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3 p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8]">
                    <h3 class="font-semibold text-sm text-[#1A3C34]">Mempelai Pria</h3>
                    <input type="text" name="groom_full_name" value="{{ old('groom_full_name', $invitation->groom_full_name) }}" required placeholder="Nama Lengkap *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    <input type="text" name="groom_nickname" value="{{ old('groom_nickname', $invitation->groom_nickname) }}" required placeholder="Nama Panggilan *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    <input type="text" name="groom_father_name" value="{{ old('groom_father_name', $invitation->groom_father_name) }}" required placeholder="Nama Ayah *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    <input type="text" name="groom_mother_name" value="{{ old('groom_mother_name', $invitation->groom_mother_name) }}" required placeholder="Nama Ibu *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Foto Mempelai Pria (Opsional)</label>
                        <input type="file" name="groom_photo" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                    </div>
                </div>
                <div class="space-y-3 p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8]">
                    <h3 class="font-semibold text-sm text-[#1A3C34]">Mempelai Wanita</h3>
                    <input type="text" name="bride_full_name" value="{{ old('bride_full_name', $invitation->bride_full_name) }}" required placeholder="Nama Lengkap *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    <input type="text" name="bride_nickname" value="{{ old('bride_nickname', $invitation->bride_nickname) }}" required placeholder="Nama Panggilan *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    <input type="text" name="bride_father_name" value="{{ old('bride_father_name', $invitation->bride_father_name) }}" required placeholder="Nama Ayah *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    <input type="text" name="bride_mother_name" value="{{ old('bride_mother_name', $invitation->bride_mother_name) }}" required placeholder="Nama Ibu *" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Foto Mempelai Wanita (Opsional)</label>
                        <input type="file" name="bride_photo" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Akad & Resepsi --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">3. Jadwal Akad &amp; Resepsi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <h3 class="font-semibold text-sm text-[#1A3C34]">Akad Nikah *</h3>
                    <input type="datetime-local" name="akad_datetime" value="{{ old('akad_datetime', $invitation->akad_datetime ? $invitation->akad_datetime->format('Y-m-d\TH:i') : '') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <textarea name="akad_address" rows="2" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('akad_address', $invitation->akad_address) }}</textarea>
                    <input type="url" name="akad_maps_url" value="{{ old('akad_maps_url', $invitation->akad_maps_url) }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                </div>
                <div class="space-y-3">
                    <h3 class="font-semibold text-sm text-[#1A3C34]">Resepsi *</h3>
                    <input type="datetime-local" name="reception_datetime" value="{{ old('reception_datetime', $invitation->reception_datetime ? $invitation->reception_datetime->format('Y-m-d\TH:i') : '') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <textarea name="reception_address" rows="2" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('reception_address', $invitation->reception_address) }}</textarea>
                    <input type="url" name="reception_maps_url" value="{{ old('reception_maps_url', $invitation->reception_maps_url) }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                </div>
            </div>
        </div>

        {{-- 4. Galeri (Max 10) & Musik --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-[#E6DEC8] pb-2">
                <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">4. Galeri Foto ({{ $invitation->galleries->count() }}/10) &amp; Musik</h2>
                <a href="{{ route('customer.invitations.gallery', $invitation->id) }}" class="text-xs font-semibold text-[#2D5A4C] hover:underline">Kelola / Hapus Foto Galeri →</a>
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">Tambah Foto Galeri (Total maksimal 10 foto)</label>
                <input type="file" name="galleries[]" id="editGalleryInput" accept="image/jpeg,image/png,image/webp" multiple class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">Link Musik Latar YouTube (Opsional)</label>
                <input type="url" name="youtube_music_url" value="{{ old('youtube_music_url', $invitation->youtube_music_url) }}" placeholder="https://www.youtube.com/watch?v=..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        {{-- 5. Cerita Cinta & Dompet Digital --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-5">
            <div class="flex items-center justify-between border-b border-[#E6DEC8] pb-2">
                <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">5. Cerita Cinta (Opsional)</h2>
                <button type="button" onclick="addEditStoryRow()" class="px-3 py-1.5 rounded-lg bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">+ Tambah Cerita</button>
            </div>
            <div id="editStoriesContainer" class="space-y-3">
                @foreach($invitation->stories as $idx => $story)
                    <div class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] space-y-2">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input type="text" name="stories[{{ $idx }}][title]" value="{{ $story->title }}" placeholder="Judul cerita" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                            <input type="text" name="stories[{{ $idx }}][period]" value="{{ $story->period }}" placeholder="Tanggal/Periode" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                        </div>
                        <textarea name="stories[{{ $idx }}][description]" rows="2" class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">{{ $story->description }}</textarea>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[11px] text-red-700 font-semibold">Hapus entri</button>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-between border-b border-[#E6DEC8] pb-2 pt-3">
                <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">6. Dompet Digital (Opsional)</h2>
                <button type="button" onclick="addEditWalletRow()" class="px-3 py-1.5 rounded-lg bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">+ Tambah Rekening</button>
            </div>
            <div id="editWalletsContainer" class="space-y-3">
                @foreach($invitation->wallets as $idx => $wallet)
                    <div class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] grid grid-cols-1 sm:grid-cols-3 gap-2 items-center">
                        <input type="text" name="wallets[{{ $idx }}][bank_name]" value="{{ $wallet->bank_name }}" placeholder="Bank / E-Wallet" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                        <input type="text" name="wallets[{{ $idx }}][account_number]" value="{{ $wallet->account_number }}" placeholder="Nomor Rekening" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                        <div class="flex gap-2">
                            <input type="text" name="wallets[{{ $idx }}][account_name]" value="{{ $wallet->account_name }}" placeholder="Atas Nama" class="flex-1 px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                            <button type="button" onclick="this.closest('div.grid').remove()" class="px-2.5 py-2 rounded-lg bg-red-50 text-red-700 text-xs font-semibold">✕</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('customer.invitations.index') }}" class="px-5 py-3 rounded-xl border border-[#E6DEC8] bg-[#FFFDF9] text-sm font-semibold text-[#5A6963]">Batal</a>
            <button type="submit" class="px-7 py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-sm font-semibold shadow-sm transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let editStoryIdx = {{ $invitation->stories->count() + 1 }};
    let editWalletIdx = {{ $invitation->wallets->count() + 1 }};
    const existingGalleryCount = {{ $invitation->galleries->count() }};

    function addEditStoryRow() {
        const idx = editStoryIdx++;
        const div = document.createElement('div');
        div.className = 'p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] space-y-2';
        div.innerHTML = `
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <input type="text" name="stories[${idx}][title]" placeholder="Judul cerita" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                <input type="text" name="stories[${idx}][period]" placeholder="Tanggal/Periode" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
            </div>
            <textarea name="stories[${idx}][description]" rows="2" placeholder="Isi cerita..." class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs"></textarea>
            <button type="button" onclick="this.parentElement.remove()" class="text-[11px] text-red-700 font-semibold">Hapus entri</button>
        `;
        document.getElementById('editStoriesContainer').appendChild(div);
    }

    function addEditWalletRow() {
        const idx = editWalletIdx++;
        const div = document.createElement('div');
        div.className = 'p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] grid grid-cols-1 sm:grid-cols-3 gap-2 items-center';
        div.innerHTML = `
            <input type="text" name="wallets[${idx}][bank_name]" placeholder="Bank / E-Wallet" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
            <input type="text" name="wallets[${idx}][account_number]" placeholder="Nomor Rekening" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
            <div class="flex gap-2">
                <input type="text" name="wallets[${idx}][account_name]" placeholder="Atas Nama" class="flex-1 px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                <button type="button" onclick="this.closest('div.grid').remove()" class="px-2.5 py-2 rounded-lg bg-red-50 text-red-700 text-xs font-semibold">✕</button>
            </div>
        `;
        document.getElementById('editWalletsContainer').appendChild(div);
    }

    document.getElementById('editGalleryInput')?.addEventListener('change', function () {
        if ((existingGalleryCount + this.files.length) > 10) {
            Swal.fire({
                icon: 'error',
                title: 'Batas Galeri 10 Foto',
                text: 'Total foto galeri maksimal 10 foto (saat ini sudah ada ' + existingGalleryCount + ' foto).',
                confirmButtonColor: '#1A3C34'
            });
            this.value = '';
        }
    });
</script>
@endpush
@endsection
