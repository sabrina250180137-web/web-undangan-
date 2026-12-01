@if(!empty($isDemoMode))
<button type="button"
        onclick="if (window.history.length > 1 && document.referrer) { window.history.back(); } else { window.location.href = '{{ route('home') }}'; }"
        class="fixed top-4 left-4 z-[60] inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-semibold tracking-wide text-white bg-black/55 hover:bg-black/75 backdrop-blur-md border border-white/25 shadow-lg transition-all duration-200 hover:-translate-x-0.5 cursor-pointer"
        aria-label="Kembali ke halaman sebelumnya">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
    <span>Kembali</span>
</button>
@endif
