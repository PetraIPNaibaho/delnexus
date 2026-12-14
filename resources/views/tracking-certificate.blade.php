<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Keterangan Tindak Lanjut — {{ $report->tracking_token }}</title>
    <x-assets :with-scripts="false" />
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] font-sans antialiased">
    {{-- Clean Daylight Print Toolbar --}}
    <div class="no-print sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-2xs">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('tracking.index', ['token' => $report->tracking_token]) }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1E3A8A] hover:text-[#2563EB]">
                &larr; Kembali ke Pelacakan Tiket
            </a>
            <div class="flex items-center gap-2.5">
                <span class="hidden sm:inline font-mono text-xs text-slate-500">{{ $certificateNumber }}</span>
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1E3A8A] hover:bg-[#2563EB] text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                    <span>Cetak / Simpan PDF</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Official Printable Surat Keterangan Tindak Lanjut --}}
    <main class="max-w-4xl mx-auto my-6 sm:my-10 bg-white border border-slate-200 shadow-lg rounded-2xl print:shadow-none print:border-0 print:my-0 print:rounded-none overflow-hidden">
        <div class="px-8 py-7 border-b-2 border-[#1E3A8A] bg-slate-50/70 print:bg-white">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#1E3A8A] to-[#2563EB] flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none">
                            <path d="M16 3L27 7.4V15.3C27 22.1 22.3 27.3 16 29.5C9.7 27.3 5 22.1 5 15.3V7.4L16 3Z" fill="white" fill-opacity="0.14" stroke="white" stroke-width="1.8" stroke-linejoin="round" />
                            <path d="M12.2 15.9L14.9 18.6L20.2 13.1" stroke="#34D399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#1E3A8A]">
                            JagaRuang &bull; Layanan Pelaporan Publik Ruang Digital
                        </p>
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#0F172A] mt-0.5">
                            SURAT KETERANGAN TINDAK LANJUT
                        </h1>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Konfirmasi Penyelesaian Penanganan Laporan Perjudian Daring (Tanpa Identitas Pelapor)
                        </p>
                    </div>
                </div>
                <div class="text-left sm:text-right text-xs space-y-1">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#059669] font-extrabold text-[10px] uppercase tracking-wider">
                        Status: Selesai Diblokir / Dibekukan
                    </span>
                    <p class="font-mono font-bold text-[#0F172A]">{{ $certificateNumber }}</p>
                    <p class="text-slate-500">Diterbitkan: {{ $issuedAt->format('d M Y, H:i') }} WIB</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-7 text-sm">
            <p class="text-slate-700 leading-relaxed">
                Dengan ini menerangkan bahwa laporan masyarakat dengan kode tiket anonim <strong class="font-mono text-[#0F172A]">{{ $report->tracking_token }}</strong> telah melalui proses validasi bukti digital, konsolidasi laporan, serta telah selesai ditindaklanjuti oleh instansi berwenang dengan rincian sebagai berikut:
            </p>

            {{-- Structured Case Details Table --}}
            <div class="rounded-xl border border-slate-200 overflow-hidden">
                <dl class="divide-y divide-slate-200 text-xs sm:text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 bg-slate-50/70">
                        <dt class="font-semibold text-slate-600">Kode Tiket Anonim</dt>
                        <dd class="sm:col-span-2 font-mono font-bold text-[#0F172A]">{{ $report->tracking_token }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5">
                        <dt class="font-semibold text-slate-600">Target Terlapor (Defanged)</dt>
                        <dd class="sm:col-span-2 font-mono font-bold text-[#1E3A8A] break-all">{{ $report->target_defanged }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 bg-slate-50/70">
                        <dt class="font-semibold text-slate-600">Kategori &amp; Modus</dt>
                        <dd class="sm:col-span-2 font-semibold text-[#0F172A]">{{ $report->category->label() }} &bull; {{ $report->modus_classification ?? '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5">
                        <dt class="font-semibold text-slate-600">Konsensus Laporan Publik</dt>
                        <dd class="sm:col-span-2 font-semibold text-[#0F172A]">{{ $report->report_count }} laporan masyarakat tergabung</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 bg-slate-50/70">
                        <dt class="font-semibold text-slate-600">Instansi Penindak</dt>
                        <dd class="sm:col-span-2 font-bold text-[#059669]">{{ $report->target_authority ?? $report->category->defaultAuthority() }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5">
                        <dt class="font-semibold text-slate-600">Catatan Penyelesaian Resmi</dt>
                        <dd class="sm:col-span-2 text-slate-700 leading-relaxed">{{ $report->official_resolution_note ?? 'Target telah ditindaklanjuti sesuai prosedur otoritas.' }}</dd>
                    </div>
                    @if ($primaryHash)
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 bg-slate-50/70">
                            <dt class="font-semibold text-slate-600">Sidik Jari Bukti (SHA-256)</dt>
                            <dd class="sm:col-span-2 font-mono text-xs text-slate-700 break-all">{{ $primaryHash }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Timeline Audit Summary --}}
            <div class="space-y-2.5 print-break-avoid">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-600">Ringkasan Riwayat Penanganan</h2>
                <table class="w-full text-left border-collapse text-xs border border-slate-200">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2.5 px-3">Waktu (WIB)</th>
                            <th class="py-2.5 px-3">Tahap / Aktivitas</th>
                            <th class="py-2.5 px-3">Pelaksana</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($report->logs as $log)
                            <tr>
                                <td class="py-2 px-3 font-mono whitespace-nowrap">{{ $log->created_at->format('d M Y, H:i') }}</td>
                                <td class="py-2 px-3 font-semibold text-[#0F172A]">{{ $log->title }}</td>
                                <td class="py-2 px-3 text-slate-600">{{ $log->actor_label }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Verification Sign-Off --}}
            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between gap-4 text-xs text-slate-600 print-break-avoid">
                <div class="space-y-1">
                    <p class="font-bold text-[#0F172A]">Diverifikasi Secara Elektronik Melalui JagaRuang</p>
                    <p>Penanggung Jawab: {{ $report->verifier?->officerLabel() ?? ($report->target_authority ?? 'Tim Otoritas JagaRuang') }}</p>
                    <p>Privasi Pelapor: Zero-PII &bull; Metadata EXIF/GPS dibersihkan otomatis</p>
                </div>
                <div class="sm:text-right space-y-1">
                    <p class="font-mono font-bold text-[#1E3A8A]">{{ $certificateNumber }}</p>
                    <p>Validasi daring: {{ route('tracking.index', ['token' => $report->tracking_token]) }}</p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
