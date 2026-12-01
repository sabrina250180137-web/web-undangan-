@extends('layouts.app')

@section('title', 'Detail RSVP — Admin')
@section('page_title', 'Detail RSVP')

@section('content')
<div class="max-w-2xl mx-auto bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
    <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Detail Konfirmasi Kehadiran</h2>
    <div class="divide-y divide-[#E6DEC8] text-sm">
        <div class="py-3 flex justify-between"><span class="text-[#5A6963]">Nama Tamu</span><strong>{{ $rsvp->guest_name }}</strong></div>
        <div class="py-3 flex justify-between"><span class="text-[#5A6963]">Undangan</span><strong>{{ $rsvp->invitation->title ?? '-' }}</strong></div>
        <div class="py-3 flex justify-between"><span class="text-[#5A6963]">Nomor HP</span><strong>{{ $rsvp->phone ?: '-' }}</strong></div>
        <div class="py-3 flex justify-between"><span class="text-[#5A6963]">Kehadiran</span><strong>{{ in_array($rsvp->attendance, ['attending', 'hadir']) ? 'Hadir' : (in_array($rsvp->attendance, ['not_attending', 'tidak_hadir']) ? 'Tidak Hadir' : 'Ragu-ragu') }}</strong></div>
        <div class="py-3 flex justify-between"><span class="text-[#5A6963]">Jumlah Orang</span><strong>{{ $rsvp->guest_count ?? 0 }} orang</strong></div>
        <div class="py-3 flex justify-between"><span class="text-[#5A6963]">Tanggal</span><strong>{{ $rsvp->created_at?->format('d F Y, H:i') ?? '-' }}</strong></div>
    </div>
    <a href="{{ route('admin.rsvps.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">← Kembali</a>
</div>
@endsection
