<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrackingController extends Controller
{
    /**
     * Display the anonymous case tracking lookup, 4-stage enforcement timeline,
     * SHA-256 chain-of-custody verification, and attached document summary.
     */
    public function index(Request $request): View
    {
        $token = strtoupper(trim((string) $request->query('token', '')));
        $report = null;
        $notFound = false;
        $reporterDocumentSummary = collect();
        $officialDocuments = collect();
        $primaryEvidenceHash = null;
        $exifCleanedCount = 0;

        if ($token !== '') {
            $report = Report::query()
                ->with([
                    'evidences',
                    'documents.uploader',
                    'logs' => fn ($query) => $query->where('is_public', true)->oldest(),
                ])
                ->where('tracking_token', $token)
                ->first();

            $notFound = $report === null;

            if ($report !== null) {
                $reporterDocs = $report->documents->where('uploaded_by_role', 'reporter');

                $reporterDocumentSummary = $reporterDocs
                    ->groupBy(fn (ReportDocument $doc): string => $doc->document_category->value)
                    ->map(fn ($group): array => [
                        'label' => $group->first()->category_label,
                        'badge_classes' => $group->first()->document_category->badgeClasses(),
                        'count' => $group->count(),
                    ])
                    ->values();

                $officialDocuments = $report->documents
                    ->where('uploaded_by_role', 'officer')
                    ->where('is_public', true)
                    ->values();

                $primaryEvidenceHash = $report->evidences->first()?->sha256_hash
                    ?? $reporterDocs->first()?->sha256_hash
                    ?? $report->documents->first()?->sha256_hash;

                $exifCleanedCount = max(
                    $report->evidences->where('exif_stripped', true)->count(),
                    $reporterDocs->where('exif_stripped', true)->count(),
                );
            }
        }

        return view('track', [
            'token' => $token,
            'report' => $report,
            'notFound' => $notFound,
            'reporterDocumentSummary' => $reporterDocumentSummary,
            'officialDocuments' => $officialDocuments,
            'primaryEvidenceHash' => $primaryEvidenceHash,
            'exifCleanedCount' => $exifCleanedCount,
        ]);
    }

    /**
     * Render a print-ready official "Surat Keterangan Tindak Lanjut" once a case has been resolved.
     */
    public function resolutionCertificate(string $token): View
    {
        $report = Report::query()
            ->with([
                'evidences',
                'documents',
                'verifier',
                'logs' => fn ($query) => $query->where('is_public', true)->oldest(),
            ])
            ->where('tracking_token', strtoupper(trim($token)))
            ->firstOrFail();

        if ($report->status !== ReportStatus::Resolved) {
            abort(403, 'Surat Keterangan Tindak Lanjut hanya diterbitkan untuk laporan yang telah selesai ditindaklanjuti.');
        }

        $primaryHash = $report->evidences->first()?->sha256_hash
            ?? $report->documents->first()?->sha256_hash;

        return view('tracking-certificate', [
            'report' => $report,
            'primaryHash' => $primaryHash,
            'certificateNumber' => 'SKTL/JR/'.($report->resolved_at ?? now())->format('Y/m').'/'.$report->tracking_token,
            'issuedAt' => $report->resolved_at ?? $report->updated_at ?? now(),
        ]);
    }

    /**
     * Allow downloading an official public resolution document released by authorities for a matching ticket token.
     */
    public function downloadPublicDocument(Request $request, ReportDocument $document): StreamedResponse
    {
        $token = strtoupper(trim((string) $request->query('token', '')));
        $document->loadMissing('report');

        if (
            ! $document->is_public
            || $document->uploaded_by_role !== 'officer'
            || $document->report === null
            || $document->report->tracking_token !== $token
        ) {
            abort(403, 'Dokumen ini tidak tersedia untuk akses publik.');
        }

        if (! Storage::disk('local')->exists($document->stored_path)) {
            abort(404, 'Berkas dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->download($document->stored_path, $document->original_filename, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
