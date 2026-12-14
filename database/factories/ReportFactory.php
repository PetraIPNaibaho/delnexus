<?php

namespace Database\Factories;

use App\Enums\PlatformSource;
use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $slug = 'demo-situs-'.Str::lower(Str::random(6));
        $normalized = "{$slug}.test";

        return [
            'tracking_token' => 'JR-2026-'.Str::upper(Str::random(5)),
            'category' => ReportCategory::GamblingSite,
            'platform_source' => PlatformSource::Website,
            'target_raw_hash' => hash('sha256', $normalized),
            'target_normalized' => $normalized,
            'target_defanged' => "hxxps://{$slug}[.]test",
            'payment_channel' => null,
            'account_holder_name' => null,
            'modus_classification' => 'Situs Slot / Kasino Online',
            'description' => 'Laporan contoh situs terindikasi perjudian online yang tersebar melalui iklan tautan pendek.',
            'reporter_contact_encrypted' => null,
            'report_count' => fake()->numberBetween(1, 25),
            'severity_score' => fake()->numberBetween(40, 95),
            'severity_level' => 'high',
            'status' => ReportStatus::Received,
            'target_authority' => 'Komdigi',
            'official_resolution_note' => null,
            'verified_by' => null,
            'verified_at' => null,
            'forwarded_at' => null,
            'resolved_at' => null,
        ];
    }
}
