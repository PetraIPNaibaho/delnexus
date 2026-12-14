<x-layouts.app title="Lacak Kode Tiket Anonim — JagaRuang">
    <section class="daylight-hero-bg border-b border-slate-200/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pb-16">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A]">
                Lacak Progres Laporan Anda
            </h1>
            <p class="text-sm text-slate-600 mt-2 max-w-2xl leading-relaxed">
                Masukkan Kode Tiket anonim (<code class="font-mono text-xs text-slate-700">JR-2026-XXXXX</code>) untuk memantau tahapan verifikasi bukti, riwayat audit berstempel waktu, hash SHA-256, hingga surat keterangan tindak lanjut.
            </p>

            {{-- Clean Token Search Form --}}
            <form method="GET" action="{{ route('tracking.index') }}" class="mt-6 flex flex-col sm:flex-row gap-3 max-w-2xl">
                <input type="text"
                       name="token"
                       value="{{ $token }}"
                       placeholder="Masukkan kode tiket (contoh: JR-2026-XXXXX)"
                       required
                       class="flex-1 pl-4 pr-4 py-3.5 rounded-xl bg-white border border-slate-300 text-[#0F172A] font-mono text-sm font-bold uppercase placeholder:normal-case placeholder:font-sans placeholder:font-normal placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 outline-none shadow-2xs">
                <button type="submit"
                        class="px-6 py-3.5 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white font-bold text-sm shadow-sm transition-colors shrink-0 cursor-pointer">
                    Lacak Status
                </button>
            </form>
        </div>
    </section>

    @if ($notFound || $report !== null)
        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pb-16">
            @if ($notFound)
                <div class="bg-white rounded-2xl border border-red-200 p-8 text-center max-w-xl mx-auto shadow-xs">
                    <div class="w-12 h-12 rounded-2xl bg-red-50 text-[#DC2626] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Kode Tiket Tidak Ditemukan</h2>
                    <p class="text-sm text-slate-600 mt-1.5">
                        Tiket <code class="font-mono font-bold text-[#DC2626]">{{ $token }}</code> tidak tercatat pada sistem kami. Pastikan format kode tiket yang Anda masukkan sudah benar.
                    </p>
                    <a href="{{ route('reports.create') }}" class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-bold transition-colors">
                        Buat Laporan Baru
                    </a>
                </div>
            @elseif ($report !== null)
                @php
                    $stage = $report->status->timelineStage();
                    $authorityName = $report->target_authority ?? $report->category->defaultAuthority();
                    $steps = [
                        1 => ['title' => 'Diterima', 'desc' => 'Target di-defang & bukti disanitasi'],
                        2 => ['title' => 'Validasi Bukti', 'desc' => 'Verifikasi data & klasifikasi modus'],
                        3 => ['title' => 'Diteruskan ke Otoritas', 'desc' => $authorityName],
                        4 => ['title' => 'Diblokir / Selesai', 'desc' => 'Domain diblokir / rekening dibekukan'],
                    ];
                @endphp

                <div class="space-y-6">
                    {{-- Top Case Header Card --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-6 border-b border-slate-100">
                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-mono text-lg font-extrabold text-[#0F172A]">{{ $report->tracking_token }}</span>
                                    <x-status-badge :status="$report->status" />
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold ring-1 ring-inset {{ $report->severityBadgeClasses() }}">
                                        Prioritas {{ $report->severityLabel() }}
                                    </span>
                                </div>
                                <div class="pt-0.5">
                                    <x-defanged-pill :value="$report->target_defanged" size="lg" />
                                </div>
                            </div>
                            <div class="text-left sm:text-right text-xs text-slate-500 space-y-1">
                                <p>Dilaporkan pertama: <strong class="text-slate-700">{{ $report->created_at->format('d M Y, H:i') }} WIB</strong></p>
                                <p>Konsensus masyarakat: <strong class="text-[#0F172A]">{{ $report->report_count }} laporan tergabung</strong></p>
                                <p>Instansi tujuan: <strong class="text-[#1E3A8A]">{{ $authorityName }}</strong></p>
                            </div>
                        </div>

                        {{-- 4-Stage Visual Enforcement Stepper --}}
                        @if ($stage === 0)
                            <div class="mt-6 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-900">
                                <p class="font-bold">Laporan Ditutup / Tidak Memenuhi Kriteria Bukti</p>
                                <p class="text-xs mt-1">{{ $report->official_resolution_note ?? 'Bukti tidak mencukupi untuk dilanjutkan ke otoritas.' }}</p>
                            </div>
                        @else
                            <div class="mt-7">
                                <p class="text-sm font-bold text-[#0F172A] mb-4">Tahapan Penanganan Kasus</p>
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                                    @foreach ($steps as $index => $info)
                                        @php
                                            $completed = $stage > $index || ($stage === 4 && $index === 4);
                                            $current = $stage === $index && $stage < 4;
                                        @endphp
                                        <div class="relative p-4 rounded-xl border transition-all {{ $completed ? 'bg-emerald-50/70 border-emerald-200' : ($current ? 'bg-blue-50/80 border-blue-300 ring-2 ring-blue-500/15' : 'bg-slate-50 border-slate-200 opacity-75') }}">
                                            <div class="flex items-center gap-2.5 mb-2">
                                                <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 {{ $completed ? 'bg-[#059669] text-white' : ($current ? 'bg-[#2563EB] text-white' : 'bg-slate-200 text-slate-600') }}">
                                                    @if ($completed)
                                                        ✓
                                                    @else
                                                        {{ $index }}
                                                    @endif
                                                </span>
                                                <span class="text-xs font-bold {{ $completed ? 'text-emerald-900' : ($current ? 'text-[#1E3A8A]' : 'text-slate-600') }}">
                                                    Tahap {{ $index }}
                                                </span>
                                            </div>
                                            <p class="text-sm font-bold text-[#0F172A]">{{ $info['title'] }}</p>
                                            <p class="text-xs text-slate-600 mt-0.5">{{ $info['desc'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Official Resolution Banner + Downloadable Surat Keterangan Tindak Lanjut --}}
                        @if ($report->status === \App\Enums\ReportStatus::Resolved)
                            <div class="mt-6 p-5 rounded-2xl bg-emerald-50/80 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#059669]">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Surat Keterangan Tindak Lanjut Tersedia</span>
                                    </span>
                                    <p class="text-xs text-emerald-950/85 leading-relaxed">
                                        Kasus ini telah selesai ditindaklanjuti oleh <strong>{{ $authorityName }}</strong>. Unduh atau cetak dokumen resmi berverifikasi SHA-256 sebagai bukti tindak lanjut.
                                    </p>
                                </div>
                                <a href="{{ route('tracking.certificate', ['token' => $report->tracking_token]) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white text-xs font-bold shadow-xs shrink-0 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                    <span>Surat Keterangan Tindak Lanjut</span>
                                </a>
                            </div>
                        @endif

                        {{-- Official Public Resolution Note --}}
                        @if ($report->official_resolution_note)
                            <div class="mt-5 p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-[#0F172A] space-y-1">
                                <span class="text-xs font-bold text-[#1E3A8A]">Catatan Resmi Tindak Lanjut</span>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $report->official_resolution_note }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Two-Column Details: Audit Trail + Chain-of-Custody Hash & Official Releases --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        {{-- Chronological Timestamped Audit Trail --}}
                        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
                            <h2 class="text-base font-extrabold text-[#0F172A] mb-5">Riwayat Audit Penanganan (Chain-of-Custody)</h2>
                            <ol class="relative border-l-2 border-slate-200 ml-3 space-y-6">
                                @foreach ($report->logs as $log)
                                    <li class="ml-6">
                                        <span class="absolute -left-[9px] mt-1 w-4 h-4 rounded-full bg-white border-2 border-[#2563EB]"></span>
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <h3 class="text-sm font-bold text-[#0F172A]">{{ $log->title }}</h3>
                                            <time class="text-[11px] font-mono text-slate-500">{{ $log->created_at->format('d M Y, H:i') }} WIB</time>
                                        </div>
                                        <p class="text-xs font-semibold text-[#1E3A8A] mt-0.5">{{ $log->actor_label }}</p>
                                        @if ($log->note)
                                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed bg-slate-50 p-3 rounded-lg border border-slate-100">{{ $log->note }}</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        </div>

                        {{-- Right Column: SHA-256 Verification, Case Summary, & Attached Documents --}}
                        <div class="lg:col-span-5 space-y-6">
                            {{-- SHA-256 Chain-of-Custody Integrity Card --}}
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-3.5"
                                 x-data="{ copiedHash: false }">
                                <div class="flex items-center justify-between gap-2">
                                    <h2 class="text-base font-extrabold text-[#0F172A]">Verifikasi Bukti SHA-256</h2>
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#059669] text-[11px] font-bold">
                                        Terverifikasi
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Sidik jari kriptografi ini memastikan berkas bukti yang diteruskan ke otoritas identik dan tidak pernah diubah sejak diterima sistem.
                                </p>

                                @if ($primaryEvidenceHash)
                                    <div class="space-y-2">
                                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 font-mono text-[11px] font-semibold text-[#0F172A] break-all select-all">
                                            {{ $primaryEvidenceHash }}
                                        </div>
                                        <div class="flex items-center justify-between gap-2 text-[11px]">
                                            <span class="text-[#059669] font-semibold">
                                                ✓ {{ $exifCleanedCount }} berkas bersih metadata EXIF/GPS
                                            </span>
                                            <button type="button"
                                                    @click="navigator.clipboard?.writeText('{{ $primaryEvidenceHash }}'); copiedHash = true; setTimeout(() => copiedHash = false, 2000)"
                                                    class="font-bold text-[#2563EB] hover:text-[#1E3A8A] cursor-pointer">
                                                <span x-show="!copiedHash">Salin Hash</span>
                                                <span x-show="copiedHash" x-cloak class="text-[#059669]">✓ Tersalin</span>
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-xs text-slate-500 italic">Hash verifikasi tersedia setelah berkas bukti diarsipkan.</p>
                                @endif
                            </div>

                            {{-- Case Metadata Summary --}}
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-3 text-xs">
                                <h2 class="text-base font-extrabold text-[#0F172A]">Ringkasan Laporan</h2>
                                <dl class="divide-y divide-slate-100">
                                    <div class="py-2.5 flex justify-between gap-3">
                                        <dt class="text-slate-500">Kategori</dt>
                                        <dd class="font-bold text-[#0F172A] text-right">{{ $report->category->label() }}</dd>
                                    </div>
                                    <div class="py-2.5 flex justify-between gap-3">
                                        <dt class="text-slate-500">Platform Sumber</dt>
                                        <dd class="font-bold text-[#0F172A] text-right">{{ $report->platform_source->label() }}</dd>
                                    </div>
                                    @if ($report->payment_channel)
                                        <div class="py-2.5 flex justify-between gap-3">
                                            <dt class="text-slate-500">Kanal Pembayaran</dt>
                                            <dd class="font-bold text-[#0F172A] text-right">{{ $report->payment_channel }}</dd>
                                        </div>
                                    @endif
                                    <div class="py-2.5 flex justify-between gap-3">
                                        <dt class="text-slate-500">Klasifikasi Modus</dt>
                                        <dd class="font-bold text-[#0F172A] text-right">{{ $report->modus_classification ?? '-' }}</dd>
                                    </div>
                                </dl>
                            </div>

                            {{-- Attached Documents Summary + Official Authority Releases --}}
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                                <div>
                                    <h2 class="text-base font-extrabold text-[#0F172A]">Berkas &amp; Dokumen Terlampir</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Bukti pelapor disimpan privat untuk keamanan whistleblower, sedangkan surat resmi otoritas dapat diunduh di bawah ini.
                                    </p>
                                </div>

                                {{-- Citizen Submitted Document Counts by Type --}}
                                <div class="space-y-2">
                                    <p class="text-xs font-semibold text-slate-700">Lampiran Bukti Pelapor (Privat)</p>
                                    @if ($reporterDocumentSummary->isNotEmpty())
                                        <ul class="space-y-2">
                                            @foreach ($reporterDocumentSummary as $summaryItem)
                                                <li class="flex items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold ring-1 ring-inset {{ $summaryItem['badge_classes'] }}">
                                                        {{ $summaryItem['label'] }}
                                                    </span>
                                                    <span class="font-bold text-[#0F172A] shrink-0">{{ $summaryItem['count'] }} berkas</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-xs text-slate-500 italic">
                                            {{ $report->evidences->count() }} berkas bukti tersimpan secara privat.
                                        </p>
                                    @endif
                                </div>

                                {{-- Official Resolution Documents Released by Authorities --}}
                                <div class="pt-4 border-t border-slate-100 space-y-2.5">
                                    <p class="text-xs font-semibold text-slate-700">Dokumen Resmi Tindak Lanjut Otoritas</p>
                                    @if ($officialDocuments->isNotEmpty())
                                        <div class="space-y-2.5">
                                            @foreach ($officialDocuments as $doc)
                                                <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 flex items-start justify-between gap-3">
                                                    <div class="min-w-0 space-y-0.5">
                                                        <p class="text-xs font-bold text-[#0F172A]">{{ $doc->displayTitle() }}</p>
                                                        <p class="text-[11px] text-slate-600 truncate">
                                                            {{ $doc->original_filename }} &bull; {{ $doc->formatted_size }}
                                                        </p>
                                                        <p class="text-[11px] text-[#059669] font-medium">
                                                            Diterbitkan {{ $doc->created_at?->format('d M Y') }}
                                                        </p>
                                                    </div>
                                                    <a href="{{ route('tracking.documents.download', ['document' => $doc, 'token' => $report->tracking_token]) }}"
                                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#059669] hover:bg-emerald-700 text-white text-xs font-bold shrink-0 transition-colors">
                                                        <span>Unduh</span>
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-xs text-slate-500 bg-slate-50 p-3 rounded-xl border border-slate-200/70">
                                            Belum ada berkas lampiran tambahan dari otoritas pada tahap ini.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </section>
    @endif
</x-layouts.app>
