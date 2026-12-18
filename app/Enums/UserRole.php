<?php

namespace App\Enums;

use App\Models\Report;

enum UserRole: string
{
    case Verifier = 'verifier';
    case Komdigi = 'komdigi';
    case Polri = 'polri';
    case Ppatk = 'ppatk';

    /**
     * Get the human-readable Indonesian title for this agency role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Verifier => 'Verifikator Intelijen',
            self::Komdigi => 'Otoritas Komdigi RI',
            self::Polri => 'Dittipidsiber Polri',
            self::Ppatk => 'Analisis PPATK',
        };
    }

    /**
     * Get compact role name for selector cards and badges.
     */
    public function shortLabel(): string
    {
        return match ($this) {
            self::Verifier => 'Verifikator',
            self::Komdigi => 'Komdigi',
            self::Polri => 'Polri',
            self::Ppatk => 'PPATK',
        };
    }

    /**
     * Get workspace header title displayed on the authority dashboard.
     */
    public function workspaceTitle(): string
    {
        return 'Ruang Kerja: '.$this->label();
    }

    /**
     * Get role-specific dashboard main heading.
     */
    public function dashboardHeading(): string
    {
        return match ($this) {
            self::Verifier => 'Antrean Verifikasi & Disposisi Laporan',
            self::Komdigi => 'Penindakan Pemblokiran Situs & Akun Promosi',
            self::Polri => 'Penyelidikan & Penindakan Tindak Pidana Siber',
            self::Ppatk => 'Penelusuran Aliran Dana & Pembekuan Aset',
        };
    }

    /**
     * Get role-specific operational focus description.
     */
    public function workspaceFocus(): string
    {
        return match ($this) {
            self::Verifier => 'Menyaring laporan masuk masyarakat, memvalidasi keaslian bukti digital, dan menentukan tujuan disposisi kasus.',
            self::Komdigi => 'Menangani kasus situs/link judi, grup Telegram/WhatsApp, dan akun promosi terverifikasi untuk pemblokiran dan takedown.',
            self::Polri => 'Menangani kasus tindak pidana dan jaringan bandar terverifikasi untuk penyelidikan (lidik), penyidikan (sidik), dan penindakan hukum.',
            self::Ppatk => 'Menangani kasus rekening bank dan e-wallet bandar terverifikasi untuk penelusuran aliran dana serta pembekuan aset.',
        };
    }

    /**
     * Get the primary row action button label strictly scoped to this role's mandate.
     */
    public function primaryActionLabel(): string
    {
        return match ($this) {
            self::Verifier => 'Verifikasi',
            self::Komdigi => 'Blokir / Takedown',
            self::Polri => 'Proses Lidik / Sidik',
            self::Ppatk => 'Bekukan / Analisis Transaksi',
        };
    }

    /**
     * Get Tailwind button classes for this role's primary action CTA.
     */
    public function primaryActionButtonClasses(): string
    {
        return match ($this) {
            self::Verifier => 'bg-[#1E3A8A] hover:bg-[#2563EB]',
            self::Komdigi => 'bg-[#2563EB] hover:bg-[#1E3A8A]',
            self::Polri => 'bg-indigo-700 hover:bg-indigo-800',
            self::Ppatk => 'bg-[#059669] hover:bg-emerald-700',
        };
    }

    /**
     * Get role-specific table column headings (target, category, status).
     *
     * @return array{target: string, category: string, status: string}
     */
    public function tableColumnLabels(): array
    {
        return match ($this) {
            self::Verifier => [
                'target' => 'Tiket & Target (Defanged)',
                'category' => 'Kategori & Sumber',
                'status' => 'Status Verifikasi',
            ],
            self::Komdigi => [
                'target' => 'Tiket & Target Blokir',
                'category' => 'Jenis Konten & Platform',
                'status' => 'Status Pemblokiran',
            ],
            self::Polri => [
                'target' => 'Tiket & Target Jaringan',
                'category' => 'Modus & Platform',
                'status' => 'Status Penyidikan',
            ],
            self::Ppatk => [
                'target' => 'Tiket & Rekening / E-Wallet',
                'category' => 'Kanal Pembayaran & Sumber',
                'status' => 'Status Analisis Keuangan',
            ],
        };
    }

