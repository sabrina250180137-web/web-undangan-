@extends('layouts.app')

@section('title', 'Data Tamu & RSVP — Admin')
@section('page_title', 'Data Tamu & RSVP')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Total RSVP</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">{{ $totalRsvp }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Konfirmasi Hadir</span>
            <div class="font-serif-display text-2xl font-bold text-emerald-700 mt-1">{{ $hadirCount }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Tidak Hadir</span>
            <div class="font-serif-display text-2xl font-bold text-red-700 mt-1">{{ $tidakHadirCount }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-4 shadow-sm">
            <span class="text-xs text-[#5A6963]">Est. Tamu Hadir</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">{{ $totalGuests }}</div>
        </div>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <form action="{{ route('admin.rsvps.index') }}" method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama tamu atau judul undangan..."
                   class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            <select name="attendance" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <option value="">Semua Kehadiran</option>
                <option value="attending" @selected($attendance === 'attending')>Hadir</option>
                <option value="not_attending" @selected($attendance === 'not_attending')>Tidak Hadir</option>
                <option value="undecided" @selected($attendance === 'undecided')>Ragu-ragu</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Cari</button>
            <a href="{{ route('admin.rsvps.index') }}" class="px-4 py-2 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[750px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Nama Tamu</th>
                        <th class="py-3 px-3">Undangan</th>
                        <th class="py-3 px-3">Kehadiran</th>
                        <th class="py-3 px-3">Jumlah</th>
                        <th class="py-3 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($rsvps as $rsvp)
                        <tr>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $rsvps->firstItem() + $loop->index }}</td>
                            <td class="py-3 px-3 font-semibold">{{ $rsvp->guest_name }}</td>
                            <td class="py-3 px-3 text-xs">{{ $rsvp->invitation->title ?? '-' }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ in_array($rsvp->attendance, ['attending', 'hadir']) ? 'bg-emerald-100 text-emerald-800' : (in_array($rsvp->attendance, ['not_attending', 'tidak_hadir']) ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ in_array($rsvp->attendance, ['attending', 'hadir']) ? 'Hadir' : (in_array($rsvp->attendance, ['not_attending', 'tidak_hadir']) ? 'Tidak Hadir' : 'Ragu-ragu') }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-xs">{{ $rsvp->guest_count ?? 0 }} orang</td>
                            <td class="py-3 px-3">
                                <div class="flex gap-1.5">
                                    <a href="{{ route('admin.rsvps.show', $rsvp->id) }}" class="px-2.5 py-1.5 rounded-lg border border-[#E6DEC8] text-xs font-semibold text-[#1A3C34]">Detail</a>
                                    <form action="{{ route('admin.rsvps.destroy', $rsvp->id) }}" method="POST"
                                          class="js-confirm-delete inline" data-confirm="Hapus data RSVP dari {{ $rsvp->guest_name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-sm text-[#5A6963]">Belum ada data RSVP.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $rsvps->links() }}</div>
    </div>
</div>
@endsection
