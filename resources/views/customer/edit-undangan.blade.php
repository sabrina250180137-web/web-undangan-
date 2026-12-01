@extends('layouts.customer')

@section('title', 'Edit Undangan')

@section('content')

<style>
    .edit-wrapper {
        color: #514047;
        font-family: 'Segoe UI', sans-serif;
    }

    .edit-header {
        margin-bottom: 25px;
    }

    .edit-header h2 {
        font-weight: 700;
        color: #75485c;
        margin-bottom: 7px;
    }

    .edit-header p {
        color: #987f88;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(280px, .8fr);
        gap: 22px;
        align-items: start;
    }

    .edit-card {
        background: #fff;
        border: 1px solid #f0e2e7;
        border-radius: 17px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(125, 76, 94, .05);
    }

    .edit-card h5 {
        color: #814e65;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .form-label {
        color: #654d58;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border: 1px solid #ead8df;
        border-radius: 10px;
        padding: 11px 13px;
        font-size: 14px;
        background: #fffdfd;
    }

    .form-control:focus, .form-select:focus {
        border-color: #c27d9b;
        box-shadow: 0 0 0 3px rgba(194, 125, 155, .12);
    }

    .form-group {
        margin-bottom: 17px;
    }

    .section-number {
        background: #f8e8ef;
        color: #a45e7b;
        width: 32px;
        height: 32px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        margin-right: 9px;
    }

    .preview-card {
        background: #fff;
        border: 1px solid #f0e2e7;
        border-radius: 17px;
        padding: 20px;
        position: sticky;
        top: 20px;
    }

    .preview-cover {
        background: linear-gradient(145deg, #f4dce5, #fff3e9);
        border-radius: 13px;
        min-height: 350px;
        padding: 25px 15px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: #87556b;
        position: relative;
        overflow: hidden;
    }

    .preview-cover img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        margin: 15px 0;
    }

    .preview-cover h3 {
        font-family: Georgia, serif;
        font-size: 27px;
    }

    .preview-cover small {
        letter-spacing: 3px;
        font-size: 10px;
    }

    .preview-cover .ornament {
        font-size: 28px;
        color: #b17a8e;
    }

    .btn-save {
        background: #a75f7c;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-save:hover {
        background: #874660;
        color: white;
    }

    .btn-preview {
        background: #f8e8ef;
        color: #94536e;
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
    }

    .upload-box {
        border: 2px dashed #e8cbd7;
        background: #fffafd;
        padding: 25px;
        text-align: center;
        border-radius: 12px;
    }

    .upload-box i {
        font-size: 30px;
        color: #b87591;
    }

    @media(max-width: 900px) {
        .edit-grid {
            grid-template-columns: 1fr;
        }

        .preview-card {
            position: static;
        }
    }
</style>

