<?php

namespace Database\Factories;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportLog>
 */
class ReportLogFactory extends Factory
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
            'user_id' => null,
            'actor_label' => 'Sistem Otomatis JagaRuang',
            'status_from' => null,
            'status_to' => ReportStatus::Received,
            'title' => 'Laporan Diterima & Disanitasi',
            'note' => 'Target berhasil di-defang dan hash integritas bukti dicatat.',
            'is_public' => true,
        ];
    }
}
