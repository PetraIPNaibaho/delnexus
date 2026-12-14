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
     * Display the role-aware priority intelligence verification queue with Smart Duplicate Consolidation
     * metrics and inline Document Vault drawer.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $role = $user->role;
        $scope = $request->query('scope') === 'all' ? 'all' : 'agency';
        $statusFilter = trim((string) $request->query('status', ''));
        $categoryFilter = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('search', ''));

        $agencyBaseQuery = Report::query();
        $this->applyRoleScope($agencyBaseQuery, $role);

        $agencyCount = (clone $agencyBaseQuery)->count();
        $allCount = Report::query()->count();

        $reportsQuery = Report::query()
            ->with([
                'verifier',
                'documents.uploader',
                'evidences' => fn ($query) => $query->latest()->limit(1),
            ])
            ->withCount(['evidences', 'documents'])
            ->priorityQueue();

        if ($scope === 'agency') {
            $this->applyRoleScope($reportsQuery, $role);
        }

        if ($statusFilter !== '' && ReportStatus::tryFrom($statusFilter) !== null) {
            $reportsQuery->where('status', $statusFilter);
        }

        if ($categoryFilter !== '' && ReportCategory::tryFrom($categoryFilter) !== null) {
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
                'status_label' => $report->status->label(),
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

        // Single-query SQL aggregate for KPI strip + Smart Duplicate Consolidation stats
        $summaryBase = $scope === 'agency' ? (clone $agencyBaseQuery) : Report::query();
        $aggregates = $summaryBase
            ->selectRaw(
                'COUNT(*) as unique_cases, '
                .'COALESCE(SUM(report_count), 0) as total_crowd_signals, '
                ."SUM(CASE WHEN status IN ('received', 'verifying') THEN 1 ELSE 0 END) as pending_queue, "
                ."SUM(CASE WHEN status IN ('verified', 'forwarded') THEN 1 ELSE 0 END) as ready_for_dossier, "
                ."SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_total, "
                ."SUM(CASE WHEN severity_level = 'critical' AND status NOT IN ('resolved', 'rejected') THEN 1 ELSE 0 END) as critical_cases"
            )
            ->first();

        $uniqueCases = (int) ($aggregates?->unique_cases ?? 0);
        $totalSignals = (int) ($aggregates?->total_crowd_signals ?? 0);
        $duplicatesMerged = max(0, $totalSignals - $uniqueCases);
        $consolidationPercent = $totalSignals > 0
            ? (int) round(($duplicatesMerged / $totalSignals) * 100)
            : 0;

        $summary = [
            'unique_cases' => $uniqueCases,
            'pending_queue' => (int) ($aggregates?->pending_queue ?? 0),
            'ready_for_dossier' => (int) ($aggregates?->ready_for_dossier ?? 0),
            'resolved_total' => (int) ($aggregates?->resolved_total ?? 0),
            'critical_cases' => (int) ($aggregates?->critical_cases ?? 0),
            'total_crowd_signals' => $totalSignals,
            'duplicates_merged' => $duplicatesMerged,
            'consolidation_percent' => $consolidationPercent,
        ];

        return view('authority.dashboard', [
            'reports' => $reports,
            'drawerReports' => $drawerReports,
            'summary' => $summary,
            'statuses' => ReportStatus::cases(),
            'categories' => ReportCategory::cases(),
            'roles' => UserRole::cases(),
            'activeScope' => $scope,
            'agencyCount' => $agencyCount,
            'allCount' => $allCount,
            'filters' => [
                'status' => $statusFilter,
                'category' => $categoryFilter,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Scope reports to cases operationally relevant for the authenticated officer's agency role.
     *
     * @param  Builder<Report>  $query
     */
    private function applyRoleScope(Builder $query, UserRole $role): void
    {
        if ($role === UserRole::Verifier) {
            $query->whereIn('status', [
                ReportStatus::Received,
                ReportStatus::Verifying,
                ReportStatus::Verified,
            ]);

            return;
        }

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
     * Show detailed intelligence inspection page for a single case.
     */
    public function show(Request $request, Report $report): View
    {
        $report->load([
            'evidences' => fn ($query) => $query->latest(),
            'documents.uploader',
            'logs' => fn ($query) => $query->oldest(),
            'verifier',
        ]);

        $decryptedContact = $request->user()?->isAuthorityOfficer()
            ? $report->decryptReporterContact()
            : null;

        return view('authority.report-show', [
            'report' => $report,
            'statuses' => ReportStatus::cases(),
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
     * Update verification/enforcement status and append an immutable audit trail entry.
     */
    public function updateStatus(UpdateReportStatusRequest $request, Report $report): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();
        $previousStatus = $report->status;
        $newStatus = ReportStatus::from($validated['status']);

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
            'target_authority' => $validated['target_authority'],
            'modus_classification' => $validated['modus_classification'] ?: $report->modus_classification,
            'official_resolution_note' => $validated['official_resolution_note'],
            'verified_by' => $user->id,
            ...$timestamps,
        ]);

        $title = match ($newStatus) {
            ReportStatus::Verifying => 'Validasi Bukti & Ekstraksi Data',
            ReportStatus::Verified => 'Bukti Tervalidasi & Siap Diteruskan',
            ReportStatus::Forwarded => "Berkas Diteruskan ke {$validated['target_authority']}",
            ReportStatus::Resolved => 'Tindak Lanjut Pemblokiran / Pembekuan Selesai',
            ReportStatus::Rejected => 'Laporan Ditutup (Tidak Memenuhi Kriteria Bukti)',
            default => 'Pembaruan Status Penanganan',
        };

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

        return redirect()
            ->route('authority.reports.show', $report)
            ->with('status_updated', "Status kasus {$report->tracking_token} berhasil diperbarui menjadi \"{$newStatus->label()}\".");
    }

    /**
     * Upload an official follow-up/resolution document attached by an authority officer.
     */
    public function storeDocument(StoreAuthorityDocumentRequest $request, Report $report): RedirectResponse
    {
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
     * Stream an inline preview of a supporting or official document exclusively for authenticated officers.
     */
    public function previewDocument(ReportDocument $document): StreamedResponse
    {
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
     * Download a supporting or official document exclusively for authenticated officers.
     */
    public function downloadDocument(ReportDocument $document): StreamedResponse
    {
        if (! Storage::disk('local')->exists($document->stored_path)) {
            abort(404, 'Berkas dokumen tidak ditemukan pada penyimpanan.');
        }

        return Storage::disk('local')->download($document->stored_path, $document->original_filename, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Serve sanitized private evidence files exclusively to authenticated officers.
     */
    public function showEvidence(ReportEvidence $evidence): StreamedResponse
    {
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
     * Generate the printable Official Digital Evidence Dossier (Laporan Rekapitulasi Bukti Digital).
     */
    public function dossierPdf(Request $request): View
    {
        $scope = trim((string) $request->query('scope', 'actionable'));

        $query = Report::query()
            ->with(['evidences', 'documents', 'verifier'])
            ->priorityQueue();

        if ($scope === 'all') {
            $query->where('status', '!=', ReportStatus::Rejected);
        } else {
            $query->whereIn('status', [
                ReportStatus::Verified,
                ReportStatus::Forwarded,
                ReportStatus::Resolved,
            ]);
        }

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
            'scope' => $scope,
        ]);
    }

    /**
     * Export the structured verified intelligence dossier as a safe CSV file for Komdigi/Polri/PPATK.
     */
    public function dossierCsv(Request $request): StreamedResponse
    {
        $scope = trim((string) $request->query('scope', 'actionable'));

        $query = Report::query()
            ->with(['evidences', 'documents'])
            ->priorityQueue();

        if ($scope === 'all') {
            $query->where('status', '!=', ReportStatus::Rejected);
        } else {
            $query->whereIn('status', [
                ReportStatus::Verified,
                ReportStatus::Forwarded,
                ReportStatus::Resolved,
            ]);
        }

        $reports = $query->get();
        $filename = 'jagaruang-dossier-intelijen-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($reports): void {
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
                    $this->sanitizer->neutralizeCsvCell($report->status->label()),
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
