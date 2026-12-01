@extends('layouts.app')

@section('title', 'Dashboard Customer — OurWedding')

@section('content')
@php
    $siteName = \App\Support\WeddingHelper::setting('website_name', 'OurWedding');
    $waReqMsg = "Halo Admin {$siteName}, saya ingin request penambahan kuota pembuatan undangan.\nNama: {$user->name}\nEmail: {$user->email}";
    $waReqUrl = \App\Support\WeddingHelper::whatsappUrl($adminWhatsapp, $waReqMsg);
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-sm">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[11px] uppercase tracking-widest bg-[#C5A059]/20 text-[#C5A059] font-semibold mb-2">
                Dashboard Customer
            </span>
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold">Selamat Datang, {{ $user->name }}</h1>
            <p class="text-xs sm:text-sm text-[#FAF7F2]/80 mt-1.5 max-w-xl">
                Kelola undangan pernikahan digital, daftar tamu personal, konfirmasi RSVP, dan doa restu dalam satu tempat.
            </p>
        </div>

        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 sm:p-5 min-w-[240px] flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="text-xs text-[#FAF7F2]/80">Saldo Kuota Undangan</span>
                <span class="font-serif-display text-3xl font-bold text-[#C5A059]">{{ $user->quota ?? 0 }}</span>
            </div>
            @if(($user->quota ?? 0) > 0)
                <a href="{{ route('customer.templates') }}" class="text-center py-2.5 px-4 rounded-xl bg-[#C5A059] hover:bg-[#DFC389] text-[#182621] text-xs font-bold transition">
                    + Buat Undangan Baru
                </a>
            @else
                <a href="{{ $waReqUrl }}" target="_blank" rel="noopener"
                   class="text-center py-2.5 px-4 rounded-xl bg-[#C5A059] hover:bg-[#DFC389] text-[#182621] text-xs font-bold transition">
                    💬 Request Kuota via WhatsApp
                </a>
            @endif
        </div>
    </div>

    {{-- Peringatan Kuota Habis (BR-01 / FR-QUO-04) --}}
    @if(($user->quota ?? 0) <= 0)
        <div class="rounded-2xl p-4 sm:p-5 bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <span class="text-xl">⚠️</span>
                <div>
                    <h2 class="text-sm font-bold text-amber-900">Kuota Pembuatan Undangan Anda 0</h2>
                    <p class="text-xs text-amber-800 mt-0.5">
                        Untuk membuat undangan baru, silakan ajukan penambahan kuota ke Admin melalui WhatsApp.
                    </p>
                </div>
            </div>
            <a href="{{ $waReqUrl }}" target="_blank" rel="noopener"
               class="shrink-0 px-4 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition text-center">
                Request Kuota via WA
            </a>
        </div>
    @endif

    {{-- Peringatan Masa Tayang Mendekati Habis / Berakhir (FR-TAY-05) --}}
    @if($expiringSoonInvitations->isNotEmpty() || $expiredInvitations > 0)
        <div class="rounded-2xl p-4 sm:p-5 bg-[#FFFDF9] border border-[#C5A059] flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="text-xl">⏳</span>
                <div class="text-xs sm:text-sm text-[#182621]">
                    <strong class="text-[#1A3C34]">Perhatian Masa Tayang Undangan:</strong>
                    @if($expiringSoonInvitations->isNotEmpty())
                        Ada <strong>{{ $expiringSoonInvitations->count() }}</strong> undangan yang akan berakhir masa tayangnya dalam &le; 14 hari.
                    @endif
                    @if($expiredInvitations > 0)
                        Ada <strong>{{ $expiredInvitations }}</strong> undangan yang sudah melewati masa tayang 4 bulan.
                    @endif
                    <span class="block text-xs text-[#5A6963] mt-0.5">Data tamu, ucapan &amp; RSVP tetap aman tersimpan dan dapat diunduh. Hubungi Admin untuk perpanjangan masa tayang.</span>
                </div>
            </div>
            <a href="{{ route('customer.invitations.index') }}" class="shrink-0 px-4 py-2 rounded-xl border border-[#1A3C34] text-[#1A3C34] text-xs font-semibold hover:bg-[#1A3C34] hover:text-[#FAF7F2] transition text-center">
                Cek Undangan
            </a>
        </div>
    @endif

    {{-- Rekap Statistik RSVP (BR / FR-RSV-06) --}}
    <div>
        <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-3">Rekap Kehadiran &amp; Tamu (Semua Undangan)</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
            <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
                <span class="text-xs text-[#5A6963]">Total Tamu</span>
                <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">{{ $totalGuests }}</div>
            </div>
            <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
                <span class="text-xs text-[#5A6963]">Hadir</span>
                <div class="font-serif-display text-2xl font-bold text-emerald-700 mt-1">{{ $rsvpHadir }}</div>
            </div>
            <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
                <span class="text-xs text-[#5A6963]">Tidak Hadir</span>
                <div class="font-serif-display text-2xl font-bold text-red-700 mt-1">{{ $rsvpTidakHadir }}</div>
            </div>
            <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
                <span class="text-xs text-[#5A6963]">Ragu-ragu</span>
                <div class="font-serif-display text-2xl font-bold text-amber-700 mt-1">{{ $rsvpRagu }}</div>
            </div>
            <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm col-span-2 sm:col-span-1">
                <span class="text-xs text-[#5A6963]">Belum RSVP</span>
                <div class="font-serif-display text-2xl font-bold text-[#5A6963] mt-1">{{ $belumRsvp }}</div>
            </div>
        </div>
    </div>

    {{-- Menu Cepat --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('customer.invitations.index') }}" class="bg-[#FFFDF9] border border-[#E6DEC8] hover:border-[#2D5A4C] rounded-2xl p-5 shadow-sm transition group">
            <div class="w-11 h-11 rounded-xl bg-[#1A3C34]/10 text-[#1A3C34] flex items-center justify-center text-xl mb-3">💌</div>
            <h3 class="font-semibold text-[#182621] group-hover:text-[#1A3C34]">Undangan Saya ({{ $totalInvitations }})</h3>
            <p class="text-xs text-[#5A6963] mt-1">Edit undangan, kelola tamu, ucapan, RSVP &amp; ekspor rekap.</p>
        </a>
        <a href="{{ route('customer.templates') }}" class="bg-[#FFFDF9] border border-[#E6DEC8] hover:border-[#2D5A4C] rounded-2xl p-5 shadow-sm transition group">
            <div class="w-11 h-11 rounded-xl bg-[#1A3C34]/10 text-[#1A3C34] flex items-center justify-center text-xl mb-3">🎨</div>
            <h3 class="font-semibold text-[#182621] group-hover:text-[#1A3C34]">Pilih Template ({{ $totalTemplates }})</h3>
            <p class="text-xs text-[#5A6963] mt-1">Lihat tema adat Minang, Jawa, Palembang &amp; lainnya.</p>
        </a>
        <a href="{{ route('customer.profile') }}" class="bg-[#FFFDF9] border border-[#E6DEC8] hover:border-[#2D5A4C] rounded-2xl p-5 shadow-sm transition group">
            <div class="w-11 h-11 rounded-xl bg-[#1A3C34]/10 text-[#1A3C34] flex items-center justify-center text-xl mb-3">👤</div>
            <h3 class="font-semibold text-[#182621] group-hover:text-[#1A3C34]">Pengaturan Akun</h3>
            <p class="text-xs text-[#5A6963] mt-1">Ubah nama, email, nomor WhatsApp, dan password.</p>
        </a>
        <a href="{{ $waReqUrl }}" target="_blank" rel="noopener" class="bg-[#FFFDF9] border border-[#E6DEC8] hover:border-[#2D5A4C] rounded-2xl p-5 shadow-sm transition group">
            <div class="w-11 h-11 rounded-xl bg-[#C5A059]/20 text-[#1A3C34] flex items-center justify-center text-xl mb-3">💬</div>
            <h3 class="font-semibold text-[#182621] group-hover:text-[#1A3C34]">Request Kuota WA</h3>
            <p class="text-xs text-[#5A6963] mt-1">Hubungi admin dengan pesan otomatis untuk isi kuota.</p>
        </a>
    </div>

    {{-- Daftar Undangan Terbaru --}}
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">Undangan Terbaru</h2>
            <a href="{{ route('customer.invitations.index') }}" class="text-xs font-semibold text-[#2D5A4C] hover:text-[#1A3C34]">Lihat Semua →</a>
        </div>

        @if($recentInvitations->isNotEmpty())
            <div class="divide-y divide-[#E6DEC8]">
                @foreach($recentInvitations as $inv)
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold text-[#182621]">{{ $inv->title }}</div>
                            <div class="text-xs text-[#5A6963] mt-0.5">
                                Tema: {{ $inv->template?->name ?? '-' }} ·
                                @if($inv->isExpired())
                                    <span class="text-red-700 font-semibold">Masa Tayang Berakhir</span>
                                @elseif($inv->expires_at)
                                    <span>Aktif s.d. {{ $inv->expires_at->format('d M Y') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('customer.invitations.detail', $inv->id) }}" class="px-3 py-1.5 rounded-lg bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Kelola</a>
                            <a href="{{ route('customer.invitations.guests', $inv->id) }}" class="px-3 py-1.5 rounded-lg border border-[#E6DEC8] text-[#182621] text-xs font-semibold hover:bg-[#FAF7F2]">Tamu ({{ $inv->guests->count() }})</a>
                            <a href="{{ route('customer.invitations.rsvps', $inv->id) }}" class="px-3 py-1.5 rounded-lg border border-[#E6DEC8] text-[#182621] text-xs font-semibold hover:bg-[#FAF7F2]">RSVP &amp; Ucapan</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-[#5A6963] text-center py-6">Anda belum memiliki undangan.</p>
        @endif
    </div>
</div>
@endsection
