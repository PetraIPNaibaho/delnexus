<x-layouts.app title="JagaRuang — Cek & Laporkan Judi Online Secara Anonim">
    {{-- ===================================================================== --}}
    {{-- HERO & INSTANT LIVE THREAT CHECKER (Institutional Daylight)           --}}
    {{-- ===================================================================== --}}
    <section class="relative overflow-hidden daylight-hero-bg border-b border-slate-200/80">
        <div class="absolute inset-0 dot-grid-daylight opacity-40 pointer-events-none"></div>
        <div class="absolute -top-28 -left-24 w-[28rem] h-[28rem] bg-blue-200/35 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-28 right-0 w-[24rem] h-[24rem] bg-emerald-200/25 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                {{-- Left Column: Human-Centered Editorial Hero --}}
                <div class="lg:col-span-6 space-y-6 lg:pt-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 border border-slate-200/90 text-xs font-semibold text-[#1E3A8A] shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                        <span>Layanan Publik Anonim &bull; Tanpa Login &amp; Tanpa KTP</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-[1.15] text-[#0F172A]">
                        Lindungi Ruang Digital Kita. Cek &amp; Laporkan Judi Online Secara <span class="text-[#2563EB]">Anonim</span>.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        Periksa keamanan tautan, rekening, atau akun mencurigakan sebelum berinteraksi. Himpun bukti terverifikasi secara aman untuk ditindaklanjuti bersama <strong class="font-semibold text-[#0F172A]">Komdigi, Polri, dan PPATK</strong>.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <a href="{{ route('reports.create') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white font-bold text-sm shadow-sm shadow-blue-900/15 transition-all">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286z" />
                            </svg>
                            <span>Lapor Anonim Sekarang</span>
                        </a>
                        <a href="{{ route('tracking.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white hover:bg-slate-50 text-[#0F172A] font-semibold text-sm border border-slate-200/90 shadow-2xs transition-all">
                            <svg class="w-4 h-4 text-[#2563EB]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <span>Lacak Kode Tiket</span>
                        </a>
                    </div>

                    {{-- Crisp 3-Pillar Civic Trust Strip --}}
                    <div class="grid grid-cols-3 gap-3 pt-4 border-t border-slate-200/80 max-w-xl">
                        <div class="space-y-0.5">
                            <p class="text-xs font-bold text-[#0F172A]">Privasi Terjaga</p>
                            <p class="text-[11px] text-slate-500 leading-snug">Metadata GPS &amp; EXIF foto dihapus otomatis</p>
                        </div>
                        <div class="space-y-0.5">
                            <p class="text-xs font-bold text-[#0F172A]">Bukti Tervalidasi</p>
                            <p class="text-[11px] text-slate-500 leading-snug">Sidik jari SHA-256 &amp; tautan non-aktif</p>
                        </div>
                        <div class="space-y-0.5">
                            <p class="text-xs font-bold text-[#0F172A]">Lacak Transparan</p>
                            <p class="text-[11px] text-slate-500 leading-snug">Pantau progres hingga blokir selesai</p>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Prominent Live Threat & Account Checker Card --}}
                <div class="lg:col-span-6"
                     x-data="threatChecker('{{ route('checker.search') }}', '{{ route('reports.create') }}')">
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/60 p-6 sm:p-8 space-y-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1">
                                <h2 class="text-xl font-extrabold text-[#0F172A] tracking-tight">
                                    Cek Keamanan Tautan, Rekening &amp; Akun
                                </h2>
                                <p class="text-sm text-slate-500 leading-relaxed">
                                    Tempel URL mencurigakan, nomor rekening/e-wallet, atau <code class="font-mono text-xs text-slate-700">@username</code> untuk melihat status risikonya secara instan.
                                </p>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#059669] text-[11px] font-bold shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#059669]"></span>
                                Instan
                            </span>
                        </div>

                        <form @submit.prevent="search()" class="space-y-3">
                            <label for="threat-checker-input" class="sr-only">Masukkan tautan, nomor rekening, e-wallet, atau akun media sosial</label>
                            <div class="relative">
                                <input id="threat-checker-input"
                                       type="text"
                                       x-model="query"
                                       placeholder="Contoh: domain situs, nomor rekening, e-wallet, atau @akun"
                                       class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/20 text-sm font-medium text-[#0F172A] placeholder:text-slate-400 outline-none transition-all">
                                <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                </svg>
                            </div>

                            <button type="submit"
                                    :disabled="loading"
                                    class="w-full py-3.5 rounded-xl bg-[#2563EB] hover:bg-[#1E3A8A] disabled:opacity-60 text-white font-bold text-sm shadow-sm transition-colors cursor-pointer">
                                <span x-show="!loading">Periksa Target Sekarang</span>
                                <span x-show="loading" x-cloak>Memeriksa basis data keamanan...</span>
                            </button>
                        </form>

                        {{-- Validation Error --}}
                        <div x-show="errorMessage" x-cloak class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs font-medium text-amber-800" x-text="errorMessage"></div>

                        {{-- Light Skeleton Loader --}}
                        <div x-show="loading" x-cloak class="pt-2 space-y-2.5 animate-pulse">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2.5">
                                <div class="flex justify-between">
                                    <div class="h-4 w-44 bg-slate-200 rounded"></div>
                                    <div class="h-5 w-28 bg-slate-200 rounded-full"></div>
                                </div>
                                <div class="h-8 w-full bg-slate-200/80 rounded-lg"></div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="h-11 bg-slate-200/70 rounded-xl"></div>
                                    <div class="h-11 bg-slate-200/70 rounded-xl"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Citizen Safety Verdict Card (AJAX Result) --}}
                        <div x-show="searched && !loading" x-cloak x-transition class="pt-4 border-t border-slate-100 space-y-3.5">
                            {{-- FOUND: Warning or Danger Verdict --}}
                            <template x-if="found">
                                <div class="space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-bold"
                                              :class="verdictBadgeClass(verdictLevel)">
                                            <span class="w-2 h-2 rounded-full"
                                                  :class="verdictLevel === 'danger' ? 'bg-[#DC2626]' : 'bg-amber-500'"></span>
                                            <span x-text="verdictLabel"></span>
                                        </span>
                                        <span class="text-xs font-medium text-slate-500">
                                            <span x-text="matches.length"></span> catatan cocok ditemukan
                                        </span>
                                    </div>

                                    <div class="space-y-3 max-h-[25rem] overflow-y-auto pr-1">
                                        <template x-for="item in matches" :key="item.tracking_token">
                                            <div class="rounded-2xl bg-slate-50/90 border border-slate-200 p-4 space-y-3.5">
                                                {{-- Top Row: Verdict & Defanged Safe Preview --}}
                                                <div class="flex flex-wrap items-start justify-between gap-2">
                                                    <div class="space-y-1.5 min-w-0 flex-1">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full border text-[11px] font-bold"
                                                                  :class="verdictBadgeClass(item.verdict_level)"
                                                                  x-text="item.verdict_label"></span>
                                                            <span class="text-[11px] font-semibold text-slate-500" x-text="item.category_label"></span>
                                                        </div>
                                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white text-[#0F172A] font-mono text-xs font-semibold border border-slate-200 select-all break-all">
                                                            <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                            </svg>
                                                            <span x-text="item.target_defanged"></span>
                                                        </div>
                                                    </div>
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border font-mono text-xs font-bold shrink-0"
                                                          :class="riskColorClass(item.severity_score)">
                                                        <span x-text="`${item.severity_score}/100`"></span>
                                                    </span>
                                                </div>

                                                {{-- Community Consensus & Authority Action Status --}}
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                                                    <div class="p-3 rounded-xl bg-white border border-slate-200/80">
                                                        <span class="text-[11px] text-slate-500 block">Konsensus Pelapor Warga</span>
                                                        <span class="font-extrabold text-[#0F172A] mt-0.5 block" x-text="`${item.report_count} warga melaporkan target ini`"></span>
                                                    </div>
                                                    <div class="p-3 rounded-xl bg-white border border-slate-200/80">
                                                        <span class="text-[11px] text-slate-500 block">Status Tindak Lanjut Otoritas</span>
                                                        <span class="font-bold mt-0.5 block"
                                                              :class="item.is_resolved ? 'text-[#059669]' : 'text-[#1E3A8A]'"
                                                              x-text="item.authority_action_status"></span>
                                                    </div>
                                                </div>

                                                {{-- 4-Stage Compact Progress Strip --}}
                                                <div class="grid grid-cols-4 gap-1.5 text-[10px] font-bold text-center">
                                                    <div class="py-1.5 px-1 rounded-lg border"
                                                         :class="item.timeline_stage >= 1 ? 'bg-emerald-50 border-emerald-200 text-[#059669]' : 'bg-white border-slate-200 text-slate-400'">
                                                        1. Diterima
                                                    </div>
                                                    <div class="py-1.5 px-1 rounded-lg border"
                                                         :class="item.timeline_stage >= 2 ? 'bg-emerald-50 border-emerald-200 text-[#059669]' : 'bg-white border-slate-200 text-slate-400'">
                                                        2. Validasi
                                                    </div>
                                                    <div class="py-1.5 px-1 rounded-lg border"
                                                         :class="item.timeline_stage >= 3 ? 'bg-blue-50 border-blue-200 text-[#1E3A8A]' : 'bg-white border-slate-200 text-slate-400'">
                                                        3. Diteruskan
                                                    </div>
                                                    <div class="py-1.5 px-1 rounded-lg border"
                                                         :class="item.timeline_stage >= 4 ? 'bg-[#059669] border-[#059669] text-white' : 'bg-white border-slate-200 text-slate-400'">
                                                        4. Diblokir
                                                    </div>
                                                </div>

                                                {{-- Actions --}}
                                                <div class="flex flex-wrap items-center justify-between gap-2 pt-2.5 border-t border-slate-200/80">
                                                    <a :href="item.track_url" class="text-xs font-bold text-[#2563EB] hover:text-[#1E3A8A] hover:underline">
                                                        Lacak Detail (<span class="font-mono" x-text="item.tracking_token"></span>)
                                                    </a>
                                                    <a x-show="!item.is_resolved"
                                                       :href="item.corroborate_url"
                                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-bold transition-colors">
                                                        <span>Laporkan Target Ini Sekarang</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            {{-- NOT FOUND: Safe / Unrecorded Verdict Card --}}
                            <template x-if="!found">
                                <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200 p-4 sm:p-5 space-y-3.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-emerald-200 text-[#059669] text-xs font-bold">
                                            <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                                            <span>Aman / Belum Tercatat</span>
                                        </span>
                                        <span class="text-[11px] font-medium text-emerald-900/75">0 laporan warga saat ini</span>
                                    </div>

                                    <div x-show="queryDefanged" class="space-y-1">
                                        <span class="text-[11px] font-semibold text-emerald-900/75 block">Pratinjau Aman (Non-Aktif / Defanged)</span>
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white text-[#0F172A] font-mono text-xs font-semibold border border-emerald-200 select-all break-all">
                                            <span x-text="queryDefanged"></span>
                                        </div>
                                    </div>

                                    <p class="text-xs text-emerald-950/85 leading-relaxed">
                                        Target ini belum tercatat pada basis data laporan publik JagaRuang. Tetap waspada—jika Anda menemukan indikasi judi online atau penipuan, kirim laporan anonim pertama sekarang.
                                    </p>

                                    <div class="pt-1">
                                        <a :href="prefillUrl"
                                           class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-bold shadow-xs transition-colors">
                                            <span>Laporkan Target Ini Sekarang &rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- PUBLIC TRANSPARENCY ANALYTICS (Chart.js)                              --}}
    {{-- ===================================================================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pb-16">
        <div class="mb-6">
            <h2 class="text-2xl font-extrabold text-[#0F172A] tracking-tight">Peta Sebaran Platform &amp; Jalur Pembayaran</h2>
            <p class="text-sm text-slate-600 mt-1">Ringkasan data terbuka mengenai saluran penyebaran dan kanal pembayaran perjudian daring yang dilaporkan masyarakat.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-[#0F172A]">Distribusi Laporan per Platform</h3>
                    <p class="text-xs text-slate-500">Volume laporan masyarakat berdasarkan platform sumber</p>
                </div>
                <div class="h-64 relative">
                    <canvas id="platformDistributionChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-[#0F172A]">Kanal Pembayaran / Deposit Terlapor</h3>
                    <p class="text-xs text-slate-500">Rekening bank, e-wallet, dan QRIS yang paling sering dilaporkan</p>
                </div>
                <div class="h-64 relative">
                    <canvas id="paymentChannelChart"></canvas>
                </div>
            </div>
        </div>
    </section>

    {{-- Chart.js Initialization --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) {
                return;
            }

            const platformData = @js($platformChart);
            const paymentData = @js($paymentChart);

            const platformCtx = document.getElementById('platformDistributionChart');
            if (platformCtx) {
                new window.Chart(platformCtx, {
                    type: 'doughnut',
                    data: {
                        labels: platformData.labels,
                        datasets: [{
                            data: platformData.counts,
                            backgroundColor: [
                                '#1E3A8A',
                                '#2563EB',
                                '#0EA5E9',
                                '#059669',
                                '#F59E0B',
                                '#64748B',
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                                    color: '#334155',
                                },
                            },
                        },
                    },
                });
            }

            const paymentCtx = document.getElementById('paymentChannelChart');
            if (paymentCtx) {
                new window.Chart(paymentCtx, {
                    type: 'bar',
                    data: {
                        labels: paymentData.labels,
                        datasets: [{
                            label: 'Total Laporan',
                            data: paymentData.counts,
                            backgroundColor: '#2563EB',
                            hoverBackgroundColor: '#1E3A8A',
                            borderRadius: 8,
                            maxBarThickness: 28,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                grid: { color: '#F1F5F9' },
                                ticks: { precision: 0, color: '#64748B', font: { size: 11 } },
                            },
                            y: {
                                grid: { display: false },
                                ticks: { color: '#0F172A', font: { family: 'Plus Jakarta Sans', size: 12, weight: '600' } },
                            },
                        },
                    },
                });
            }
        });
    </script>
</x-layouts.app>
