@php
    $initialStep = 1;
    if ($errors->hasAny(['documents', 'documents.*', 'evidence', 'description'])) {
        $initialStep = 2;
    } elseif ($errors->hasAny(['reporter_contact', 'confirm_truthful'])) {
        $initialStep = 3;
    }

    $placeholders = [];
    $defaultModusMap = [];
    foreach ($categories as $cat) {
        $placeholders[$cat->value] = $cat->placeholder();
        $defaultModusMap[$cat->value] = $cat->defaultModus();
    }

    $wizardConfig = [
        'initialStep' => $initialStep,
        'initialCategory' => old('category', $prefillCategory),
        'initialPlatform' => old('platform_source', 'website'),
        'initialTarget' => old('target_input', $prefillTarget),
        'initialPaymentChannel' => old('payment_channel', ''),
        'initialAccountHolder' => old('account_holder_name', ''),
        'initialModus' => old('modus_classification', ''),
        'initialDescription' => old('description', ''),
        'initialContact' => old('reporter_contact', ''),
        'initialConfirm' => (bool) old('confirm_truthful', false),
        'checkEndpoint' => route('checker.search'),
        'inspectEndpoint' => route('reports.inspect-evidence'),
        'csrfToken' => csrf_token(),
        'placeholders' => $placeholders,
        'defaultModusMap' => $defaultModusMap,
    ];
@endphp

