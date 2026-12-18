@php
    $initialRole = old('selected_role', 'verifier');

    $roleConfig = [
        'verifier' => [
            'shortLabel' => 'Verifikator',
            'emailLabel' => 'Email Verifikator',
            'buttonClass' => 'bg-[#1E3A8A] hover:bg-[#2563EB]',
            'avatarClass' => 'bg-[#1E3A8A] text-white',
            'googleAccounts' => [
                [
                    'name' => 'Raka Pratama',
                    'email' => 'verifikator@jagaruang.id',
                    'initials' => 'RP',
                    'subtitle' => 'Tim Verifikasi Intelijen JagaRuang',
                ],
                [
                    'name' => 'Verifikator JagaRuang',
                    'email' => 'verifikator.jagaruang@gmail.com',
                    'initials' => 'VJ',
                    'subtitle' => 'Akun Evaluasi Google',
                ],
            ],
            'appleAccounts' => [
                [
                    'name' => 'Raka Pratama',
                    'email' => 'verifikator@jagaruang.id',
                    'subtitle' => 'ID Apple Dinas Verifikator',
                ],
                [
                    'name' => 'Raka Pratama (iCloud)',
                    'email' => 'verifikator.jagaruang@icloud.com',
                    'subtitle' => 'ID Apple Personal',
                ],
            ],
        ],
        'komdigi' => [
            'shortLabel' => 'Komdigi',
            'emailLabel' => 'Email Dinas Komdigi',
            'buttonClass' => 'bg-[#2563EB] hover:bg-[#1E3A8A]',
            'avatarClass' => 'bg-[#2563EB] text-white',
            'googleAccounts' => [
                [
                    'name' => 'Dinda Kusuma, S.Kom.',
                    'email' => 'komdigi@jagaruang.id',
                    'initials' => 'DK',
                    'subtitle' => 'Ditjen Aptika Komdigi RI',
                ],
                [
                    'name' => 'Tim AIS Komdigi',
                    'email' => 'tim.ais.komdigi@gmail.com',
                    'initials' => 'AK',
                    'subtitle' => 'Akun Evaluasi Google',
                ],
            ],
            'appleAccounts' => [
                [
                    'name' => 'Dinda Kusuma, S.Kom.',
                    'email' => 'komdigi@jagaruang.id',
                    'subtitle' => 'ID Apple Dinas Komdigi',
                ],
                [
                    'name' => 'Dinda Kusuma (iCloud)',
                    'email' => 'komdigi.jagaruang@icloud.com',
                    'subtitle' => 'ID Apple Personal',
                ],
            ],
        ],
        'polri' => [
            'shortLabel' => 'Polri',
            'emailLabel' => 'Email Dinas Polri',
            'buttonClass' => 'bg-indigo-700 hover:bg-indigo-800',
            'avatarClass' => 'bg-indigo-700 text-white',
            'googleAccounts' => [
                [
                    'name' => 'AKP Bagus Wijaya',
                    'email' => 'siber@jagaruang.id',
                    'initials' => 'BW',
                    'subtitle' => 'Dittipidsiber Bareskrim Polri',
                ],
                [
                    'name' => 'Penyidik Dittipidsiber',
                    'email' => 'dittipidsiber.eval@gmail.com',
                    'initials' => 'PD',
                    'subtitle' => 'Akun Evaluasi Google',
                ],
            ],
            'appleAccounts' => [
                [
                    'name' => 'AKP Bagus Wijaya',
                    'email' => 'siber@jagaruang.id',
                    'subtitle' => 'ID Apple Dinas Polri',
                ],
                [
                    'name' => 'Bagus Wijaya (iCloud)',
                    'email' => 'polri.jagaruang@icloud.com',
                    'subtitle' => 'ID Apple Personal',
                ],
            ],
        ],
        'ppatk' => [
            'shortLabel' => 'PPATK',
            'emailLabel' => 'Email Dinas PPATK',
            'buttonClass' => 'bg-[#059669] hover:bg-emerald-700',
            'avatarClass' => 'bg-[#059669] text-white',
            'googleAccounts' => [
                [
                    'name' => 'Budi Santoso, M.Ak.',
                    'email' => 'ppatk@jagaruang.id',
                    'initials' => 'BS',
                    'subtitle' => 'Analisis Transaksi Keuangan PPATK',
                ],
                [
                    'name' => 'Tim Analis PPATK',
                    'email' => 'analis.ppatk.eval@gmail.com',
                    'initials' => 'AP',
                    'subtitle' => 'Akun Evaluasi Google',
                ],
            ],
            'appleAccounts' => [
                [
                    'name' => 'Budi Santoso, M.Ak.',
                    'email' => 'ppatk@jagaruang.id',
                    'subtitle' => 'ID Apple Dinas PPATK',
                ],
                [
                    'name' => 'Budi Santoso (iCloud)',
                    'email' => 'ppatk.jagaruang@icloud.com',
                    'subtitle' => 'ID Apple Personal',
                ],
            ],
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
    <link rel="icon" type="image/png" href="{{ asset('images/jaga-ruang-favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/jaga-ruang-favicon.png') }}">
    <x-assets />
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] font-sans antialiased selection:bg-[#2563EB] selection:text-white pt-1">
    {{-- Crisp Civic Top Accent Line --}}
    <div class="h-1 bg-gradient-to-r from-[#1E3A8A] via-[#2563EB] to-[#059669] w-full fixed top-0 left-0 z-50"></div>

    <div class="min-h-[calc(100vh-4px)] grid grid-cols-1 lg:grid-cols-2">
        {{-- ================================================================= --}}
        {{-- LEFT PANEL (50%): Institutional Daylight Hero Branding            --}}
        {{-- ================================================================= --}}
        <section class="relative flex flex-col justify-between p-8 sm:p-10 xl:p-14 overflow-hidden daylight-hero-bg border-b lg:border-b-0 lg:border-r border-slate-200/80">
            <div class="absolute inset-0 dot-grid-daylight opacity-40 pointer-events-none"></div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-200/40 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 right-0 w-80 h-80 bg-emerald-200/30 rounded-full blur-3xl pointer-events-none"></div>

            <div class="hidden lg:block relative z-10"></div>

            {{-- Brand Logo & Editorial Headline --}}
            <div class="relative z-10 flex flex-col items-start max-w-xl">
                <a href="{{ route('home') }}" class="inline-block mb-6 sm:mb-8" aria-label="JagaRuang — Kembali ke Beranda">
                    <img src="{{ asset('images/jaga-ruang-logo.png') }}"
                         alt="JagaRuang"
                         class="h-14 sm:h-16 md:h-20 w-auto object-contain">
                </a>
                <h2 class="text-2xl sm:text-3xl xl:text-4xl font-extrabold tracking-tight leading-[1.18] text-[#0F172A]">
                    Kolaborasi Lintas Otoritas untuk Memutus Rantai Perjudian Daring Secara Cepat &amp; Akuntabel.
                </h2>
            </div>

            <div class="relative z-10 text-xs text-slate-500 mt-6 lg:mt-0">
                Mendukung transparansi pelayanan publik &amp; akuntabilitas tata kelola digital (SDG 16).
            </div>
        </section>

        {{-- ================================================================= --}}
        {{-- RIGHT PANEL (50%): Multi-Role Login + Google/Apple Account Picker --}}
        {{-- ================================================================= --}}
        <section class="dot-grid-daylight bg-[#F8FAFC] flex flex-col justify-between p-6 sm:p-10 xl:p-12"
                 x-data="{
                    role: '{{ $initialRole }}',
                    showPassword: false,
                    rolesMeta: @js($roleConfig),
                    socialModal: null,
                    selectedAccountIndex: 0,
                    useCustomAccount: false,
                    customEmail: '',
                    customName: '',
                    appleHideEmail: false,
                    modalError: '',
                    get currentMeta() {
                        return this.rolesMeta[this.role] || this.rolesMeta.verifier;
                    },
                    get activeGoogleAccounts() {
                        return this.currentMeta.googleAccounts || [];
                    },
                    get activeAppleAccounts() {
                        return this.currentMeta.appleAccounts || [];
                    },
                    get chosenAccount() {
                        const list = this.socialModal === 'apple' ? this.activeAppleAccounts : this.activeGoogleAccounts;
                        return list[this.selectedAccountIndex] || list[0] || { name: '', email: '' };
                    },
                    get resolvedEmail() {
                        return this.useCustomAccount ? this.customEmail.trim() : this.chosenAccount.email;
                    },
                    get resolvedName() {
                        return this.useCustomAccount ? this.customName.trim() : this.chosenAccount.name;
                    },
                    openSocialModal(provider) {
                        this.socialModal = provider;
                        this.selectedAccountIndex = 0;
                        this.useCustomAccount = false;
                        this.customEmail = '';
                        this.customName = '';
                        this.appleHideEmail = false;
                        this.modalError = '';
                    },
                    closeSocialModal() {
                        this.socialModal = null;
                        this.modalError = '';
                    },
                    submitSocialForm(formRef) {
                        this.modalError = '';
                        if (this.useCustomAccount) {
                            const email = this.customEmail.trim();
                            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                                this.modalError = 'Masukkan alamat email yang valid terlebih dahulu.';
                                return;
                            }
                        }
                        this.$nextTick(() => {
                            formRef.submit();
                        });
                    }
                 }"
                 @keydown.escape.window="closeSocialModal()">
            <div class="hidden lg:block"></div>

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

                        {{-- Dynamic Agency Email Field (Clean, No Placeholder) --}}
                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-semibold text-slate-700" x-text="currentMeta.emailLabel"></label>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="username"
                                   placeholder=""
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm text-[#0F172A] outline-none transition-all">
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
                            Masuk ke Ruang Kerja Otoritas
                        </button>
                    </form>

                    {{-- Social SSO Divider --}}
                    <div class="relative flex items-center">
                        <div class="flex-grow border-t border-gray-200"></div>
                        <span class="shrink mx-3 text-xs font-medium text-slate-400">atau masuk dengan</span>
                        <div class="flex-grow border-t border-gray-200"></div>
                    </div>

                    {{-- Social SSO Buttons (Open Account Chooser Modals, No Auto-Login) --}}
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button"
                                @click="openSocialModal('google')"
                                class="w-full inline-flex items-center justify-center gap-2.5 border border-gray-200 bg-white hover:bg-gray-50 rounded-lg py-2.5 px-4 text-sm font-medium text-gray-700 shadow-2xs transition-colors cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z" />
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z" />
                                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z" />
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z" />
                            </svg>
                            <span>Google</span>
                        </button>

                        <button type="button"
                                @click="openSocialModal('apple')"
                                class="w-full inline-flex items-center justify-center gap-2.5 border border-gray-200 bg-white hover:bg-gray-50 rounded-lg py-2.5 px-4 text-sm font-medium text-gray-700 shadow-2xs transition-colors cursor-pointer">
                            <svg class="w-4 h-4 shrink-0 text-black" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z" />
                            </svg>
                            <span>Apple</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="text-center sm:text-right text-xs text-slate-400">
                &copy; {{ now()->year }} JagaRuang
            </div>

            {{-- ================================================================= --}}
            {{-- MODAL 1: GOOGLE ACCOUNT CHOOSER ("Pilih akun Google")              --}}
            {{-- ================================================================= --}}
            <div x-show="socialModal === 'google'"
                 x-cloak
                 x-transition.opacity.duration.150ms
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-xs"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="google-chooser-title">
                <div @click.away="closeSocialModal()"
                     class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden">
                    {{-- Google Header --}}
                    <div class="px-6 pt-6 pb-4 border-b border-slate-100 text-center space-y-2">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z" />
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z" />
                                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z" />
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z" />
                            </svg>
                            <span class="text-sm font-semibold text-slate-600">Masuk dengan Google</span>
                        </div>
                        <h3 id="google-chooser-title" class="text-xl font-bold text-[#0F172A]">Pilih akun</h3>
                        <p class="text-xs text-slate-500">
                            untuk melanjutkan ke <strong class="text-[#1E3A8A]">Jaga Ruang</strong>
                            (<span x-text="currentMeta.shortLabel"></span>)
                        </p>
                    </div>

                    {{-- Account List --}}
                    <form x-ref="googleForm"
                          method="POST"
                          action="{{ route('login.social.redirect', ['provider' => 'google']) }}"
                          @submit.prevent="submitSocialForm($refs.googleForm)"
                          class="p-5 space-y-3">
                        @csrf
                        <input type="hidden" name="selected_role" :value="role">
                        <input type="hidden" name="social_email" :value="resolvedEmail">
                        <input type="hidden" name="social_name" :value="resolvedName">

                        <div class="space-y-2">
                            <template x-for="(account, idx) in activeGoogleAccounts" :key="account.email">
                                <button type="button"
                                        @click="useCustomAccount = false; selectedAccountIndex = idx; modalError = ''"
                                        :class="!useCustomAccount && selectedAccountIndex === idx
                                            ? 'border-[#2563EB] bg-blue-50/60 ring-1 ring-blue-500/20'
                                            : 'border-slate-200 bg-white hover:bg-slate-50'"
                                        class="w-full flex items-center gap-3 p-3 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold shrink-0"
                                          :class="currentMeta.avatarClass"
                                          x-text="account.initials"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-[#0F172A] truncate" x-text="account.name"></p>
                                        <p class="text-xs text-slate-500 truncate" x-text="account.email"></p>
                                    </div>
                                    <span x-show="!useCustomAccount && selectedAccountIndex === idx"
                                          class="w-5 h-5 rounded-full bg-[#2563EB] text-white flex items-center justify-center text-[11px] font-bold shrink-0">✓</span>
                                </button>
                            </template>

                            {{-- "Gunakan akun lain" Option --}}
                            <button type="button"
                                    @click="useCustomAccount = true; modalError = ''"
                                    :class="useCustomAccount
                                        ? 'border-[#2563EB] bg-blue-50/60 ring-1 ring-blue-500/20'
                                        : 'border-slate-200 bg-white hover:bg-slate-50'"
                                    class="w-full flex items-center gap-3 p-3 rounded-xl border text-left transition-all cursor-pointer">
                                <span class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <span class="text-sm font-semibold text-slate-700">Gunakan akun lain</span>
                            </button>
                        </div>

                        {{-- Custom Email Input for "Gunakan akun lain" --}}
                        <div x-show="useCustomAccount" x-cloak class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Google</label>
                                <input type="email"
                                       x-model="customEmail"
                                       placeholder="Masukkan alamat email Google Anda"
                                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white focus:border-[#2563EB] text-sm text-[#0F172A] outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Tampilan <span class="font-normal text-slate-400">(Opsional)</span></label>
                                <input type="text"
                                       x-model="customName"
                                       placeholder="Nama petugas"
                                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white focus:border-[#2563EB] text-sm text-[#0F172A] outline-none">
                            </div>
                        </div>

                        <p x-show="modalError" x-cloak class="text-xs font-semibold text-[#DC2626]" x-text="modalError"></p>

                        <div class="pt-2 flex items-center justify-end gap-2.5">
                            <button type="button"
                                    @click="closeSocialModal()"
                                    class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-[#2563EB] hover:bg-[#1E3A8A] text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                                Lanjutkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ================================================================= --}}
            {{-- MODAL 2: APPLE ID SIGN-IN CHOOSER ("Masuk dengan ID Apple")       --}}
            {{-- ================================================================= --}}
            <div x-show="socialModal === 'apple'"
                 x-cloak
                 x-transition.opacity.duration.150ms
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-xs"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="apple-chooser-title">
                <div @click.away="closeSocialModal()"
                     class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden">
                    {{-- Apple Header --}}
                    <div class="px-6 pt-6 pb-4 border-b border-slate-100 text-center space-y-2">
                        <div class="w-11 h-11 rounded-2xl bg-black text-white flex items-center justify-center mx-auto shadow-xs">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z" />
                            </svg>
                        </div>
                        <h3 id="apple-chooser-title" class="text-xl font-bold text-[#0F172A]">Masuk dengan ID Apple</h3>
                        <p class="text-xs text-slate-500">
                            Gunakan ID Apple Anda untuk melanjutkan ke <strong class="text-[#0F172A]">Jaga Ruang</strong>
                            (<span x-text="currentMeta.shortLabel"></span>)
                        </p>
                    </div>

                    {{-- Apple ID Account & Hide My Email Options --}}
                    <form x-ref="appleForm"
                          method="POST"
                          action="{{ route('login.social.redirect', ['provider' => 'apple']) }}"
                          @submit.prevent="submitSocialForm($refs.appleForm)"
                          class="p-5 space-y-4">
                        @csrf
                        <input type="hidden" name="selected_role" :value="role">
                        <input type="hidden" name="social_email" :value="resolvedEmail">
                        <input type="hidden" name="social_name" :value="resolvedName">
                        <input type="hidden" name="hide_email" :value="appleHideEmail ? 1 : 0">

                        <div class="space-y-2">
                            <span class="block text-xs font-semibold text-slate-600">Pilih Akun ID Apple</span>
                            <template x-for="(account, idx) in activeAppleAccounts" :key="account.email">
                                <button type="button"
                                        @click="useCustomAccount = false; selectedAccountIndex = idx; modalError = ''"
                                        :class="!useCustomAccount && selectedAccountIndex === idx
                                            ? 'border-black bg-slate-50 ring-1 ring-black/15'
                                            : 'border-slate-200 bg-white hover:bg-slate-50'"
                                        class="w-full flex items-center justify-between gap-3 p-3 rounded-xl border text-left transition-all cursor-pointer">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#0F172A] truncate" x-text="account.name"></p>
                                        <p class="text-xs text-slate-500 truncate" x-text="account.email"></p>
                                    </div>
                                    <span x-show="!useCustomAccount && selectedAccountIndex === idx"
                                          class="w-5 h-5 rounded-full bg-black text-white flex items-center justify-center text-[11px] font-bold shrink-0">✓</span>
                                </button>
                            </template>

                            <button type="button"
                                    @click="useCustomAccount = true; modalError = ''"
                                    :class="useCustomAccount
                                        ? 'border-black bg-slate-50 ring-1 ring-black/15'
                                        : 'border-slate-200 bg-white hover:bg-slate-50'"
                                    class="w-full flex items-center gap-2.5 p-3 rounded-xl border text-left text-xs font-semibold text-slate-700 transition-all cursor-pointer">
                                <span>+ Gunakan ID Apple lain</span>
                            </button>
                        </div>

                        <div x-show="useCustomAccount" x-cloak class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email ID Apple</label>
                            <input type="email"
                                   x-model="customEmail"
                                   placeholder="Masukkan alamat email ID Apple Anda"
                                   class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white focus:border-black text-sm text-[#0F172A] outline-none">
                        </div>

                        {{-- Optional Hide My Email Privacy Toggle --}}
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <span class="block text-xs font-bold text-slate-700">Privasi Email (Opsional)</span>
                            <label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer">
                                <input type="radio" name="apple_privacy_choice" :checked="!appleHideEmail" @change="appleHideEmail = false" class="mt-0.5 accent-black">
                                <span>
                                    <strong class="block text-[#0F172A]">Bagikan Email Saya</strong>
                                    <span class="text-slate-500 font-mono text-[11px]" x-text="resolvedEmail || 'Email ID Apple pilihan Anda'"></span>
                                </span>
                            </label>
                            <label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer">
                                <input type="radio" name="apple_privacy_choice" :checked="appleHideEmail" @change="appleHideEmail = true" class="mt-0.5 accent-black">
                                <span>
                                    <strong class="block text-[#0F172A]">Sembunyikan Email Saya</strong>
                                    <span class="text-slate-500 text-[11px]">Teruskan melalui alamat relay privat <code class="font-mono">@privaterelay.appleid.com</code></span>
                                </span>
                            </label>
                        </div>

                        <p x-show="modalError" x-cloak class="text-xs font-semibold text-[#DC2626]" x-text="modalError"></p>

                        <div class="pt-1 flex items-center justify-end gap-2.5">
                            <button type="button"
                                    @click="closeSocialModal()"
                                    class="px-4 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-lg bg-black hover:bg-neutral-800 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                                Lanjutkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
