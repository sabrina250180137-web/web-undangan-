{{-- RSVP & Ucapan Section (Shared across all cultural templates, themed via CSS vars) --}}
<section id="rsvp-ucapan" class="py-16 px-4 sm:px-6 max-w-4xl mx-auto">
    <div class="text-center mb-10">
        <p class="text-xs uppercase tracking-[0.28em] font-semibold mb-2" style="color: var(--tpl-secondary);">Konfirmasi & Doa Restu</p>
        <h2 class="tpl-heading text-3xl sm:text-4xl font-bold" style="color: var(--tpl-primary);">RSVP &amp; Ucapan</h2>
        <p class="text-sm mt-2 opacity-80">Doa restu serta konfirmasi kehadiran Bapak/Ibu/Saudara/i sangat berarti bagi kami.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- FORM RSVP --}}
        <div class="rounded-2xl p-6 shadow-sm border bg-[#FFFDF9]" style="border-color: color-mix(in srgb, var(--tpl-secondary) 40%, #E6DEC8);">
            <h3 class="tpl-heading text-xl font-bold mb-1" style="color: var(--tpl-primary);">Konfirmasi Kehadiran (RSVP)</h3>
            <p class="text-xs opacity-75 mb-4">Mohon konfirmasi kehadiran agar kami dapat mempersiapkan penyambutan terbaik.</p>

            @if($isDemoMode)
                <form onsubmit="demoSubmitNotice(event, 'RSVP')" class="space-y-3.5 text-left">
            @else
                <form action="{{ route('invitations.rsvp.store', $invitation->slug) }}" method="POST" class="space-y-3.5 text-left">
                    @csrf
                    @if(!empty($guestObj))
                        <input type="hidden" name="guest_code" value="{{ $guestObj->invitation_code }}">
                    @endif
            @endif
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Tamu *</label>
                    <input type="text" name="guest_name" required
                           value="{{ old('guest_name', $guestNameDisplay ?? '') }}"
                           {{ !empty($guestObj) ? 'readonly' : '' }}
                           placeholder="Nama lengkap Anda"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Nomor HP / WhatsApp (Opsional)</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $guestObj?->phone ?? '') }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Status Kehadiran *</label>
                        <select name="attendance" required class="w-full px-3 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none">
                            <option value="attending" @selected(($existingPersonalRsvp?->attendance ?? '') === 'attending')>Hadir</option>
                            <option value="not_attending" @selected(($existingPersonalRsvp?->attendance ?? '') === 'not_attending')>Tidak Hadir</option>
                            <option value="undecided" @selected(($existingPersonalRsvp?->attendance ?? '') === 'undecided')>Ragu-ragu</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Jumlah Orang *</label>
                        <input type="number" name="guest_count" min="1" max="20" required
                               value="{{ old('guest_count', $existingPersonalRsvp?->guest_count ?? 1) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl font-semibold text-sm tpl-btn-primary shadow-sm">
                    {{ $existingPersonalRsvp ? 'Perbarui Konfirmasi RSVP' : 'Kirim Konfirmasi RSVP' }}
                </button>
            </form>

            @if($existingPersonalRsvp)
                <div class="mt-3 p-3 rounded-xl text-xs bg-[#1A3C34]/5 border border-[#1A3C34]/20 text-[#1A3C34]">
                    RSVP Anda tercatat:
                    <strong>
                        {{ $existingPersonalRsvp->attendance === 'attending' ? 'Hadir' : ($existingPersonalRsvp->attendance === 'not_attending' ? 'Tidak Hadir' : 'Ragu-ragu') }}
                    </strong>
                    ({{ $existingPersonalRsvp->guest_count }} orang).
                </div>
            @endif
        </div>

        {{-- FORM UCAPAN & DOA --}}
        <div class="rounded-2xl p-6 shadow-sm border bg-[#FFFDF9]" style="border-color: color-mix(in srgb, var(--tpl-secondary) 40%, #E6DEC8);">
            <h3 class="tpl-heading text-xl font-bold mb-1" style="color: var(--tpl-primary);">Kirim Ucapan &amp; Doa</h3>
            <p class="text-xs opacity-75 mb-4">
                @if(!empty($guestObj))
                    Tamu undangan personal dapat mengirimkan satu ucapan terbaik untuk mempelai.
                @else
                    Tuliskan doa dan harapan terbaik Anda untuk kedua mempelai.
                @endif
            </p>

            @if(!empty($guestObj) && !empty($existingPersonalWish))
                <div class="rounded-xl p-4 border bg-[#FAF7F2]" style="border-color: var(--tpl-secondary);">
                    <div class="text-xs font-semibold uppercase tracking-wider mb-1" style="color: var(--tpl-primary);">Ucapan Anda Telah Terkirim</div>
                    <p class="text-sm font-semibold text-[#182621]">{{ $existingPersonalWish->guest_name }}</p>
                    <p class="text-sm mt-1.5 text-[#5A6963] italic">"{{ $existingPersonalWish->message }}"</p>
                    <p class="text-[11px] mt-2 text-[#5A6963]">Terima kasih atas doa restu Anda. Tamu link personal dibatasi satu ucapan per undangan.</p>
                </div>
            @else
                @if($isDemoMode)
                    <form onsubmit="demoSubmitNotice(event, 'Ucapan')" class="space-y-3.5 text-left">
                @else
                    <form action="{{ route('invitations.wish.store', $invitation->slug) }}" method="POST" class="space-y-3.5 text-left">
                        @csrf
                        @if(!empty($guestObj))
                            <input type="hidden" name="guest_code" value="{{ $guestObj->invitation_code }}">
                        @endif
                        {{-- Honeypot & simple anti-spam timestamp --}}
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                @endif
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Pengirim *</label>
                        <input type="text" name="guest_name" required maxlength="120"
                               value="{{ old('guest_name', $guestNameDisplay ?? '') }}"
                               {{ !empty($guestObj) ? 'readonly' : '' }}
                               placeholder="Nama Anda"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Ucapan &amp; Doa *</label>
                        <textarea name="message" rows="4" required maxlength="600"
                                  placeholder="Semoga menjadi keluarga yang sakinah, mawaddah, warahmah..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm focus:outline-none">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl font-semibold text-sm tpl-btn-primary shadow-sm">
                        Kirim Ucapan
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- DAFTAR UCAPAN --}}
    <div class="mt-8 rounded-2xl p-6 shadow-sm border bg-[#FFFDF9]" style="border-color: color-mix(in srgb, var(--tpl-secondary) 40%, #E6DEC8);">
        <div class="flex items-center justify-between mb-4">
            <h3 class="tpl-heading text-xl font-bold" style="color: var(--tpl-primary);">Untaian Doa &amp; Ucapan</h3>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#FAF7F2] border border-[#E6DEC8]" style="color: var(--tpl-primary);">{{ $wishes->count() }} Ucapan</span>
        </div>

        <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
            @forelse($wishes as $wish)
                <div class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DEC8]/80 text-left">
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-sm font-semibold" style="color: var(--tpl-primary);">{{ $wish->guest_name }}</strong>
                        <span class="text-[11px] text-[#5A6963]">{{ $wish->created_at ? \Carbon\Carbon::parse($wish->created_at)->diffForHumans() : 'Baru saja' }}</span>
                    </div>
                    <p class="text-sm mt-1.5 text-[#182621] leading-relaxed">{{ $wish->message }}</p>
                </div>
            @empty
                <div class="text-center py-8 text-sm text-[#5A6963]">
                    Belum ada ucapan yang masuk. Jadilah yang pertama memberikan doa restu!
                </div>
            @endforelse
        </div>
    </div>
</section>
