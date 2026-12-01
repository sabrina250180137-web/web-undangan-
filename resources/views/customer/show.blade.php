@extends('layouts.app')

@section('title', 'Detail Customer - OurWedding')

@section('content')

<style>
.detail-page {
    background:#fcf8f9;min-height:80vh;
    padding:40px 15px;
}
.detail-card {
    max-width:700px;margin:auto;background:white;
    border:1px solid #f0e4e8;border-radius:20px;
    overflow:hidden;box-shadow:0 8px 25px rgba(75,16,37,.06);
}
.detail-header {
    background:linear-gradient(120deg,#491025,#923b58);
    padding:35px;text-align:center;color:white;
}
.detail-avatar {
    width:75px;height:75px;border-radius:50%;
    display:grid;place-items:center;margin:auto auto 15px;
    background:#f8e9ee;color:#641c35;
    font-size:30px;font-weight:bold;
}
.detail-header h1 {
    font-family:'Playfair Display',serif;
    font-size:27px;margin:0 0 8px;
}
.detail-header p {font-size:12px;color:#f4dce4;}
.detail-body {padding:30px;}
.detail-row {
    padding:16px 0;border-bottom:1px solid #f1e6ea;
}
.detail-row:last-child {border:0;}
.detail-label {
    color:#987e87;font-size:11px;margin-bottom:7px;
}
.detail-value {color:#641c35;font-size:14px;font-weight:600;}
.detail-actions {
    display:flex;gap:10px;flex-wrap:wrap;margin-top:25px;
}
.detail-actions a {
    text-decoration:none;padding:11px 18px;
    border-radius:9px;font-size:12px;
}
.btn-back {background:#f8e9ee;color:#641c35;}
.btn-edit {background:#641c35;color:white;}
</style>

<div class="detail-page">
    <div class="detail-card">

        <div class="detail-header">
            <div class="detail-avatar">
                {{ strtoupper(substr($customer->name, 0, 1)) }}
            </div>
            <h1>{{ $customer->name }}</h1>
            <p>Informasi akun customer OurWedding</p>
        </div>

        <div class="detail-body">

            <div class="detail-row">
                <div class="detail-label">ID CUSTOMER</div>
                <div class="detail-value">#{{ $customer->id }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">NAMA LENGKAP</div>
                <div class="detail-value">{{ $customer->name }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">EMAIL</div>
                <div class="detail-value">{{ $customer->email }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">ROLE</div>
                <div class="detail-value">Customer</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">TANGGAL PENDAFTARAN</div>
                <div class="detail-value">
                    {{ $customer->created_at
                        ? $customer->created_at->format('d F Y, H:i')
                        : '-' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">TERAKHIR DIPERBARUI</div>
                <div class="detail-value">
                    {{ $customer->updated_at
                        ? $customer->updated_at->format('d F Y, H:i')
                        : '-' }}
                </div>
            </div>

            <div class="detail-actions">
                <a href="{{ route('admin.customers.index') }}"
                   class="btn-back">← Kembali</a>

                <a href="{{ route('admin.customers.edit', $customer->id) }}"
                   class="btn-edit">Edit Customer</a>
            </div>

        </div>
    </div>
</div>

@endsection
