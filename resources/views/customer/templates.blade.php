@extends('layouts.app')

@section('title', 'Pilih Template Undangan — OurWedding')

@section('content')
@php
    $siteName = \App\Support\WeddingHelper::setting('website_name', 'OurWedding');
    $waReqMsg = "Halo Admin {$siteName}, saya ingin request kuota pembuatan undangan.\nNama: {$user->name}\nEmail: {$user->email}";
    $waReqUrl = \App\Support\WeddingHelper::whatsappUrl($adminWhatsapp, $waReqMsg);
    $hasQuota = ($user->quota ?? 0) > 0;
@endphp

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif-display text-3xl font-bold text-[#1A3C34]">Pilih Template Undangan</h1>
            <p class="text-sm text-[#5A6963] mt-1">Hanya template aktif yang tampil. Saldo kuota Anda saat ini: <strong class="text-[#1A3C34]">{{ $user->quota ?? 0 }}</strong></p>
        </div>

        @if(!$hasQuota)
            <a href="{{ $waReqUrl }}" target="_blank" rel="noopener"
               class="px-5 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition text-center">
                💬 Request Kuota via WhatsApp
            </a>
        @endif
    </div>

    @if(!$hasQuota)
        <div class="rounded-2xl p-4 bg-amber-50 border border-amber-200 text-xs text-amber-900">
            <strong>Kuota Anda 0:</strong> Anda tetap dapat melihat Demo setiap tema, namun tombol pembuatan undangan dinonaktifkan hingga Admin mengisi kuota Anda.
        </div>
    @endif

    @if($templates->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($templates as $template)
                @php
                    $thumbUrl = \App\Support\WeddingHelper::mediaUrl($template->thumbnail, 'images/default-cover.svg');
                    $demoUrl = $template->demo_url ?: route('templates.demo', $template->slug);
                @endphp
                <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl overflow-hidden shadow-sm flex flex-col">
                    <div class="aspect-[4/3] overflow-hidden bg-[#1A3C34]/5">
                        <img src="{{ $thumbUrl }}" alt="{{ $template->name }}" loading="lazy" class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h2 class="font-serif-display text-xl font-bold text-[#1A3C34]">{{ $template->name }}</h2>
                            <p class="text-xs text-[#5A6963] mt-2 leading-relaxed">{{ $template->description }}</p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-[#E6DEC8] flex items-center gap-2">
                            <a href="{{ $demoUrl }}" target="_blank" rel="noopener"
                               class="flex-1 text-center py-2.5 rounded-xl border border-[#1A3C34] text-[#1A3C34] text-xs font-semibold hover:bg-[#1A3C34] hover:text-[#FAF7F2] transition">
                                👁 Demo
                            </a>
                            @if($hasQuota)
                                <a href="{{ route('customer.invitations.create', $template->id) }}"
                                   class="flex-1 text-center py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition">
                                    Gunakan Tema
                                </a>
                            @else
                                <button type="button" onclick="alertQuotaZero()"
                                        class="flex-1 text-center py-2.5 rounded-xl bg-gray-200 text-gray-500 text-xs font-semibold cursor-not-allowed">
                                    Kuota 0 (Nonaktif)
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-10 text-center text-sm text-[#5A6963]">
            Belum ada template aktif yang tersedia.
        </div>
    @endif
</div>

@push('scripts')
<script>
    function alertQuotaZero() {
        Swal.fire({
            icon: 'warning',
            title: 'Kuota Undangan Habis',
            text: 'Saldo kuota Anda 0. Ajukan request kuota via WhatsApp ke Admin untuk mulai membuat undangan.',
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
