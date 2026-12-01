@extends('layouts.app')

@section('title', 'Kelola Tamu Tanpa Login — ' . ($invitation->title ?? 'Undangan'))

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    {{-- Header Undangan --}}
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[11px] uppercase tracking-widest bg-[#C5A059]/20 text-[#C5A059] font-semibold mb-2">
                Portal Generate Tamu Khusus
            </span>
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold">{{ $invitation->title }}</h1>
            <p class="text-xs sm:text-sm text-[#FAF7F2]/80 mt-1">
                Mempelai: {{ $invitation->groom_full_name }} &amp; {{ $invitation->bride_full_name }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('invitations.show', $invitation->slug) }}" target="_blank"
               class="px-4 py-2.5 rounded-xl bg-[#FAF7F2] text-[#1A3C34] text-xs font-semibold hover:bg-[#E6DEC8] transition">
                👁 Buka Undangan
            </a>
            <a href="{{ route('guest-portal.export.xlsx', $token) }}"
               class="px-4 py-2.5 rounded-xl bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold hover:bg-[#C5A059] hover:text-[#182621] transition">
                ⬇ Rekap Excel (.xlsx)
            </a>
            <a href="{{ route('guest-portal.export.pdf', $token) }}"
               class="px-4 py-2.5 rounded-xl bg-[#C5A059] text-[#182621] text-xs font-semibold hover:bg-[#DFC389] transition">
                ⬇ Rekap PDF (.pdf)
            </a>
        </div>
    </div>

    {{-- Form Tambah Tamu --}}
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-4">+ Tambah Tamu Baru</h2>
        <form action="{{ route('guest-portal.guests.store', $token) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            @csrf
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-[#182621] mb-1">Nama Tamu *</label>
                <input type="text" name="name" required placeholder="Contoh: Bapak Budi Santoso"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1">Nomor WhatsApp</label>
                <input type="text" name="phone" placeholder="08xxxxxxxxxx"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#182621] mb-1">Kategori / Grup</label>
                <input type="text" name="category" placeholder="Keluarga / Rekan"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-sm font-semibold transition">
                    Simpan Tamu
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Tamu Undangan Terkait --}}
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">Daftar Tamu ({{ $guests->count() }})</h2>
                <p class="text-xs text-[#5A6963]">Salin link personal atau kirim langsung ke WhatsApp tamu.</p>
            </div>
            <form method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau HP..."
                       class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <select name="sent" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                    <option value="">Semua Status Kirim</option>
                    <option value="sent" @selected($sentFilter === 'sent')>Sudah Dikirim</option>
                    <option value="unsent" @selected($sentFilter === 'unsent')>Belum Dikirim</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-[#5A6963] text-xs uppercase border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Nama Tamu</th>
                        <th class="py-3 px-3">WhatsApp</th>
                        <th class="py-3 px-3">Status Kirim</th>
                        <th class="py-3 px-3">Status RSVP</th>
                        <th class="py-3 px-3">Link Personal &amp; Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($guests as $guest)
                        @php
                            $personalLink = route('invitations.show', $invitation->slug) . '?to=' . urlencode($guest->invitation_code);
                            $waMsg = "Assalamu'alaikum Wr. Wb.\nKepada Yth. {$guest->name},\n\nDengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami ({$invitation->groom_nickname} & {$invitation->bride_nickname}).\n\nSilakan buka undangan digital kami melalui tautan berikut:\n{$personalLink}\n\nMerupakan kehormatan bagi kami apabila Anda berkenan hadir dan memberikan doa restu.";
                            $waUrl = \App\Support\WeddingHelper::whatsappUrl($guest->phone, $waMsg);
                            $rsvp = $guest->rsvps->first();
                        @endphp
                        <tr>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $loop->iteration }}</td>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-[#182621]">{{ $guest->name }}</div>
                                @if($guest->category)
                                    <span class="text-[11px] text-[#5A6963]">{{ $guest->category }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-xs">{{ $guest->phone ?: '-' }}</td>
                            <td class="py-3 px-3">
                                <form action="{{ route('guest-portal.guests.toggle-sent', [$token, $guest->id]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $guest->is_invited ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $guest->is_invited ? '✓ Sudah Dikirim' : 'Belum Dikirim' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-3 text-xs">
                                @if($rsvp)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $rsvp->attendance === 'attending' ? 'bg-emerald-100 text-emerald-800' : ($rsvp->attendance === 'not_attending' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $rsvp->attendance === 'attending' ? 'Hadir (' . $rsvp->guest_count . ')' : ($rsvp->attendance === 'not_attending' ? 'Tidak Hadir' : 'Ragu-ragu') }}
                                    </span>
                                @else
                                    <span class="text-[#5A6963]">Belum RSVP</span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button" onclick="copyTextWithAlert(@json($personalLink), 'Link personal')"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#FAF7F2] border border-[#E6DEC8] text-xs font-semibold text-[#1A3C34] hover:bg-[#E6DEC8]">
                                        📋 Salin Link
                                    </button>
                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                       class="px-2.5 py-1.5 rounded-lg bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold hover:bg-[#1A3C34]">
                                        💬 Kirim WA
                                    </a>
                                    <form action="{{ route('guest-portal.guests.destroy', [$token, $guest->id]) }}" method="POST"
                                          class="js-confirm-delete inline" data-confirm="Hapus tamu {{ $guest->name }} dari daftar?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-[#5A6963]">
                                Belum ada tamu terdaftar. Tambahkan tamu menggunakan formulir di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
