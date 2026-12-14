<?php

namespace App\Http\Controllers;

use App\Enums\PlatformSource;
use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\Report;
use App\Services\UrlSanitizerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class PublicPortalController extends Controller
{
    public function __construct(public UrlSanitizerService $sanitizer) {}

    /**
     * Display the Public Transparency Portal, Live Threat & Account Checker, and Chart.js analytics.
     */
    public function index(): View
    {
        $platformChart = [
            'labels' => [],
            'counts' => [],
        ];

        $paymentChart = [
            'labels' => [],
            'counts' => [],
        ];

        try {
            $platformRaw = Report::query()
                ->selectRaw('platform_source, SUM(report_count) as total_reports, COUNT(*) as unique_targets')
                ->groupBy('platform_source')
                ->get()
                ->keyBy(fn (Report $row): string => $row->platform_source->value);

            foreach (PlatformSource::cases() as $platform) {
                $platformChart['labels'][] = $platform->label();
                $platformChart['counts'][] = (int) ($platformRaw->get($platform->value)?->total_reports ?? 0);
            }

            $paymentRows = Report::query()
                ->whereNotNull('payment_channel')
                ->where('payment_channel', '!=', '')
                ->selectRaw('payment_channel, SUM(report_count) as total_reports')
                ->groupBy('payment_channel')
                ->orderByDesc('total_reports')
                ->limit(8)
                ->get();

            $paymentChart = [
                'labels' => $paymentRows->pluck('payment_channel')->values()->all(),
                'counts' => $paymentRows->pluck('total_reports')->map(fn (mixed $value): int => (int) $value)->values()->all(),
            ];
        } catch (Throwable $exception) {
            Log::warning('PublicPortalController::index database fallback triggered: '.$exception->getMessage());

            foreach (PlatformSource::cases() as $platform) {
                $platformChart['labels'][] = $platform->label();
                $platformChart['counts'][] = 0;
            }
        }

        return view('welcome', [
            'platformChart' => $platformChart,
            'paymentChart' => $paymentChart,
        ]);
    }

    /**
     * Live Pre-Report Threat & Account Checker returning defanged Citizen Safety Verdict metadata.
     */
    public function check(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $queryDefanged = $this->sanitizer->defangPreview($query);

        if (mb_strlen($query) < 3) {
            return response()->json([
                'query' => $query,
                'query_defanged' => $queryDefanged,
                'found' => false,
                'verdict_level' => 'safe',
                'verdict_label' => 'Aman / Belum Tercatat',
                'matches' => [],
                'message' => 'Masukkan minimal 3 karakter URL, nomor rekening/e-wallet, atau nama akun.',
            ]);
        }

        $parsed = $this->sanitizer->normalizeSearchQuery($query);

        $matches = Report::query()
            ->with([
                'evidences' => fn ($evidenceQuery) => $evidenceQuery->latest()->limit(1),
                'documents' => fn ($documentQuery) => $documentQuery->latest()->limit(1),
            ])
            ->withCount(['evidences', 'documents'])
            ->where('status', '!=', ReportStatus::Rejected)
            ->where(function ($builder) use ($parsed): void {
                $builder->where('target_normalized', 'like', '%'.$parsed['raw'].'%')
                    ->orWhere('target_normalized', 'like', '%'.$parsed['normalized_url'].'%')
                    ->orWhere('target_defanged', 'like', '%'.$parsed['raw'].'%')
                    ->orWhere('tracking_token', strtoupper($parsed['raw']));

                if (strlen($parsed['digits_only']) >= 5) {
                    $builder->orWhere('target_normalized', 'like', '%'.$parsed['digits_only'].'%');
                }

                if (strlen($parsed['handle']) >= 4) {
                    $builder->orWhere('target_normalized', 'like', '%'.$parsed['handle'].'%');
                }
            })
            ->priorityQueue()
            ->limit(5)
            ->get()
            ->map(function (Report $report): array {
                $authority = $report->target_authority ?? $report->category->defaultAuthority();

                $authorityActionStatus = match ($report->status) {
                    ReportStatus::Received, ReportStatus::Verifying => 'Menunggu Verifikasi',
                    ReportStatus::Verified => "Terverifikasi • Siap Diajukan ke {$authority}",
                    ReportStatus::Forwarded => "Diajukan Blokir ke {$authority}",
                    ReportStatus::Resolved => 'Telah Diblokir / Dibekukan',
                    ReportStatus::Rejected => 'Tidak Valid / Ditutup',
                };

                $dnsStatus = match ($report->category) {
                    ReportCategory::GamblingSite => $report->status === ReportStatus::Resolved
                        ? 'Diblokir DNS (TrustPositif)'
                        : 'Resolusi Aktif • Pantauan AIS',
                    ReportCategory::PaymentAccount => $report->status === ReportStatus::Resolved
                        ? 'Rekening Dibekukan'
                        : 'Pemantauan Aliran Dana',
                    default => $report->status === ReportStatus::Resolved
                        ? 'Akun / Grup Dinonaktifkan'
                        : 'Aktif • Menunggu Takedown',
                };

                $patternSummary = match ($report->category) {
                    ReportCategory::GamblingSite => 'Pola Domain Mirror / Rotasi Cepat',
                    ReportCategory::PaymentAccount => 'Jalur Penampung Deposit ('.($report->payment_channel ?? 'Finansial').')',
                    ReportCategory::PromoAccount => 'Jaringan Promosi / Bot Komentar',
                    ReportCategory::MessagingGroup => 'Distribusi Blast / Channel Tertutup',
                };

                $isDanger = $report->severity_score >= 60 || $report->status === ReportStatus::Resolved || $report->status === ReportStatus::Forwarded;
                $verdictLevel = $isDanger ? 'danger' : 'warning';
                $verdictLabel = $isDanger ? 'Terindikasi Judi / Penipuan' : 'Perlu Waspada';

                $primaryHash = $report->evidences->first()?->sha256_hash
                    ?? $report->documents->first()?->sha256_hash;

                return [
                    'tracking_token' => $report->tracking_token,
                    'target_defanged' => $report->target_defanged,
                    'category_value' => $report->category->value,
                    'category_label' => $report->category->label(),
                    'platform_label' => $report->platform_source->label(),
                    'payment_channel' => $report->payment_channel,
                    'modus_classification' => $report->modus_classification ?? $report->category->defaultModus(),
                    'status_value' => $report->status->value,
                    'status_label' => $report->status->label(),
                    'status_classes' => $report->status->badgeClasses(),
                    'authority_action_status' => $authorityActionStatus,
                    'verdict_level' => $verdictLevel,
                    'verdict_label' => $verdictLabel,
                    'timeline_stage' => $report->status->timelineStage(),
                    'is_resolved' => $report->status === ReportStatus::Resolved,
                    'severity_level' => $report->severity_level,
                    'severity_label' => $report->severityLabel(),
                    'severity_score' => $report->severity_score,
                    'report_count' => $report->report_count,
                    'evidence_count' => max($report->evidences_count, $report->documents_count),
                    'primary_sha256_short' => $primaryHash ? substr($primaryHash, 0, 16).'…' : null,
                    'dns_status' => $dnsStatus,
                    'domain_pattern' => $patternSummary,
                    'target_authority' => $authority,
                    'official_resolution_note' => $report->official_resolution_note,
                    'first_seen_human' => $report->created_at?->format('d M Y'),
                    'updated_human' => $report->updated_at?->diffForHumans(),
                    'track_url' => route('tracking.index', ['token' => $report->tracking_token]),
                    'corroborate_url' => route('reports.create', [
                        'target' => $report->target_defanged,
                        'category' => $report->category->value,
                    ]),
                ];
            })
            ->values();

        $topMatch = $matches->first();

        return response()->json([
            'query' => $query,
            'query_defanged' => $queryDefanged,
            'found' => $matches->isNotEmpty(),
            'verdict_level' => $topMatch ? $topMatch['verdict_level'] : 'safe',
            'verdict_label' => $topMatch ? $topMatch['verdict_label'] : 'Aman / Belum Tercatat',
            'matches' => $matches,
            'prefill_report_url' => route('reports.create', ['target' => $query]),
        ]);
    }

    /**
     * Read-Only Open Threat Feed JSON API (STIX-inspired) for ISP, payment providers, and regulators.
     */
    public function publicThreatFeed(Request $request): JsonResponse
    {
        $categoryFilter = trim((string) $request->query('category', ''));

        $query = Report::query()
            ->with(['evidences' => fn ($evidenceQuery) => $evidenceQuery->latest()->limit(1)])
            ->whereIn('status', [
                ReportStatus::Verified,
                ReportStatus::Forwarded,
                ReportStatus::Resolved,
            ])
            ->priorityQueue();

        if ($categoryFilter !== '' && ReportCategory::tryFrom($categoryFilter) !== null) {
            $query->where('category', $categoryFilter);
        }

        $reports = $query->limit(100)->get();

        $indicators = $reports->map(fn (Report $report): array => [
            'id' => 'indicator--'.strtolower($report->tracking_token),
            'tracking_token' => $report->tracking_token,
            'type' => $report->category->value,
            'category_label' => $report->category->label(),
            'observable_defanged' => $report->target_defanged,
            'platform_source' => $report->platform_source->value,
            'payment_channel' => $report->payment_channel,
            'modus_classification' => $report->modus_classification,
            'risk_score' => $report->severity_score,
            'risk_level' => strtoupper($report->severity_level),
            'crowd_consensus_count' => $report->report_count,
            'enforcement_status' => $report->status->value,
            'enforcement_label' => $report->status->label(),
            'authority_assigned' => $report->target_authority ?? $report->category->defaultAuthority(),
            'evidence_sha256' => $report->evidences->first()?->sha256_hash,
            'first_seen' => $report->created_at?->toIso8601String(),
            'last_updated' => $report->updated_at?->toIso8601String(),
        ])->values();

        return response()->json([
            'feed' => 'JagaRuang Open Civic Threat Intelligence Feed',
            'version' => '1.0',
            'schema' => 'stix-lite-id-v1',
            'governance_alignment' => 'SDG 16 — Transparent & Interoperable Public Service',
            'safety_notice' => 'All URLs and observables are strictly defanged (non-clickable). Zero whistleblower PII included.',
            'generated_at' => now()->toIso8601String(),
            'total_indicators' => $indicators->count(),
            'indicators' => $indicators,
        ], 200, [
            'Cache-Control' => 'public, max-age=120',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Display the Anti-Phishing Education & Victim Recovery Support page.
     */
    public function education(): View
    {
        return view('education');
    }
}
