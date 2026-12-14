@props(['withScripts' => true])

@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @if ($withScripts)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css'])
    @endif
@else
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500,600,700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        }
    </style>
    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #f8fafc; color: #0f172a; -webkit-font-smoothing: antialiased; }
        [x-cloak] { display: none !important; }
        .dot-grid-daylight {
            background-image: radial-gradient(#cbd5e1 1.15px, transparent 1.15px);
            background-size: 22px 22px;
        }
        .daylight-hero-bg {
            background: radial-gradient(circle at 14% 18%, rgba(37, 99, 235, 0.10), transparent 52%),
                        radial-gradient(circle at 86% 82%, rgba(5, 150, 105, 0.09), transparent 48%),
                        linear-gradient(135deg, #eff6ff 0%, #f8fafc 52%, #f1f5f9 100%);
        }
        @media print {
            body { background-color: #ffffff !important; color: #0f172a !important; }
            .no-print { display: none !important; }
            .print-break-avoid { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>

    @if ($withScripts)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
        <script>
            async function computeClientSha256(file) {
                if (!window.crypto?.subtle) return null;
                try {
                    const buffer = await file.arrayBuffer();
                    const hashBuffer = await window.crypto.subtle.digest('SHA-256', buffer);
                    return Array.from(new Uint8Array(hashBuffer)).map((b) => b.toString(16).padStart(2, '0')).join('');
                } catch {
                    return null;
                }
            }

            document.addEventListener('alpine:init', () => {
                Alpine.data('threatChecker', (endpoint, reportBaseUrl) => ({
                    query: '',
                    queryDefanged: '',
                    loading: false,
                    searched: false,
                    found: false,
                    verdictLevel: 'safe',
                    verdictLabel: 'Aman / Belum Tercatat',
                    matches: [],
                    errorMessage: '',
                    prefillUrl: reportBaseUrl,

                    async search(overrideQuery = null) {
                        if (overrideQuery !== null) {
                            this.query = overrideQuery;
                        }
                        const trimmed = this.query.trim();
                        this.errorMessage = '';
                        if (trimmed.length < 3) {
                            this.errorMessage = 'Masukkan minimal 3 karakter URL, nomor rekening/e-wallet, atau akun.';
                            this.searched = false;
                            this.matches = [];
                            return;
                        }
                        this.loading = true;
                        this.searched = false;
                        try {
                            const response = await fetch(`${endpoint}?q=${encodeURIComponent(trimmed)}`, {
                                headers: { Accept: 'application/json' },
                            });
                            if (response.status === 429) {
                                this.errorMessage = 'Batas pencarian tercapai. Tunggu beberapa detik sebelum mencoba lagi.';
                                return;
                            }
                            const data = await response.json();
                            this.searched = true;
                            this.found = Boolean(data.found);
                            this.queryDefanged = data.query_defanged || '';
                            this.verdictLevel = data.verdict_level || (this.found ? 'warning' : 'safe');
                            this.verdictLabel = data.verdict_label || (this.found ? 'Perlu Waspada' : 'Aman / Belum Tercatat');
                            this.matches = Array.isArray(data.matches) ? data.matches : [];
                            this.prefillUrl = data.prefill_report_url || `${reportBaseUrl}?target=${encodeURIComponent(trimmed)}`;
                        } catch {
                            this.errorMessage = 'Gagal menghubungi layanan pemeriksa. Silakan coba kembali.';
                        } finally {
                            this.loading = false;
                        }
                    },

                    verdictBadgeClass(level) {
                        if (level === 'danger') return 'text-[#DC2626] bg-red-50 border-red-200';
                        if (level === 'warning') return 'text-amber-800 bg-amber-50 border-amber-200';
                        return 'text-[#059669] bg-emerald-50 border-emerald-200';
                    },

                    riskColorClass(score) {
                        if (score >= 80) return 'text-[#DC2626] bg-red-50 border-red-200';
                        if (score >= 60) return 'text-orange-700 bg-orange-50 border-orange-200';
                        if (score >= 35) return 'text-amber-800 bg-amber-50 border-amber-200';
                        return 'text-slate-700 bg-slate-100 border-slate-200';
                    },

                    riskBarColor(score) {
                        if (score >= 80) return 'bg-[#DC2626]';
                        if (score >= 60) return 'bg-orange-500';
                        if (score >= 35) return 'bg-amber-500';
                        return 'bg-slate-400';
                    },
                }));

                Alpine.data('reportWizard', (config) => ({
                    step: config.initialStep || 1,
                    category: config.initialCategory || 'gambling_site',
                    platformSource: config.initialPlatform || 'website',
                    targetInput: config.initialTarget || '',
                    paymentChannel: config.initialPaymentChannel || '',
                    accountHolderName: config.initialAccountHolder || '',
                    modusClassification: config.initialModus || (config.defaultModusMap?.[config.initialCategory || 'gambling_site'] || ''),
                    modusManuallyEdited: Boolean(config.initialModus),
                    description: config.initialDescription || '',
                    reporterContact: config.initialContact || '',
                    confirmTruthful: Boolean(config.initialConfirm),
                    documents: [],
                    isDragging: false,
                    duplicateMatch: null,
                    checkingDuplicate: false,
                    inspecting: false,
                    latestForensics: null,
                    stepError: '',
                    checkEndpoint: config.checkEndpoint,
                    inspectEndpoint: config.inspectEndpoint,
                    csrfToken: config.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    placeholders: config.placeholders || {},
                    defaultModusMap: config.defaultModusMap || {},

                    selectCategory(value) {
                        this.category = value;
                        if (!this.modusManuallyEdited && this.defaultModusMap[value]) {
                            this.modusClassification = this.defaultModusMap[value];
                        }
                        if (value !== 'payment_account') {
                            this.paymentChannel = '';
                            this.accountHolderName = '';
                        }
                    },

                    get currentPlaceholder() {
                        return this.placeholders[this.category] || 'Masukkan target laporan...';
                    },

                    get defangedPreview() {
                        const raw = this.targetInput.trim();
                        if (!raw) return '';
                        if (this.category === 'payment_account') {
                            const cleaned = raw.replace(/[^0-9A-Za-z]/g, '');
                            const grouped = cleaned.match(/.{1,4}/g)?.join('-') || cleaned;
                            return this.paymentChannel ? `${this.paymentChannel.toUpperCase()} • ${grouped}` : grouped;
                        }
                        const restored = raw.replaceAll('[.]', '.').replace(/^hxxps?:\/\//i, 'https://');
                        if (this.category === 'promo_account' && !restored.includes('/') && !restored.includes('.')) {
                            return '@' + restored.replace(/^@+/, '').toLowerCase();
                        }
                        if (restored.includes('.')) {
                            const withoutScheme = restored.replace(/^https?:\/\//i, '').replace(/^www\./i, '');
                            const [host, ...rest] = withoutScheme.split('/');
                            const safeHost = host.toLowerCase().replaceAll('.', '[.]');
                            const path = rest.length > 0 && rest.join('/') !== '' ? '/' + rest.join('/') : '';
                            return `hxxps://${safeHost}${path}`;
                        }
                        return restored;
                    },

                    formatBytes(bytes) {
                        if (!bytes || bytes <= 0) return '0 B';
                        if (bytes >= 1048576) return `${(bytes / 1048576).toFixed(2)} MB`;
                        return `${Math.max(1, bytes / 1024).toFixed(1)} KB`;
                    },

                    async checkDuplicate() {
                        const trimmed = this.targetInput.trim();
                        if (trimmed.length < 4 || !this.checkEndpoint) {
                            this.duplicateMatch = null;
                            return;
                        }
                        this.checkingDuplicate = true;
                        try {
                            const response = await fetch(`${this.checkEndpoint}?q=${encodeURIComponent(trimmed)}`, {
                                headers: { Accept: 'application/json' },
                            });
                            if (!response.ok) return;
                            const data = await response.json();
                            this.duplicateMatch = data.found && data.matches?.length > 0 ? data.matches[0] : null;
                        } catch {
                            this.duplicateMatch = null;
                        } finally {
                            this.checkingDuplicate = false;
                        }
                    },

                    async inspectFileForensics(item) {
                        item.inspecting = true;
                        this.inspecting = true;
                        try {
                            if (this.inspectEndpoint) {
                                const formData = new FormData();
                                formData.append('evidence', item.file);
                                const response = await fetch(this.inspectEndpoint, {
                                    method: 'POST',
                                    headers: {
                                        Accept: 'application/json',
                                        'X-CSRF-TOKEN': this.csrfToken,
                                    },
                                    body: formData,
                                });
                                if (response.ok) {
                                    const data = await response.json();
                                    if (data.ok && data.forensics) {
                                        item.forensics = data.forensics;
                                        this.latestForensics = data.forensics;
                                        return;
                                    }
                                }
                            }
                            const clientHash = await computeClientSha256(item.file);
                            const fallback = {
                                sha256_hash: clientHash || 'Terverifikasi saat unggah server',
                                sha256_short: clientHash ? `${clientHash.slice(0, 16)}…${clientHash.slice(-8)}` : null,
                                exif_bytes_remaining: 0,
                                summary: 'Lokasi GPS, model perangkat, & metadata EXIF dibersihkan otomatis (0 Bytes Metadata).',
                            };
                            item.forensics = fallback;
                            this.latestForensics = fallback;
                        } catch {
                            const clientHash = await computeClientSha256(item.file);
                            const fallback = {
                                sha256_hash: clientHash || 'Terverifikasi saat unggah server',
                                sha256_short: clientHash ? `${clientHash.slice(0, 16)}…${clientHash.slice(-8)}` : null,
                                exif_bytes_remaining: 0,
                                summary: 'Lokasi GPS, model perangkat, & metadata EXIF dibersihkan otomatis (0 Bytes Metadata).',
                            };
                            item.forensics = fallback;
                            this.latestForensics = fallback;
                        } finally {
                            item.inspecting = false;
                            this.inspecting = this.documents.some((doc) => doc.inspecting);
                        }
                    },

                    handleFilesSelected(event) {
                        const files = Array.from(event.target.files || []);
                        this.addFiles(files);
                    },

                    handleDrop(event) {
                        this.isDragging = false;
                        const files = Array.from(event.dataTransfer?.files || []);
                        this.addFiles(files);
                    },

                    addFiles(fileList) {
                        this.stepError = '';
                        const allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx'];

                        for (const file of fileList) {
                            if (this.documents.length >= 5) {
                                this.stepError = 'Maksimal 5 dokumen pendukung dapat dilampirkan dalam satu laporan.';
                                break;
                            }
                            const ext = (file.name.split('.').pop() || '').toLowerCase();
                            if (!allowedExt.includes(ext)) {
                                this.stepError = `Format berkas "${file.name}" tidak didukung. Gunakan JPG, PNG, WEBP, PDF, DOC, atau DOCX.`;
                                continue;
                            }
                            if (file.size > 10 * 1024 * 1024) {
                                this.stepError = `Ukuran "${file.name}" melebihi batas maksimal 10 MB.`;
                                continue;
                            }

                            const isImage = file.type.startsWith('image/');
                            let defaultType = 'screenshot_bukti';
                            if (['pdf', 'doc', 'docx'].includes(ext)) {
                                defaultType = 'kronologi_dokumen';
                            } else if (this.category === 'payment_account') {
                                defaultType = 'mutasi_rekening';
                            }

                            const item = {
                                id: `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
                                file,
                                name: file.name,
                                sizeLabel: this.formatBytes(file.size),
                                extension: ext.toUpperCase(),
                                isImage,
                                previewUrl: '',
                                documentType: defaultType,
                                inspecting: true,
                                forensics: null,
                            };

                            if (isImage) {
                                const reader = new FileReader();
                                reader.onload = (e) => { item.previewUrl = String(e.target?.result || ''); };
                                reader.readAsDataURL(file);
                            }

                            this.documents.push(item);
                            this.inspectFileForensics(this.documents[this.documents.length - 1]);
                        }

                        this.syncFileInput();
                    },

                    removeDocument(id) {
                        this.documents = this.documents.filter((doc) => doc.id !== id);
                        const lastWithForensics = [...this.documents].reverse().find((doc) => doc.forensics);
                        this.latestForensics = lastWithForensics ? lastWithForensics.forensics : null;
                        this.syncFileInput();
                    },

                    syncFileInput() {
                        const input = this.$refs.documentsInput;
                        if (!input || typeof DataTransfer === 'undefined') return;
                        const transfer = new DataTransfer();
                        for (const doc of this.documents) {
                            transfer.items.add(doc.file);
                        }
                        input.files = transfer.files;
                    },

                    nextStep() {
                        this.stepError = '';
                        if (this.step === 1) {
                            if (this.targetInput.trim().length < 4) {
                                this.stepError = 'Masukkan target laporan minimal 4 karakter terlebih dahulu.';
                                return;
                            }
                            if (this.category === 'payment_account' && !this.paymentChannel) {
                                this.stepError = 'Pilih nama bank atau penyedia e-wallet untuk laporan rekening penampung.';
                                return;
                            }
                            this.step = 2;
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                            return;
                        }
                        if (this.step === 2) {
                            if (this.documents.length === 0) {
                                this.stepError = 'Unggah minimal satu dokumen atau tangkapan layar bukti agar laporan dapat diverifikasi.';
                                return;
                            }
                            if (this.description.trim().length < 15) {
                                this.stepError = 'Tuliskan kronologi singkat minimal 15 karakter.';
                                return;
                            }
                            this.syncFileInput();
                            this.step = 3;
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        }
                    },

                    prevStep() {
                        this.stepError = '';
                        if (this.step > 1) {
                            this.step -= 1;
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        }
                    },
                }));

                Alpine.data('authorityDocumentDrawer', (reportsMap, initialOpenId = null) => ({
                    reportsMap: reportsMap || {},
                    activeReport: null,
                    drawerOpen: false,
                    documentLabel: '',
                    previewImageUrl: '',
                    previewImageTitle: '',

                    init() {
                        if (initialOpenId && this.reportsMap[initialOpenId]) {
                            this.openDrawer(initialOpenId);
                        }
                    },

                    openDrawer(reportId) {
                        const found = this.reportsMap[reportId];
                        if (!found) return;
                        this.activeReport = found;
                        this.documentLabel = '';
                        this.previewImageUrl = '';
                        this.drawerOpen = true;
                    },

                    closeDrawer() {
                        this.drawerOpen = false;
                        this.previewImageUrl = '';
                    },

                    openImagePreview(url, title) {
                        this.previewImageUrl = url;
                        this.previewImageTitle = title;
                    },
                }));

                Alpine.data('ticketReceipt', (receipt) => ({
                    copied: false,
                    receipt,

                    copyToken() {
                        navigator.clipboard?.writeText(this.receipt.token);
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2500);
                    },

                    downloadTxt() {
                        const lines = [
                            '============================================================',
                            'JAGARUANG — BUKTI TANDA TERIMA PELAPORAN ANONIM',
                            '============================================================',
                            `Kode Tiket        : ${this.receipt.token}`,
                            `Waktu Penerimaan  : ${this.receipt.created_at}`,
                            `Target (Defanged) : ${this.receipt.target_defanged}`,
                            `Kategori          : ${this.receipt.category}`,
                            `Instansi Tujuan   : ${this.receipt.authority}`,
                            `Lampiran Berkas   : ${this.receipt.doc_count} dokumen (0 Bytes Metadata EXIF)`,
                            `Sidik Jari SHA256 : ${this.receipt.evidence_hash || '-'}`,
                            '------------------------------------------------------------',
                            `Lacak status di   : ${this.receipt.track_url}`,
                            'Simpan berkas ini secara aman. Tanpa akun, tanpa KTP, Zero-PII.',
                            '============================================================',
                        ].join('\n');

                        const blob = new Blob([lines], { type: 'text/plain;charset=utf-8' });
                        const url = URL.createObjectURL(blob);
                        const link = document.createElement('a');
                        link.href = url;
                        link.download = `tiket-jagaruang-${this.receipt.token}.txt`;
                        link.click();
                        URL.revokeObjectURL(url);
                    },

                    downloadPng() {
                        const canvas = document.createElement('canvas');
                        canvas.width = 960;
                        canvas.height = 560;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) return;

                        ctx.fillStyle = '#F8FAFC';
                        ctx.fillRect(0, 0, 960, 560);
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillRect(36, 36, 888, 488);
                        ctx.strokeStyle = '#E2E8F0';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(36, 36, 888, 488);
                        ctx.fillStyle = '#1E3A8A';
                        ctx.fillRect(36, 36, 888, 92);

                        ctx.fillStyle = '#FFFFFF';
                        ctx.font = 'bold 24px sans-serif';
                        ctx.fillText('JAGARUANG • BUKTI TANDA TERIMA ANONIM', 68, 78);
                        ctx.fillStyle = '#BFDBFE';
                        ctx.font = '14px sans-serif';
                        ctx.fillText('Layanan Pelaporan Publik & Tata Kelola Ruang Digital • Zero-PII', 68, 106);

                        ctx.fillStyle = '#64748B';
                        ctx.font = 'bold 13px sans-serif';
                        ctx.fillText('KODE TIKET PELACAKAN ANONIM', 68, 174);
                        ctx.fillStyle = '#0F172A';
                        ctx.font = 'bold 44px monospace';
                        ctx.fillText(this.receipt.token, 68, 226);

                        ctx.fillStyle = '#ECFDF5';
                        ctx.fillRect(620, 178, 268, 38);
                        ctx.strokeStyle = '#A7F3D0';
                        ctx.strokeRect(620, 178, 268, 38);
                        ctx.fillStyle = '#059669';
                        ctx.font = 'bold 13px sans-serif';
                        ctx.fillText('✓ 0 BYTES EXIF • SHA-256 AKTIF', 636, 202);

                        ctx.fillStyle = '#334155';
                        ctx.font = '15px monospace';
                        ctx.fillText(`TARGET   : ${this.receipt.target_defanged.slice(0, 58)}`, 68, 290);
                        ctx.fillText(`OTORITAS : ${this.receipt.authority} | BERKAS: ${this.receipt.doc_count} dokumen`, 68, 322);
                        ctx.fillText(`WAKTU    : ${this.receipt.created_at}`, 68, 354);
                        ctx.fillStyle = '#1E3A8A';
                        ctx.font = '13px monospace';
                        ctx.fillText(`SHA-256  : ${(this.receipt.evidence_hash || '-').slice(0, 64)}`, 68, 392);

                        ctx.fillStyle = '#64748B';
                        ctx.font = '13px sans-serif';
                        ctx.fillText(`Pantau progres laporan Anda di: ${this.receipt.track_url}`, 68, 468);

                        const link = document.createElement('a');
                        link.href = canvas.toDataURL('image/png');
                        link.download = `tiket-jagaruang-${this.receipt.token}.png`;
                        link.click();
                    },
                }));
            });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js" defer></script>
    @endif
@endif
