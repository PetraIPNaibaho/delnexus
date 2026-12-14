<?php

namespace App\Models;

use App\Enums\DocumentType;
use Database\Factories\ReportDocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'report_id',
    'document_category',
    'document_title',
    'original_filename',
    'stored_path',
    'mime_type',
    'file_size',
    'sha256_hash',
    'exif_stripped',
    'uploaded_by_role',
    'uploaded_by_user_id',
    'is_public',
])]
class ReportDocument extends Model
{
    /** @use HasFactory<ReportDocumentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'document_category' => DocumentType::class,
            'file_size' => 'integer',
            'exif_stripped' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    /**
     * Get the parent report for this document.
     *
     * @return BelongsTo<Report, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Get the officer who uploaded this document, if uploaded by an authority.
     *
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    /**
     * Accessor for human-readable file size (KB/MB).
     *
     * @return Attribute<string, never>
     */
    protected function formattedSize(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->file_size >= 1048576) {
                return number_format($this->file_size / 1048576, 2).' MB';
            }

            return number_format(max(1, $this->file_size / 1024), 1).' KB';
        });
    }

    /**
     * Accessor for human-readable Indonesian category label.
     *
     * @return Attribute<string, never>
     */
    protected function categoryLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->document_category->label());
    }

    /**
     * Accessor indicating whether this document is a renderable image.
     *
     * @return Attribute<bool, never>
     */
    protected function isImage(): Attribute
    {
        return Attribute::get(fn (): bool => str_starts_with($this->mime_type, 'image/'));
    }

    /**
     * Determine whether this document is a PDF file.
     */
    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    /**
     * Determine whether this document can be previewed inline in the browser.
     */
    public function isPreviewable(): bool
    {
        return $this->is_image || $this->isPdf();
    }

    /**
     * Determine whether this document was uploaded by an authority officer.
     */
    public function isOfficialDocument(): bool
    {
        return $this->uploaded_by_role === 'officer';
    }

    /**
     * Get a clean display title for the document.
     */
    public function displayTitle(): string
    {
        return filled($this->document_title)
            ? (string) $this->document_title
            : $this->category_label;
    }
}
