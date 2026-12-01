<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', \App\Support\WeddingHelper::setting('website_name', 'OurWedding'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            DEFAULT: '#1A3C34',
                            dark: '#122B25',
                            sage: '#2D5A4C',
                        },
                        cream: {
                            DEFAULT: '#FAF7F2',
                            ivory: '#FFFDF9',
                            sand: '#E6DEC8',
                        },
                        pine: {
                            DEFAULT: '#182621',
                            muted: '#5A6963',
                        },
                        gold: {
                            DEFAULT: '#C5A059',
                            light: '#DFC389',
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', '"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            animation: pageFadeIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes pageFadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
            background-color: #FAF7F2;
            color: #182621;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .font-serif-display {
            font-family: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
        }
        /* Pagination styling compatible with Laravel Tailwind/Bootstrap views */
        nav[aria-label="Pagination Navigation"] {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
            align-items: center;
        }
        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 0.375rem;
            list-style: none;
            padding: 0;
            margin: 0;
            justify-content: center;
        }
        .pagination li a, .pagination li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.25rem;
            height: 2.25rem;
            padding: 0 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #E6DEC8;
            background: #FFFDF9;
            color: #182621;
            font-size: 0.875rem;
            text-decoration: none;
        }
        .pagination li.active span {
            background: #1A3C34;
            color: #FAF7F2;
            border-color: #1A3C34;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-[#FAF7F2] text-[#182621]">
@php
    $siteName = \App\Support\WeddingHelper::setting('website_name', 'OurWedding');
    $footerText = \App\Support\WeddingHelper::setting('footer_text', 'OurWedding Nusantara — Undangan Pernikahan Digital');
    $adminWa = \App\Support\WeddingHelper::adminWhatsappNumber();
@endphp

@auth
    @if(auth()->user()->role === 'admin')
        {{-- ADMIN SHELL --}}
        <div class="min-h-screen flex bg-[#FAF7F2]">
            {{-- Mobile Sidebar Overlay --}}
            <div id="adminOverlay" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden" onclick="toggleAdminSidebar()"></div>

            {{-- Sidebar --}}
            <aside id="adminSidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-[#1A3C34] text-[#FAF7F2] flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0 border-r border-[#122B25]">
                <div class="px-5 py-5 border-b border-white/10 flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-[#FAF7F2] no-underline">
                        <span class="w-9 h-9 rounded-lg bg-[#C5A059]/20 border border-[#C5A059]/50 flex items-center justify-center text-[#C5A059] font-serif-display font-bold text-lg">O</span>
                        <div>
                            <div class="font-serif-display font-bold text-lg leading-none">{{ $siteName }}</div>
                            <div class="text-[10px] tracking-[0.18em] text-[#C5A059] uppercase mt-1">Admin Panel</div>
                        </div>
                    </a>
                    <button type="button" class="lg:hidden text-[#FAF7F2]/80 hover:text-white p-1" onclick="toggleAdminSidebar()" aria-label="Tutup menu">✕</button>
                </div>

                <div class="px-5 py-4 border-b border-white/10 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#2D5A4C] border border-[#C5A059]/40 flex items-center justify-center font-bold text-[#FAF7F2]">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-[#FAF7F2]/70">Administrator</div>
                    </div>
                </div>

                <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
                    <div class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-widest text-[#C5A059]/80">Utama</div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>🏠</span><span>Dashboard</span>
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-[#C5A059]/80">Pengguna & Kuota</div>
                    <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.customers.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>👥</span><span>Manajemen User</span>
                    </a>
                    <a href="{{ route('admin.quotas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.quotas.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>🎟️</span><span>Manajemen Kuota</span>
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-[#C5A059]/80">Produk & Undangan</div>
                    <a href="{{ route('admin.invitations.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.invitations.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>💌</span><span>Semua Undangan</span>
                    </a>
                    <a href="{{ route('admin.templates.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.templates.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>🎨</span><span>Manajemen Template</span>
                    </a>
                    <a href="{{ route('admin.catalogs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.catalogs.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>🛍️</span><span>Manajemen Katalog</span>
                    </a>
                    <a href="{{ route('admin.rsvps.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.rsvps.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>📩</span><span>Data Tamu & RSVP</span>
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-[#C5A059]/80">Sistem & Laporan</div>
                    <a href="{{ route('admin.activities.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.activities.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>📋</span><span>Log Aktivitas</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>⚙️</span><span>Pengaturan Sistem</span>
                    </a>
                    @if(Route::has('admin.sales.index'))
                        <a href="{{ route('admin.sales.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.sales.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                            <span>📈</span><span>Laporan Penjualan</span>
                        </a>
                    @endif
                    <a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('customer.profile') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold shadow-sm' : 'text-[#FAF7F2]/85 hover:bg-white/10' }}">
                        <span>👤</span><span>Pengaturan Akun</span>
                    </a>
                </nav>

                <div class="p-4 border-t border-white/10 space-y-2">
                    <a href="{{ route('home') }}" class="block text-center text-xs text-[#FAF7F2]/80 hover:text-white py-1.5">Lihat Katalog Publik ↗</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-lg bg-white/10 hover:bg-[#FAF7F2] hover:text-[#1A3C34] text-sm font-medium transition">
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Main Content --}}
            <div class="flex-1 min-w-0 flex flex-col">
                <header class="sticky top-0 z-30 h-16 bg-[#FFFDF9]/95 backdrop-blur border-b border-[#E6DEC8] px-4 sm:px-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg bg-[#1A3C34] text-[#FAF7F2]" aria-label="Buka menu">☰</button>
                        <h1 class="font-serif-display text-lg font-semibold text-[#1A3C34] truncate">@yield('page_title', 'Panel Administrator')</h1>
                    </div>
                    <div class="flex items-center gap-3 text-xs sm:text-sm text-[#5A6963]">
                        <span class="hidden sm:inline">Halo, <strong class="text-[#182621]">{{ auth()->user()->name }}</strong></span>
                        <span class="px-2.5 py-1 rounded-full bg-[#1A3C34]/10 text-[#1A3C34] font-semibold text-xs">Admin</span>
                    </div>
                </header>

                <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                    @yield('content')
                </main>

                <footer class="border-t border-[#E6DEC8] bg-[#FFFDF9] px-6 py-4 text-center text-xs text-[#5A6963]">
                    &copy; {{ date('Y') }} {{ $siteName }}. {{ $footerText }}
                </footer>
            </div>
        </div>
    @else
        {{-- CUSTOMER SHELL --}}
        <nav class="sticky top-0 z-40 bg-[#1A3C34] text-[#FAF7F2] border-b border-[#122B25] shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 font-serif-display font-bold text-xl text-[#FAF7F2]">
                        <span class="w-8 h-8 rounded-lg bg-[#C5A059]/20 border border-[#C5A059]/60 flex items-center justify-center text-[#C5A059] text-base">O</span>
                        <span>{{ $siteName }}</span>
                    </a>

                    <div class="hidden md:flex items-center gap-1 text-sm">
                        <a href="{{ route('customer.dashboard') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('customer.dashboard') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold' : 'text-[#FAF7F2]/90 hover:bg-white/10' }}">Dashboard</a>
                        <a href="{{ route('customer.invitations.index') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('customer.invitations.*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold' : 'text-[#FAF7F2]/90 hover:bg-white/10' }}">Undangan Saya</a>
                        <a href="{{ route('customer.templates') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('customer.templates*') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold' : 'text-[#FAF7F2]/90 hover:bg-white/10' }}">Pilih Template</a>
                        <a href="{{ route('customer.profile') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('customer.profile') ? 'bg-[#FAF7F2] text-[#1A3C34] font-semibold' : 'text-[#FAF7F2]/90 hover:bg-white/10' }}">Pengaturan Akun</a>
                    </div>

                    <div class="hidden md:flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ (auth()->user()->quota ?? 0) > 0 ? 'bg-[#C5A059] text-[#182621]' : 'bg-amber-100 text-amber-900' }}">
                            Kuota: {{ auth()->user()->quota ?? 0 }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-white/30 text-xs font-medium text-[#FAF7F2] hover:bg-[#FAF7F2] hover:text-[#1A3C34] transition">
                                Logout
                            </button>
                        </form>
                    </div>

                    <button type="button" onclick="document.getElementById('customerMobileMenu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg bg-white/10 text-[#FAF7F2]" aria-label="Menu">☰</button>
                </div>

                <div id="customerMobileMenu" class="hidden md:hidden pb-4 space-y-1 text-sm border-t border-white/10 pt-3">
                    <div class="px-3 py-1.5 text-xs text-[#C5A059] font-semibold">Kuota Undangan: {{ auth()->user()->quota ?? 0 }}</div>
                    <a href="{{ route('customer.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10">Dashboard</a>
                    <a href="{{ route('customer.invitations.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10">Undangan Saya</a>
                    <a href="{{ route('customer.templates') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10">Pilih Template</a>
                    <a href="{{ route('customer.profile') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10">Pengaturan Akun</a>
                    <form action="{{ route('logout') }}" method="POST" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-white/10 text-[#FAF7F2]">Logout</button>
                    </form>
                </div>
            </div>
        </nav>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            @yield('content')
        </main>

        <footer class="bg-[#1A3C34] text-[#FAF7F2]/85 py-5 text-center text-xs">
            &copy; {{ date('Y') }} {{ $siteName }}. {{ $footerText }}
        </footer>
    @endif
@else
    {{-- PUBLIC / GUEST SHELL --}}
    <nav class="sticky top-0 z-40 bg-[#1A3C34] text-[#FAF7F2] border-b border-[#122B25] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-serif-display font-bold text-xl text-[#FAF7F2]">
                    <span class="w-8 h-8 rounded-lg bg-[#C5A059]/20 border border-[#C5A059]/60 flex items-center justify-center text-[#C5A059] text-base">O</span>
                    <span>{{ $siteName }}</span>
                </a>

                <div class="flex items-center gap-2 sm:gap-3 text-sm">
                    <a href="{{ route('home') }}#katalog" class="hidden sm:inline-block px-3 py-2 rounded-lg text-[#FAF7F2]/90 hover:bg-white/10 transition">Katalog</a>
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg text-[#FAF7F2] hover:bg-white/10 transition font-medium">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-[#C5A059] hover:bg-[#DFC389] text-[#182621] font-semibold transition shadow-sm">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <footer class="bg-[#1A3C34] text-[#FAF7F2]/85 py-6 px-4 text-center text-xs border-t border-[#122B25]">
        <div class="max-w-7xl mx-auto">
            <p class="font-serif-display text-base text-[#FAF7F2] mb-1">{{ $siteName }}</p>
            <p>&copy; {{ date('Y') }} {{ $footerText }}</p>
        </div>
    </footer>
@endauth

<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('adminOverlay');
        if (sidebar && overlay) {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                confirmButtonColor: '#1A3C34',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Perhatian',
                text: @json(session('error')),
                confirmButtonColor: '#1A3C34',
                confirmButtonText: 'Mengerti'
            });
        @endif

        @if(session('quota_empty'))
            Swal.fire({
                icon: 'warning',
                title: 'Kuota Undangan Habis',
                text: @json(session('quota_empty')),
                showCancelButton: true,
                confirmButtonColor: '#1A3C34',
                cancelButtonColor: '#5A6963',
                confirmButtonText: 'Request Kuota via WhatsApp',
                cancelButtonText: 'Tutup'
            }).then((result) => {
                if (result.isConfirmed) {
                    @php
                        $u = auth()->user();
                        $reqMsg = $u
                            ? "Halo Admin {$siteName}, saya ingin request penambahan kuota pembuatan undangan.\nNama: {$u->name}\nEmail: {$u->email}"
                            : "Halo Admin {$siteName}, saya ingin request kuota undangan.";
                    @endphp
                    window.open(@json(\App\Support\WeddingHelper::whatsappUrl($adminWa, $reqMsg)), '_blank');
                }
            });
        @endif

        // Global SweetAlert2 confirmation for delete / critical forms
        document.querySelectorAll('form.js-confirm-delete, form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const msg = form.getAttribute('data-confirm') || 'Data yang dihapus tidak dapat dikembalikan. Lanjutkan?';
                const title = form.getAttribute('data-confirm-title') || 'Konfirmasi Hapus';
                const btnText = form.getAttribute('data-confirm-button') || 'Ya, Hapus';
                Swal.fire({
                    icon: 'warning',
                    title: title,
                    text: msg,
                    showCancelButton: true,
                    confirmButtonColor: '#1A3C34',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: btnText,
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });

    function copyTextWithAlert(text, label) {
        const done = () => Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: (label || 'Teks') + ' berhasil disalin!',
            showConfirmButton: false,
            timer: 2000
        });
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done).catch(() => fallbackCopyText(text, done));
        } else {
            fallbackCopyText(text, done);
        }
    }

    function fallbackCopyText(text, cb) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        if (cb) cb();
    }
</script>
@stack('scripts')
</body>
</html>
