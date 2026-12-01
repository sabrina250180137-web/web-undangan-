{{-- In-Page Maps Modal (agar tombol Kembali langsung kembali ke halaman undangan) --}}
<div id="mapsModal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm opacity-0 transition-opacity duration-300" onclick="if(event.target === this) closeMapsModal()">
    <div id="mapsModalCard" class="w-full max-w-3xl rounded-2xl overflow-hidden bg-[#FFFDF9] border border-[#C5A059] shadow-2xl transform scale-95 transition-transform duration-300">
        <div class="flex items-center justify-between px-4 py-3 bg-[#1A3C34] text-[#FAF7F2]">
            <button type="button" onclick="closeMapsModal()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/15 hover:bg-white/25 transition cursor-pointer">
                ← Kembali
            </button>
            <h4 id="mapsModalTitle" class="text-sm font-semibold truncate px-3">Lokasi Acara</h4>
            <a id="mapsExternalLink" href="#" target="_blank" rel="noopener noreferrer"
               class="text-xs font-semibold text-[#E6C27A] hover:underline whitespace-nowrap">
                Buka App ↗
            </a>
        </div>
        <div class="w-full h-[65vh] min-h-[320px] bg-[#EDE3D2]">
            <iframe id="mapsModalIframe" src="" class="w-full h-full border-0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>

{{-- Floating Music Control + Safe YouTube Player + Countdown & Copy Wallet Scripts --}}
@if(!empty($youtubeId))
    <div class="fixed bottom-5 right-5 z-50 flex items-center gap-2">
        <button id="musicToggleBtn" type="button" onclick="toggleBackgroundMusic()"
                class="flex items-center gap-2 px-4 py-2.5 rounded-full shadow-lg border text-xs font-semibold transition"
                style="background-color: var(--tpl-primary); color: #FAF7F2; border-color: var(--tpl-secondary);"
                aria-label="Putar atau jeda musik latar">
            <span id="musicIcon">▶</span>
            <span id="musicLabel">Putar · Di Akhir Perang (Nadin Amizah)</span>
        </button>
    </div>
    <div id="ytPlayerWrapper" class="fixed -left-[9999px] -top-[9999px] w-1 h-1 opacity-0 pointer-events-none" aria-hidden="true">
        <div id="ytPlayerFrame"></div>
    </div>
@endif

