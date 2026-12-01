
<div class="form-card">
    @if($errors->any())
        <div class="form-errors">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-grid">
        <div class="field full">
            <label>Nama Template *</label>
            <input type="text" name="name"
                   value="{{ old('name', $template->name ?? '') }}"
                   placeholder="Contoh: Elegant Burgundy" required>
        </div>

        <div class="field full">
            <label>Deskripsi</label>
            <textarea name="description" rows="4"
                      placeholder="Deskripsi template...">{{ old('description', $template->description ?? '') }}</textarea>
        </div>

        <div class="field full">
            <label>Thumbnail Template</label>
            <input type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp">
            <small>Format JPG, PNG, WEBP. Maksimal 2 MB.</small>

            @if(isset($template) && $template->thumbnail)
                <img class="current-image"
                     src="{{ asset('storage/' . $template->thumbnail) }}"
                     alt="Thumbnail saat ini">
            @endif
        </div>

        <div class="field full">
            <label>Link Demo</label>
            <input type="url" name="demo_url"
                   value="{{ old('demo_url', $template->demo_url ?? '') }}"
                   placeholder="https://contoh.com/demo">
        </div>

        <div class="field">
            <label>Warna Utama *</label>
            <input type="color" name="primary_color"
                   value="{{ old('primary_color', $template->primary_color ?? '#4B1020') }}"
                   required>
        </div>

        <div class="field">
            <label>Warna Sekunder *</label>
            <input type="color" name="secondary_color"
                   value="{{ old('secondary_color', $template->secondary_color ?? '#B58A55') }}"
                   required>
        </div>

        <div class="field">
            <label>Heading Font *</label>
            <input type="text" name="heading_font"
                   value="{{ old('heading_font', $template->heading_font ?? 'Cormorant Garamond') }}"
                   required>
        </div>

        <div class="field">
            <label>Body Font *</label>
            <input type="text" name="body_font"
                   value="{{ old('body_font', $template->body_font ?? 'Lato') }}"
                   required>
        </div>

        <div class="field">
            <label>Urutan Tampilan *</label>
            <input type="number" name="sort_order" min="0"
                   value="{{ old('sort_order', $template->sort_order ?? 0) }}"
                   required>
        </div>

        <div class="field">
            <label>Status Template *</label>
            <select name="is_active" required>
                <option value="1" {{ (string) old('is_active', isset($template) ? (int) $template->is_active : 1) === '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ (string) old('is_active', isset($template) ? (int) $template->is_active : 1) === '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('admin.templates.index') }}">Batal</a>
        <button type="submit">Simpan Template</button>
    </div>
</div>

<style>
.form-card{background:#fff;border:1px solid #f0e5e0;border-radius:15px;padding:24px;color:#594844}
.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.field{display:flex;flex-direction:column;gap:8px}
.field.full{grid-column:1/-1}
.field label{font-size:12px;font-weight:600;color:#765a56}
.field input:not([type=color]),.field select,.field textarea{width:100%;box-sizing:border-box;border:1px solid #eadbd5;border-radius:8px;padding:11px 12px;color:#685451;background:#fff;font:inherit;font-size:12px;outline:none}
.field input:focus,.field select:focus,.field textarea:focus{border-color:#bd8e91}
.field input[type=color]{width:100%;height:42px;border:1px solid #eadbd5;border-radius:8px;background:#fff;padding:4px}
.field small{font-size:10px;color:#a18c86}
.current-image{width:180px;height:120px;object-fit:cover;border-radius:9px;margin-top:8px}
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:25px;padding-top:18px;border-top:1px solid #f1e8e4}
.form-actions a,.form-actions button{border:0;border-radius:8px;padding:11px 18px;font-size:12px;text-decoration:none;cursor:pointer}
.form-actions a{background:#f4eae6;color:#805d59}
.form-actions button{background:#8e5d61;color:#fff}
.form-errors{background:#fbeaea;color:#a84d4d;padding:12px;border-radius:8px;font-size:12px;margin-bottom:17px}
@media(max-width:600px){.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.form-card{padding:16px}}
</style>
