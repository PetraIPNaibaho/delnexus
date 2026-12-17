@php
    $initialDrawerId = session('open_drawer_report_id');
@endphp

<x-layouts.app title="Dashboard Otoritas & Antrean Prioritas — JagaRuang">
    <div x-data="authorityDocumentDrawer(@js($drawerReports), @js($initialDrawerId))">
        {{-- Officer Identity, Quick Role Switcher & One-Click Dossier Export Header --}}
        <section class="daylight-hero-bg border-b border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-5">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <div class="flex items-start gap-4">
                        <img src="{{ asset('images/jaga-ruang-favicon.png') }}"
                             alt="JagaRuang"
                             class="hidden sm:block h-11 w-11 rounded-xl border border-slate-200/90 bg-white p-1.5 object-contain shadow-2xs shrink-0 mt-0.5">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full border text-xs font-bold {{ auth()->user()->role->badgeClasses() }}">
                                    {{ auth()->user()->role->workspaceTitle() }}
                                </span>
                                <span class="font-mono text-xs text-[#059669] font-semibold">
                                    {{ auth()->user()->badge_number }}
                                </span>
                                <span class="text-xs text-slate-500">&bull; {{ auth()->user()->agency }}</span>
                            </div>
                            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A]">
                                Antrean Prioritas &amp; Konsolidasi Dossier Otoritas
                            </h1>
                            <p class="text-sm text-slate-600 max-w-2xl">
                                {{ auth()->user()->role->workspaceFocus() }}
                            </p>
                        </div>
                    </div>

                    {{-- One-Click Official Dossier Export Actions --}}
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('authority.dossier.pdf') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-bold shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                            <span>Cetak Dossier Resmi (PDF)</span>
                        </a>
                        <a href="{{ route('authority.dossier.csv') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            <span>Ekspor CSV Otoritas</span>
                        </a>
                    </div>
                </div>

                {{-- One-Click Multi-Agency Role Switcher Bar (Open Evaluation Mode) --}}
                <div class="pt-4 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold text-slate-600">Ganti Peran Instansi (1-Klik):</span>
                        <div class="inline-flex flex-wrap items-center gap-1.5">
                            @foreach ($roles as $switchableRole)
                                <form method="POST" action="{{ route('authority.switch-role') }}">
                                    @csrf
                                    <input type="hidden" name="selected_role" value="{{ $switchableRole->value }}">
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all cursor-pointer {{ auth()->user()->role === $switchableRole ? 'bg-[#1E3A8A] border-[#1E3A8A] text-white shadow-2xs' : 'bg-white border-slate-200 text-slate-600 hover:border-[#2563EB] hover:text-[#1E3A8A]' }}">
                                        {{ $switchableRole->shortLabel() }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>

                    {{-- Smart Duplicate Consolidation Pill --}}
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-emerald-200 text-xs shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                        <span class="font-semibold text-slate-700">
                            Konsolidasi Cerdas:
                            <strong class="text-[#0F172A]">{{ number_format($summary['total_crowd_signals']) }} laporan warga</strong>
                            &rarr;
                            <strong class="text-[#1E3A8A]">{{ $summary['unique_cases'] }} dossier prioritas</strong>
                            <span class="text-[#059669] font-bold">({{ $summary['consolidation_percent'] }}% duplikat diringkas)</span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            @if (session('status_updated'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#059669] shrink-0"></span>
                    <span>{{ session('status_updated') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-[#DC2626] text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- KPI Summary Strip --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <span class="text-xs font-semibold text-slate-500">Perlu Verifikasi</span>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2 tabular-nums">{{ $summary['pending_queue'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Status Diterima / Dalam Verifikasi</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <span class="text-xs font-semibold text-slate-500">Siap / Diteruskan</span>
                    <p class="text-3xl font-extrabold text-[#2563EB] mt-2 tabular-nums">{{ $summary['ready_for_dossier'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Masuk Dossier Komdigi / Polri / PPATK</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <span class="text-xs font-semibold text-slate-500">Duplikat Dikonsolidasi</span>
                    <p class="text-3xl font-extrabold text-[#1E3A8A] mt-2 tabular-nums">{{ number_format($summary['duplicates_merged']) }}</p>
                    <p class="text-xs text-slate-500 mt-1">Target sama digabung otomatis</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <span class="text-xs font-semibold text-slate-500">Selesai Diblokir/Beku</span>
                    <p class="text-3xl font-extrabold text-[#059669] mt-2 tabular-nums">{{ $summary['resolved_total'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Dari {{ number_format($summary['total_crowd_signals']) }} total laporan publik</p>
                </div>
            </div>

            {{-- Workspace Scope Switcher Tabs (Daylight Civic Blue) --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex p-1 rounded-xl bg-white border border-slate-200 shadow-2xs">
                    <a href="{{ route('authority.dashboard', ['scope' => 'agency']) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold transition-colors {{ $activeScope === 'agency' ? 'bg-[#1E3A8A] text-white shadow-2xs' : 'text-slate-600 hover:text-[#0F172A]' }}">
                        <span>Fokus {{ auth()->user()->role->shortLabel() }}</span>
                        <span class="px-1.5 py-0.5 rounded-md font-mono text-[11px] {{ $activeScope === 'agency' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $agencyCount }}</span>
                    </a>
                    <a href="{{ route('authority.dashboard', ['scope' => 'all']) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold transition-colors {{ $activeScope === 'all' ? 'bg-[#1E3A8A] text-white shadow-2xs' : 'text-slate-600 hover:text-[#0F172A]' }}">
                        <span>Semua Kasus Terkonsolidasi</span>
                        <span class="px-1.5 py-0.5 rounded-md font-mono text-[11px] {{ $activeScope === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $allCount }}</span>
                    </a>
                </div>
            </div>

            {{-- Filter & Search Bar --}}
            <form method="GET" action="{{ route('authority.dashboard') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                <input type="hidden" name="scope" value="{{ $activeScope }}">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-5">
                        <input type="text"
                               name="search"
                               value="{{ $filters['search'] }}"
                               placeholder="Cari kode tiket, target, bank/e-wallet, atau modus..."
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#2563EB] text-sm text-[#0F172A] outline-none">
                    </div>
                    <div class="sm:col-span-3">
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-medium text-[#0F172A] outline-none">
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-medium text-[#0F172A] outline-none">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->value }}" @selected($filters['category'] === $category->value)>
                                    {{ $category->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-bold transition-colors cursor-pointer">
                            Filter
                        </button>
                        @if ($filters['search'] !== '' || $filters['status'] !== '' || $filters['category'] !== '')
                            <a href="{{ route('authority.dashboard', ['scope' => $activeScope]) }}" class="px-3 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-xs font-bold text-slate-600 flex items-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Priority Queue Table (Smart Duplicate Consolidation Highlighted) --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500">
                                <th class="py-3.5 px-5">Prioritas</th>
                                <th class="py-3.5 px-4">Tiket &amp; Target (Defanged)</th>
                                <th class="py-3.5 px-4">Kategori &amp; Sumber</th>
                                <th class="py-3.5 px-4">Konsolidasi &amp; Berkas</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-5 text-right" aria-label="Aksi"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($reports as $report)
                                <tr class="hover:bg-blue-50/30 transition-colors">
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <div class="space-y-1.5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold ring-1 ring-inset {{ $report->severityBadgeClasses() }}">
                                                {{ $report->severity_score }} &bull; {{ $report->severityLabel() }}
                                            </span>
                                            <div class="w-20 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                                <div class="h-full rounded-full {{ $report->severity_score >= 80 ? 'bg-[#DC2626]' : ($report->severity_score >= 60 ? 'bg-orange-500' : 'bg-amber-500') }}"
                                                     style="width: {{ $report->severity_score }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="space-y-1.5">
                                            <span class="font-mono text-xs font-bold text-[#1E3A8A]">{{ $report->tracking_token }}</span>
                                            <div>
                                                <x-defanged-pill :value="$report->target_defanged" />
                                            </div>
                                            <p class="text-xs text-slate-500 line-clamp-1">{{ $report->modus_classification ?? $report->category->label() }}</p>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <p class="text-xs font-bold text-[#0F172A]">{{ $report->category->label() }}</p>
                                        <p class="text-xs text-slate-500">{{ $report->platform_source->label() }}</p>
                                        @if ($report->payment_channel)
                                            <span class="inline-block mt-1 px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                                {{ $report->payment_channel }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="space-y-1">
                                            <p class="text-sm font-extrabold text-[#0F172A] tabular-nums">{{ $report->report_count }} laporan warga</p>
                                            @if ($report->report_count > 1)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 border border-blue-200 text-[#1E3A8A] text-[10px] font-bold">
                                                    Terkonsolidasi Otomatis
                                                </span>
                                            @endif
                                            <p class="text-xs text-[#059669] font-semibold">{{ max($report->documents_count, $report->evidences_count) }} dokumen terlampir</p>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="space-y-1">
                                            <x-status-badge :status="$report->status" />
                                            <p class="text-[11px] font-semibold text-slate-600">{{ $report->target_authority ?? $report->category->defaultAuthority() }}</p>
                                        </div>
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                    @click="openDrawer({{ $report->id }})"
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 bg-white hover:border-[#2563EB] hover:bg-blue-50/50 text-slate-700 hover:text-[#1E3A8A] text-xs font-bold transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" />
                                                </svg>
                                                <span>Berkas</span>
                                            </button>
                                            <a href="{{ route('authority.reports.show', $report) }}"
                                               class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-bold transition-colors">
                                                Verifikasi
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-sm text-slate-500">
                                        Tidak ada laporan yang cocok dengan filter saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($reports->hasPages())
                    <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $reports->links() }}
                    </div>
                @endif
            </div>
        </section>

        {{-- Slide-Over Document Vault & Official Upload Drawer (Daylight Institutional) --}}
        <div x-show="drawerOpen"
             x-cloak
             @keydown.escape.window="closeDrawer()"
             class="fixed inset-0 z-50 flex justify-end bg-slate-900/35 backdrop-blur-xs">
            <div @click.away="closeDrawer()"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="w-full max-w-xl bg-white h-full shadow-2xl border-l border-slate-200 flex flex-col overflow-hidden">
                {{-- Daylight Drawer Header --}}
                <div class="bg-slate-50 border-b border-slate-200 px-6 py-5 flex items-start justify-between gap-4">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-sm font-extrabold text-[#1E3A8A]" x-text="activeReport?.tracking_token"></span>
                            <span class="px-2 py-0.5 rounded-full bg-white border border-slate-200 text-[11px] font-semibold text-slate-600" x-text="activeReport?.status_label"></span>
                            <span class="text-[11px] font-bold text-[#059669]" x-text="`${activeReport?.report_count || 1} laporan digabungkan`"></span>
                        </div>
                        <h2 class="text-base font-extrabold text-[#0F172A] truncate">Brankas Berkas &amp; Dokumen Resmi</h2>
                        <p class="font-mono text-xs text-slate-600 truncate" x-text="activeReport?.target_defanged"></p>
                    </div>
                    <button type="button" @click="closeDrawer()" class="p-1.5 rounded-lg text-slate-500 hover:text-[#0F172A] hover:bg-slate-200/70 cursor-pointer" aria-label="Tutup panel">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Drawer Body --}}
                <div class="flex-1 overflow-y-auto p-6 space-y-6">
                    {{-- Inline Image Lightbox Preview (Clean Daylight Frame) --}}
                    <div x-show="previewImageUrl" x-cloak class="rounded-2xl bg-slate-100 p-3 border border-slate-200 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-700 px-1">
                            <span class="font-bold truncate" x-text="previewImageTitle"></span>
                            <button type="button" @click="previewImageUrl = ''" class="text-[#1E3A8A] hover:underline font-bold cursor-pointer">Tutup Pratinjau</button>
                        </div>
                        <img :src="previewImageUrl" :alt="previewImageTitle" class="w-full max-h-64 object-contain rounded-xl bg-white border border-slate-200">
                    </div>

                    {{-- SHA-256 Chain-of-Custody Note --}}
                    <div x-show="activeReport?.primary_sha256" x-cloak class="p-3.5 rounded-xl bg-blue-50/60 border border-blue-200/80 space-y-1">
                        <span class="text-[11px] font-bold text-[#1E3A8A] block">Sidik Jari Bukti Utama (SHA-256)</span>
                        <p class="font-mono text-[11px] text-slate-700 break-all select-all" x-text="activeReport?.primary_sha256"></p>
                    </div>

                    {{-- Document Vault List --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-[#0F172A]">Daftar Berkas Terlampir</h3>
                            <span class="text-xs font-semibold text-slate-500" x-text="`${activeReport?.documents?.length || 0} berkas`"></span>
                        </div>

                        <template x-if="activeReport && activeReport.documents.length > 0">
                            <div class="space-y-2.5">
                                <template x-for="doc in activeReport.documents" :key="doc.id">
                                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2.5">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold ring-1 ring-inset" :class="doc.type_classes" x-text="doc.type_label"></span>
                                                    <span x-show="doc.uploaded_by === 'officer'" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#1E3A8A] text-white">Resmi Otoritas</span>
                                                    <span x-show="doc.is_public" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-[#059669]">Publik di /lacak</span>
                                                </div>
                                                <p class="text-sm font-bold text-[#0F172A]" x-text="doc.title"></p>
                                                <p class="text-xs text-slate-500 truncate" x-text="`${doc.original_name} • ${doc.size} • ${doc.uploader_name}`"></p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2 pt-1">
                                            <template x-if="doc.is_image">
                                                <button type="button"
                                                        @click="openImagePreview(doc.preview_url, doc.title)"
                                                        class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:border-[#2563EB] text-xs font-bold text-slate-700 hover:text-[#1E3A8A] transition-colors cursor-pointer">
                                                    Pratinjau Gambar
                                                </button>
                                            </template>
                                            <template x-if="!doc.is_image && doc.is_previewable">
                                                <a :href="doc.preview_url" target="_blank"
                                                   class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:border-[#2563EB] text-xs font-bold text-slate-700 hover:text-[#1E3A8A] transition-colors">
                                                    Buka PDF &#8599;
                                                </a>
                                            </template>
                                            <a :href="doc.download_url"
                                               class="px-3 py-1.5 rounded-lg bg-[#1E3A8A] hover:bg-[#2563EB] text-xs font-bold text-white transition-colors">
                                                Unduh Berkas
                                            </a>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-if="!activeReport || activeReport.documents.length === 0">
                            <p class="text-xs text-slate-500 bg-slate-50 p-4 rounded-xl border border-slate-200 text-center">
                                Belum ada berkas dokumen pada kasus ini.
                            </p>
                        </template>
                    </div>

                    {{-- Officer Official Follow-Up Document Upload Form --}}
                    <div class="pt-5 border-t border-slate-200 space-y-4">
                        <div>
                            <h3 class="text-sm font-bold text-[#0F172A]">Unggah Dokumen Tindak Lanjut</h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Lampirkan surat resmi seperti Surat Permohonan Pemblokiran Komdigi, Berita Acara Verifikasi, atau Surat Tanda Terima Laporan Polri.
                            </p>
                        </div>

                        <form method="POST" :action="activeReport?.upload_url" enctype="multipart/form-data" class="space-y-3.5">
                            @csrf
                            <input type="hidden" name="document_category" value="dokumen_tindak_lanjut">

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-slate-700">Judul Dokumen Resmi *</label>
                                <input type="text"
                                       name="document_title"
                                       x-model="documentLabel"
                                       required
                                       placeholder="Mis. Surat Rekomendasi Blokir Komdigi"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#2563EB] text-sm text-[#0F172A] outline-none">
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    <button type="button" @click="documentLabel = 'Surat Permohonan Pemblokiran Komdigi'"
                                            class="px-2 py-1 rounded-md bg-slate-100 hover:bg-blue-50 text-[11px] font-medium text-slate-700 cursor-pointer">
                                        Surat Pemblokiran Komdigi
                                    </button>
                                    <button type="button" @click="documentLabel = 'Berita Acara Verifikasi'"
                                            class="px-2 py-1 rounded-md bg-slate-100 hover:bg-blue-50 text-[11px] font-medium text-slate-700 cursor-pointer">
                                        Berita Acara Verifikasi
                                    </button>
                                    <button type="button" @click="documentLabel = 'Surat Tanda Terima Laporan Polri'"
                                            class="px-2 py-1 rounded-md bg-slate-100 hover:bg-blue-50 text-[11px] font-medium text-slate-700 cursor-pointer">
                                        STTL Polri
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-slate-700">Pilih Berkas Dokumen (PDF, DOC, DOCX, JPG, PNG • Maks 10 MB) *</label>
                                <input type="file"
                                       name="document_file"
                                       required
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#1E3A8A] file:text-white hover:file:bg-[#2563EB] cursor-pointer">
                            </div>

                            <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_public" value="1" checked class="rounded accent-[#2563EB]">
                                <span>Tampilkan &amp; izinkan unduh pada halaman lacak tiket publik (<code class="font-mono">/lacak</code>)</span>
                            </label>

                            <button type="submit"
                                    class="w-full py-2.5 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors cursor-pointer">
                                Unggah Dokumen Resmi
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Drawer Footer --}}
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
                    <button type="button" @click="closeDrawer()" class="text-xs font-bold text-slate-600 hover:text-[#0F172A] cursor-pointer">
                        Tutup
                    </button>
                    <a :href="activeReport?.detail_url" class="text-xs font-bold text-[#1E3A8A] hover:text-[#2563EB] hover:underline">
                        Buka Halaman Verifikasi Lengkap &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
