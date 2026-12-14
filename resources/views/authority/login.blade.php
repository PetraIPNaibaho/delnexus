@php
    $initialRole = old('selected_role', 'verifier');

    $roleConfig = [
        'verifier' => [
            'emailLabel' => 'Email Verifikator',
            'emailPlaceholder' => 'nama@jagaruang.id',
            'buttonClass' => 'bg-[#1E3A8A] hover:bg-[#2563EB]',
        ],
        'komdigi' => [
            'emailLabel' => 'Email Dinas Komdigi',
            'emailPlaceholder' => 'nama@komdigi.go.id',
            'buttonClass' => 'bg-[#2563EB] hover:bg-[#1E3A8A]',
        ],
        'polri' => [
            'emailLabel' => 'Email Dinas Polri',
            'emailPlaceholder' => 'nrp@polri.go.id',
            'buttonClass' => 'bg-indigo-700 hover:bg-indigo-800',
        ],
        'ppatk' => [
            'emailLabel' => 'Email Dinas PPATK',
            'emailPlaceholder' => 'nama@ppatk.go.id',
            'buttonClass' => 'bg-[#059669] hover:bg-emerald-700',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Masuk Terpadu Otoritas — JagaRuang</title>
    <x-assets />
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] font-sans antialiased selection:bg-[#2563EB] selection:text-white pt-1">
    {{-- Crisp Civic Top Accent Line --}}
    <div class="h-1 bg-gradient-to-r from-[#1E3A8A] via-[#2563EB] to-[#059669] w-full fixed top-0 left-0 z-50"></div>

    <div class="min-h-[calc(100vh-4px)] grid grid-cols-1 lg:grid-cols-2">
        {{-- ================================================================= --}}
        {{-- LEFT PANEL (50%): Institutional Daylight Context & Value Pillars  --}}
        {{-- ================================================================= --}}
        <section class="relative hidden lg:flex flex-col justify-between p-10 xl:p-14 overflow-hidden daylight-hero-bg lg:border-r border-slate-200/80">
            <div class="absolute inset-0 dot-grid-daylight opacity-40 pointer-events-none"></div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-200/40 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 right-0 w-80 h-80 bg-emerald-200/30 rounded-full blur-3xl pointer-events-none"></div>

            {{-- Floating Top Status Pill --}}
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/95 backdrop-blur-md border border-slate-200/90 text-xs font-semibold text-slate-700 shadow-2xs hover:border-blue-300 transition-colors">
                    <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                    <span>Pusat Koordinasi Intelijen Sipil &amp; Penindakan Ruang Digital</span>
                </a>
            </div>

            {{-- Editorial Headline & Two Crisp Daylight Cards --}}
            <div class="relative z-10 space-y-8 max-w-xl">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 text-xs font-bold tracking-wider uppercase text-[#1E3A8A]">
                        <span class="w-6 h-0.5 bg-[#2563EB] rounded-full"></span>
                        <span>JagaRuang &bull; Portal Otoritas</span>
                    </div>
                    <h2 class="text-3xl xl:text-4xl font-extrabold tracking-tight leading-[1.18] text-[#0F172A]">
                        Kolaborasi Lintas Otoritas untuk Memutus Rantai Perjudian Daring Secara Cepat &amp; Akuntabel.
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Ribuan laporan warga dikonsolidasi otomatis per target unik, dibersihkan metadata pribadinya, dan dikemas menjadi dossier eksekusi siap pakai.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-white/90 backdrop-blur-md border border-slate-200/80 shadow-xs space-y-1.5">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#2563EB] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-[#0F172A]">Konsolidasi Duplikat Cerdas</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Laporan mirror &amp; rekening berulang digabung otomatis ke satu berkas prioritas ber-SHA-256.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-white/90 backdrop-blur-md border border-slate-200/80 shadow-xs space-y-1.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#059669] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-[#0F172A]">Sinergi 4 Instansi</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Ruang kerja terpisah untuk Verifikator, Komdigi, Dittipidsiber Polri, &amp; PPATK.
                        </p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-slate-500">
                Mendukung transparansi pelayanan publik &amp; akuntabilitas tata kelola digital (SDG 16).
            </div>
        </section>

        {{-- ================================================================= --}}
        {{-- RIGHT PANEL (50%): 1-Click Open Evaluation + Multi-Role Form      --}}
        {{-- ================================================================= --}}
        <section class="dot-grid-daylight bg-[#F8FAFC] flex flex-col justify-between p-6 sm:p-10 xl:p-12"
                 x-data="{
                    role: '{{ $initialRole }}',
                    showPassword: false,
                    rolesMeta: @js($roleConfig),
                    get currentMeta() {
                        return this.rolesMeta[this.role] || this.rolesMeta.verifier;
                    }
                 }">
            {{-- Top Institutional Brand Pill --}}
            <div class="flex justify-center sm:justify-end">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 px-4 py-2 rounded-2xl bg-white border border-slate-200 shadow-2xs hover:border-blue-300 transition-colors">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#1E3A8A] to-[#2563EB] flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 32 32" fill="none">
                            <path d="M16 3L27 7.4V15.3C27 22.1 22.3 27.3 16 29.5C9.7 27.3 5 22.1 5 15.3V7.4L16 3Z" fill="white" fill-opacity="0.14" stroke="white" stroke-width="2" stroke-linejoin="round" />
                            <path d="M12.2 15.9L14.9 18.6L20.2 13.1" stroke="#34D399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="leading-tight text-left">
                        <span class="block text-xs font-extrabold text-[#0F172A]">JagaRuang &bull; Portal Otoritas</span>
                        <span class="block text-[11px] font-medium text-slate-500">Tata Kelola Ruang Digital Nasional</span>
                    </div>
                </a>
            </div>

            {{-- Centered Multi-Role Login Card --}}
            <div class="w-full max-w-lg mx-auto my-6">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 p-6 sm:p-8 space-y-6">
                    <div class="space-y-1.5 text-center sm:text-left">
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">
                            Portal Masuk Terpadu Otoritas
                        </h1>
                        <p class="text-sm text-slate-500">
                            Pilih peran instansi untuk meninjau alur kerja lintas lembaga secara langsung.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs font-semibold text-[#DC2626]">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{-- One-Click Open Evaluation Mode (Zero Credential Friction) --}}
                    <div class="p-4 rounded-2xl bg-blue-50/60 border border-blue-200/80 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-[#1E3A8A]">Akses Cepat Lintas Instansi (1-Klik)</span>
                            <span class="px-2 py-0.5 rounded-full bg-white border border-blue-200 text-[#059669] text-[10px] font-bold">
                                Mode Evaluasi Terbuka
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-600 leading-relaxed">
                            Klik salah satu instansi di bawah untuk langsung masuk dan mencoba antrean prioritas, dossier PDF/CSV, serta alur verifikasi tanpa mengetik kredensial.
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            @foreach ($roles as $evalRole)
                                <form method="POST" action="{{ route('login.quick') }}">
                                    @csrf
                                    <input type="hidden" name="selected_role" value="{{ $evalRole->value }}">
                                    <button type="submit"
                                            class="w-full py-2.5 px-2 rounded-xl bg-white hover:bg-[#1E3A8A] text-[#0F172A] hover:text-white border border-slate-200 hover:border-[#1E3A8A] text-xs font-bold shadow-2xs transition-all cursor-pointer">
                                        {{ $evalRole->shortLabel() }} &rarr;
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="relative flex items-center">
                        <div class="flex-grow border-t border-slate-200"></div>
                        <span class="shrink mx-3 text-[11px] font-semibold text-slate-400">atau masuk dengan email dinas</span>
                        <div class="flex-grow border-t border-slate-200"></div>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="selected_role" x-model="role">

                        {{-- Interactive 4-Role Selector Cards --}}
                        <div class="space-y-2">
                            <span class="block text-xs font-semibold text-slate-700">Peran Instansi</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <button type="button"
                                        @click="role = 'verifier'"
                                        :class="role === 'verifier'
                                            ? 'border-[#1E3A8A] bg-[#1E3A8A] text-white shadow-xs'
                                            : 'border-slate-200 bg-slate-50/80 text-slate-600 hover:border-slate-300 hover:bg-white'"
                                        class="flex flex-col items-center justify-center gap-1.5 p-2.5 rounded-xl border-2 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-xs font-bold">Verifikator</span>
                                </button>

                                <button type="button"
                                        @click="role = 'komdigi'"
                                        :class="role === 'komdigi'
                                            ? 'border-[#2563EB] bg-[#2563EB] text-white shadow-xs'
                                            : 'border-slate-200 bg-slate-50/80 text-slate-600 hover:border-blue-300 hover:bg-white'"
                                        class="flex flex-col items-center justify-center gap-1.5 p-2.5 rounded-xl border-2 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3" />
                                    </svg>
                                    <span class="text-xs font-bold">Komdigi</span>
                                </button>

                                <button type="button"
                                        @click="role = 'polri'"
                                        :class="role === 'polri'
                                            ? 'border-indigo-700 bg-indigo-700 text-white shadow-xs'
                                            : 'border-slate-200 bg-slate-50/80 text-slate-600 hover:border-indigo-300 hover:bg-white'"
                                        class="flex flex-col items-center justify-center gap-1.5 p-2.5 rounded-xl border-2 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7.5 3.2v5.4c0 5.1-3.2 8.7-7.5 10.4-4.3-1.7-7.5-5.3-7.5-10.4V6.2L12 3z" />
                                    </svg>
                                    <span class="text-xs font-bold">Polri</span>
                                </button>

                                <button type="button"
                                        @click="role = 'ppatk'"
                                        :class="role === 'ppatk'
                                            ? 'border-[#059669] bg-[#059669] text-white shadow-xs'
                                            : 'border-slate-200 bg-slate-50/80 text-slate-600 hover:border-emerald-300 hover:bg-white'"
                                        class="flex flex-col items-center justify-center gap-1.5 p-2.5 rounded-xl border-2 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                    </svg>
                                    <span class="text-xs font-bold">PPATK</span>
                                </button>
                            </div>
                        </div>

                        {{-- Dynamic Agency Email Field --}}
                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-semibold text-slate-700" x-text="currentMeta.emailLabel"></label>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="username"
                                   :placeholder="currentMeta.emailPlaceholder"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm text-[#0F172A] placeholder:text-slate-400 outline-none transition-all">
                        </div>

                        {{-- Password Field with Visibility Toggle --}}
                        <div class="space-y-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                            <div class="relative">
                                <input id="password"
                                       :type="showPassword ? 'text' : 'password'"
                                       name="password"
                                       required
                                       autocomplete="current-password"
                                       placeholder="Masukkan kata sandi dinas"
                                       class="w-full pl-4 pr-11 py-2.5 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm text-[#0F172A] placeholder:text-slate-400 outline-none transition-all">
                                <button type="button"
                                        @click="showPassword = !showPassword"
                                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer"
                                        aria-label="Tampilkan atau sembunyikan kata sandi">
                                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded accent-[#2563EB]">
                            <span>Pertahankan sesi pada perangkat ini</span>
                        </label>

                        <button type="submit"
                                :class="currentMeta.buttonClass"
                                class="w-full py-3 rounded-xl text-white font-bold text-sm shadow-sm transition-colors cursor-pointer">
                            Masuk ke Ruang Kerja Otoritas &rarr;
                        </button>
                    </form>
                </div>

                <div class="mt-5 text-center">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-[#2563EB] transition-colors">
                        <span>&larr; Kembali ke Portal Publik</span>
                    </a>
                </div>
            </div>

            <div class="text-center sm:text-right text-xs text-slate-400">
                &copy; {{ now()->year }} JagaRuang
            </div>
        </section>
    </div>
</body>
</html>