<div class="edit-wrapper">

    <div class="edit-header">
        <h2><i class="bi bi-pencil-square"></i> Edit Undangan</h2>
        <p>Atur dan sesuaikan informasi undangan pernikahanmu.</p>
    </div>

    <form action="{{ route('customer.undangan.update', $undangan->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="edit-grid">

            <div>

                {{-- DATA MEMPELAI --}}
                <div class="edit-card">
                    <h5>
                        <span class="section-number">01</span>
                        Informasi Mempelai
                    </h5>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap Mempelai Pria</label>
                        <input type="text" name="nama_pria"
                               class="form-control"
                               value="{{ old('nama_pria', $undangan->nama_pria ?? '') }}"
                               placeholder="Masukkan nama mempelai pria">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Panggilan Pria</label>
                        <input type="text" name="panggilan_pria"
                               class="form-control"
                               value="{{ old('panggilan_pria', $undangan->panggilan_pria ?? '') }}"
                               placeholder="Nama panggilan">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Orang Tua Mempelai Pria</label>
                        <input type="text" name="orang_tua_pria"
                               class="form-control"
                               value="{{ old('orang_tua_pria', $undangan->orang_tua_pria ?? '') }}"
                               placeholder="Nama ayah dan ibu">
                    </div>

                    <hr>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap Mempelai Wanita</label>
                        <input type="text" name="nama_wanita"
                               class="form-control"
                               value="{{ old('nama_wanita', $undangan->nama_wanita ?? '') }}"
                               placeholder="Masukkan nama mempelai wanita">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Panggilan Wanita</label>
                        <input type="text" name="panggilan_wanita"
                               class="form-control"
                               value="{{ old('panggilan_wanita', $undangan->panggilan_wanita ?? '') }}"
                               placeholder="Nama panggilan">
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label">Nama Orang Tua Mempelai Wanita</label>
                        <input type="text" name="orang_tua_wanita"
                               class="form-control"
                               value="{{ old('orang_tua_wanita', $undangan->orang_tua_wanita ?? '') }}"
                               placeholder="Nama ayah dan ibu">
                    </div>
                </div>

                {{-- INFORMASI UNDANGAN --}}
                <div class="edit-card">
                    <h5>
                        <span class="section-number">02</span>
                        Informasi Undangan
                    </h5>

                    <div class="form-group">
                        <label class="form-label">Judul Undangan</label>
                        <input type="text" name="judul"
                               class="form-control"
                               value="{{ old('judul', $undangan->judul ?? '') }}"
                               placeholder="The Wedding Of">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kata-kata Pembuka</label>
                        <textarea name="kata_pembuka"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan kata-kata pembuka...">{{ old('kata_pembuka', $undangan->kata_pembuka ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Love Story / Cerita Pasangan</label>
                        <textarea name="love_story"
                                  class="form-control"
                                  rows="5"
                                  placeholder="Ceritakan kisah perjalanan cinta kalian...">{{ old('love_story', $undangan->love_story ?? '') }}</textarea>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label">Kata-kata Penutup</label>
                        <textarea name="kata_penutup"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan kata-kata penutup...">{{ old('kata_penutup', $undangan->kata_penutup ?? '') }}</textarea>
                    </div>
                </div>

                {{-- FOTO UTAMA --}}
                <div class="edit-card">
                    <h5>
                        <span class="section-number">03</span>
                        Foto Utama
                    </h5>

                    <div class="upload-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <p class="mt-2 mb-1 fw-semibold">Upload Foto Pasangan</p>
                        <small class="text-muted">Format JPG, JPEG, PNG maksimal 2 MB</small>

                        <input type="file"
                               name="foto_utama"
                               id="foto_utama"
                               class="form-control mt-3"
                               accept="image/png,image/jpeg">

                        <img id="preview-upload"
                             src="{{ !empty($undangan->foto_utama) ? asset('storage/'.$undangan->foto_utama) : '' }}"
                             style="{{ !empty($undangan->foto_utama) ? 'display:block;' : 'display:none;' }};max-width:100%;max-height:220px;object-fit:cover;margin-top:15px;border-radius:10px;">
                    </div>
                </div>

                {{-- PENGATURAN TAMPILAN --}}
                <div class="edit-card">
                    <h5>
                        <span class="section-number">04</span>
                        Pengaturan Tampilan
                    </h5>

                    <div class="form-group">
                        <label class="form-label">Warna Tema</label>
                        <select name="warna_tema" class="form-select">
                            <option value="pink" @selected(old('warna_tema', $undangan->warna_tema ?? 'pink') == 'pink')>Dusty Pink</option>
                            <option value="cream" @selected(old('warna_tema', $undangan->warna_tema ?? '') == 'cream')>Cream</option>
                            <option value="maroon" @selected(old('warna_tema', $undangan->warna_tema ?? '') == 'maroon')>Maroon</option>
                            <option value="green" @selected(old('warna_tema', $undangan->warna_tema ?? '') == 'green')>Sage Green</option>
                        </select>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label">Slug / Link Undangan</label>
                        <div class="input-group">
                            <span class="input-group-text">/</span>
                            <input type="text" name="slug"
                                   class="form-control"
                                   value="{{ old('slug', $undangan->slug ?? '') }}"
                                   placeholder="nama-pasangan">
                        </div>
                    </div>
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
                    <a href="{{ url()->previous() }}" class="btn btn-preview">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-circle"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </div>

            {{-- LIVE PREVIEW --}}
            <div class="preview-card">
                <h5 class="fw-bold mb-3" style="color:#814e65">
                    <i class="bi bi-eye"></i> Preview Undangan
                </h5>

                <div class="preview-cover">
                    <div class="ornament">❀</div>
                    <small>THE WEDDING OF</small>

                    <img id="preview-side"
                         src="{{ !empty($undangan->foto_utama) ? asset('storage/'.$undangan->foto_utama) : 'https://placehold.co/400x200/f3dce5/98667c?text=Our+Wedding' }}"
                         alt="Foto pasangan">

                    <h3 id="preview-nama">
                        {{ $undangan->nama_pria ?? 'Mempelai Pria' }}
                        &
                        {{ $undangan->nama_wanita ?? 'Mempelai Wanita' }}
                    </h3>

                    <p style="font-size:12px;margin-top:10px">
                        {{ $undangan->judul ?? 'Wedding Invitation' }}
                    </p>

                    <div class="ornament">♡</div>
                </div>

                <div class="mt-3 p-3 rounded-3"
                     style="background:#fff8fb">
                    <small class="text-muted">Status Undangan</small>
                    <p class="fw-semibold mb-0" style="color:#a75f7c">
                        <i class="bi bi-heart-fill"></i>
                        Undangan Pernikahan
                    </p>
                </div>

                <button type="button"
                        class="btn-preview w-100 mt-3"
                        onclick="window.print()">
                    <i class="bi bi-eye"></i> Lihat Preview
                </button>
            </div>

        </div>
    </form>
</div>

<script>
    const pria = document.querySelector('[name="nama_pria"]');
    const wanita = document.querySelector('[name="nama_wanita"]');
    const judul = document.querySelector('[name="judul"]');

    function updatePreview() {
        document.getElementById('preview-nama').textContent =
            (pria.value || 'Mempelai Pria') + ' & ' +
            (wanita.value || 'Mempelai Wanita');
    }

    pria.addEventListener('input', updatePreview);
    wanita.addEventListener('input', updatePreview);

    judul.addEventListener('input', function() {
        document.querySelector('.preview-cover p').textContent =
            this.value || 'Wedding Invitation';
    });

    document.getElementById('foto_utama').addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB!');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function(event) {
            document.getElementById('preview-upload').src = event.target.result;
            document.getElementById('preview-upload').style.display = 'block';
            document.getElementById('preview-side').src = event.target.result;
        };

        reader.readAsDataURL(file);
    });
</script>

@endsection
