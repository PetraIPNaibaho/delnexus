<?php

namespace App\Enums;

enum DocumentType: string
{
    case ScreenshotBukti = 'screenshot_bukti';
    case MutasiRekening = 'mutasi_rekening';
    case KronologiDokumen = 'kronologi_dokumen';
    case DokumenTindakLanjut = 'dokumen_tindak_lanjut';

    /**
     * Get the human-readable Indonesian label for this document category.
     */
    public function label(): string
    {
        return match ($this) {
            self::ScreenshotBukti => 'Tangkapan Layar Situs/Chat',
            self::MutasiRekening => 'Bukti Transfer / Mutasi Rekening',
            self::KronologiDokumen => 'Kronologi Tertulis (PDF/DOC)',
            self::DokumenTindakLanjut => 'Dokumen Resmi Tindak Lanjut',
        };
    }

    /**
     * Get Tailwind badge classes for the document category pill.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::ScreenshotBukti => 'bg-blue-50 text-[#1D4ED8] ring-blue-200',
            self::MutasiRekening => 'bg-amber-50 text-amber-800 ring-amber-200',
            self::KronologiDokumen => 'bg-slate-100 text-slate-700 ring-slate-200',
            self::DokumenTindakLanjut => 'bg-emerald-50 text-[#059669] ring-emerald-200',
        };
    }

    /**
     * Get document categories available for public citizen reporters.
     *
     * @return array<int, self>
     */
    public static function reporterCases(): array
    {
        return [
            self::ScreenshotBukti,
            self::MutasiRekening,
            self::KronologiDokumen,
        ];
    }
}
