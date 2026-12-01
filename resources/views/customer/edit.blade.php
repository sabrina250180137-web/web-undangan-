@extends('layouts.app')

@section('title', 'Edit Customer - OurWedding')

@section('content')

<style>
.edit-page {
    background:#fcf8f9;min-height:80vh;padding:40px 15px;
}
.edit-card {
    max-width:650px;margin:auto;background:white;
    border:1px solid #f0e4e8;border-radius:19px;
    padding:30px;box-shadow:0 8px 25px rgba(75,16,37,.05);
}
.edit-card h1 {
    color:#641c35;font-family:'Playfair Display',serif;
    font-size:27px;margin:0 0 8px;
}
.edit-subtitle {
    color:#987e87;font-size:12px;margin-bottom:28px;
}
.edit-group {margin-bottom:20px;}
.edit-group label {
    display:block;color:#641c35;
    font-size:12px;font-weight:600;margin-bottom:9px;
}
.edit-group input {
    width:100%;box-sizing:border-box;
    padding:13px 14px;border:1px solid #ead8df;
    border-radius:10px;outline:none;font-size:13px;
}
.edit-group input:focus {
    border-color:#923b58;
    box-shadow:0 0 0 3px rgba(146,59,88,.08);
}
.field-error {color:#b42345;font-size:11px;margin-top:6px;}
.edit-buttons {
    display:flex;gap:10px;flex-wrap:wrap;margin-top:28px;
}
.edit-buttons button,.edit-buttons a {
    border:0;border-radius:9px;padding:12px 19px;
    font-size:12px;text-decoration:none;cursor:pointer;
}
.save-button {background:#641c35;color:white;}
.cancel-button {background:#f8e9ee;color:#641c35;}
</style>

<div class="edit-page">

    <div class="edit-card">

        <h1>Edit Customer ♡</h1>

        <p class="edit-subtitle">
            Perbarui informasi akun customer OurWedding.
        </p>

        @if($errors->any())
            <div style="background:#fae9ec;color:#a52b45;padding:12px;border-radius:9px;margin-bottom:20px;font-size:12px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.customers.update', $customer->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="edit-group">
                <label>Nama Lengkap</label>

                <input type="text" name="name"
                       value="{{ old('name', $customer->name) }}"
                       placeholder="Masukkan nama customer"
                       required>

                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="edit-group">
                <label>Email</label>

                <input type="email" name="email"
                       value="{{ old('email', $customer->email) }}"
                       placeholder="Masukkan email customer"
                       required>

                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="edit-buttons">
                <button type="submit" class="save-button">
                    ✓ Simpan Perubahan
                </button>

                <a href="{{ route('admin.customers.index') }}"
                   class="cancel-button">Batal</a>
            </div>

        </form>

    </div>

</div>

@endsection
