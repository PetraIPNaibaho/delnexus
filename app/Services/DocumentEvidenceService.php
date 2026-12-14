<?php

namespace App\Services;

use App\Enums\DocumentType;
use App\Models\Report;
use App\Models\ReportDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

class DocumentEvidenceService
{
    /**
     * Allowed upload file extensions for supporting and official documents.
     *
     * @var array<int, string>
     */
    public const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx'];

    /**
     * Maximum permitted file size in bytes (10 MB).
     */
    public const MAX_FILE_SIZE_BYTES = 10485760;

    /**
     * Maximum number of documents permitted per public submission.
     */
    public const MAX_FILES_PER_SUBMISSION = 5;

    public function __construct(public ExifCleanerService $exifCleaner) {}

    /**
     * Sanitize and store an uploaded file inside storage/app/private/report_documents,
     * computing its SHA-256 hash and stripping EXIF metadata when it is an image.
     *
     * @return array{
     *     stored_path: string,
     *     original_filename: string,
     *     mime_type: string,
     *     file_size: int,
     *     sha256_hash: string,
     *     exif_stripped: bool,
     *     exif_metadata_summary: string
     * }
     */
    public function processUpload(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new InvalidArgumentException('Format berkas tidak didukung. Gunakan JPG, PNG, WEBP, PDF, DOC, atau DOCX.');
        }

        if (($file->getSize() ?: 0) > self::MAX_FILE_SIZE_BYTES) {
            throw new InvalidArgumentException('Ukuran berkas melebihi batas maksimal 10 MB.');
        }

        $isImageOrPdf = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true);
        $sanitized = $this->exifCleaner->sanitizeAndStore($file, 'report_documents');

        return [
            'stored_path' => $sanitized['file_path'],
            'original_filename' => $sanitized['original_filename'],
            'mime_type' => $sanitized['mime_type'],
            'file_size' => $sanitized['file_size'],
            'sha256_hash' => $sanitized['sha256_hash'],
            'exif_stripped' => $isImageOrPdf,
            'exif_metadata_summary' => $sanitized['exif_metadata_summary'],
        ];
    }

    /**
     * Persist a processed citizen document record linked to a report.
     *
     * @param  array{
     *     stored_path: string,
     *     original_filename: string,
     *     mime_type: string,
     *     file_size: int,
     *     sha256_hash: string,
     *     exif_stripped: bool,
     *     exif_metadata_summary: string
     * }  $processed
     */
    public function attachReporterDocument(
        Report $report,
        array $processed,
        DocumentType $category,
        ?string $title = null,
    ): ReportDocument {
        return ReportDocument::query()->create([
            'report_id' => $report->id,
            'document_category' => $category,
            'document_title' => filled($title) ? trim((string) $title) : null,
            'original_filename' => $processed['original_filename'],
            'stored_path' => $processed['stored_path'],
            'mime_type' => $processed['mime_type'],
            'file_size' => $processed['file_size'],
            'sha256_hash' => $processed['sha256_hash'],
            'exif_stripped' => $processed['exif_stripped'],
            'uploaded_by_role' => 'reporter',
            'uploaded_by_user_id' => null,
            'is_public' => false,
        ]);
    }

    /**
     * Sanitize, store, and attach an official authority follow-up document to a report.
     */
    public function storeOfficialDocument(
        Report $report,
        UploadedFile $file,
        User $officer,
        string $documentTitle,
        DocumentType $category = DocumentType::DokumenTindakLanjut,
        bool $isPublic = true,
    ): ReportDocument {
        $processed = $this->processUpload($file);

        return ReportDocument::query()->create([
            'report_id' => $report->id,
            'document_category' => $category,
            'document_title' => trim($documentTitle),
            'original_filename' => $processed['original_filename'],
            'stored_path' => $processed['stored_path'],
            'mime_type' => $processed['mime_type'],
            'file_size' => $processed['file_size'],
            'sha256_hash' => $processed['sha256_hash'],
            'exif_stripped' => $processed['exif_stripped'],
            'uploaded_by_role' => 'officer',
            'uploaded_by_user_id' => $officer->id,
            'is_public' => $isPublic,
        ]);
    }
}
