@extends('layouts.app')

@section('title', 'RSVP & Ucapan — ' . $invitation->title)

@section('content')
<div class="space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-widest text-[#C5A059] font-semibold">Rekap RSVP &amp; Moderasi Ucapan</span>
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold mt-1">{{ $invitation->title }}</h1>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">Data tamu, ucapan, dan RSVP tetap tersimpan dan dapat diunduh meski masa tayang berakhir.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('customer.invitations.export.xlsx', $invitation->id) }}" class="px-4 py-2.5 rounded-xl bg-[#2D5A4C] hover:bg-[#C5A059] hover:text-[#182621] text-[#FAF7F2] text-xs font-bold transition">
                ⬇ Unduh Excel (.xlsx)
            </a>
            <a href="{{ route('customer.invitations.export.pdf', $invitation->id) }}" class="px-4 py-2.5 rounded-xl bg-[#C5A059] hover:bg-[#DFC389] text-[#182621] text-xs font-bold transition">
                ⬇ Unduh PDF (.pdf)
            </a>
            <a href="{{ route('customer.invitations.detail', $invitation->id) }}" class="px-4 py-2.5 rounded-xl bg-white/15 text-[#FAF7F2] text-xs font-semibold">← Detail</a>
        </div>
    </div>

    {{-- Statistik Rekap RSVP --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Total Tamu</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">{{ $summary['total_tamu'] }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Hadir</span>
            <div class="font-serif-display text-2xl font-bold text-emerald-700 mt-1">{{ $summary['hadir'] }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Est. Orang Hadir</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">{{ $summary['total_orang_hadir'] }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Tidak Hadir</span>
            <div class="font-serif-display text-2xl font-bold text-red-700 mt-1">{{ $summary['tidak_hadir'] }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Ragu-ragu</span>
            <div class="font-serif-display text-2xl font-bold text-amber-700 mt-1">{{ $summary['ragu'] }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Belum RSVP</span>
            <div class="font-serif-display text-2xl font-bold text-[#5A6963] mt-1">{{ $summary['belum_rsvp'] }}</div>
        </div>
    </div>

    {{-- Daftar RSVP --}}
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-4">Konfirmasi Kehadiran (RSVP)</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[650px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Nama Tamu</th>
                        <th class="py-3 px-3">No. HP</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Jumlah Orang</th>
                        <th class="py-3 px-3">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($rsvps as $rsvp)
                        <tr>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $loop->iteration }}</td>
                            <td class="py-3 px-3 font-semibold">{{ $rsvp->guest?->name ?? $rsvp->guest_name }}</td>
                            <td class="py-3 px-3 text-xs">{{ $rsvp->phone ?: '-' }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $rsvp->attendance === 'attending' ? 'bg-emerald-100 text-emerald-800' : ($rsvp->attendance === 'not_attending' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $rsvp->attendance === 'attending' ? 'Hadir' : ($rsvp->attendance === 'not_attending' ? 'Tidak Hadir' : 'Ragu-ragu') }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-xs">{{ $rsvp->guest_count ?? 0 }} orang</td>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $rsvp->created_at?->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-sm text-[#5A6963]">Belum ada konfirmasi RSVP.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Moderasi Ucapan & Doa --}}
    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <h2 class="font-serif-display text-xl font-bold text-[#1A3C34] mb-1">Moderasi Ucapan &amp; Doa ({{ $wishes->count() }})</h2>
        <p class="text-xs text-[#5A6963] mb-4">Sembunyikan ucapan agar tidak tampil di undangan publik atau hapus permanen jika tidak pantas.</p>

        <div class="space-y-3">
            @forelse($wishes as $wish)
                <div class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <strong class="text-sm text-[#1A3C34]">{{ $wish->guest_name }}</strong>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $wish->is_visible ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ $wish->is_visible ? 'Tampil' : 'Disembunyikan' }}
                            </span>
                            @if($wish->guest_id)
                                <span class="px-2 py-0.5 rounded-full text-[10px] bg-[#1A3C34]/10 text-[#1A3C34]">Tamu Personal</span>
                            @endif
                        </div>
                        <p class="text-xs sm:text-sm text-[#182621] mt-1">{{ $wish->message }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <form action="{{ route('customer.invitations.wishes.toggle', [$invitation->id, $wish->id]) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-[#E6DEC8] bg-white text-xs font-semibold text-[#1A3C34] hover:bg-[#E6DEC8]">
                                {{ $wish->is_visible ? 'Sembunyikan' : 'Tampilkan' }}
                            </button>
                        </form>
                        <form action="{{ route('customer.invitations.wishes.destroy', [$invitation->id, $wish->id]) }}" method="POST"
                              class="js-confirm-delete" data-confirm="Hapus ucapan dari {{ $wish->guest_name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-sm text-[#5A6963]">Belum ada ucapan yang masuk.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
