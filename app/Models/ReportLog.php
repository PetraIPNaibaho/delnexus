<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Database\Factories\ReportLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'report_id',
    'user_id',
    'actor_label',
    'status_from',
    'status_to',
    'title',
    'note',
    'is_public',
])]
class ReportLog extends Model
{
    /** @use HasFactory<ReportLogFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status_from' => ReportStatus::class,
            'status_to' => ReportStatus::class,
            'is_public' => 'boolean',
        ];
    }

    /**
     * Get the parent report for this audit log.
     *
     * @return BelongsTo<Report, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Get the officer associated with this log entry, if any.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