<x-layouts.app title="Lapor Anonim — JagaRuang">
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16"
             x-data="reportWizard(@js($wizardConfig))">
        {{-- Clean Institutional Page Heading --}}
        <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A]">
                    Lapor Anonim
                </h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                    Laporkan situs judi daring, rekening penampung, atau akun promosi dalam 3 langkah ringkas—tanpa login, tanpa KTP, dan bebas data pribadi.
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#059669] text-xs font-bold shrink-0 self-start sm:self-auto">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Zero-PII &bull; Pelapor Dilindungi</span>
            </span>
        </div>

        {{-- 3-Step Progress Stepper --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4 sm:p-5 mb-6">
            <ol class="grid grid-cols-3 gap-2 sm:gap-4">
                <li class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 transition-colors"
                          :class="step >= 1 ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 text-slate-500'">1</span>
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-bold truncate" :class="step >= 1 ? 'text-[#0F172A]' : 'text-slate-400'">Klasifikasi Target</p>
                        <p class="hidden sm:block text-xs text-slate-500 truncate">URL / Rekening / Akun</p>
                    </div>
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 transition-colors"
                          :class="step >= 2 ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 text-slate-500'">2</span>
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-bold truncate" :class="step >= 2 ? 'text-[#0F172A]' : 'text-slate-400'">Bukti &amp; Perisai Privasi</p>
                        <p class="hidden sm:block text-xs text-slate-500 truncate">EXIF Strip &amp; SHA-256</p>
                    </div>
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 transition-colors"
                          :class="step >= 3 ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 text-slate-500'">3</span>
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-bold truncate" :class="step >= 3 ? 'text-[#0F172A]' : 'text-slate-400'">Konfirmasi &amp; Tiket</p>
                        <p class="hidden sm:block text-xs text-slate-500 truncate">Terbitkan Kode Anonim</p>
                    </div>
                </li>
            </ol>
        </div>

        {{-- Server-side Validation Summary --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-[#DC2626] text-sm">
                <p class="font-bold">Mohon periksa kembali data laporan Anda:</p>
                <ul class="list-disc list-inside mt-1.5 space-y-1 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Client-side Step Error --}}
        <div x-show="stepError" x-cloak class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-medium" x-text="stepError"></div>

        <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @csrf

            {{-- STEP 1: Target Classification --}}
            <div x-show="step === 1" class="p-6 sm:p-8 space-y-6">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Langkah 1 — Klasifikasi Target Laporan</h2>
                    <p class="text-xs text-slate-500 mt-1">Pilih kategori target. Formulir menyesuaikan kolom dan pratinjau tautan aman secara otomatis.</p>
                </div>

                {{-- Category Cards --}}
                <div class="space-y-2.5">
                    <label class="block text-sm font-semibold text-slate-700">Kategori Target <span class="text-[#DC2626]">*</span></label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($categories as $cat)
                            <label @click="selectCategory('{{ $cat->value }}')"
                                   class="relative flex items-start gap-3 p-4 rounded-xl border-2 cursor-pointer transition-all"
                                   :class="category === '{{ $cat->value }}' ? 'border-[#2563EB] bg-blue-50/50 shadow-2xs' : 'border-slate-200 hover:border-slate-300 bg-white'">
                                <input type="radio"
                                       name="category"
                                       value="{{ $cat->value }}"
                                       :checked="category === '{{ $cat->value }}'"
                                       @change="selectCategory('{{ $cat->value }}')"
                                       class="mt-1 accent-[#2563EB]">
                                <div>
                                    <span class="block text-sm font-bold text-[#0F172A]">{{ $cat->label() }}</span>
                                    <span class="block text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $cat->description() }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Conditional Payment Account Panel --}}
                <div x-show="category === 'payment_account'"
                     x-transition.opacity.duration.200ms
                     x-cloak
                     class="p-4 sm:p-5 rounded-2xl bg-blue-50/50 border border-blue-200/80 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="payment_channel" class="block text-sm font-semibold text-slate-700">
                            Bank / Penyedia E-Wallet <span class="text-[#DC2626]">*</span>
                        </label>
                        <select id="payment_channel"
                                name="payment_channel"
                                x-model="paymentChannel"
                                :disabled="category !== 'payment_account'"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-blue-200 bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm font-medium text-[#0F172A] outline-none">
                            <option value="">-- Pilih Bank / E-Wallet --</option>
                            @foreach ($paymentChannels as $channel)
                                <option value="{{ $channel }}">{{ $channel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="account_holder_name" class="block text-sm font-semibold text-slate-700">
                            Nama Pemilik Rekening <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input id="account_holder_name"
                               type="text"
                               name="account_holder_name"
                               x-model="accountHolderName"
                               :disabled="category !== 'payment_account'"
                               placeholder="Nama yang tertera pada layar transfer"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm text-[#0F172A] outline-none">
                    </div>
                </div>

                {{-- Target Identifier + Real-Time Automatic URL Defanging --}}
                <div class="space-y-2.5">
                    <label for="target_input" class="block text-sm font-semibold text-slate-700">
                        <span x-show="category === 'payment_account'" x-cloak>Nomor Rekening / E-Wallet Penampung <span class="text-[#DC2626]">*</span></span>
                        <span x-show="category === 'gambling_site'">URL Situs atau Domain Mirror <span class="text-[#DC2626]">*</span></span>
                        <span x-show="category === 'promo_account'" x-cloak>Username / Tautan Akun Promosi <span class="text-[#DC2626]">*</span></span>
                        <span x-show="category === 'messaging_group'" x-cloak>Tautan Grup / Channel Telegram atau WA <span class="text-[#DC2626]">*</span></span>
                    </label>
                    <input id="target_input"
                           type="text"
                           name="target_input"
                           x-model="targetInput"
                           @blur="checkDuplicate()"
                           :placeholder="currentPlaceholder"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm font-mono text-[#0F172A] placeholder:text-slate-400 outline-none transition-all">

                    {{-- Live Automatic URL Defanging Banner --}}
                    <div class="p-3.5 rounded-xl border transition-colors"
                         :class="defangedPreview ? 'bg-blue-50/60 border-blue-200 text-[#0F172A]' : 'bg-slate-50 border-slate-200 text-slate-500'">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="px-2 py-0.5 rounded-md font-bold text-[11px] shrink-0"
                                      :class="defangedPreview ? 'bg-emerald-100 text-[#059669]' : 'bg-slate-200 text-slate-600'">
                                    Auto-Defang Aktif
                                </span>
                                <span x-show="defangedPreview" x-cloak class="font-mono font-bold text-[#0F172A] break-all" x-text="defangedPreview"></span>
                                <span x-show="!defangedPreview" class="text-slate-500">
                                    Tautan berbahaya otomatis dinonaktifkan (<code class="font-mono text-slate-700">hxxps://situs[.]com</code>)
                                </span>
                            </div>
                            <span x-show="defangedPreview" x-cloak class="text-[11px] font-medium text-[#059669] shrink-0">Aman &bull; Tidak dapat diklik</span>
                        </div>
                    </div>

                    {{-- Live Duplicate Detection Banner --}}
                    <div x-show="duplicateMatch" x-cloak class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-950 space-y-1">
                        <p class="font-bold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#2563EB]"></span>
                            Target ini sudah tercatat (<span x-text="duplicateMatch?.report_count"></span>x laporan warga) — Status: <span x-text="duplicateMatch?.status_label"></span>
                        </p>
                        <p class="text-blue-900/90">
                            Lanjutkan pengunggahan bukti Anda agar otomatis dikonsolidasi ke tiket <span class="font-mono font-bold" x-text="duplicateMatch?.tracking_token"></span> untuk menaikkan prioritas penindakan.
                        </p>
                    </div>
                </div>

                {{-- Platform Source & Auto-Populated Modus --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="platform_source" class="block text-sm font-semibold text-slate-700">
                            Platform Sumber Temuan <span class="text-[#DC2626]">*</span>
                        </label>
                        <select id="platform_source"
                                name="platform_source"
                                x-model="platformSource"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm font-medium text-[#0F172A] outline-none">
                            @foreach ($platforms as $platform)
                                <option value="{{ $platform->value }}">{{ $platform->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <label for="modus_classification" class="block text-sm font-semibold text-slate-700">Klasifikasi Modus</label>
                            <span class="text-[11px] font-semibold text-[#059669]">Terisi otomatis</span>
                        </div>
                        <select id="modus_classification"
                                name="modus_classification"
                                x-model="modusClassification"
                                @change="modusManuallyEdited = true"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm font-medium text-[#0F172A] outline-none">
                            @foreach ($modusOptions as $modus)
                                <option value="{{ $modus }}">{{ $modus }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button type="button"
                            @click="nextStep()"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white font-bold text-sm shadow-sm transition-colors cursor-pointer">
                        <span>Lanjut ke Bukti &amp; Perisai Privasi</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>

            {{-- STEP 2: Evidence Upload + Interactive "Perisai Privasi Otomatis" --}}
            <div x-show="step === 2" x-cloak class="p-6 sm:p-8 space-y-6">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Langkah 2 — Unggah Bukti &amp; Perisai Privasi Otomatis</h2>
                    <p class="text-xs text-slate-500 mt-1">Lampirkan tangkapan layar bukti, mutasi transfer, atau kronologi (hingga 5 berkas, maks. 10 MB per berkas). Sistem langsung membersihkan metadata pribadi dan menyegel bukti dengan hash SHA-256.</p>
                </div>

                {{-- Drag & Drop Multi-File Dropzone --}}
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label for="documents" class="block text-sm font-semibold text-slate-700">
                            Tangkapan Layar &amp; Dokumen Bukti <span class="text-[#DC2626]">*</span>
                        </label>
                        <span class="text-xs font-medium text-slate-500" x-text="`${documents.length}/5 berkas dipilih`"></span>
                    </div>

                    <div @dragover.prevent="isDragging = true"
                         @dragleave.prevent="isDragging = false"
                         @drop.prevent="handleDrop($event)"
                         :class="isDragging ? 'border-[#2563EB] bg-blue-50/70' : 'border-slate-300 hover:border-[#2563EB] bg-slate-50/80 hover:bg-blue-50/30'"
                         class="relative flex flex-col items-center justify-center w-full p-7 rounded-2xl border-2 border-dashed transition-all text-center cursor-pointer"
                         @click="$refs.documentsPicker.click()">
                        <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 shadow-xs flex items-center justify-center text-[#2563EB] mb-3">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-[#0F172A]">Seret &amp; lepas tangkapan layar di sini, atau klik untuk memilih</p>
                        <p class="text-xs text-slate-500 mt-1">JPG, PNG, WEBP, PDF, DOC, DOCX &bull; Inspeksi Privasi &amp; Hash SHA-256 berjalan otomatis</p>

                        <input type="file"
                               x-ref="documentsPicker"
                               multiple
                               accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx"
                               @change="handleFilesSelected($event); $event.target.value = ''"
                               class="sr-only">

                        <input id="documents"
                               name="documents[]"
                               type="file"
                               x-ref="documentsInput"
                               multiple
                               class="sr-only">
                    </div>

                    {{-- ===================================================== --}}
                    {{-- LIVE INTERACTIVE "PERISAI PRIVASI OTOMATIS" INSPECTOR --}}
                    {{-- ===================================================== --}}
                    <div x-show="documents.length > 0 || inspecting"
                         x-cloak
                         x-transition
                         class="rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50/70 via-white to-blue-50/50 p-5 space-y-4 shadow-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-[#059669] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-[#0F172A]">Perisai Privasi Otomatis (Inspeksi Real-Time)</h3>
                                    <p class="text-xs text-slate-600">Verifikasi langsung penghapusan metadata pribadi &amp; penyegelan integritas bukti hukum.</p>
                                </div>
                            </div>
                            <span x-show="inspecting" x-cloak class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-[#2563EB] text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB] animate-ping"></span>
                                Memindai metadata...
                            </span>
                            <span x-show="!inspecting && latestForensics" x-cloak class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-100 text-[#059669] text-[11px] font-bold">
                                ✓ Terverifikasi Aman
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                            {{-- Shield 1: EXIF / GPS / Device Stripping --}}
                            <div class="p-3.5 rounded-xl bg-white border border-slate-200/90 space-y-1">
                                <span class="text-[11px] font-semibold text-slate-500 block">EXIF, GPS &amp; Metadata Perangkat</span>
                                <p class="font-extrabold text-[#059669] font-mono text-sm">0 Bytes Metadata</p>
                                <p class="text-[11px] text-slate-600 leading-snug"
                                   x-text="latestForensics ? latestForensics.summary : 'Lokasi GPS, model kamera, & jejak perangkat dibersihkan otomatis.'"></p>
                            </div>

                            {{-- Shield 2: Auto-Defanged URL --}}
                            <div class="p-3.5 rounded-xl bg-white border border-slate-200/90 space-y-1">
                                <span class="text-[11px] font-semibold text-slate-500 block">Sanitasi Tautan (Auto-Defang)</span>
                                <p class="font-mono font-bold text-[#1E3A8A] text-xs break-all" x-text="defangedPreview || '-'"></p>
                                <p class="text-[11px] text-slate-600 leading-snug">Dinonaktifkan agar tidak memicu klik atau redirect berbahaya.</p>
                            </div>

                            {{-- Shield 3: SHA-256 Chain-of-Custody Fingerprint --}}
                            <div class="p-3.5 rounded-xl bg-white border border-slate-200/90 space-y-1">
                                <span class="text-[11px] font-semibold text-slate-500 block">Sidik Jari Bukti (SHA-256)</span>
                                <p class="font-mono font-bold text-[#0F172A] text-[11px] break-all"
                                   x-text="latestForensics ? latestForensics.sha256_hash : 'Menghitung hash kriptografi...'"></p>
                                <p class="text-[11px] text-[#059669] font-medium">Menjamin keaslian bukti untuk otoritas</p>
                            </div>
                        </div>
                    </div>

                    {{-- Attached Documents List with Per-File Forensic Badges --}}
                    <div x-show="documents.length > 0" x-cloak class="space-y-2.5 pt-1">
                        <template x-for="(doc, idx) in documents" :key="doc.id">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <template x-if="doc.isImage && doc.previewUrl">
                                        <img :src="doc.previewUrl" :alt="doc.name" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0">
                                    </template>
                                    <template x-if="!doc.isImage">
                                        <div class="w-12 h-12 rounded-lg bg-blue-50 border border-blue-200 text-[#1E3A8A] flex items-center justify-center text-[11px] font-mono font-extrabold shrink-0" x-text="doc.extension"></div>
                                    </template>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#0F172A] truncate" x-text="doc.name"></p>
                                        <div class="flex flex-wrap items-center gap-1.5 text-xs text-slate-500 mt-0.5">
                                            <span x-text="doc.sizeLabel"></span>
                                            <span>&bull;</span>
                                            <span class="text-[#059669] font-semibold" x-text="doc.inspecting ? 'Memindai...' : '0 Bytes Metadata EXIF'"></span>
                                            <template x-if="doc.forensics?.sha256_short">
                                                <span class="font-mono text-[11px] px-1.5 py-0.5 rounded bg-white border border-slate-200 text-slate-700"
                                                      x-text="`SHA-256: ${doc.forensics.sha256_short}`"></span>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <select name="document_categories[]"
                                            x-model="doc.documentType"
                                            aria-label="Jenis dokumen"
                                            class="px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F172A] focus:border-[#2563EB] outline-none">
                                        @foreach ($documentTypes as $docType)
                                            <option value="{{ $docType->value }}">{{ $docType->label() }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button"
                                            @click="removeDocument(doc.id)"
                                            title="Hapus berkas"
                                            class="p-2 rounded-lg text-slate-400 hover:text-[#DC2626] hover:bg-red-50 transition-colors cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Chronology Description --}}
                <div class="space-y-1.5">
                    <label for="description" class="block text-sm font-semibold text-slate-700">
                        Kronologi Singkat Temuan <span class="text-[#DC2626]">*</span>
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              x-model="description"
                              placeholder="Jelaskan secara ringkas di mana Anda menemukan situs/rekening ini, bagaimana modus promosinya, atau tautan yang digunakan (minimal 15 karakter)..."
                              required
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm text-[#0F172A] outline-none transition-all"></textarea>
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>Jangan cantumkan nama asli, NIK, atau KTP Anda pada kolom kronologi.</span>
                        <span class="font-mono" x-text="`${description.length} karakter`"></span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button type="button"
                            @click="prevStep()"
                            class="px-5 py-3 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-sm transition-colors cursor-pointer">
                        &larr; Kembali
                    </button>
                    <button type="button"
                            @click="nextStep()"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white font-bold text-sm shadow-sm transition-colors cursor-pointer">
                        <span>Lanjut ke Konfirmasi</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>

            {{-- STEP 3: Whistleblower Protection & Final Review --}}
            <div x-show="step === 3" x-cloak class="p-6 sm:p-8 space-y-6">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Langkah 3 — Perlindungan Pelapor &amp; Konfirmasi</h2>
                    <p class="text-xs text-slate-500 mt-1">Tinjau ringkasan laporan dan integritas bukti sebelum kode tiket pelacakan anonim diterbitkan.</p>
                </div>

                {{-- Daylight Review Summary Card --}}
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4 text-sm">
                    <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-200">
                        <p class="text-sm font-bold text-[#0F172A]">Ringkasan Laporan &amp; Perisai Privasi</p>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#059669] text-[11px] font-bold">
                            0 Bytes Metadata &bull; Zero PII
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs text-slate-500">Target (Defanged / Aman)</span>
                            <p class="font-mono text-xs font-bold text-[#1E3A8A] bg-white border border-slate-200 px-3 py-2 rounded-lg mt-1 break-all" x-text="defangedPreview || '-'"></p>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500">Dokumen Terlampir</span>
                            <p class="font-bold text-[#0F172A] mt-1" x-text="`${documents.length} berkas pendukung siap diunggah`"></p>
                            <p class="text-xs text-[#059669] font-medium">Disimpan privat &amp; disegel SHA-256</p>
                        </div>
                    </div>
                    <div x-show="latestForensics?.sha256_hash" x-cloak>
                        <span class="text-xs text-slate-500">Sidik Jari Bukti Utama (SHA-256)</span>
                        <p class="font-mono text-[11px] font-semibold text-slate-700 bg-white border border-slate-200 px-3 py-1.5 rounded-lg mt-1 break-all" x-text="latestForensics?.sha256_hash"></p>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500">Kronologi Singkat</span>
                        <p class="text-xs text-slate-700 mt-1 leading-relaxed" x-text="description || '-'"></p>
                    </div>
                </div>

                {{-- Optional Encrypted Contact --}}
                <div class="space-y-2">
                    <label for="reporter_contact" class="block text-sm font-semibold text-slate-700">
                        Kontak Darurat Terenkripsi <span class="font-normal text-slate-400">(Opsional — Boleh Dikosongkan)</span>
                    </label>
                    <input id="reporter_contact"
                           type="text"
                           name="reporter_contact"
                           x-model="reporterContact"
                           placeholder="Kosongkan untuk anonimitas penuh, atau isi email kontak alternatif"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm text-[#0F172A] outline-none">
                    <p class="text-xs text-slate-500">
                        Jika diisi, kontak Anda disimpan secara terenkripsi AES-256 dan hanya dapat diakses oleh otoritas resmi (Komdigi/Polri/PPATK) bila diperlukan klarifikasi.
                    </p>
                </div>

                {{-- Truthfulness Pledge --}}
                <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white cursor-pointer">
                    <input type="checkbox"
                           name="confirm_truthful"
                           value="1"
                           x-model="confirmTruthful"
                           required
                           class="mt-1 accent-[#2563EB] w-4 h-4 rounded">
                    <span class="text-xs text-slate-700 leading-relaxed">
                        Saya menyatakan bahwa laporan dan dokumen bukti yang dikirimkan adalah benar berdasarkan temuan faktual untuk membantu pemberantasan perjudian daring, bukan fitnah atau penyalahgunaan sistem.
                    </span>
                </label>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button type="button"
                            @click="prevStep()"
                            class="px-5 py-3 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-sm transition-colors cursor-pointer">
                        &larr; Kembali
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white font-bold text-sm shadow-sm transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Kirim Laporan &amp; Terbitkan Tiket</span>
                    </button>
                </div>
            </div>
        </form>
    </section>
</x-layouts.app>
