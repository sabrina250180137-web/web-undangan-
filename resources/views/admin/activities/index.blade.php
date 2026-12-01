@extends('layouts.app')

@section('title', 'Log Aktivitas — Admin')
@section('page_title', 'Log Aktivitas Sistem')

@section('content')
<div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-5">
    <div>
        <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Log Aktivitas</h2>
        <p class="text-xs text-[#5A6963] mt-1">Rekam jejak seluruh aktivitas penting sistem (login, undangan, kuota, perpanjangan, user, dan pengaturan) beserta IP &amp; waktu.</p>
    </div>

    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 items-end">
        <div class="lg:col-span-2">
            <label class="block text-[11px] font-semibold text-[#5A6963] mb-1">Kata Kunci</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari aktivitas atau deskripsi..."
                   class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-[#5A6963] mb-1">User</label>
            <select name="user_id" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <option value="">Semua User</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected((string) $userId === (string) $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-[#5A6963] mb-1">Jenis Aktivitas</label>
            <select name="activity" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
                <option value="">Semua Jenis</option>
                @foreach($activityTypes as $type)
                    <option value="{{ $type }}" @selected($activityType === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-[#5A6963] mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
        </div>
        <div class="flex gap-1.5">
            <div class="flex-1">
                <label class="block text-[11px] font-semibold text-[#5A6963] mb-1">Sampai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            </div>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold h-[34px]">Filter</button>
            <a href="{{ route('admin.activities.index') }}" class="px-3 py-2 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963] h-[34px] flex items-center">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[780px] text-xs">
            <thead>
                <tr class="bg-[#FAF7F2] uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Pelaku</th>
                    <th class="py-3 px-3">Aktivitas</th>
                    <th class="py-3 px-3">Deskripsi</th>
                    <th class="py-3 px-3">IP Address</th>
                    <th class="py-3 px-3">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DEC8]">
                @forelse($activities as $index => $act)
                    <tr>
                        <td class="py-2.5 px-3 text-[#5A6963]">{{ $activities->firstItem() + $index }}</td>
                        <td class="py-2.5 px-3 font-semibold">{{ $act->user?->name ?? 'Tamu / Sistem' }}</td>
                        <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded-full bg-[#1A3C34]/10 text-[#1A3C34] font-semibold">{{ $act->activity }}</span></td>
                        <td class="py-2.5 px-3 text-[#182621]">{{ $act->description ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-[#5A6963]">{{ $act->ip_address ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-[#5A6963]">{{ $act->created_at?->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-[#5A6963]">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $activities->links() }}</div>
</div>
@endsection
