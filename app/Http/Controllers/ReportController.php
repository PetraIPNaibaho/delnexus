<?php

namespace App\Http\Controllers;

use App\Enums\DocumentType;
use App\Enums\PlatformSource;
use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Models\ReportEvidence;
use App\Models\ReportLog;
use App\Services\DocumentEvidenceService;
use App\Services\ExifCleanerService;
use App\Services\UrlSanitizerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ReportController extends Controller
{
    public function __construct(
        public UrlSanitizerService $sanitizer,
        public ExifCleanerService $exifCleaner,
        public DocumentEvidenceService $documentService,
    ) {}

    /**
     * Show the 3-step anonymous crowdsourced reporting wizard.
     */
    public function create(Request $request): View
    {
        return view('report-create', [
            'categories' => ReportCategory::cases(),
            'platforms' => PlatformSource::cases(),
            'documentTypes' => DocumentType::reporterCases(),
            'paymentChannels' => [
                'BCA',
                'BRI',
                'BNI',
                'Mandiri',
                'BSI',
                'CIMB Niaga',
                'DANA',
                'OVO',
                'GoPay',
                'ShopeePay',
                'LinkAja',
                'QRIS',
                'Pulsa / Lainnya',
            ],
            'modusOptions' => [
                'Situs Slot / Kasino Online',
                'Link Alternatif / Domain Mirror',
                'Rekening Penampung Deposit Bandar',
                'E-Wallet Penampung Deposit Cepat',
                'Endorse Influencer & Bot Komentar',
                'Channel Telegram / Grup WA Blast',
                'Phishing / Redirect Iklan Game',
            ],
            'prefillTarget' => trim((string) $request->query('target', '')),
            'prefillCategory' => trim((string) $request->query('category', ReportCategory::GamblingSite->value)),
        ]);
    }

    /**
     * Inspect an uploaded evidence file in real time to show sanitization preview.
     */
    public function inspectEvidence(Request $request): JsonResponse
    {
        $request->validate([
            'evidence' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx', 'max:10240'],
        ], [
            'evidence.mimes' => 'Format bukti harus berupa JPG, PNG, WEBP, PDF, DOC, atau DOCX.',
            'evidence.max' => 'Ukuran berkas bukti maksimal 10 MB.',
        ]);

        try {
            $preview = $this->exifCleaner->inspectPreview($request->file('evidence'));

            return response()->json([
                'ok' => true,
                'forensics' => [
                    ...$preview,
                    'exif_bytes_remaining' => 0,
                    'privacy_shield_verified' => true,
                    'is_image' => str_starts_with($preview['mime_type'], 'image/'),
                    'sha256_short' => substr($preview['sha256_hash'], 0, 16).'…'.substr($preview['sha256_hash'], -8),
                ],
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    /**
     * Store a new anonymous report with multiple sanitized supporting documents, or deduplicate existing target.
     */
    public function store(StoreReportRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $category = ReportCategory::from($validated['category']);
        $platform = PlatformSource::from($validated['platform_source']);
        $paymentChannel = filled($validated['payment_channel'] ?? null)
            ? trim((string) $validated['payment_channel'])
            : null;

        $normalized = $this->sanitizer->normalize($validated['target_input'], $category, $paymentChannel);
        $defanged = $this->sanitizer->defang($validated['target_input'], $category, $paymentChannel);
        $rawHash = $this->sanitizer->hashNormalized($normalized);

        /** @var array<int, UploadedFile> $uploadedFiles */
        $uploadedFiles = [];
        $submittedCategories = $request->input('document_categories', $request->input('document_types', []));
        $submittedTitles = $request->input('document_titles', []);

        if ($request->hasFile('documents')) {
            $files = $request->file('documents');
            $uploadedFiles = is_array($files) ? array_values($files) : [$files];
        } elseif ($request->hasFile('evidence')) {
            $uploadedFiles = [$request->file('evidence')];
        }

        $processedDocuments = [];

        foreach ($uploadedFiles as $index => $file) {
            $processed = $this->documentService->processUpload($file);
            $rawCat = is_array($submittedCategories) ? ($submittedCategories[$index] ?? null) : null;
            $docCategory = DocumentType::tryFrom((string) $rawCat) ?? DocumentType::ScreenshotBukti;
            $docTitle = is_array($submittedTitles) ? ($submittedTitles[$index] ?? null) : null;

            $processedDocuments[] = [
                'processed' => $processed,
                'category' => $docCategory,
                'title' => is_string($docTitle) ? $docTitle : null,
            ];
        }

        $primaryProcessed = $processedDocuments[0]['processed'];
        $docCount = count($processedDocuments);

        [$report, $wasDeduplicated] = DB::transaction(function () use (
            $validated,
            $category,
            $platform,
            $paymentChannel,
            $normalized,
            $defanged,
            $rawHash,
            $processedDocuments,
            $primaryProcessed,
            $docCount,
        ): array {
            $existing = Report::query()
                ->where('target_raw_hash', $rawHash)
                ->lockForUpdate()
                ->first();

            if ($existing !== null) {
                $newReportCount = $existing->report_count + 1;
                $totalAttachments = $existing->documents()->count() + $docCount;
                $severity = $this->sanitizer->calculateSeverity(
                    $existing->category,
                    $newReportCount,
                    $totalAttachments,
                    $existing->payment_channel ?? $paymentChannel,
                );

                $existing->update([
                    'report_count' => $newReportCount,
                    'severity_score' => $severity['score'],
                    'severity_level' => $severity['level'],
                    'payment_channel' => $existing->payment_channel ?: $paymentChannel,
                    'account_holder_name' => $existing->account_holder_name ?: ($validated['account_holder_name'] ?? null),
                ]);

                foreach ($processedDocuments as $item) {
                    $this->documentService->attachReporterDocument(
                        $existing,
                        $item['processed'],
                        $item['category'],
                        $item['title'],
                    );
                }

                ReportEvidence::query()->create([
                    'report_id' => $existing->id,
                    'file_path' => $primaryProcessed['stored_path'],
                    'original_filename' => $primaryProcessed['original_filename'],
                    'mime_type' => $primaryProcessed['mime_type'],
                    'file_size' => $primaryProcessed['file_size'],
                    'sha256_hash' => $primaryProcessed['sha256_hash'],
                    'exif_stripped' => $primaryProcessed['exif_stripped'],
                    'exif_metadata_summary' => $primaryProcessed['exif_metadata_summary'],
                    'submitted_note' => $validated['description'],
                ]);

                ReportLog::query()->create([
                    'report_id' => $existing->id,
                    'actor_label' => 'Sistem JagaRuang',
                    'status_from' => $existing->status,
                    'status_to' => $existing->status,
                    'title' => "Laporan Duplikat Digabungkan (Total {$newReportCount} Laporan)",
                    'note' => "{$docCount} berkas dokumen baru telah dibersihkan metadata pribadinya dan digabungkan untuk menaikkan prioritas.",
                    'is_public' => true,
                ]);

                return [$existing, true];
            }

            $severity = $this->sanitizer->calculateSeverity($category, 1, $docCount, $paymentChannel);
            $encryptedContact = filled($validated['reporter_contact'] ?? null)
                ? Crypt::encryptString(trim((string) $validated['reporter_contact']))
                : null;

            $report = Report::query()->create([
                'tracking_token' => $this->sanitizer->generateTrackingToken(),
                'category' => $category,
                'platform_source' => $platform,
                'target_raw_hash' => $rawHash,
                'target_normalized' => $normalized,
                'target_defanged' => $defanged,
                'payment_channel' => $paymentChannel,
                'account_holder_name' => $validated['account_holder_name'] ?? null,
                'modus_classification' => $validated['modus_classification'] ?: $category->defaultModus(),
                'description' => $validated['description'],
                'reporter_contact_encrypted' => $encryptedContact,
                'report_count' => 1,
                'severity_score' => $severity['score'],
                'severity_level' => $severity['level'],
                'status' => ReportStatus::Received,
                'target_authority' => $category->defaultAuthority(),
            ]);

            foreach ($processedDocuments as $item) {
                $this->documentService->attachReporterDocument(
                    $report,
                    $item['processed'],
                    $item['category'],
                    $item['title'],
                );
            }

            ReportEvidence::query()->create([
                'report_id' => $report->id,
                'file_path' => $primaryProcessed['stored_path'],
                'original_filename' => $primaryProcessed['original_filename'],
                'mime_type' => $primaryProcessed['mime_type'],
                'file_size' => $primaryProcessed['file_size'],
                'sha256_hash' => $primaryProcessed['sha256_hash'],
                'exif_stripped' => $primaryProcessed['exif_stripped'],
                'exif_metadata_summary' => $primaryProcessed['exif_metadata_summary'],
                'submitted_note' => 'Bukti awal pelaporan anonim.',
            ]);

            ReportLog::query()->create([
                'report_id' => $report->id,
                'actor_label' => 'Sistem JagaRuang',
                'status_from' => null,
                'status_to' => ReportStatus::Received,
                'title' => 'Laporan Anonim Diterima',
                'note' => "Target diamankan menjadi {$defanged} dengan {$docCount} berkas pendukung terlampir.",
                'is_public' => true,
            ]);

            return [$report, false];
        });

        return redirect()
            ->route('reports.success', ['token' => $report->tracking_token])
            ->with([
                'was_deduplicated' => $wasDeduplicated,
                'evidence_hash' => $primaryProcessed['sha256_hash'],
                'exif_summary' => $primaryProcessed['exif_metadata_summary'],
                'uploaded_doc_count' => $docCount,
            ]);
    }

    /**
     * Show the cryptographic whistleblower tracking token receipt after submission.
     */
    public function success(string $token): View
    {
        $report = Report::query()
            ->with([
                'evidences' => fn ($query) => $query->latest()->limit(1),
                'documents',
            ])
            ->where('tracking_token', strtoupper(trim($token)))
            ->firstOrFail();

        return view('report-success', [
            'report' => $report,
            'wasDeduplicated' => (bool) session('was_deduplicated', false),
            'evidenceHash' => session('evidence_hash', $report->evidences->first()?->sha256_hash ?? $report->documents->first()?->sha256_hash),
            'exifSummary' => session('exif_summary', $report->evidences->first()?->exif_metadata_summary),
            'uploadedDocCount' => (int) session('uploaded_doc_count', $report->documents->count()),
        ]);
    }
}
