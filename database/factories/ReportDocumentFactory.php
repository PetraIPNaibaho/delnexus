<?php

namespace Database\Factories;

use App\Enums\DocumentType;
use App\Models\Report;
use App\Models\ReportDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportDocument>
 */
class ReportDocumentFactory extends Factory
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
            'document_category' => DocumentType::ScreenshotBukti,
            'document_title' => null,
            'original_filename' => 'tangkapan-layar-bukti.png',
            'stored_path' => 'report_documents/vault/sample-doc.png',
            'mime_type' => 'image/png',
            'file_size' => fake()->numberBetween(32000, 480000),
            'sha256_hash' => hash('sha256', fake()->uuid()),
            'exif_stripped' => true,
            'uploaded_by_role' => 'reporter',
            'uploaded_by_user_id' => null,
            'is_public' => false,
        ];
    }

    /**
     * Configure the document as an official authority follow-up document.
     */
    public function official(bool $isPublic = true): static
    {
        return $this->state(fn (array $attributes): array => [
            'document_category' => DocumentType::DokumenTindakLanjut,
            'document_title' => 'Surat Rekomendasi Blokir Komdigi',
            'original_filename' => 'surat-rekomendasi-blokir.pdf',
            'mime_type' => 'application/pdf',
            'exif_stripped' => true,
            'uploaded_by_role' => 'officer',
            'is_public' => $isPublic,
        ]);
    }
}
