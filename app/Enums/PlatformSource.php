<?php

namespace App\Enums;

enum PlatformSource: string
{
    case Website = 'website';
    case InstagramTiktok = 'instagram_tiktok';
    case Telegram = 'telegram';
    case Whatsapp = 'whatsapp';
    case YoutubeFacebook = 'youtube_facebook';
    case Other = 'other';

    /**
     * Get the human-readable platform source label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Website => 'Website / Link Mirror',
            self::InstagramTiktok => 'Instagram / TikTok Ads',
            self::Telegram => 'Telegram',
            self::Whatsapp => 'WhatsApp Blast',
            self::YoutubeFacebook => 'YouTube / Facebook',
            self::Other => 'SMS / Platform Lainnya',
        };
    }
}