<script>
    // 1. Open Invitation Gate with Smooth Transition
    function openInvitation() {
        const cover = document.getElementById('invitation-cover');
        const mainContent = document.getElementById('invitation-main');
        document.body.classList.remove('cover-lock');
        if (mainContent) {
            mainContent.classList.remove('hidden');
            mainContent.style.opacity = '0';
            mainContent.style.transform = 'translateY(14px)';
            mainContent.style.transition = 'opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1)';
            requestAnimationFrame(() => {
                mainContent.style.opacity = '1';
                mainContent.style.transform = 'translateY(0)';
            });
        }
        if (cover) {
            cover.style.transition = 'opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1)';
            cover.style.opacity = '0';
            cover.style.transform = 'scale(1.03) translateY(-16px)';
            setTimeout(() => { cover.style.display = 'none'; }, 600);
        }
        if (typeof startMusicIfReady === 'function') {
            startMusicIfReady();
        }
    }

    // 2. Countdown Timer
    (function initCountdown() {
        const target = new Date(@json($countdownIso)).getTime();
        const elDays = document.getElementById('cd-days');
        const elHours = document.getElementById('cd-hours');
        const elMinutes = document.getElementById('cd-minutes');
        const elSeconds = document.getElementById('cd-seconds');
        if (!elDays || isNaN(target)) return;

        function tick() {
            const now = Date.now();
            const diff = Math.max(0, target - now);
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);
            elDays.textContent = String(days).padStart(2, '0');
            elHours.textContent = String(hours).padStart(2, '0');
            elMinutes.textContent = String(mins).padStart(2, '0');
            elSeconds.textContent = String(secs).padStart(2, '0');
        }
        tick();
        setInterval(tick, 1000);
    })();

    // 3. Copy Account Number
    function copyWalletNumber(accNumber, bankName) {
        const notify = () => Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'No. rekening ' + bankName + ' disalin!',
            showConfirmButton: false,
            timer: 2200
        });
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(accNumber).then(notify).catch(() => legacyCopy(accNumber, notify));
        } else {
            legacyCopy(accNumber, notify);
        }
    }
    function legacyCopy(txt, cb) {
        const el = document.createElement('textarea');
        el.value = txt;
        el.style.position = 'fixed';
        el.style.opacity = '0';
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        if (cb) cb();
    }

    // 4. Demo Notice
    function demoSubmitNotice(e, kind) {
        e.preventDefault();
        Swal.fire({
            icon: 'info',
            title: 'Mode Demo Template',
            text: 'Form ' + kind + ' berfungsi penuh pada undangan asli yang telah dibuat customer.',
            confirmButtonColor: '#1A3C34'
        });
    }

    // 5. Flash Alerts (RSVP / Wish submission)
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Terima Kasih',
                text: @json(session('success')),
                confirmButtonColor: '#1A3C34'
            });
            // Auto open invitation if user just submitted RSVP/Wish
            if (document.getElementById('invitation-cover')) {
                openInvitation();
            }
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: @json(session('error')),
                confirmButtonColor: '#1A3C34'
            });
            if (document.getElementById('invitation-cover')) {
                openInvitation();
            }
        @endif
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Periksa Input',
                text: @json($errors->first()),
                confirmButtonColor: '#1A3C34'
            });
            if (document.getElementById('invitation-cover')) {
                openInvitation();
            }
        @endif
    });

    // 6. Safe YouTube Background Music Controller (Manual Play/Pause + Open Trigger)
    @if(!empty($youtubeId))
        let ytPlayer = null;
        let isMusicPlaying = false;
        let ytApiReady = false;
        let fallbackAudioCtx = null;
        let fallbackTimer = null;

        function updateMusicUI(playing) {
            isMusicPlaying = playing;
            const icon = document.getElementById('musicIcon');
            const label = document.getElementById('musicLabel');
            if (icon) icon.textContent = playing ? '⏸' : '▶';
            if (label) label.textContent = playing ? 'Jeda Musik' : 'Putar Musik';
        }

        function startFallbackMelody() {
            stopFallbackMelody();
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            fallbackAudioCtx = new AudioCtx();
            if (fallbackAudioCtx.state === 'suspended') {
                fallbackAudioCtx.resume();
            }
            // Gentle romantic wedding arpeggio (C - G - Am - F)
            const notes = [261.63, 329.63, 392.00, 523.25, 392.00, 329.63, 293.66, 392.00, 493.88, 587.33, 493.88, 392.00, 220.00, 261.63, 329.63, 440.00, 329.63, 261.63, 174.61, 220.00, 261.63, 349.23, 261.63, 220.00];
            let step = 0;
            const playNote = () => {
                if (!fallbackAudioCtx) return;
                const now = fallbackAudioCtx.currentTime;
                const osc = fallbackAudioCtx.createOscillator();
                const gain = fallbackAudioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(notes[step % notes.length], now);
                gain.gain.setValueAtTime(0.001, now);
                gain.gain.exponentialRampToValueAtTime(0.12, now + 0.06);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.75);
                osc.connect(gain);
                gain.connect(fallbackAudioCtx.destination);
                osc.start(now);
                osc.stop(now + 0.8);
                step++;
            };
            playNote();
            fallbackTimer = setInterval(playNote, 520);
        }

        function stopFallbackMelody() {
            if (fallbackTimer) {
                clearInterval(fallbackTimer);
                fallbackTimer = null;
            }
            if (fallbackAudioCtx) {
                try { fallbackAudioCtx.close(); } catch (e) {}
                fallbackAudioCtx = null;
            }
        }

        function onYouTubeIframeAPIReady() {
            try {
                ytPlayer = new YT.Player('ytPlayerFrame', {
                    height: '1',
                    width: '1',
                    videoId: @json($youtubeId),
                    playerVars: {
                        autoplay: 0,
                        controls: 0,
                        loop: 1,
                        playlist: @json($youtubeId),
                        rel: 0
                    },
                    events: {
                        onReady: function () { ytApiReady = true; },
                        onStateChange: function (e) {
                            if (e.data === YT.PlayerState.PLAYING) {
                                stopFallbackMelody();
                                updateMusicUI(true);
                            }
                            if (e.data === YT.PlayerState.PAUSED || e.data === YT.PlayerState.ENDED) updateMusicUI(false);
                        }
                    }
                });
            } catch (err) {
                console.warn('YouTube player fallback active');
            }
        }

        function startMusicIfReady() {
            try {
                if (ytPlayer && ytApiReady && typeof ytPlayer.playVideo === 'function') {
                    if (typeof ytPlayer.unMute === 'function') ytPlayer.unMute();
                    if (typeof ytPlayer.setVolume === 'function') ytPlayer.setVolume(80);
                    ytPlayer.playVideo();
                    updateMusicUI(true);
                    setTimeout(() => {
                        if (isMusicPlaying && ytPlayer && typeof ytPlayer.getPlayerState === 'function' && ytPlayer.getPlayerState() !== 1) {
                            startFallbackMelody();
                        }
                    }, 1000);
                } else {
                    startFallbackMelody();
                    updateMusicUI(true);
                }
            } catch (err) {
                startFallbackMelody();
                updateMusicUI(true);
            }
        }

        function toggleBackgroundMusic() {
            try {
                if (isMusicPlaying) {
                    if (ytPlayer && ytApiReady && typeof ytPlayer.pauseVideo === 'function') {
                        ytPlayer.pauseVideo();
                    }
                    stopFallbackMelody();
                    updateMusicUI(false);
                } else {
                    startMusicIfReady();
                }
            } catch (err) {
                startFallbackMelody();
                updateMusicUI(true);
            }
        }

        (function loadYtScript() {
            const tag = document.createElement('script');
            tag.src = 'https://www.youtube.com/iframe_api';
            tag.onerror = function () { /* Offline safe: button remains clickable without throwing */ };
            document.head.appendChild(tag);
        })();
    @endif

    // 7. In-Page Maps Modal with Smooth Transition
    function openMapsModal(url, title) {
        const modal = document.getElementById('mapsModal');
        const card = document.getElementById('mapsModalCard');
        const iframe = document.getElementById('mapsModalIframe');
        const titleEl = document.getElementById('mapsModalTitle');
        const extLink = document.getElementById('mapsExternalLink');
        if (!modal || !iframe) {
            window.open(url, '_blank');
            return;
        }
        if (titleEl) titleEl.textContent = title || 'Lokasi Acara';
        if (extLink) extLink.href = url;
        const cleanQuery = (title && !title.startsWith('http')) ? title : url;
        const embedUrl = (url && url.includes('/embed'))
            ? url
            : 'https://maps.google.com/maps?hl=id&q=' + encodeURIComponent(cleanQuery) + '&t=&z=15&ie=UTF8&iwloc=B&output=embed';
        iframe.src = embedUrl;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            if (card) card.classList.remove('scale-95');
        });
    }

    function closeMapsModal() {
        const modal = document.getElementById('mapsModal');
        const card = document.getElementById('mapsModalCard');
        const iframe = document.getElementById('mapsModalIframe');
        if (!modal) return;
        modal.classList.add('opacity-0');
        if (card) card.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (iframe) iframe.src = '';
        }, 300);
    }
</script>
