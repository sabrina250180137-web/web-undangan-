@extends('layouts.app')

@section('title', 'Undangan Saya — OurWedding')

@section('content')
@php
    $siteName = \App\Support\WeddingHelper::setting('website_name', 'OurWedding');
    $waReqMsg = "Halo Admin {$siteName}, saya ingin request penambahan kuota pembuatan undangan.\nNama: {$user->name}\nEmail: {$user->email}";
    $waReqUrl = \App\Support\WeddingHelper::whatsappUrl($adminWhatsapp, $waReqMsg);
    $hasQuota = ($user->quota ?? 0) > 0;
@endphp

<div class="space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <h1 class="font-serif-display text-2xl sm:text-3xl font-bold">Undangan Saya ({{ $totalInvitations }})</h1>
            <p class="text-xs sm:text-sm text-[#FAF7F2]/80 mt-1">
                Masa tayang setiap undangan adalah <strong>4 bulan</strong> sejak dibuat. Saldo Kuota: <strong class="text-[#C5A059]">{{ $user->quota ?? 0 }}</strong>
            </p>
        </div>

        <div class="flex flex-wrap gap-2.5">
            @if($hasQuota)
                <a href="{{ route('customer.templates') }}"
                   class="px-5 py-2.5 rounded-xl bg-[#C5A059] hover:bg-[#DFC389] text-[#182621] text-xs font-bold transition">
                    + Buat Undangan
                </a>
            @else
                <button type="button" onclick="showQuotaZeroAlert()"
                        class="px-5 py-2.5 rounded-xl bg-white/15 text-[#FAF7F2]/70 text-xs font-semibold cursor-not-allowed">
                    + Buat Undangan (Kuota 0)
                </button>
                <a href="{{ $waReqUrl }}" target="_blank" rel="noopener"
                   class="px-5 py-2.5 rounded-xl bg-[#C5A059] hover:bg-[#DFC389] text-[#182621] text-xs font-bold transition">
                    💬 Request Kuota via WA
                </a>
            @endif
        </div>
    </div>

    @if(!$hasQuota)
        <div class="rounded-2xl p-4 bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-amber-900">
            <span><strong>Kuota Anda 0.</strong> Hubungi Admin via WhatsApp untuk menambah kuota pembuatan undangan baru.</span>
            <a href="{{ $waReqUrl }}" target="_blank" rel="noopener" class="font-bold underline text-[#1A3C34]">Request Kuota Sekarang →</a>
        </div>
    @endif

    @if($invitations->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($invitations as $invitation)
                @php
                    $thumbUrl = \App\Support\WeddingHelper::mediaUrl($invitation->thumbnail_path, 'images/default-cover.svg');
                    $isExpired = $invitation->isExpired();
                    $isSoon = $invitation->isExpiringSoon(14);
                    $daysLeft = $invitation->expires_at ? (int) now()->diffInDays($invitation->expires_at, false) : null;
                @endphp
                <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl overflow-hidden shadow-sm flex flex-col">
                    <div class="aspect-[16/10] bg-[#1A3C34]/5 relative overflow-hidden">
                        <img src="{{ $thumbUrl }}" alt="{{ $invitation->title }}" loading="lazy" class="w-full h-full object-cover">
                        <div class="absolute top-3 right-3">
                            @if($isExpired)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-red-600 text-white shadow">Masa Tayang Berakhir</span>
                            @elseif($isSoon)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-500 text-white shadow">Sisa {{ max(0, $daysLeft) }} hari</span>
                            @elseif($daysLeft !== null)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#1A3C34] text-[#FAF7F2] shadow">Sisa {{ $daysLeft }} hari</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h2 class="font-serif-display text-lg font-bold text-[#1A3C34]">{{ $invitation->title }}</h2>
                            <p class="text-xs text-[#5A6963] mt-1">
                                {{ $invitation->groom_nickname ?: $invitation->groom_full_name }} &amp; {{ $invitation->bride_nickname ?: $invitation->bride_full_name }}
                            </p>
                            <div class="mt-3 text-xs text-[#5A6963] space-y-1">
                                <div>Tema: <strong class="text-[#182621]">{{ $invitation->template?->name ?? '-' }}</strong></div>
                                <div>Slug: <code class="text-[11px] bg-[#FAF7F2] px-1.5 py-0.5 rounded border border-[#E6DEC8]">{{ $invitation->slug }}</code></div>
                                <div>Berakhir: <strong class="text-[#182621]">{{ $invitation->expires_at ? $invitation->expires_at->format('d M Y') : '-' }}</strong></div>
                            </div>
                        </div>

                        {{-- CATATAN BRD (BR-04 / FR-INV-02): Customer TIDAK boleh melihat tombol hapus --}}
                        <div class="mt-5 pt-4 border-t border-[#E6DEC8] grid grid-cols-2 gap-2">
                            <a href="{{ route('invitations.show', $invitation->slug) }}" target="_blank"
                               class="text-center py-2 px-2.5 rounded-xl border border-[#1A3C34] text-[#1A3C34] text-xs font-semibold hover:bg-[#1A3C34] hover:text-[#FAF7F2] transition">
                                👁 Pratinjau
                            </a>
                            <a href="{{ route('customer.invitations.edit', $invitation->id) }}"
                               class="text-center py-2 px-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition">
                                ✎ Edit
                            </a>
                            <a href="{{ route('customer.invitations.guests', $invitation->id) }}"
                               class="text-center py-2 px-2.5 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] text-[#182621] text-xs font-semibold hover:bg-[#E6DEC8] transition">
                                👥 Kelola Tamu
                            </a>
                            <a href="{{ route('customer.invitations.rsvps', $invitation->id) }}"
                               class="text-center py-2 px-2.5 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8] text-[#182621] text-xs font-semibold hover:bg-[#E6DEC8] transition">
                                📩 RSVP &amp; Ucapan
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">{{ $invitations->links() }}</div>
    @else
        <div class="bg-[#FFFDF9] border border-dashed border-[#E6DEC8] rounded-2xl p-12 text-center">
            <div class="text-4xl mb-3">💌</div>
            <h3 class="font-serif-display text-xl font-bold text-[#1A3C34]">Belum Ada Undangan</h3>
            <p class="text-xs text-[#5A6963] mt-1 mb-5">Mulai buat undangan pernikahan digital pertama Anda.</p>
            @if($hasQuota)
                <a href="{{ route('customer.templates') }}" class="inline-block px-6 py-3 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">
                    + Pilih Template &amp; Buat
                </a>
            @else
                <a href="{{ $waReqUrl }}" target="_blank" rel="noopener" class="inline-block px-6 py-3 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">
                    💬 Request Kuota via WhatsApp
                </a>
            @endif
        </div>
    @endif
</div>

@push('scripts')
<script>
    function showQuotaZeroAlert() {
        Swal.fire({
            icon: 'warning',
            title: 'Kuota Undangan Anda 0',
            text: 'Anda tidak dapat membuat undangan baru saat kuota 0. Ajukan penambahan kuota ke Admin melalui WhatsApp.',
            showCancelButton: true,
            confirmButtonColor: '#1A3C34',
            cancelButtonColor: '#5A6963',
            confirmButtonText: 'Request Kuota via WhatsApp',
            cancelButtonText: 'Tutup'
        }).then((res) => {
            if (res.isConfirmed) {
                window.open(@json($waReqUrl), '_blank');
            }
        });
    }
</script>
@endpush
@endsection
