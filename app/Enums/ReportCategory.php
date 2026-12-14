<?php

namespace App\Enums;

enum ReportCategory: string
{
    case GamblingSite = 'gambling_site';
    case PaymentAccount = 'payment_account';
    case PromoAccount = 'promo_account';
    case MessagingGroup = 'messaging_group';

    /**
     * Get the human-readable Indonesian label for this category.
     */
    public function label(): string
    {
        return match ($this) {
            self::GamblingSite => 'Situs / Link Judi',
            self::PaymentAccount => 'Rekening / E-Wallet Bandar',
            self::PromoAccount => 'Akun Promosi / Endorse',
            self::MessagingGroup => 'Grup Telegram / WhatsApp',
        };
    }

    /**
     * Get a short descriptive hint for the reporting wizard.
     */
    public function description(): string
    {
        return match ($this) {
            self::GamblingSite => 'Domain utama, link alternatif/mirror, atau tautan redirect situs judi online.',
            self::PaymentAccount => 'Nomor rekening bank, e-wallet (DANA/OVO/GoPay), atau QRIS penampung deposit.',
            self::PromoAccount => 'Akun media sosial, bot komentar, atau iklan yang mempromosikan situs judi.',
            self::MessagingGroup => 'Channel Telegram, grup WhatsApp blast, atau komunitas penyebar tautan judi.',
        };
    }

    /**
     * Get placeholder text for the target input field.
     */
    public function placeholder(): string
    {
        return match ($this) {
            self::GamblingSite => 'Contoh: https://situs-terlapor.com/login',
            self::PaymentAccount => 'Contoh: 8820194821 atau 081200094821',
            self::PromoAccount => 'Contoh: @akun_promosi atau instagram.com/akun_promosi',
            self::MessagingGroup => 'Contoh: t.me/nama_channel atau chat.whatsapp.com/KodeUndangan',
        };
    }

    /**
     * Get the default modus classification for intelligent Step 1 auto-population.
     */
    public function defaultModus(): string
    {
        return match ($this) {
            self::GamblingSite => 'Situs Slot / Kasino Online',
            self::PaymentAccount => 'Rekening Penampung Deposit Bandar',
            self::PromoAccount => 'Endorse Influencer & Bot Komentar',
            self::MessagingGroup => 'Channel Telegram / Grup WA Blast',
        };
    }

    /**
     * Get default recommended authority for this category.
     */
    public function defaultAuthority(): string
    {
        return match ($this) {
            self::GamblingSite => 'Komdigi',
            self::PaymentAccount => 'PPATK & Polri',
            self::PromoAccount => 'Komdigi & Polri',
            self::MessagingGroup => 'Polri (Dittipidsiber)',
        };
    }

    /**
     * Get base severity score weight for threat prioritization.
     */
    public function baseSeverity(): int
    {
        return match ($this) {
            self::PaymentAccount => 45,
            self::GamblingSite => 40,
            self::MessagingGroup => 35,
            self::PromoAccount => 30,
        };
    }
}
