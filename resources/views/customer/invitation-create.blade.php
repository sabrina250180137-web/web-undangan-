@extends('layouts.app')

@section('title', 'Buat Undangan — ' . $template->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] uppercase tracking-widest text-[#C5A059] font-semibold">Tema Dipilih: {{ $template->name }}</span>
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold mt-1">Buat Undangan Pernikahan</h1>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">Pembuatan 1 undangan akan mengurangi 1 kuota dan aktif selama 4 bulan.</p>
        </div>
        <a href="{{ route('customer.templates') }}" class="px-4 py-2 rounded-xl bg-white/10 text-xs font-semibold text-[#FAF7F2] hover:bg-white/20 text-center">← Ganti Tema</a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            <strong>Periksa kembali isian berikut:</strong>
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('customer.invitations.store', $template->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="createInvitationForm">
        @csrf

        {{-- 1. Judul & Sampul --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">1. Informasi &amp; Foto Sampul</h2>
            <div>
                <label class="block text-xs font-semibold mb-1">Judul Undangan *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pernikahan Raka & Sari"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Foto Thumbnail / Sampul * (JPG/PNG/WEBP, maks 2MB)</label>
                <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" required
                       class="w-full px-3.5 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <p class="text-[11px] text-[#5A6963] mt-1">Digunakan sebagai foto sampul undangan dan pratinjau link WhatsApp (Open Graph).</p>
            </div>
        </div>

        {{-- 2. Mempelai Pria & Wanita (Wajib Nama Lengkap, Panggilan & Orang Tua; Foto Opsional) --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-6">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">2. Data Kedua Mempelai &amp; Orang Tua</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3 p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8]">
                    <h3 class="font-semibold text-sm text-[#1A3C34]">Mempelai Pria</h3>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Lengkap *</label>
                        <input type="text" name="groom_full_name" value="{{ old('groom_full_name') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Panggilan *</label>
                        <input type="text" name="groom_nickname" value="{{ old('groom_nickname') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Lengkap Ayah *</label>
                        <input type="text" name="groom_father_name" value="{{ old('groom_father_name') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Lengkap Ibu *</label>
                        <input type="text" name="groom_mother_name" value="{{ old('groom_mother_name') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Foto Mempelai Pria (Opsional, 1 foto)</label>
                        <input type="file" name="groom_photo" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                    </div>
                </div>

                <div class="space-y-3 p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8]">
                    <h3 class="font-semibold text-sm text-[#1A3C34]">Mempelai Wanita</h3>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Lengkap *</label>
                        <input type="text" name="bride_full_name" value="{{ old('bride_full_name') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Panggilan *</label>
                        <input type="text" name="bride_nickname" value="{{ old('bride_nickname') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Lengkap Ayah *</label>
                        <input type="text" name="bride_father_name" value="{{ old('bride_father_name') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Lengkap Ibu *</label>
                        <input type="text" name="bride_mother_name" value="{{ old('bride_mother_name') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Foto Mempelai Wanita (Opsional, 1 foto)</label>
                        <input type="file" name="bride_photo" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Detail Akad & Resepsi (Wajib) --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-6">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">3. Jadwal Akad Nikah &amp; Resepsi (Otomatis Countdown)</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <h3 class="font-semibold text-sm text-[#1A3C34]">Akad Nikah *</h3>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tanggal &amp; Jam Akad *</label>
                        <input type="datetime-local" name="akad_datetime" value="{{ old('akad_datetime') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Alamat Akad *</label>
                        <textarea name="akad_address" rows="2" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('akad_address') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Link Google Maps Akad *</label>
                        <input type="url" name="akad_maps_url" value="{{ old('akad_maps_url') }}" required placeholder="https://maps.google.com/..." class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="font-semibold text-sm text-[#1A3C34]">Resepsi Pernikahan *</h3>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tanggal &amp; Jam Resepsi *</label>
                        <input type="datetime-local" name="reception_datetime" value="{{ old('reception_datetime') }}" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Alamat Resepsi *</label>
                        <textarea name="reception_address" rows="2" required class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('reception_address') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Link Google Maps Resepsi *</label>
                        <input type="url" name="reception_maps_url" value="{{ old('reception_maps_url') }}" required placeholder="https://maps.google.com/..." class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. Galeri Foto (Opsional, maks 10) & Musik YouTube (Opsional) --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] border-b border-[#E6DEC8] pb-2">4. Galeri Foto &amp; Musik Latar (Opsional)</h2>
            <div>
                <label class="block text-xs font-semibold mb-1">Galeri Foto (Maksimal 10 foto, JPG/PNG/WEBP maks 2MB per foto)</label>
                <input type="file" name="galleries[]" id="galleryUploadInput" accept="image/jpeg,image/png,image/webp" multiple
                       class="w-full px-3.5 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Link Musik Latar YouTube (Opsional)</label>
                <input type="url" name="youtube_music_url" value="{{ old('youtube_music_url') }}"
                       placeholder="https://www.youtube.com/watch?v=..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        {{-- 5. Cerita Cinta & Dompet Digital Dinamis (Opsional, >1 entri) --}}
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-5">
            <div class="flex items-center justify-between border-b border-[#E6DEC8] pb-2">
                <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">5. Cerita Cinta / Love Story (Opsional)</h2>
                <button type="button" onclick="addStoryRow()" class="px-3 py-1.5 rounded-lg bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">+ Tambah Cerita</button>
            </div>
            <div id="storiesContainer" class="space-y-3"></div>

            <div class="flex items-center justify-between border-b border-[#E6DEC8] pb-2 pt-3">
                <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">6. Dompet Digital (Opsional)</h2>
                <button type="button" onclick="addWalletRow()" class="px-3 py-1.5 rounded-lg bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold">+ Tambah Rekening / E-Wallet</button>
            </div>
            <div id="walletsContainer" class="space-y-3"></div>
        </div>

        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('customer.templates') }}" class="px-5 py-3 rounded-xl border border-[#E6DEC8] bg-[#FFFDF9] text-sm font-semibold text-[#5A6963]">Batal</a>
            <button type="submit" class="px-7 py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-sm font-semibold shadow-sm transition">
                Simpan &amp; Terbitkan Undangan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let storyIdx = 0;
    let walletIdx = 0;

    function addStoryRow(title = '', period = '', desc = '') {
        const container = document.getElementById('storiesContainer');
        const idx = storyIdx++;
        const div = document.createElement('div');
        div.className = 'p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] space-y-2';
        div.innerHTML = `
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <input type="text" name="stories[${idx}][title]" value="${title}" placeholder="Judul cerita (mis. Pertama Bertemu)" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                <input type="text" name="stories[${idx}][period]" value="${period}" placeholder="Tanggal/Periode (mis. Oktober 2022)" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
            </div>
            <textarea name="stories[${idx}][description]" rows="2" placeholder="Isi cerita..." class="w-full px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">${desc}</textarea>
            <button type="button" onclick="this.parentElement.remove()" class="text-[11px] text-red-700 font-semibold">Hapus entri</button>
        `;
        container.appendChild(div);
    }

    function addWalletRow(bank = '', number = '', name = '') {
        const container = document.getElementById('walletsContainer');
        const idx = walletIdx++;
        const div = document.createElement('div');
        div.className = 'p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] grid grid-cols-1 sm:grid-cols-3 gap-2 items-center';
        div.innerHTML = `
            <input type="text" name="wallets[${idx}][bank_name]" value="${bank}" placeholder="Bank / E-Wallet (BCA, DANA)" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
            <input type="text" name="wallets[${idx}][account_number]" value="${number}" placeholder="Nomor Rekening / HP" class="px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
            <div class="flex gap-2">
                <input type="text" name="wallets[${idx}][account_name]" value="${name}" placeholder="Atas Nama" class="flex-1 px-3 py-2 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                <button type="button" onclick="this.closest('div.grid').remove()" class="px-2.5 py-2 rounded-lg bg-red-50 text-red-700 text-xs font-semibold">✕</button>
            </div>
        `;
        container.appendChild(div);
    }

    document.getElementById('galleryUploadInput')?.addEventListener('change', function () {
        if (this.files.length > 10) {
            Swal.fire({
                icon: 'error',
                title: 'Maksimal 10 Foto',
                text: 'Anda memilih ' + this.files.length + ' foto. Foto galeri maksimal 10 file per undangan.',
                confirmButtonColor: '#1A3C34'
            });
            this.value = '';
        }
    });
</script>
@endpush
@endsection
