@props([
    'title' => 'JagaRuang — Layanan Pelaporan Publik Ruang Digital',
    'description' => 'Platform pelaporan masyarakat secara anonim dan verifikasi bukti digital pemberantasan perjudian daring bersama Komdigi, Polri, dan PPATK.',
])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <x-assets />
</head>
<body class="min-h-full flex flex-col bg-[#F8FAFC] text-[#0F172A] font-sans selection:bg-[#2563EB] selection:text-white pt-1">
    {{-- Authoritative Civic Blue Top Accent Line --}}
    <div class="h-1 bg-gradient-to-r from-[#1E3A8A] via-[#2563EB] to-[#059669] w-full fixed top-0 left-0 z-50 no-print"></div>

    {{-- Clean Institutional Daylight Sticky Header (3-Click Rule) --}}
    <header x-data="{ mobileOpen: false }" class="sticky top-1 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                {{-- Bespoke Geometric SVG Emblem & Wordmark --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#1E3A8A] to-[#2563EB] flex items-center justify-center shadow-xs ring-1 ring-blue-900/10 group-hover:shadow-md transition-all">
                        <svg class="w-6 h-6" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <path d="M16 3L27 7.4V15.3C27 22.1 22.3 27.3 16 29.5C9.7 27.3 5 22.1 5 15.3V7.4L16 3Z" fill="white" fill-opacity="0.14" stroke="white" stroke-width="1.8" stroke-linejoin="round" />
                            <path d="M16 7.5L22.5 10.2V15.1C22.5 19.4 19.7 22.9 16 24.4C12.3 22.9 9.5 19.4 9.5 15.1V10.2L16 7.5Z" fill="white" fill-opacity="0.1" />
                            <path d="M12.2 15.9L14.9 18.6L20.2 13.1" stroke="#34D399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <span class="block text-lg font-extrabold tracking-tight text-[#0F172A]">
                            Jaga<span class="text-[#1E3A8A]">Ruang</span>
                        </span>
                        <span class="block text-[11px] font-medium text-slate-500">
                            Tata Kelola &amp; Pelaporan Ruang Digital
                        </span>
                    </div>
                </a>

                {{-- Primary Citizen Navigation (3 Core Routes + Protection Guide) --}}
                <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'bg-blue-50 text-[#1E3A8A]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-100/80' }}">
                        Beranda &amp; Cek Target
                    </a>
                    <a href="{{ route('reports.create') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('reports.*') ? 'bg-blue-50 text-[#1E3A8A]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-100/80' }}">
                        Lapor Anonim
                    </a>
                    <a href="{{ route('tracking.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('tracking.*') ? 'bg-blue-50 text-[#1E3A8A]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-100/80' }}">
                        Lacak Tiket
                    </a>
                    <a href="{{ route('education') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('education') ? 'bg-blue-50 text-[#1E3A8A]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-100/80' }}">
                        Panduan Perlindungan
                    </a>
                </nav>

                {{-- Subtle Right Authority Action --}}
                <div class="hidden lg:flex items-center gap-2.5 shrink-0">
                    @auth
                        <a href="{{ route('authority.dashboard') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 text-xs font-bold text-[#0F172A] hover:text-[#1E3A8A] transition-colors">
                            <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                            <span>Dashboard Otoritas</span>
                            <span class="font-mono text-[11px] text-slate-500">({{ auth()->user()->role->shortLabel() }})</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-lg text-xs font-semibold text-slate-500 hover:text-[#DC2626] hover:bg-red-50 transition-colors cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200/90 bg-white hover:bg-slate-50 hover:border-slate-300 text-xs font-semibold text-slate-700 hover:text-[#1E3A8A] shadow-2xs transition-all">
                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18" />
                            </svg>
                            <span>Portal Otoritas</span>
                        </a>
                    @endauth
                </div>

                {{-- Mobile Hamburger --}}
                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:text-[#0F172A] hover:bg-slate-100 transition-colors cursor-pointer"
                        aria-label="Buka menu navigasi">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Responsive Mobile Navigation Drawer --}}
        <div x-show="mobileOpen" x-cloak x-transition class="lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 space-y-1.5 shadow-lg">
            <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'bg-blue-50 text-[#1E3A8A]' : 'text-slate-700 hover:bg-slate-50' }}">
                Beranda &amp; Cek Target
            </a>
            <a href="{{ route('reports.create') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('reports.*') ? 'bg-blue-50 text-[#1E3A8A]' : 'text-slate-700 hover:bg-slate-50' }}">
                Lapor Anonim
            </a>
            <a href="{{ route('tracking.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('tracking.*') ? 'bg-blue-50 text-[#1E3A8A]' : 'text-slate-700 hover:bg-slate-50' }}">
                Lacak Tiket
            </a>
            <a href="{{ route('education') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('education') ? 'bg-blue-50 text-[#1E3A8A]' : 'text-slate-700 hover:bg-slate-50' }}">
                Panduan Perlindungan
            </a>
            <div class="pt-2 border-t border-slate-100 space-y-1.5">
                @auth
                    <a href="{{ route('authority.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold bg-[#1E3A8A] text-white text-center">
                        Dashboard Otoritas ({{ auth()->user()->role->shortLabel() }})
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-center px-3.5 py-2.5 rounded-xl text-sm font-semibold text-[#DC2626] hover:bg-red-50 cursor-pointer">
                            Keluar dari Portal Otoritas
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 border border-slate-200 hover:bg-slate-50 text-center">
                        Portal Otoritas
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Grounded Institutional Daylight 3-Column Footer --}}
    <footer class="bg-white text-slate-600 border-t border-slate-200 mt-16 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                {{-- Column 1: Brand & Civic Mission --}}
                <div class="md:col-span-5 space-y-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#1E3A8A] to-[#2563EB] flex items-center justify-center shadow-2xs">
                            <svg class="w-5 h-5" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                <path d="M16 3L27 7.4V15.3C27 22.1 22.3 27.3 16 29.5C9.7 27.3 5 22.1 5 15.3V7.4L16 3Z" fill="white" fill-opacity="0.14" stroke="white" stroke-width="2" stroke-linejoin="round" />
                                <path d="M12.2 15.9L14.9 18.6L20.2 13.1" stroke="#34D399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <span class="text-lg font-extrabold text-[#0F172A] tracking-tight">Jaga<span class="text-[#1E3A8A]">Ruang</span></span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed max-w-md">
                        Platform kolaborasi masyarakat dan otoritas untuk mewujudkan ruang digital Indonesia yang bersih, aman, dan terlindungi dari praktik perjudian daring serta penipuan digital.
                    </p>
                    <p class="text-xs text-slate-400 pt-1">
                        &copy; {{ now()->year }} JagaRuang &bull; Layanan Pelaporan Publik &amp; Tata Kelola Ruang Digital
                    </p>
                </div>

                {{-- Column 2: Navigasi Layanan --}}
                <div class="md:col-span-3 space-y-3">
                    <h3 class="text-sm font-bold text-[#0F172A]">Navigasi Layanan</h3>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li><a href="{{ route('home') }}" class="hover:text-[#2563EB] transition-colors">Beranda &amp; Cek Target</a></li>
                        <li><a href="{{ route('reports.create') }}" class="hover:text-[#2563EB] transition-colors">Lapor Anonim</a></li>
                        <li><a href="{{ route('tracking.index') }}" class="hover:text-[#2563EB] transition-colors">Lacak Tiket</a></li>
                        <li><a href="{{ route('education') }}" class="hover:text-[#2563EB] transition-colors">Panduan Perlindungan</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#2563EB] transition-colors">Portal Otoritas</a></li>
                    </ul>
                </div>

                {{-- Column 3: Kanal Resmi Pemerintah --}}
                <div class="md:col-span-4 space-y-3">
                    <h3 class="text-sm font-bold text-[#0F172A]">Kanal Resmi Pemerintah</h3>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li>
                            <a href="https://aduankonten.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#2563EB] transition-colors">
                                Aduan Konten Komdigi (aduankonten.id)
                            </a>
                        </li>
                        <li>
                            <a href="https://cekrekening.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#2563EB] transition-colors">
                                Cek Rekening Penipuan (cekrekening.id)
                            </a>
                        </li>
                        <li>
                            <a href="https://patrolisiber.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#2563EB] transition-colors">
                                Patroli Siber Polri (patrolisiber.id)
                            </a>
                        </li>
                        <li>
                            <a href="https://kontak157.ojk.go.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#2563EB] transition-colors">
                                Layanan Konsumen OJK (Kontak 157)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
