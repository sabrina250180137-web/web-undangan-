@extends('layouts.app')

@section('title', 'Manajemen Tamu — ' . $invitation->title)

@section('content')
<div class="space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-widest text-[#C5A059] font-semibold">Manajemen Tamu</span>
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold mt-1">{{ $invitation->title }}</h1>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">Total tamu terdaftar: <strong>{{ $guests->count() }}</strong></p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('customer.invitations.rsvps', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-[#C5A059] text-[#182621] text-xs font-bold">Lihat RSVP &amp; Ekspor</a>
            <a href="{{ route('customer.invitations.detail', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-white/15 text-[#FAF7F2] text-xs font-semibold">← Detail Undangan</a>
        </div>
    </div>

    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Tambah Tamu --}}
        <div class="lg:col-span-7 bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-4">+ Tambah Tamu</h2>
            <form action="{{ route('customer.invitations.guests.store', $invitation->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Tamu *</label>
                    <input type="text" name="name" required placeholder="Bapak Ahmad & Keluarga" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nomor WhatsApp</label>
                    <input type="text" name="phone" placeholder="0812xxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Kategori</label>
                    <input type="text" name="category" placeholder="Keluarga / Teman / VIP" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Grup</label>
                    <input type="text" name="group_name" placeholder="Rekan Kerja" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition">
                        Simpan Tamu
                    </button>
                </div>
            </form>
        </div>

        {{-- Import Excel / CSV --}}
        <div class="lg:col-span-5 bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-2">Import Massal (Excel / CSV)</h2>
                <p class="text-xs text-[#5A6963] leading-relaxed mb-4">
                    Unggah file <code>.csv</code> atau <code>.xlsx</code> dengan urutan kolom:
                    <strong>Nama Tamu, Nomor HP, Kategori, Grup</strong>.
                </p>
            </div>
            <form action="{{ route('customer.invitations.guests.import', $invitation->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="file" name="file" accept=".csv,.txt,.xlsx" required class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2D5A4C] hover:bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold transition">
                    ⬆ Import Daftar Tamu
                </button>
            </form>
        </div>
    </div>

    {{-- Pencarian, Filter & Daftar Tamu --}}
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">Daftar Tamu Personal</h2>
            <form method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, HP, kategori..." class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <select name="rsvp" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                    <option value="">Semua RSVP</option>
                    <option value="done" @selected($rsvpFilter === 'done')>Sudah RSVP</option>
                    <option value="pending" @selected($rsvpFilter === 'pending')>Belum RSVP</option>
                </select>
                <select name="sent" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                    <option value="">Semua Status Kirim</option>
                    <option value="sent" @selected($sentFilter === 'sent')>Sudah Dikirim</option>
                    <option value="unsent" @selected($sentFilter === 'unsent')>Belum Dikirim</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Cari</button>
                <a href="{{ route('customer.invitations.guests', $invitation->id) }}" class="px-3.5 py-2 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Reset</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[860px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Nama Tamu</th>
                        <th class="py-3 px-3">No. HP</th>
                        <th class="py-3 px-3">Status Kirim</th>
                        <th class="py-3 px-3">RSVP</th>
                        <th class="py-3 px-3">Aksi &amp; Bagikan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($guests as $guest)
                        @php
                            $personalLink = route('invitations.show', $invitation->slug) . '?to=' . urlencode($guest->invitation_code);
                            $waMsg = "Assalamu'alaikum Wr. Wb.\nKepada Yth. {$guest->name},\n\nDengan penuh kebahagiaan kami mengundang Bapak/Ibu/Saudara/i ke acara pernikahan kami ({$invitation->groom_nickname} & {$invitation->bride_nickname}).\n\nBuka undangan digital:\n{$personalLink}\n\nTerima kasih atas doa restu Anda.";
                            $waUrl = \App\Support\WeddingHelper::whatsappUrl($guest->phone, $waMsg);
                            $latestRsvp = $guest->rsvps->first();
                        @endphp
                        <tr>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $loop->iteration }}</td>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-[#182621]">{{ $guest->name }}</div>
                                <div class="text-[11px] text-[#5A6963]">{{ $guest->category ?: '-' }} {{ $guest->group_name ? '· ' . $guest->group_name : '' }}</div>
                            </td>
                            <td class="py-3 px-3 text-xs">{{ $guest->phone ?: '-' }}</td>
                            <td class="py-3 px-3">
                                <form action="{{ route('customer.invitations.guests.toggle-sent', [$invitation->id, $guest->id]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $guest->is_invited ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $guest->is_invited ? '✓ Terkirim' : 'Belum Dikirim' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-3 text-xs">
                                @if($latestRsvp)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $latestRsvp->attendance === 'attending' ? 'bg-emerald-100 text-emerald-800' : ($latestRsvp->attendance === 'not_attending' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $latestRsvp->attendance === 'attending' ? 'Hadir (' . $latestRsvp->guest_count . ')' : ($latestRsvp->attendance === 'not_attending' ? 'Tidak Hadir' : 'Ragu-ragu') }}
                                    </span>
                                @else
                                    <span class="text-[#5A6963]">Belum RSVP</span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button" onclick="copyTextWithAlert(@json($personalLink), 'Link personal')"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#FAF7F2] border border-[#E6DEC8] text-xs font-semibold text-[#1A3C34] hover:bg-[#E6DEC8]">
                                        📋 Salin
                                    </button>
                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                       class="px-2.5 py-1.5 rounded-lg bg-[#2D5A4C] text-[#FAF7F2] text-xs font-semibold hover:bg-[#1A3C34]">
                                        💬 WA
                                    </a>
                                    <details class="inline-block">
                                        <summary class="px-2.5 py-1.5 rounded-lg border border-[#E6DEC8] text-xs font-semibold cursor-pointer list-none">Edit</summary>
                                        <form action="{{ route('customer.invitations.guests.update', [$invitation->id, $guest->id]) }}" method="POST"
                                              class="mt-2 p-3 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] space-y-2 w-60">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $guest->name }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                                            <input type="text" name="phone" value="{{ $guest->phone }}" placeholder="No HP" class="w-full px-2.5 py-1.5 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                                            <input type="text" name="category" value="{{ $guest->category }}" placeholder="Kategori" class="w-full px-2.5 py-1.5 rounded-lg border border-[#E6DEC8] bg-white text-xs">
                                            <button type="submit" class="w-full py-1.5 rounded-lg bg-[#1A3C34] text-white text-xs font-semibold">Simpan</button>
                                        </form>
                                    </details>
                                    <form action="{{ route('customer.invitations.guests.destroy', [$invitation->id, $guest->id]) }}" method="POST"
                                          class="js-confirm-delete inline" data-confirm="Yakin ingin menghapus tamu {{ $guest->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-[#5A6963]">Belum ada data tamu pada undangan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
