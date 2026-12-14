<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Received = 'received';
    case Verifying = 'verifying';
    case Verified = 'verified';
    case Forwarded = 'forwarded';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    /**
     * Get the human-readable Indonesian label for this status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Received => 'Laporan Diterima',
            self::Verifying => 'Dalam Verifikasi',
            self::Verified => 'Terverifikasi',
            self::Forwarded => 'Diteruskan ke Instansi',
            self::Resolved => 'Diblokir / Dibekukan',
            self::Rejected => 'Ditolak / Tidak Valid',
        };
    }

    /**
     * Get Tailwind CSS badge utility classes matching the GovTech palette.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Received => 'bg-slate-100 text-slate-700 ring-slate-200',
            self::Verifying => 'bg-amber-50 text-amber-800 ring-amber-200',
            self::Verified => 'bg-sky-50 text-sky-800 ring-sky-200',
            self::Forwarded => 'bg-blue-50 text-[#1D4ED8] ring-blue-200',
            self::Resolved => 'bg-emerald-50 text-[#059669] ring-emerald-200',
            self::Rejected => 'bg-red-50 text-[#DC2626] ring-red-200',
        };
    }

    /**
     * Get dot indicator class for compact status pills.
     */
    public function dotClass(): string
    {
        return match ($this) {
            self::Received => 'bg-slate-400',
            self::Verifying => 'bg-amber-500',
            self::Verified => 'bg-sky-500',
            self::Forwarded => 'bg-blue-600',
            self::Resolved => 'bg-emerald-500',
            self::Rejected => 'bg-rose-500',
        };
    }

    /**
     * Map status to the 4-stage public tracking progress bar (1 to 4, 0 for rejected).
     */
    public function timelineStage(): int
    {
        return match ($this) {
            self::Received => 1,
            self::Verifying, self::Verified => 2,
            self::Forwarded => 3,
            self::Resolved => 4,
            self::Rejected => 0,
        };
    }
}
