<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Rekapitulasi Bukti Digital — {{ $dossierNumber }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/jaga-ruang-favicon.png') }}">
    <x-assets :with-scripts="false" />
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] font-sans antialiased">
    {{-- Floating Non-Print Daylight Action Toolbar --}}
    <div class="no-print sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-2xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('authority.dashboard') }}" class="text-xs font-bold text-[#1E3A8A] hover:text-[#2563EB]">
                    &larr; Kembali ke Dashboard
                </a>
                <span class="text-slate-300">|</span>
                <span class="text-xs font-mono font-semibold text-slate-600">{{ $dossierNumber }}</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('authority.dossier.pdf', ['scope' => $scope === 'all' ? 'actionable' : 'all']) }}"
                   class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200/80 border border-slate-200 text-xs font-semibold text-slate-700 transition-colors">
                    {{ $scope === 'all' ? 'Filter: Terverifikasi & Diteruskan' : 'Tampilkan Semua Laporan Aktif' }}
                </a>
                <a href="{{ route('authority.dossier.csv', ['scope' => $scope]) }}"
                   class="px-3.5 py-1.5 rounded-lg bg-[#059669] hover:bg-emerald-700 text-white text-xs font-bold transition-colors">
                    Unduh CSV
                </a>
                <button type="button" onclick="window.print()"
                        class="px-4 py-1.5 rounded-lg bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </div>

    {{-- Printable A4-Friendly Official Dossier Sheet --}}
    <main class="max-w-5xl mx-auto my-6 sm:my-8 bg-white shadow-xl border border-slate-200 rounded-2xl print:shadow-none print:border-0 print:my-0 print:rounded-none overflow-hidden">
        {{-- Institutional Masthead --}}
        <div class="px-8 py-7 border-b-4 border-[#1E3A8A] bg-slate-50/70 print:bg-white">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#1E3A8A] to-[#2563EB] flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none">
                            <path d="M16 3L27 7.4V15.3C27 22.1 22.3 27.3 16 29.5C9.7 27.3 5 22.1 5 15.3V7.4L16 3Z" fill="white" fill-opacity="0.14" stroke="white" stroke-width="1.8" stroke-linejoin="round" />
                            <path d="M12.2 15.9L14.9 18.6L20.2 13.1" stroke="#34D399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#1E3A8A]">
                            JagaRuang Civic Threat Intelligence &bull; SDG 16
                        </p>
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#0F172A] mt-0.5">
                            LAPORAN REKAPITULASI BUKTI DIGITAL
                        </h1>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Berkas Intelijen Terstruktur Pemberantasan Perjudian Online — Rujukan Komdigi, Polri (Dittipidsiber), &amp; PPATK
                        </p>
                    </div>
                </div>
                <div class="text-left sm:text-right text-xs space-y-1">
                    <span class="inline-block px-2.5 py-0.5 rounded bg-rose-100 text-rose-800 font-extrabold text-[10px] tracking-wider uppercase">
                        Terbatas — Penegakan Hukum
                    </span>
                    <p class="font-mono font-bold text-[#0F172A]">{{ $dossierNumber }}</p>
                    <p class="text-slate-500">Tanggal: {{ $generatedAt->format('d M Y, H:i') }} WIB</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">
            {{-- Executive Summary Strip --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center print-break-avoid">
                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Total Kasus</span>
                    <span class="text-2xl font-extrabold text-[#0F172A]">{{ $reports->count() }}</span>
                </div>
                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Situs / Domain</span>
                    <span class="text-2xl font-extrabold text-[#2563EB]">{{ $grouped['sites']->count() }}</span>
                </div>
                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Rekening / E-Wallet</span>
                    <span class="text-2xl font-extrabold text-rose-600">{{ $grouped['payments']->count() }}</span>
                </div>
                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Akun &amp; Grup</span>
                    <span class="text-2xl font-extrabold text-amber-600">{{ $grouped['promos']->count() + $grouped['groups']->count() }}</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed">
                <strong>Catatan Integritas &amp; Keamanan:</strong> Seluruh URL pada dokumen ini telah di-<em>defang</em> (<code class="font-mono">hxxps://domain[.]tld</code>) agar tidak memicu koneksi aktif. Seluruh lampiran bukti telah dibersihkan metadata EXIF/GPS-nya untuk menjamin kerahasiaan pelapor (whistleblower) dan disertai sidik jari hash <strong>SHA-256</strong> guna keperluan <em>chain-of-custody</em>.
            </div>

            {{-- Section A: Gambling Sites & Mirror Domains --}}
            <section class="space-y-3 print-break-avoid">
                <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#0F172A]">
                        A. Daftar Situs &amp; Domain Judi Online (Rujukan Pemblokiran DNS Komdigi)
                    </h2>
                    <span class="text-xs font-bold text-slate-500">{{ $grouped['sites']->count() }} entri</span>
                </div>

                @if ($grouped['sites']->isEmpty())
                    <p class="text-xs text-slate-500 italic">Tidak ada data situs pada cakupan dossier ini.</p>
                @else
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-100 border-y border-slate-300 text-[10px] uppercase tracking-wider text-slate-600">
                                <th class="py-2 px-2.5">Tiket</th>
                                <th class="py-2 px-2.5">Target Defanged</th>
                                <th class="py-2 px-2.5">Modus &amp; Platform</th>
                                <th class="py-2 px-2.5 text-center">Laporan</th>
                                <th class="py-2 px-2.5">Status</th>
                                <th class="py-2 px-2.5">SHA-256 Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($grouped['sites'] as $item)
                                <tr>
                                    <td class="py-2.5 px-2.5 font-mono font-bold whitespace-nowrap">{{ $item->tracking_token }}</td>
                                    <td class="py-2.5 px-2.5 font-mono font-semibold text-[#0F172A] break-all">{{ $item->target_defanged }}</td>
                                    <td class="py-2.5 px-2.5">
                                        <span class="font-semibold block">{{ $item->modus_classification ?? '-' }}</span>
                                        <span class="text-slate-500">{{ $item->platform_source->label() }}</span>
                                    </td>
                                    <td class="py-2.5 px-2.5 text-center font-bold">{{ $item->report_count }}x</td>
                                    <td class="py-2.5 px-2.5 font-semibold whitespace-nowrap">{{ $item->status->label() }}</td>
                                    <td class="py-2.5 px-2.5 font-mono text-[10px] text-slate-600">
                                        {{ substr($item->evidences->first()?->sha256_hash ?? $item->documents->first()?->sha256_hash ?? '-', 0, 18) }}...
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>

            {{-- Section B: Deposit Bank & E-Wallet Accounts --}}
            <section class="space-y-3 print-break-avoid">
                <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#0F172A]">
                        B. Daftar Rekening Bank &amp; E-Wallet Penampung (Rujukan Pembekuan PPATK &amp; Polri)
                    </h2>
                    <span class="text-xs font-bold text-slate-500">{{ $grouped['payments']->count() }} entri</span>
                </div>

                @if ($grouped['payments']->isEmpty())
                    <p class="text-xs text-slate-500 italic">Tidak ada data rekening/e-wallet pada cakupan dossier ini.</p>
                @else
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-100 border-y border-slate-300 text-[10px] uppercase tracking-wider text-slate-600">
                                <th class="py-2 px-2.5">Tiket</th>
                                <th class="py-2 px-2.5">Kanal &amp; Nomor Akun</th>
                                <th class="py-2 px-2.5">Nama Tertera / Modus</th>
                                <th class="py-2 px-2.5 text-center">Laporan</th>
                                <th class="py-2 px-2.5">Status</th>
                                <th class="py-2 px-2.5">SHA-256 Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($grouped['payments'] as $item)
                                <tr>
                                    <td class="py-2.5 px-2.5 font-mono font-bold whitespace-nowrap">{{ $item->tracking_token }}</td>
                                    <td class="py-2.5 px-2.5 font-mono font-semibold text-[#0F172A]">{{ $item->target_defanged }}</td>
                                    <td class="py-2.5 px-2.5">
                                        <span class="font-semibold block">{{ $item->account_holder_name ?? 'Tidak Tercantum' }}</span>
                                        <span class="text-slate-500">{{ $item->modus_classification ?? '-' }}</span>
                                    </td>
                                    <td class="py-2.5 px-2.5 text-center font-bold">{{ $item->report_count }}x</td>
                                    <td class="py-2.5 px-2.5 font-semibold whitespace-nowrap">{{ $item->status->label() }}</td>
                                    <td class="py-2.5 px-2.5 font-mono text-[10px] text-slate-600">
                                        {{ substr($item->evidences->first()?->sha256_hash ?? $item->documents->first()?->sha256_hash ?? '-', 0, 18) }}...
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>

            {{-- Section C: Promo Accounts & Messaging Groups --}}
            @php
                $socialAndGroups = $grouped['promos']->merge($grouped['groups']);
            @endphp
            <section class="space-y-3 print-break-avoid">
                <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#0F172A]">
                        C. Daftar Akun Promosi &amp; Grup Penyebar Tautan
                    </h2>
                    <span class="text-xs font-bold text-slate-500">{{ $socialAndGroups->count() }} entri</span>
                </div>

                @if ($socialAndGroups->isEmpty())
                    <p class="text-xs text-slate-500 italic">Tidak ada data akun promosi atau grup pada cakupan dossier ini.</p>
                @else
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-100 border-y border-slate-300 text-[10px] uppercase tracking-wider text-slate-600">
                                <th class="py-2 px-2.5">Tiket</th>
                                <th class="py-2 px-2.5">Target Defanged</th>
                                <th class="py-2 px-2.5">Kategori &amp; Platform</th>
                                <th class="py-2 px-2.5 text-center">Laporan</th>
                                <th class="py-2 px-2.5">Status</th>
                                <th class="py-2 px-2.5">Otoritas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($socialAndGroups as $item)
                                <tr>
                                    <td class="py-2.5 px-2.5 font-mono font-bold whitespace-nowrap">{{ $item->tracking_token }}</td>
                                    <td class="py-2.5 px-2.5 font-mono font-semibold text-[#0F172A] break-all">{{ $item->target_defanged }}</td>
                                    <td class="py-2.5 px-2.5">
                                        <span class="font-semibold block">{{ $item->category->label() }}</span>
                                        <span class="text-slate-500">{{ $item->platform_source->label() }}</span>
                                    </td>
                                    <td class="py-2.5 px-2.5 text-center font-bold">{{ $item->report_count }}x</td>
                                    <td class="py-2.5 px-2.5 font-semibold whitespace-nowrap">{{ $item->status->label() }}</td>
                                    <td class="py-2.5 px-2.5 whitespace-nowrap">{{ $item->target_authority ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>

            {{-- Officer Verification Sign-Off --}}
            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between gap-6 text-xs print-break-avoid">
                <div class="space-y-1 text-slate-600">
                    <p class="font-bold text-[#0F172A]">Disusun &amp; Diverifikasi Secara Elektronik Oleh:</p>
                    <p>{{ $generatedBy->name }} ({{ $generatedBy->role->label() }})</p>
                    <p>{{ $generatedBy->agency }} &bull; NIP/Badge: <span class="font-mono font-bold">{{ $generatedBy->badge_number }}</span></p>
                </div>
                <div class="sm:text-right space-y-1 text-slate-500">
                    <p class="font-bold text-[#0F172A]">Validasi Dokumen JagaRuang</p>
                    <p class="font-mono text-[11px]">DOC-ID: {{ $dossierNumber }}</p>
                    <p>Dicetak pada {{ $generatedAt->format('d F Y, H:i:s') }} WIB</p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