    /**
     * Get role-specific KPI strip labels matching the agency's operational mandate.
     *
     * @return array{first_title: string, first_desc: string, second_title: string, second_desc: string, third_title: string, third_desc: string}
     */
    public function kpiLabels(): array
    {
        return match ($this) {
            self::Verifier => [
                'first_title' => 'Menunggu Verifikasi',
                'first_desc' => 'Laporan baru & sedang diperiksa',
                'second_title' => 'Siap Disposisi',
                'second_desc' => 'Terverifikasi untuk diteruskan',
                'third_title' => 'Total Antrean Aktif',
                'third_desc' => 'Kasus dalam ruang verifikasi',
            ],
            self::Komdigi => [
                'first_title' => 'Siap Blokir / Takedown',
                'first_desc' => 'Terverifikasi & dalam proses blokir',
                'second_title' => 'Telah Diblokir',
                'second_desc' => 'Domain / akun selesai ditindak',
                'third_title' => 'Total Kasus Komdigi',
                'third_desc' => 'Situs, grup & akun promosi',
            ],
            self::Polri => [
                'first_title' => 'Dalam Lidik / Sidik',
                'first_desc' => 'Kasus aktif dalam proses hukum',
                'second_title' => 'Tindak Lanjut Hukum Selesai',
                'second_desc' => 'Pemberkasan / penindakan tuntas',
                'third_title' => 'Total Kasus Siber',
                'third_desc' => 'Jaringan bandar & tindak pidana',
            ],
            self::Ppatk => [
                'first_title' => 'Dalam Analisis Transaksi',
                'first_desc' => 'Penelusuran aliran dana aktif',
                'second_title' => 'Rekening Dibekukan',
                'second_desc' => 'Aset penampung selesai dibekukan',
                'third_title' => 'Total Kasus Finansial',
                'third_desc' => 'Rekening bank & e-wallet terlapor',
            ],
        };
    }

