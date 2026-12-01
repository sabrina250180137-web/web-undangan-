@extends('layouts.app')

@section('title', 'Pengaturan Sistem — Admin')
@section('page_title', 'Pengaturan Sistem')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="p-4 rounded-2xl bg-[#FFFDF9] border border-[#C5A059] text-xs text-[#182621]">
        <strong class="text-[#1A3C34]">Nomor WhatsApp Admin Tunggal (BR-13 / FR-SET-01):</strong> Perubahan nomor WhatsApp di bawah ini langsung berlaku pada seluruh tombol <em>Pesan via WhatsApp</em> di Katalog Publik dan <em>Request Kuota via WhatsApp</em> di Dashboard Customer.
    </div>

    @if($errors->any())
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold mb-1">Nama Website *</label>
            <input type="text" name="website_name" value="{{ old('website_name', $settings['website_name']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Nomor WhatsApp Admin Tunggal * (Contoh: 081234567890 atau 6281234567890)</label>
            <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $settings['contact_whatsapp']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm font-semibold text-[#1A3C34]">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Email Kontak Admin</label>
            <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Deskripsi Website</label>
            <textarea name="website_description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('website_description', $settings['website_description']) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Alamat</label>
            <textarea name="contact_address" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">{{ old('contact_address', $settings['contact_address']) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Teks Footer Website</label>
            <input type="text" name="footer_text" value="{{ old('footer_text', $settings['footer_text']) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-3 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold">
                Simpan Pengaturan Sistem
            </button>
        </div>
    </form>
</div>
@endsection
