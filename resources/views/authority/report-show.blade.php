<x-layouts.app title="{{ $detailCopy['page_title_prefix'] }} {{ $report->tracking_token }} — JagaRuang">
    <section class="daylight-hero-bg border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <a href="{{ route('authority.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E3A8A] hover:text-[#2563EB] hover:underline mb-2">
                        &larr; {{ $detailCopy['back_label'] }}
                    </a>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-2xl font-extrabold font-mono tracking-tight text-[#0F172A]">{{ $report->tracking_token }}</h1>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset {{ $report->status->badgeClasses() }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $report->status->dotClass() }}"></span>
                            <span>{{ $role->statusOptionLabel($report->status) }}</span>
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('tracking.index', ['token' => $report->tracking_token]) }}" target="_blank"
                       class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-xs font-semibold text-slate-700 shadow-2xs transition-colors">
                        Pratinjau Halaman Lacak &#8599;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status_updated'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#059669]"></span>
                <span>{{ session('status_updated') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Column: Target Data, Document Vault & Official Upload --}}
            <div class="lg:col-span-7 space-y-6">
                {{-- Structured Target Card --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-2">
                            <span class="text-xs font-semibold text-slate-500">Target Terlapor (Defanged / Aman)</span>
                            <div>
                                <x-defanged-pill :value="$report->target_defanged" size="lg" />
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-slate-500 block">Konsolidasi Warga</span>
                            <span class="text-2xl font-extrabold text-[#1E3A8A] tabular-nums">{{ $report->report_count }}x</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-xs">
                        <div>
                            <span class="text-slate-500 block">Kategori &amp; Platform</span>
                            <p class="font-bold text-[#0F172A] mt-0.5">{{ $report->category->label() }} &bull; {{ $report->platform_source->label() }}</p>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Klasifikasi Modus</span>
                            <p class="font-bold text-[#0F172A] mt-0.5">{{ $report->modus_classification ?? '-' }}</p>
                        </div>
                        @if ($report->payment_channel)
                            <div>
                                <span class="text-slate-500 block">Kanal Pembayaran</span>
                                <p class="font-bold text-[#0F172A] mt-0.5">{{ $report->payment_channel }}</p>
                            </div>
                        @endif
                        @if ($report->account_holder_name)
                            <div>
                                <span class="text-slate-500 block">Nama Pemilik Rekening</span>
                                <p class="font-bold text-[#0F172A] mt-0.5">{{ $report->account_holder_name }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <span class="text-xs font-semibold text-slate-500 block mb-1.5">Kronologi Pelapor</span>
                        <p class="text-sm text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100">
                            {{ $report->description }}
                        </p>
                    </div>

                    {{-- Encrypted Whistleblower Contact --}}
                    <div class="pt-4 border-t border-slate-100">
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/80">
                            <span class="text-xs font-bold text-[#0F172A] flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#2563EB]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>Kontak Darurat Pelapor (Terenkripsi AES-256)</span>
                            </span>
                            @if ($report->reporter_contact_encrypted === null)
                                <p class="text-xs text-slate-500 mt-0.5">Pelapor memilih anonimitas penuh (tidak menyertakan kontak).</p>
                            @elseif (auth()->user()->isAuthorityOfficer())
                                <p class="text-xs font-mono font-bold text-[#1E3A8A] mt-1">
                                    {{ $decryptedContact ?? 'Tidak dapat didekripsi' }}
                                </p>
                            @else
                                <p class="text-xs text-amber-700 mt-0.5">
                                    Kontak tersedia dalam bentuk terenkripsi. Hanya Otoritas Resmi (Komdigi / Polri / PPATK) yang berhak membuka.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Berkas & Dokumen Pendukung (Multi-Document Vault) --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-extrabold text-[#0F172A]">Berkas &amp; Dokumen Pendukung</h2>
                            <p class="text-xs text-slate-500">Lampiran bukti terverifikasi SHA-256 (EXIF bersih) dan dokumen resmi instansi.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#059669] text-xs font-bold">
                            {{ $report->documents->count() }} Dokumen
                        </span>
                    </div>

                    <div class="space-y-4">
                        @forelse ($report->documents as $document)
                            <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50">
                                @if ($document->is_image)
                                    <div class="bg-slate-100 border-b border-slate-200 p-3 flex items-center justify-center">
                                        <img src="{{ route('authority.documents.preview', $document) }}"
                                             alt="{{ $document->displayTitle() }}"
                                             class="max-h-72 w-auto rounded-lg border border-slate-200 bg-white">
                                    </div>
                                @endif
                                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold ring-1 ring-inset {{ $document->document_category->badgeClasses() }}">
                                                {{ $document->category_label }}
                                            </span>
                                            @if ($document->isOfficialDocument())
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#1E3A8A] text-white">Resmi Otoritas</span>
                                            @endif
                                            @if ($document->is_public)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-[#059669]">Publik di /lacak</span>
                                            @endif
                                            @if ($document->exif_stripped)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#1E3A8A]">0 Bytes EXIF</span>
                                            @endif
                                        </div>
                                        <p class="text-sm font-bold text-[#0F172A]">{{ $document->displayTitle() }}</p>
                                        <p class="text-xs text-slate-500 truncate">
                                            {{ $document->original_filename }} &bull; {{ $document->formatted_size }} &bull;
                                            {{ $document->isOfficialDocument() ? ($document->uploader?->officerLabel() ?? 'Petugas') : 'Pelapor Anonim' }}
                                        </p>
                                        @if ($document->sha256_hash)
                                            <p class="font-mono text-[10px] text-slate-500 truncate">
                                                SHA-256: {{ $document->sha256_hash }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        @if ($document->isPreviewable())
                                            <a href="{{ route('authority.documents.preview', $document) }}" target="_blank"
                                               class="px-3 py-2 rounded-lg bg-white border border-slate-300 hover:border-[#2563EB] text-xs font-bold text-slate-700 hover:text-[#1E3A8A] transition-colors">
                                                Pratinjau &#8599;
                                            </a>
                                        @endif
                                        <a href="{{ route('authority.documents.download', $document) }}"
                                           class="px-3.5 py-2 rounded-lg bg-[#1E3A8A] hover:bg-[#2563EB] text-xs font-bold text-white transition-colors">
                                            Unduh
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 text-center py-6 bg-slate-50 rounded-xl border border-slate-200">
                                Belum ada dokumen terlampir pada kasus ini.
                            </p>
                        @endforelse
                    </div>

                    {{-- Inline Official Follow-up Document Upload --}}
                    <div class="pt-5 border-t border-slate-200" x-data="{ label: '' }">
                        <h3 class="text-sm font-bold text-[#0F172A]">{{ $detailCopy['doc_upload_heading'] }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $detailCopy['doc_upload_desc'] }}
                        </p>

                        <form method="POST" action="{{ route('authority.documents.store', $report) }}" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                            @csrf
                            <input type="hidden" name="document_category" value="dokumen_tindak_lanjut">

                            <div class="space-y-1.5">
                                <label for="document_title" class="block text-xs font-semibold text-slate-700">Judul Dokumen Resmi *</label>
                                <input id="document_title"
                                       type="text"
                                       name="document_title"
                                       x-model="label"
                                       required
                                       placeholder="{{ $detailCopy['doc_upload_placeholder'] }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#2563EB] text-sm text-[#0F172A] outline-none">
                            </div>

                            <div class="space-y-1.5">
                                <label for="document_file" class="block text-xs font-semibold text-slate-700">Berkas Dokumen (PDF, DOC, DOCX, JPG, PNG • Maks 10 MB) *</label>
                                <input id="document_file"
                                       type="file"
                                       name="document_file"
                                       required
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#1E3A8A] file:text-white hover:file:bg-[#2563EB] cursor-pointer">
                            </div>

                            <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_public" value="1" checked class="rounded accent-[#2563EB]">
                                <span>Tampilkan dokumen ini pada halaman pelacakan tiket publik (<code class="font-mono">/lacak</code>)</span>
                            </label>

                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors cursor-pointer">
                                <span>Unggah Dokumen Tindak Lanjut</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Right Column: Role-Scoped Action Form & Audit Trail --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sticky top-20">
                    <h2 class="text-base font-extrabold text-[#0F172A]">{{ $detailCopy['decision_heading'] }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $detailCopy['decision_description'] }}</p>

                    @if ($errors->any())
                        <div class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-[#DC2626]">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('authority.reports.update-status', $report) }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-1.5">
                            <label for="status" class="block text-sm font-semibold text-slate-700">Status Penanganan *</label>
                            <select id="status" name="status" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-[#2563EB] text-sm font-semibold text-[#0F172A] outline-none">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $report->status->value) === $status->value)>
                                        {{ $role->statusOptionLabel($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if ($role->canAssignAuthority())
                            <div class="space-y-1.5">
                                <label for="target_authority" class="block text-sm font-semibold text-slate-700">Instansi Otoritas Tujuan Disposisi *</label>
                                <select id="target_authority" name="target_authority" required
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-[#2563EB] text-sm font-semibold text-[#0F172A] outline-none">
                                    @foreach ($authorities as $authority)
                                        <option value="{{ $authority }}" @selected(old('target_authority', $report->target_authority ?? $report->category->defaultAuthority()) === $authority)>
                                            {{ $authority }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div class="space-y-1.5">
                                <span class="block text-sm font-semibold text-slate-700">Instansi Penindak</span>
                                <div class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-700">
                                    {{ $report->target_authority ?? $role->defaultAuthorityLabel() }}
                                </div>
                            </div>
                        @endif

                        <div class="space-y-1.5">
                            <label for="modus_classification" class="block text-sm font-semibold text-slate-700">Klasifikasi Modus</label>
                            <input id="modus_classification"
                                   type="text"
                                   name="modus_classification"
                                   value="{{ old('modus_classification', $report->modus_classification) }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-[#2563EB] text-sm text-[#0F172A] outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label for="official_resolution_note" class="block text-sm font-semibold text-slate-700">Catatan Resmi Publik *</label>
                            <textarea id="official_resolution_note"
                                      name="official_resolution_note"
                                      rows="4"
                                      required
                                      placeholder="{{ $detailCopy['note_placeholder'] }}"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#2563EB] text-sm text-[#0F172A] outline-none">{{ old('official_resolution_note', $report->official_resolution_note) }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full py-3 rounded-xl text-white font-bold text-sm shadow-sm transition-colors cursor-pointer {{ $role->primaryActionButtonClasses() }}">
                            {{ $detailCopy['submit_label'] }}
                        </button>
                    </form>

                    {{-- Audit Trail --}}
                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <h3 class="text-xs font-bold text-slate-500 mb-3">Riwayat Penanganan Kasus</h3>
                        <ol class="space-y-3 text-xs">
                            @foreach ($report->logs as $log)
                                <li class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-[#0F172A]">{{ $log->title }}</span>
                                        <span class="font-mono text-[10px] text-slate-500">{{ $log->created_at->format('d/m H:i') }}</span>
                                    </div>
                                    <p class="text-[11px] font-semibold text-[#1E3A8A] mt-0.5">{{ $log->actor_label }}</p>
                                    @if ($log->note)
                                        <p class="text-slate-600 mt-1 leading-relaxed">{{ $log->note }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
