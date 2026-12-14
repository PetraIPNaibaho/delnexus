<?php

namespace App\Services;

use App\Enums\ReportCategory;
use App\Models\Report;

class UrlSanitizerService
{
    /**
     * Normalize a reported target into a canonical representation for accurate deduplication.
     */
    public function normalize(string $input, ReportCategory $category, ?string $paymentChannel = null): string
    {
        $cleaned = trim($input);
        $cleaned = str_replace(['[.]', '(.)', '{.}'], '.', $cleaned);
        $cleaned = preg_replace('/^hxxps?:\/\//i', 'https://', $cleaned) ?? $cleaned;

        return match ($category) {
            ReportCategory::GamblingSite => $this->normalizeUrl($cleaned),
            ReportCategory::PaymentAccount => $this->normalizePaymentAccount($cleaned, $paymentChannel),
            ReportCategory::PromoAccount => $this->normalizeSocialHandle($cleaned),
            ReportCategory::MessagingGroup => $this->normalizeMessagingTarget($cleaned),
        };
    }

    /**
     * Defang a URL, account, or handle so it can NEVER be accidentally clicked or auto-linked.
     */
    public function defang(string $input, ReportCategory $category, ?string $paymentChannel = null): string
    {
        $normalized = $this->normalize($input, $category, $paymentChannel);

        return match ($category) {
            ReportCategory::GamblingSite => $this->defangUrl($normalized),
            ReportCategory::PaymentAccount => $this->defangPaymentAccount($normalized),
            ReportCategory::PromoAccount => $this->defangTextWithUrls($normalized),
            ReportCategory::MessagingGroup => $this->defangTextWithUrls($normalized),
        };
    }

    /**
     * Produce a deterministic SHA-256 hash of the normalized target for deduplication lookup.
     */
    public function hashNormalized(string $normalized): string
    {
        return hash('sha256', mb_strtolower(trim($normalized)));
    }

    /**
     * Defang any arbitrary citizen search query into a safe, strictly non-clickable preview string.
     */
    public function defangPreview(string $input): string
    {
        $cleaned = trim($input);

        if ($cleaned === '') {
            return '';
        }

        $restored = str_replace(['[.]', '(.)', '{.}'], '.', $cleaned);
        $restored = preg_replace('/^hxxps?:\/\//i', 'https://', $restored) ?? $restored;

        // Bank or e-wallet account digits (at least 6 digits, no dots or slashes)
        if (! str_contains($restored, '.') && ! str_contains($restored, '/') && preg_match('/^[0-9\s\-]{6,}$/', $restored) === 1) {
            $digits = preg_replace('/\D+/', '', $restored) ?? $restored;

            return trim(chunk_split($digits, 4, '-'), '-');
        }

        // Social media handle
        if (str_starts_with($restored, '@') && ! str_contains($restored, '/') && ! str_contains($restored, '.')) {
            return '@'.mb_strtolower(ltrim($restored, '@'));
        }

        // URL / domain
        if (str_contains($restored, '.')) {
            return $this->defangUrl($this->normalizeUrl($restored));
        }

        return $cleaned;
    }

    /**
     * Normalize an arbitrary search query from the public threat checker.
     *
     * @return array{raw: string, normalized_url: string, digits_only: string, handle: string}
     */
    public function normalizeSearchQuery(string $query): array
    {
        $cleaned = trim($query);
        $cleaned = str_replace(['[.]', '(.)', '{.}'], '.', $cleaned);
        $cleaned = preg_replace('/^hxxps?:\/\//i', 'https://', $cleaned) ?? $cleaned;

        return [
            'raw' => mb_strtolower($cleaned),
            'normalized_url' => $this->normalizeUrl($cleaned),
            'digits_only' => preg_replace('/\D+/', '', $cleaned) ?? '',
            'handle' => $this->normalizeSocialHandle($cleaned),
        ];
    }

    /**
     * Calculate transparent threat severity score (0-100) and level from crowdsourced consensus.
     *
     * @return array{score: int, level: string}
     */
    public function calculateSeverity(
        ReportCategory $category,
        int $reportCount,
        int $evidenceCount = 1,
        ?string $paymentChannel = null,
    ): array {
        $score = $category->baseSeverity();
        $score += min(35, max(0, $reportCount - 1) * 7);
        $score += min(15, max(0, $evidenceCount) * 5);

        if (filled($paymentChannel)) {
            $score += 10;
        }

        $score = min(100, $score);

        $level = match (true) {
            $score >= 80 => 'critical',
            $score >= 60 => 'high',
            $score >= 35 => 'medium',
            default => 'low',
        };

        return [
            'score' => $score,
            'level' => $level,
        ];
    }

