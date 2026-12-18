<?php

namespace App\Http\Controllers;

use App\Enums\DocumentType;
use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Http\Requests\StoreAuthorityDocumentRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Report;
use App\Models\ReportDocument;
use App\Models\ReportEvidence;
use App\Models\ReportLog;
use App\Services\DocumentEvidenceService;
use App\Services\UrlSanitizerService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuthorityDashboardController extends Controller
{
    public function __construct(
        public UrlSanitizerService $sanitizer,
        public DocumentEvidenceService $documentService,
    ) {}

    /**
     * Display the strictly role-scoped operational workspace and inline Document Vault drawer.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $role = $user->role;
        $statusFilter = trim((string) $request->query('status', ''));
        $categoryFilter = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('search', ''));

        $agencyBaseQuery = Report::query();
        $this->applyRoleScope($agencyBaseQuery, $role);

        $reportsQuery = Report::query()
            ->with([
                'verifier',
                'documents.uploader',
                'evidences' => fn ($query) => $query->latest()->limit(1),
            ])
            ->withCount(['evidences', 'documents'])
            ->priorityQueue();

        $this->applyRoleScope($reportsQuery, $role);

        $availableStatuses = $this->filterableStatusesForRole($role);
        $availableStatusValues = array_map(fn (ReportStatus $s): string => $s->value, $availableStatuses);

        if ($statusFilter !== '' && in_array($statusFilter, $availableStatusValues, true)) {
            $reportsQuery->where('status', $statusFilter);
        }

        $availableCategories = $role->focusCategories();
        $availableCategoryValues = array_map(fn (ReportCategory $c): string => $c->value, $availableCategories);

        if ($categoryFilter !== '' && in_array($categoryFilter, $availableCategoryValues, true)) {
            $reportsQuery->where('category', $categoryFilter);
        }

        if ($search !== '') {
            $reportsQuery->where(function (Builder $query) use ($search): void {
                $query->where('tracking_token', 'like', '%'.$search.'%')
                    ->orWhere('target_normalized', 'like', '%'.$search.'%')
                    ->orWhere('target_defanged', 'like', '%'.$search.'%')
                    ->orWhere('payment_channel', 'like', '%'.$search.'%')
                    ->orWhere('modus_classification', 'like', '%'.$search.'%');
            });
        }

        $reports = $reportsQuery->paginate(10)->withQueryString();

        $drawerReports = $reports->getCollection()->mapWithKeys(fn (Report $report): array => [
            $report->id => [
                'id' => $report->id,
                'tracking_token' => $report->tracking_token,
                'target_defanged' => $report->target_defanged,
                'category_label' => $report->category->label(),
                'status_label' => $role->statusOptionLabel($report->status),
                'report_count' => $report->report_count,
                'primary_sha256' => $report->evidences->first()?->sha256_hash ?? $report->documents->first()?->sha256_hash,
                'authority' => $report->target_authority ?? $report->category->defaultAuthority(),
                'detail_url' => route('authority.reports.show', $report),
                'upload_url' => route('authority.documents.store', $report),
                'documents' => $report->documents->map(fn (ReportDocument $doc): array => [
                    'id' => $doc->id,
                    'title' => $doc->displayTitle(),
                    'type_label' => $doc->category_label,
                    'type_classes' => $doc->document_category->badgeClasses(),
                    'original_name' => $doc->original_filename,
                    'mime_type' => $doc->mime_type,
                    'size' => $doc->formatted_size,
                    'uploaded_by' => $doc->uploaded_by_role,
                    'uploader_name' => $doc->uploaded_by_role === 'officer'
                        ? ($doc->uploader?->officerLabel() ?? 'Petugas Otoritas')
                        : 'Pelapor Anonim',
                    'is_public' => $doc->is_public,
                    'is_image' => $doc->is_image,
                    'is_previewable' => $doc->isPreviewable(),
                    'created_at' => $doc->created_at?->format('d M Y, H:i'),
                    'preview_url' => route('authority.documents.preview', $doc),
                    'download_url' => route('authority.documents.download', $doc),
                ])->values()->all(),
            ],
        ]);

        $aggregates = (clone $agencyBaseQuery)
            ->selectRaw(
                'COUNT(*) as total_cases, '
                ."SUM(CASE WHEN status IN ('received', 'verifying') THEN 1 ELSE 0 END) as pending_verification, "
                ."SUM(CASE WHEN status = 'verified' THEN 1 ELSE 0 END) as verified_cases, "
                ."SUM(CASE WHEN status IN ('verified', 'forwarded') THEN 1 ELSE 0 END) as in_progress_enforcement, "
                ."SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_total"
            )
            ->first();

        $totalCases = (int) ($aggregates?->total_cases ?? 0);
        $summary = $role === UserRole::Verifier
            ? [
                'first_count' => (int) ($aggregates?->pending_verification ?? 0),
                'second_count' => (int) ($aggregates?->verified_cases ?? 0),
                'third_count' => $totalCases,
            ]
            : [
                'first_count' => (int) ($aggregates?->in_progress_enforcement ?? 0),
                'second_count' => (int) ($aggregates?->resolved_total ?? 0),
                'third_count' => $totalCases,
            ];

        return view('authority.dashboard', [
            'role' => $role,
            'reports' => $reports,
            'drawerReports' => $drawerReports,
            'summary' => $summary,
            'kpiLabels' => $role->kpiLabels(),
            'columnLabels' => $role->tableColumnLabels(),
            'statuses' => $availableStatuses,
            'categories' => $availableCategories,
            'filters' => [
                'status' => $statusFilter,
                'category' => $categoryFilter,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Strictly scope reports to cases within the authenticated officer's RBAC jurisdiction.
     *
     * @param  Builder<Report>  $query
     */
    private function applyRoleScope(Builder $query, UserRole $role): void
    {
        if ($role === UserRole::Verifier) {
            $query->whereIn('status', [
                ReportStatus::Received->value,
                ReportStatus::Verifying->value,
                ReportStatus::Verified->value,
            ]);

            return;
        }

        // Komdigi, Polri, and PPATK only process verified / forwarded / resolved cases.
        $query->whereIn('status', [
            ReportStatus::Verified->value,
            ReportStatus::Forwarded->value,
            ReportStatus::Resolved->value,
        ]);

        $categories = array_map(
            fn (ReportCategory $cat): string => $cat->value,
            $role->focusCategories(),
        );
        $keyword = $role->authorityKeyword();

        $query->where(function (Builder $builder) use ($categories, $keyword): void {
            if ($categories !== []) {
                $builder->whereIn('category', $categories);
            }

            if ($keyword !== null) {
                $builder->orWhere('target_authority', 'like', '%'.$keyword.'%');
            }
        });
    }

    /**
     * Get the statuses visible in the filter dropdown for a given role.
     *
     * @return array<int, ReportStatus>
     */
    private function filterableStatusesForRole(UserRole $role): array
    {
        if ($role === UserRole::Verifier) {
            return [
                ReportStatus::Received,
                ReportStatus::Verifying,
                ReportStatus::Verified,
            ];
        }

        return [
            ReportStatus::Verified,
            ReportStatus::Forwarded,
            ReportStatus::Resolved,
        ];
    }

    /**
     * Enforce strict RBAC check ensuring the current officer has authority over the given report.
     */
    private function ensureRoleCanAccessReport(Request $request, Report $report): void
    {
        $user = $request->user();

        if ($user === null || ! $user->role->canHandleReport($report)) {
            abort(403, 'Anda tidak memiliki wewenang untuk mengakses atau menindak kasus di luar ruang lingkup instansi Anda.');
        }
    }

    /**
     * Show detailed role-scoped action & inspection page for a single case.
     */
    public function show(Request $request, Report $report): View
    {
        $this->ensureRoleCanAccessReport($request, $report);

        $role = $request->user()->role;

        $report->load([
            'evidences' => fn ($query) => $query->latest(),
            'documents.uploader',
            'logs' => fn ($query) => $query->oldest(),
            'verifier',
        ]);

        $decryptedContact = $request->user()->isAuthorityOfficer()
            ? $report->decryptReporterContact()
            : null;

        return view('authority.report-show', [
            'role' => $role,
            'detailCopy' => $role->detailCopy(),
            'report' => $report,
            'statuses' => $role->allowedStatuses(),
            'authorities' => [
                'Komdigi',
                'Polri (Dittipidsiber)',
                'PPATK & Polri',
                'Komdigi & Polri',
            ],
            'decryptedContact' => $decryptedContact,
        ]);
    }

    /**
     * Update verification/enforcement status strictly within the acting role's RBAC authority.
     */
    public function updateStatus(UpdateReportStatusRequest $request, Report $report): RedirectResponse
    {
        $this->ensureRoleCanAccessReport($request, $report);

        $validated = $request->validated();
        $user = $request->user();
        $role = $user->role;
        $previousStatus = $report->status;
        $newStatus = ReportStatus::from($validated['status']);

        $targetAuthority = $role->canAssignAuthority()
            ? $validated['target_authority']
            : ($report->target_authority ?: $role->defaultAuthorityLabel());

        $timestamps = [];

        if (in_array($newStatus, [ReportStatus::Verified, ReportStatus::Forwarded, ReportStatus::Resolved], true) && $report->verified_at === null) {
            $timestamps['verified_at'] = now();
        }

        if (in_array($newStatus, [ReportStatus::Forwarded, ReportStatus::Resolved], true) && $report->forwarded_at === null) {
            $timestamps['forwarded_at'] = now();
        }

        if ($newStatus === ReportStatus::Resolved) {
            $timestamps['resolved_at'] = now();
        }

        $report->update([
            'status' => $newStatus,
            'target_authority' => $targetAuthority,
            'modus_classification' => filled($validated['modus_classification'] ?? null)
                ? $validated['modus_classification']
                : $report->modus_classification,
            'official_resolution_note' => $validated['official_resolution_note'],
            'verified_by' => $user->id,
            ...$timestamps,
        ]);

        $title = $this->auditTitleForAction($role, $newStatus, $targetAuthority);

        ReportLog::query()->create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'actor_label' => $user->officerLabel(),
            'status_from' => $previousStatus,
            'status_to' => $newStatus,
            'title' => $title,
            'note' => $validated['official_resolution_note'],
            'is_public' => true,
        ]);

        $statusLabel = $role->statusOptionLabel($newStatus);
        $flashMessage = "Status kasus {$report->tracking_token} berhasil diperbarui menjadi \"{$statusLabel}\".";

        if (! $role->canHandleReport($report->fresh())) {
            return redirect()
                ->route('authority.dashboard')
                ->with('status_updated', $flashMessage);
        }

        return redirect()
            ->route('authority.reports.show', $report)
            ->with('status_updated', $flashMessage);
    }

    /**
     * Build a role-specific Indonesian audit log title for a status transition.
     */
    private function auditTitleForAction(UserRole $role, ReportStatus $newStatus, string $targetAuthority): string
    {
        return match ($role) {
            UserRole::Verifier => match ($newStatus) {
                ReportStatus::Verifying => 'Validasi Bukti & Ekstraksi Data',
                ReportStatus::Verified => 'Bukti Tervalidasi & Siap Disposisi',
                ReportStatus::Forwarded => "Disposisi Berkas ke {$targetAuthority}",
                ReportStatus::Rejected => 'Laporan Ditutup (Tidak Memenuhi Kriteria Bukti)',
                default => 'Pembaruan Status Verifikasi',
            },
            UserRole::Komdigi => match ($newStatus) {
                ReportStatus::Forwarded => 'Proses Pemblokiran / Takedown Berjalan (Komdigi)',
                ReportStatus::Resolved => 'Pemblokiran / Takedown Selesai (Komdigi)',
                default => 'Pembaruan Tindakan Komdigi',
            },
            UserRole::Polri => match ($newStatus) {
                ReportStatus::Forwarded => 'Dalam Penyidikan / Lidik-Sidik (Dittipidsiber Polri)',
                ReportStatus::Resolved => 'Tindak Lanjut Hukum Selesai (Dittipidsiber Polri)',
                default => 'Pembaruan Tindakan Dittipidsiber Polri',
            },
            UserRole::Ppatk => match ($newStatus) {
                ReportStatus::Forwarded => 'Laporan Analisis Keuangan Diterbitkan (PPATK)',
                ReportStatus::Resolved => 'Rekening / Aset Penampung Dibekukan (PPATK)',
                default => 'Pembaruan Analisis Keuangan PPATK',
            },
        };
    }

    /**
     * Upload an official follow-up/resolution document attached by an authorized agency officer.
     */
    public function storeDocument(StoreAuthorityDocumentRequest $request, Report $report): RedirectResponse
    {
        $this->ensureRoleCanAccessReport($request, $report);

        $validated = $request->validated();
        $user = $request->user();
        $docTitle = trim((string) ($validated['document_title'] ?? $validated['document_label'] ?? 'Dokumen Resmi Tindak Lanjut'));
        $docCategory = DocumentType::tryFrom((string) ($validated['document_category'] ?? '')) ?? DocumentType::DokumenTindakLanjut;
        $isPublic = $request->boolean('is_public', true);

        $this->documentService->storeOfficialDocument(
            $report,
            $request->file('document_file'),
            $user,
            $docTitle,
            $docCategory,
            $isPublic,
        );

        ReportLog::query()->create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'actor_label' => $user->officerLabel(),
            'status_from' => $report->status,
            'status_to' => $report->status,
            'title' => 'Dokumen Resmi Tindak Lanjut Dilampirkan',
            'note' => $docTitle.($isPublic ? ' (Tersedia untuk diunduh pelapor pada halaman lacak tiket).' : ' (Arsip internal otoritas).'),
            'is_public' => true,
        ]);

        return back()
            ->with('status_updated', "Dokumen \"{$docTitle}\" berhasil diunggah ke kasus {$report->tracking_token}.")
            ->with('open_drawer_report_id', $report->id);
    }

    /**
     * Stream an inline preview of a supporting or official document exclusively for authorized officers.
     */
    public function previewDocument(Request $request, ReportDocument $document): StreamedResponse
    {
        $document->loadMissing('report');

        if ($document->report !== null) {
            $this->ensureRoleCanAccessReport($request, $document->report);
        }

        if (! Storage::disk('local')->exists($document->stored_path)) {
            abort(404, 'Berkas dokumen tidak ditemukan pada penyimpanan.');
        }

        return Storage::disk('local')->response($document->stored_path, $document->original_filename, [
            'Content-Type' => $document->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    /**
     * Download a supporting or official document exclusively for authorized officers.
     */
    public function downloadDocument(Request $request, ReportDocument $document): StreamedResponse
    {
        $document->loadMissing('report');

        if ($document->report !== null) {
            $this->ensureRoleCanAccessReport($request, $document->report);
        }

        if (! Storage::disk('local')->exists($document->stored_path)) {
            abort(404, 'Berkas dokumen tidak ditemukan pada penyimpanan.');
        }

        return Storage::disk('local')->download($document->stored_path, $document->original_filename, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Serve sanitized private evidence files exclusively to authorized officers.
     */
    public function showEvidence(Request $request, ReportEvidence $evidence): StreamedResponse
    {
        $evidence->loadMissing('report');

        if ($evidence->report !== null) {
            $this->ensureRoleCanAccessReport($request, $evidence->report);
        }

        if (! Storage::disk('local')->exists($evidence->file_path)) {
            abort(404, 'Berkas bukti tidak ditemukan pada penyimpanan terenkripsi.');
        }

        return Storage::disk('local')->response($evidence->file_path, $evidence->original_filename, [
            'Content-Type' => $evidence->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    /**
     * Generate the printable Official Digital Evidence Dossier scoped to the officer's agency role.
     */
    public function dossierPdf(Request $request): View
    {
        $role = $request->user()->role;

        $query = Report::query()
            ->with(['evidences', 'documents', 'verifier'])
            ->priorityQueue();

        $this->applyRoleScope($query, $role);

        $reports = $query->get();

        $grouped = [
            'sites' => $reports->where('category', ReportCategory::GamblingSite)->values(),
            'payments' => $reports->where('category', ReportCategory::PaymentAccount)->values(),
            'promos' => $reports->where('category', ReportCategory::PromoAccount)->values(),
            'groups' => $reports->where('category', ReportCategory::MessagingGroup)->values(),
        ];

        $dossierNumber = 'JR-DOSSIER/'.now()->format('Y/m').'/'.strtoupper(substr(md5((string) now()->timestamp), 0, 6));

        return view('authority.dossier-pdf', [
            'reports' => $reports,
            'grouped' => $grouped,
            'dossierNumber' => $dossierNumber,
            'generatedBy' => $request->user(),
            'generatedAt' => now(),
            'scope' => 'agency',
        ]);
    }

    /**
     * Export the structured verified intelligence dossier as a safe CSV file scoped to the officer's role.
     */
    public function dossierCsv(Request $request): StreamedResponse
    {
        $role = $request->user()->role;

        $query = Report::query()
            ->with(['evidences', 'documents'])
            ->priorityQueue();

        $this->applyRoleScope($query, $role);

        $reports = $query->get();
        $filename = 'jagaruang-dossier-'.$role->value.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($reports, $role): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Tiket',
                'Kategori',
                'Platform Sumber',
                'Target Defanged (Aman)',
                'Kanal Pembayaran',
                'Nama Pemilik Rekening',
                'Klasifikasi Modus',
                'Jumlah Laporan Publik',
                'Skor Severitas',
                'Status Penanganan',
                'Instansi Tujuan',
                'Hash Bukti SHA-256 Utama',
                'Catatan Resmi',
                'Tanggal Diterima',
            ]);

            foreach ($reports as $report) {
                fputcsv($handle, [
                    $this->sanitizer->neutralizeCsvCell($report->tracking_token),
                    $this->sanitizer->neutralizeCsvCell($report->category->label()),
                    $this->sanitizer->neutralizeCsvCell($report->platform_source->label()),
                    $this->sanitizer->neutralizeCsvCell($report->target_defanged),
                    $this->sanitizer->neutralizeCsvCell($report->payment_channel ?? '-'),
                    $this->sanitizer->neutralizeCsvCell($report->account_holder_name ?? '-'),
                    $this->sanitizer->neutralizeCsvCell($report->modus_classification ?? '-'),
                    (string) $report->report_count,
                    (string) $report->severity_score,
                    $this->sanitizer->neutralizeCsvCell($role->statusOptionLabel($report->status)),
                    $this->sanitizer->neutralizeCsvCell($report->target_authority ?? '-'),
                    $this->sanitizer->neutralizeCsvCell($report->evidences->first()?->sha256_hash ?? $report->documents->first()?->sha256_hash ?? '-'),
                    $this->sanitizer->neutralizeCsvCell($report->official_resolution_note ?? '-'),
                    $report->created_at?->format('Y-m-d H:i:s') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