    /**
     * Get role-specific detail page title, form heading, submit label, and document placeholder.
     *
     * @return array{
     *     page_title_prefix: string,
     *     back_label: string,
     *     decision_heading: string,
     *     decision_description: string,
     *     submit_label: string,
     *     note_placeholder: string,
     *     doc_upload_heading: string,
     *     doc_upload_desc: string,
     *     doc_upload_placeholder: string
     * }
     */
    public function detailCopy(): array
    {
        return match ($this) {
            self::Verifier => [
                'page_title_prefix' => 'Verifikasi Kasus',
                'back_label' => 'Kembali ke Antrean Verifikasi',
                'decision_heading' => 'Keputusan Verifikasi & Disposisi',
                'decision_description' => 'Validasi keaslian bukti digital dan tentukan instansi otoritas tujuan disposisi.',
                'submit_label' => 'Simpan Verifikasi & Disposisi',
                'note_placeholder' => 'Tuliskan hasil validasi bukti digital dan alasan disposisi ke instansi tujuan...',
                'doc_upload_heading' => 'Unggah Berita Acara Verifikasi',
                'doc_upload_desc' => 'Lampirkan catatan teknis atau berita acara hasil verifikasi bukti.',
                'doc_upload_placeholder' => 'Mis. Berita Acara Verifikasi Bukti Digital',
            ],
            self::Komdigi => [
                'page_title_prefix' => 'Pemblokiran / Takedown',
                'back_label' => 'Kembali ke Antrean Komdigi',
                'decision_heading' => 'Tindakan Pemblokiran & Takedown',
                'decision_description' => 'Perbarui status eksekusi pemblokiran DNS TrustPositif atau takedown akun/grup.',
                'submit_label' => 'Simpan Status Pemblokiran',
                'note_placeholder' => 'Tuliskan nomor surat pemblokiran TrustPositif atau konfirmasi takedown platform...',
                'doc_upload_heading' => 'Unggah Dokumen Pemblokiran',
                'doc_upload_desc' => 'Tambahkan Surat Keputusan Pemblokiran DNS atau bukti takedown konten.',
                'doc_upload_placeholder' => 'Mis. Surat Keputusan Pemblokiran TrustPositif Komdigi',
            ],
            self::Polri => [
                'page_title_prefix' => 'Lidik / Sidik Kasus',
                'back_label' => 'Kembali ke Antrean Dittipidsiber',
                'decision_heading' => 'Tindakan Lidik / Sidik & Penindakan Hukum',
                'decision_description' => 'Catat progres penyelidikan, nomor laporan polisi, dan tindak lanjut hukum.',
                'submit_label' => 'Simpan Progres Lidik / Sidik',
                'note_placeholder' => 'Tuliskan nomor LP, progres penyelidikan/penyidikan, atau hasil penindakan hukum...',
                'doc_upload_heading' => 'Unggah Berita Acara / Dokumen Penyidikan',
                'doc_upload_desc' => 'Tambahkan Berita Acara Pemeriksaan (BAP), Surat Tanda Terima Laporan, atau dokumen penyidikan.',
                'doc_upload_placeholder' => 'Mis. Berita Acara Penyelidikan Dittipidsiber Polri',
            ],
            self::Ppatk => [
                'page_title_prefix' => 'Analisis Transaksi & Pembekuan',
                'back_label' => 'Kembali ke Antrean PPATK',
                'decision_heading' => 'Analisis Transaksi & Pembekuan Rekening',
                'decision_description' => 'Catat hasil penelusuran aliran dana dan konfirmasi pembekuan rekening/e-wallet.',
                'submit_label' => 'Simpan Analisis & Status Pembekuan',
                'note_placeholder' => 'Tuliskan ringkasan Laporan Analisis Keuangan (LHA) atau konfirmasi pembekuan rekening...',
                'doc_upload_heading' => 'Unggah Laporan Analisis / Surat Pembekuan',
                'doc_upload_desc' => 'Tambahkan ringkasan Laporan Analisis Keuangan (LHA) atau surat penghentian sementara transaksi.',
                'doc_upload_placeholder' => 'Mis. Surat Penghentian Sementara Transaksi PPATK',
            ],
        };
    }

    /**
     * Get the statuses this role is strictly authorized to assign.
     *
     * @return array<int, ReportStatus>
     */
    public function allowedStatuses(): array
    {
        return match ($this) {
            self::Verifier => [
                ReportStatus::Verifying,
                ReportStatus::Verified,
                ReportStatus::Forwarded,
                ReportStatus::Rejected,
            ],
            self::Komdigi, self::Polri, self::Ppatk => [
                ReportStatus::Forwarded,
                ReportStatus::Resolved,
            ],
        };
    }

    /**
     * Get role-specific human-readable label for a status option in forms and tables.
     */
    public function statusOptionLabel(ReportStatus $status): string
    {
        return match ($this) {
            self::Verifier => match ($status) {
                ReportStatus::Verifying => 'Dalam Verifikasi Bukti',
                ReportStatus::Verified => 'Terverifikasi (Siap Disposisi)',
                ReportStatus::Forwarded => 'Disposisi ke Instansi Tujuan',
                ReportStatus::Rejected => 'Ditolak / Tidak Valid',
                default => $status->label(),
            },
            self::Komdigi => match ($status) {
                ReportStatus::Verified => 'Siap Diblokir',
                ReportStatus::Forwarded => 'Dalam Proses Pemblokiran',
                ReportStatus::Resolved => 'Diblokir',
                default => $status->label(),
            },
            self::Polri => match ($status) {
                ReportStatus::Verified => 'Siap Lidik / Sidik',
                ReportStatus::Forwarded => 'Dalam Penyidikan',
                ReportStatus::Resolved => 'Tindak Lanjut Hukum',
                default => $status->label(),
            },
            self::Ppatk => match ($status) {
                ReportStatus::Verified => 'Siap Analisis Keuangan',
                ReportStatus::Forwarded => 'Laporan Analisis Keuangan',
                ReportStatus::Resolved => 'Rekening Dibekukan',
                default => $status->label(),
            },
        };
    }

