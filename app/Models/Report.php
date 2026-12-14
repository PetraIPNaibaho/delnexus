<?php

namespace App\Models;

use App\Enums\PlatformSource;
use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Throwable;

#[Fillable([
    'tracking_token',
    'category',
    'platform_source',
    'target_raw_hash',
    'target_normalized',
    'target_defanged',
    'payment_channel',
    'account_holder_name',
    'modus_classification',
    'description',
    'reporter_contact_encrypted',
    'report_count',
    'severity_score',
    'severity_level',
    'status',
    'target_authority',
    'official_resolution_note',
    'verified_by',
    'verified_at',
    'forwarded_at',
    'resolved_at',
])]
class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ReportCategory::class,
            'platform_source' => PlatformSource::class,
            'status' => ReportStatus::class,
            'report_count' => 'integer',
            'severity_score' => 'integer',
            'verified_at' => 'datetime',
            'forwarded_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * Get the sanitized digital evidences attached to this report.
     *
     * @return HasMany<ReportEvidence, $this>
     */
    public function evidences(): HasMany
    {
        return $this->hasMany(ReportEvidence::class)->latest();
    }

    /**
     * Get all supporting and official resolution documents attached to this report.
     *
     * @return HasMany<ReportDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ReportDocument::class)->latest();
    }

    /**
     * Get the chronological audit trail logs for this report.
     *
     * @return HasMany<ReportLog, $this>
     */
    public function logs(): HasMany
    {
        return $this->hasMany(ReportLog::class)->oldest();
    }

    /**
     * Get the officer who last verified or handled this report.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Order reports by intelligence priority queue (severity score, crowd consensus, recency).
     *
     * @param  Builder<Report>  $query
     * @return Builder<Report>
     */
    public function scopePriorityQueue(Builder $query): Builder
    {
        return $query
            ->orderByDesc('severity_score')
            ->orderByDesc('report_count')
            ->latest();
    }

    /**
     * Safely decrypt optional reporter contact metadata for authorized authority officers.
     */
    public function decryptReporterContact(): ?string
    {
        if (blank($this->reporter_contact_encrypted)) {
            return null;
        }

        try {
            return Crypt::decryptString($this->reporter_contact_encrypted);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Get human-readable Indonesian severity label.
     */
    public function severityLabel(): string
    {
        return match ($this->severity_level) {
            'critical' => 'Kritis',
            'high' => 'Tinggi',
            'medium' => 'Sedang',
            default => 'Rendah',
        };
    }

    /**
     * Get Tailwind CSS classes for the severity badge.
     */
    public function severityBadgeClasses(): string
    {
        return match ($this->severity_level) {
            'critical' => 'bg-red-50 text-[#DC2626] ring-red-200',
            'high' => 'bg-orange-50 text-orange-700 ring-orange-200',
            'medium' => 'bg-amber-50 text-amber-800 ring-amber-200',
            default => 'bg-slate-100 text-slate-700 ring-slate-200',
        };
    }
}
