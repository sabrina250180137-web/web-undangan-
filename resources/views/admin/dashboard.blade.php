@extends('layouts.app')

@section('title', 'Dashboard Admin — OurWedding')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    {{-- Welcome Banner --}}
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[11px] uppercase tracking-widest bg-[#C5A059]/20 text-[#C5A059] font-semibold mb-2">
                Administration Overview
            </span>
            <h2 class="font-serif-display text-2xl sm:text-3xl font-bold">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="text-xs sm:text-sm text-[#FAF7F2]/80 mt-1">Pantau pengguna, kuota, undangan aktif, template Nusantara, dan log aktivitas sistem.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.invitations.create') }}" class="px-4 py-2.5 rounded-xl bg-[#C5A059] hover:bg-[#DFC389] text-[#182621] text-xs font-bold transition">
                + Buat Undangan Customer
            </a>
            <a href="{{ route('admin.quotas.index') }}" class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-[#FAF7F2] text-xs font-semibold transition">
                Kelola Kuota
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-5 shadow-sm">
            <span class="text-xs text-[#5A6963]">Total Customer</span>
            <div class="font-serif-display text-3xl font-bold text-[#1A3C34] mt-1">{{ number_format($customerCount) }}</div>
            <div class="text-[11px] text-[#5A6963] mt-1">Total user: {{ $totalUsers }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-5 shadow-sm">
            <span class="text-xs text-[#5A6963]">Total Undangan</span>
            <div class="font-serif-display text-3xl font-bold text-[#1A3C34] mt-1">{{ number_format($invitationCount) }}</div>
            <div class="text-[11px] text-[#5A6963] mt-1">Aktif: {{ $publishedCount }} · Expired: {{ $expiredCount }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-5 shadow-sm">
            <span class="text-xs text-[#5A6963]">Total Template</span>
            <div class="font-serif-display text-3xl font-bold text-[#1A3C34] mt-1">{{ number_format($templateCount) }}</div>
            <div class="text-[11px] text-[#5A6963] mt-1">Siap digunakan customer</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-5 shadow-sm">
            <span class="text-xs text-[#5A6963]">Total RSVP / Tamu</span>
            <div class="font-serif-display text-3xl font-bold text-[#1A3C34] mt-1">{{ number_format($rsvpCount) }}</div>
            <div class="text-[11px] text-[#5A6963] mt-1">Hadir: {{ $rsvpHadirCount }} · Tamu: {{ $guestCount }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Customer Terbaru --}}
        <div class="lg:col-span-7 bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-serif-display text-xl font-bold text-[#1A3C34]">Customer Terbaru</h3>
                <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-[#2D5A4C] hover:underline">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                            <th class="py-2.5 px-3">Nama</th>
                            <th class="py-2.5 px-3">Email</th>
                            <th class="py-2.5 px-3">Kuota</th>
                            <th class="py-2.5 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6DEC8]">
                        @forelse($recentUsers as $u)
                            <tr>
                                <td class="py-2.5 px-3 font-semibold text-[#182621]">{{ $u->name }}</td>
                                <td class="py-2.5 px-3 text-xs text-[#5A6963]">{{ $u->email }}</td>
                                <td class="py-2.5 px-3 font-bold text-[#1A3C34]">{{ $u->quota ?? 0 }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-xs text-[#5A6963]">Belum ada customer terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Log Aktivitas Terbaru --}}
        <div class="lg:col-span-5 bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-serif-display text-xl font-bold text-[#1A3C34]">Aktivitas Terbaru</h3>
                <a href="{{ route('admin.activities.index') }}" class="text-xs font-semibold text-[#2D5A4C] hover:underline">Semua Log →</a>
            </div>
            <div class="divide-y divide-[#E6DEC8]">
                @forelse($recentActivities as $act)
                    <div class="py-3">
                        <div class="flex items-center justify-between text-xs">
                            <strong class="text-[#1A3C34]">{{ $act->activity }}</strong>
                            <span class="text-[#5A6963]">{{ $act->created_at?->format('d M H:i') }}</span>
                        </div>
                        <p class="text-xs text-[#5A6963] mt-0.5">{{ $act->description }}</p>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-[#5A6963]">Belum ada log aktivitas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