    /**
     * Whether this role is authorized to assign/change the destination target authority (disposition).
     */
    public function canAssignAuthority(): bool
    {
        return $this === self::Verifier;
    }

    /**
     * Get the canonical authority label used when this agency records actions.
     */
    public function defaultAuthorityLabel(): string
    {
        return match ($this) {
            self::Verifier => 'Komdigi',
            self::Komdigi => 'Komdigi',
            self::Polri => 'Polri (Dittipidsiber)',
            self::Ppatk => 'PPATK & Polri',
        };
    }

    /**
     * Determine whether this role is authorized to view, update, or attach documents to a given report.
     */
    public function canHandleReport(Report $report): bool
    {
        if ($this === self::Verifier) {
            return in_array($report->status, [
                ReportStatus::Received,
                ReportStatus::Verifying,
                ReportStatus::Verified,
            ], true);
        }

        // Non-verifier agencies only handle verified / forwarded / resolved cases within their domain.
        if (! in_array($report->status, [
            ReportStatus::Verified,
            ReportStatus::Forwarded,
            ReportStatus::Resolved,
        ], true)) {
            return false;
        }

        $authority = (string) ($report->target_authority ?? '');

        return match ($this) {
            self::Komdigi => in_array($report->category, [
                ReportCategory::GamblingSite,
                ReportCategory::MessagingGroup,
                ReportCategory::PromoAccount,
            ], true) || stripos($authority, 'Komdigi') !== false,
            self::Polri => stripos($authority, 'Polri') !== false
                || $report->category === ReportCategory::MessagingGroup,
            self::Ppatk => $report->category === ReportCategory::PaymentAccount
                || stripos($authority, 'PPATK') !== false,
        };
    }

    /**
     * Get Tailwind CSS badge utility classes tailored to each agency's accent.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Verifier => 'bg-slate-100 border-slate-200 text-slate-800',
            self::Komdigi => 'bg-blue-50 border-blue-200 text-[#1D4ED8]',
            self::Polri => 'bg-indigo-50 border-indigo-200 text-indigo-800',
            self::Ppatk => 'bg-emerald-50 border-emerald-200 text-[#059669]',
        };
    }

    /**
     * Determine whether this role represents an official law enforcement or regulatory agency
     * authorized to decrypt optional whistleblower emergency contact metadata.
     */
    public function isAuthorityAgency(): bool
    {
        return in_array($this, [self::Komdigi, self::Polri, self::Ppatk], true);
    }

    /**
     * Get the primary report categories prioritized for this agency workspace.
     *
     * @return array<int, ReportCategory>
     */
    public function focusCategories(): array
    {
        return match ($this) {
            self::Komdigi => [
                ReportCategory::GamblingSite,
                ReportCategory::MessagingGroup,
                ReportCategory::PromoAccount,
            ],
            self::Polri => [ReportCategory::MessagingGroup],
            self::Ppatk => [ReportCategory::PaymentAccount],
            self::Verifier => ReportCategory::cases(),
        };
    }

    /**
     * Get the target_authority keyword matched for this agency workspace.
     */
    public function authorityKeyword(): ?string
    {
        return match ($this) {
            self::Komdigi => 'Komdigi',
            self::Polri => 'Polri',
            self::Ppatk => 'PPATK',
            self::Verifier => null,
        };
    }
}
