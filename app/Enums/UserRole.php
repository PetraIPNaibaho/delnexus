<?php

namespace App\Enums;

enum UserRole: string
{
    case Verifier = 'verifier';
    case Komdigi = 'komdigi';
    case Polri = 'polri';
    case Ppatk = 'ppatk';

    /**
     * Get the human-readable Indonesian title for this agency role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Verifier => 'Verifikator Intelijen',
            self::Komdigi => 'Otoritas Komdigi RI',
            self::Polri => 'Dittipidsiber Polri',
            self::Ppatk => 'Analisis PPATK',
        };
    }

    /**
     * Get compact role name for selector cards and badges.
     */
    public function shortLabel(): string
    {
        return match ($this) {
            self::Verifier => 'Verifikator',
            self::Komdigi => 'Komdigi',
            self::Polri => 'Polri',
            self::Ppatk => 'PPATK',
        };
    }

    /**
     * Get workspace header title displayed on the authority dashboard.
     */
    public function workspaceTitle(): string
    {
        return 'Ruang Kerja: '.$this->label();
    }

    /**
     * Get role-specific operational focus description.
     */
    public function workspaceFocus(): string
    {
        return match ($this) {
            self::Verifier => 'Meninjau laporan masuk masyarakat, memvalidasi bukti digital, dan menaikkan prioritas kasus.',
            self::Komdigi => 'Fokus pada pemblokiran domain/link mirror situs judi, TrustPositif, dan penindakan akun promosi.',
            self::Polri => 'Fokus pada penyelidikan tindak pidana siber, jaringan grup Telegram/WA, dan pemberkasan laporan polisi.',
            self::Ppatk => 'Fokus pada intelijen aliran dana, pemantauan rekening bank, serta pembekuan e-wallet penampung deposit.',
        };
    }

    /**
     * Get Tailwind CSS badge utility classes tailored to each agency's accent.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Verifier => 'bg-slate-100 border-slate-200 text-slate-800',
            self::Komdigi => 'bg-blue-50 border-blue-200 text-[#1D4ED8]',
            self::Polri => 'bg-indigo-50 border-indigo-200 text-indigo-800',
            self::Ppatk => 'bg-emerald-50 border-emerald-200 text-[#059669]',
        };
    }

    /**
     * Determine whether this role represents an official law enforcement or regulatory agency
     * authorized to decrypt optional whistleblower emergency contact metadata.
     */
    public function isAuthorityAgency(): bool
    {
        return in_array($this, [self::Komdigi, self::Polri, self::Ppatk], true);
    }

    /**
     * Get the primary report categories prioritized for this agency workspace.
     *
     * @return array<int, ReportCategory>
     */
    public function focusCategories(): array
    {
        return match ($this) {
            self::Komdigi => [ReportCategory::GamblingSite, ReportCategory::PromoAccount],
            self::Polri => [ReportCategory::MessagingGroup],
            self::Ppatk => [ReportCategory::PaymentAccount],
            self::Verifier => [],
        };
    }

    /**
     * Get the target_authority keyword matched for this agency workspace.
     */
    public function authorityKeyword(): ?string
    {
        return match ($this) {
            self::Komdigi => 'Komdigi',
            self::Polri => 'Polri',
            self::Ppatk => 'PPATK',
            self::Verifier => null,
        };
    }
}
