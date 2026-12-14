<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\ReportEvidence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportEvidence>
 */
class ReportEvidenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'report_id' => Report::factory(),
            'file_path' => 'evidences/demo/sample-evidence.png',
            'original_filename' => 'bukti-laporan-demo.png',
            'mime_type' => 'image/png',
            'file_size' => fake()->numberBetween(24000, 480000),
            'sha256_hash' => hash('sha256', fake()->uuid()),
            'exif_stripped' => true,
            'exif_metadata_summary' => 'Metadata EXIF, GPS, & informasi perangkat dibersihkan otomatis (re-encoded).',
            'submitted_note' => null,
        ];
    }
}
