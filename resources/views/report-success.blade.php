@php
    $receiptPayload = [
        'token' => $report->tracking_token,
        'target_defanged' => $report->target_defanged,
        'category' => $report->category->label(),
        'severity' => "{$report->severity_score}/100 ({$report->severityLabel()})",
        'authority' => $report->target_authority ?? $report->category->defaultAuthority(),
        'doc_count' => $uploadedDocCount,
        'evidence_hash' => $evidenceHash ?? '-',
        'created_at' => $report->created_at?->format('d M Y, H:i').' WIB',
        'track_url' => route('tracking.index', ['token' => $report->tracking_token]),
    ];
@endphp

<x-layouts.app title="Bukti Tanda Terima Anonim — JagaRuang">
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pb-16"
             x-data="ticketReceipt(@js($receiptPayload))">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
            {{-- Daylight Confirmation Header --}}
            <div class="daylight-hero-bg px-6 sm:px-8 py-9 text-center border-b border-slate-200/80">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-[#059669] mb-4 shadow-2xs">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A]">
                    @if ($wasDeduplicated)
                        Bukti Dikonsolidasi &amp; Prioritas Dinaikkan
                    @else
                        Laporan Anonim Berhasil Diterima
                    @endif
                </h1>
                <p class="text-sm text-slate-600 mt-2 max-w-lg mx-auto">
                    @if ($wasDeduplicated)
                        Target ini telah tercatat sebelumnya. {{ $uploadedDocCount }} berkas bukti baru Anda otomatis digabungkan sehingga konsensus warga meningkat menjadi <strong class="text-[#0F172A]">{{ $report->report_count }} laporan</strong>.
                    @else
                        Simpan atau unduh Bukti Tanda Terima Anonim di bawah ini untuk memantau progres verifikasi hingga pemblokiran—tanpa login dan tanpa data KTP.
                    @endif
                </p>
            </div>

            {{-- Daylight Ticket Card & Download Actions --}}
            <div class="p-6 sm:p-8 space-y-6">
                <div class="rounded-2xl bg-blue-50/60 border border-blue-200/90 p-6 text-center space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#1E3A8A]">Kode Tiket Pelacakan Anonim</span>
                    <div class="text-3xl sm:text-4xl font-mono font-extrabold tracking-wider text-[#0F172A] select-all">
                        {{ $report->tracking_token }}
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-2.5 pt-1">
                        <button type="button"
                                @click="copyToken()"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-[#0F172A] text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                            <span x-show="!copied">Salin Kode Tiket</span>
                            <span x-show="copied" x-cloak class="text-[#059669]">✓ Tersalin</span>
                        </button>
                        <button type="button"
                                @click="downloadPng()"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                            <span>Unduh Tanda Terima (.PNG)</span>
                        </button>
                        <button type="button"
                                @click="downloadTxt()"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                            <span>Unduh Struk (.TXT)</span>
                        </button>
                    </div>

                    <div class="pt-3 border-t border-blue-200/70">
                        <a href="{{ route('tracking.index', ['token' => $report->tracking_token]) }}"
                           class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-6 py-3 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-extrabold shadow-sm transition-colors">
                            <span>Lacak Status Tiket Sekarang &rarr;</span>
                        </a>
                    </div>
                </div>

                {{-- Summary Receipt & Cryptographic Verification --}}
                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5 space-y-4 text-sm">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-200">
                        <span class="text-xs font-bold text-slate-700">Ringkasan Bukti &amp; Integritas Privasi</span>
                        <x-status-badge :status="$report->status" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-500 block">Target (Defanged / Aman)</span>
                            <div class="mt-1">
                                <x-defanged-pill :value="$report->target_defanged" />
                            </div>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Lampiran &amp; Instansi Tujuan</span>
                            <p class="font-bold text-[#0F172A] mt-1">
                                {{ $uploadedDocCount }} berkas tersimpan privat &bull; {{ $report->target_authority ?? $report->category->defaultAuthority() }}
                            </p>
                        </div>
                    </div>

                    @if ($evidenceHash)
                        <div class="pt-3 border-t border-slate-200/80 space-y-1.5 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-semibold text-slate-600">Sidik Jari Bukti Digital (SHA-256)</span>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#059669] text-[11px] font-bold">
                                    0 Bytes Metadata EXIF
                                </span>
                            </div>
                            <p class="font-mono text-[11px] font-semibold text-[#0F172A] bg-white border border-slate-200 px-3 py-2 rounded-lg break-all select-all">
                                {{ $evidenceHash }}
                            </p>
                            @if ($exifSummary)
                                <p class="text-[11px] text-slate-500">{{ $exifSummary }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                    <a href="{{ route('reports.create') }}" class="text-sm font-semibold text-slate-600 hover:text-[#0F172A]">
                        &larr; Laporkan Target Lainnya
                    </a>
                    <a href="{{ route('home') }}" class="text-sm font-bold text-[#2563EB] hover:text-[#1E3A8A] hover:underline">
                        Kembali ke Beranda &amp; Cek Target
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