    /**
     * Generate a unique cryptographic tracking token (e.g., JR-2026-8F92A) for whistleblower anonymity.
     */
    public function generateTrackingToken(): string
    {
        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $year = now()->format('Y');

        do {
            $suffix = '';

            for ($i = 0; $i < 5; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }

            $token = "JR-{$year}-{$suffix}";
        } while (Report::query()->where('tracking_token', $token)->exists());

        return $token;
    }

    /**
     * Neutralize spreadsheet formula prefixes before exporting untrusted strings to CSV.
     */
    public function neutralizeCsvCell(?string $value): string
    {
        $text = (string) ($value ?? '');

        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$text;
        }

        return $text;
    }

    /**
     * Normalize a URL into lowercase host + clean path without tracking query strings.
     */
    private function normalizeUrl(string $input): string
    {
        $candidate = preg_match('/^[a-z][a-z0-9+\-.]*:\/\//i', $input)
            ? $input
            : 'https://'.$input;

        $parts = parse_url($candidate);

        if ($parts === false || empty($parts['host'])) {
            return mb_strtolower(trim($input, " \t\n\r\0\x0B/"));
        }

        $host = mb_strtolower($parts['host']);
        $host = preg_replace('/^www\./i', '', $host) ?? $host;
        $path = isset($parts['path']) ? rtrim($parts['path'], '/') : '';

        if ($path === '' || $path === '/') {
            return $host;
        }

        return $host.$path;
    }

    /**
     * Normalize a bank account or e-wallet number into CHANNEL:DIGITS format.
     */
    private function normalizePaymentAccount(string $input, ?string $paymentChannel): string
    {
        $digits = preg_replace('/[^0-9A-Za-z]/', '', $input) ?? $input;
        $channel = strtoupper(trim((string) $paymentChannel));

        if ($channel !== '') {
            return "{$channel}:{$digits}";
        }

        return strtoupper($digits);
    }

    /**
     * Normalize a social media handle or profile link.
     */
    private function normalizeSocialHandle(string $input): string
    {
        $trimmed = trim($input);

        if (str_contains($trimmed, '/') || str_contains($trimmed, '.')) {
            return $this->normalizeUrl($trimmed);
        }

        $handle = ltrim($trimmed, '@');

        return '@'.mb_strtolower($handle);
    }

    /**
     * Normalize a Telegram or WhatsApp group invite link or identifier.
     */
    private function normalizeMessagingTarget(string $input): string
    {
        $trimmed = trim($input);

        if (str_contains($trimmed, '.') || str_contains($trimmed, '/')) {
            return $this->normalizeUrl($trimmed);
        }

        if (str_starts_with($trimmed, '@')) {
            return '@'.mb_strtolower(ltrim($trimmed, '@'));
        }

        return mb_strtolower($trimmed);
    }

    /**
     * Convert a normalized host/path into a strictly non-clickable defanged URL.
     */
    private function defangUrl(string $normalized): string
    {
        $segments = explode('/', $normalized, 2);
        $defangedHost = str_replace('.', '[.]', $segments[0]);
        $path = isset($segments[1]) && $segments[1] !== '' ? '/'.$segments[1] : '';

        return "hxxps://{$defangedHost}{$path}";
    }

    /**
     * Format a normalized payment account safely without clickable tel: formatting.
     */
    private function defangPaymentAccount(string $normalized): string
    {
        if (str_contains($normalized, ':')) {
            [$channel, $number] = explode(':', $normalized, 2);
            $grouped = trim(chunk_split($number, 4, '-'), '-');

            return "{$channel} • {$grouped}";
        }

        return trim(chunk_split($normalized, 4, '-'), '-');
    }

    /**
     * Defang any domain dots inside handles or messaging invite links.
     */
    private function defangTextWithUrls(string $normalized): string
    {
        if (str_starts_with($normalized, '@')) {
            return $normalized;
        }

        if (str_contains($normalized, '.')) {
            return $this->defangUrl($normalized);
        }

        return $normalized;
    }
}
