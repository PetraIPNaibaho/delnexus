<?php

namespace Tests\Unit;

use App\Enums\ReportCategory;
use App\Services\UrlSanitizerService;
use PHPUnit\Framework\TestCase;

class UrlSanitizerServiceTest extends TestCase
{
    public function test_it_normalizes_equivalent_urls_for_deduplication(): void
    {
        $service = new UrlSanitizerService;

        $first = $service->normalize('https://www.Slot-Demo77.test/login/?utm_source=ig', ReportCategory::GamblingSite);
        $second = $service->normalize('hxxp://slot-demo77[.]test/login', ReportCategory::GamblingSite);
        $third = $service->normalize('slot-demo77.test/login/', ReportCategory::GamblingSite);

        $this->assertSame('slot-demo77.test/login', $first);
        $this->assertSame($first, $second);
        $this->assertSame($first, $third);
    }

    public function test_it_defangs_urls_and_payment_accounts_safely(): void
    {
        $service = new UrlSanitizerService;

        $defangedSite = $service->defang('https://maxwin-demo.test/daftar', ReportCategory::GamblingSite);
        $defangedPayment = $service->defang('8820 1948 21', ReportCategory::PaymentAccount, 'BCA');

        $this->assertSame('hxxps://maxwin-demo[.]test/daftar', $defangedSite);
        $this->assertStringNotContainsString('https://', $defangedSite);
        $this->assertSame('BCA • 8820-1948-21', $defangedPayment);
    }

    public function test_it_escalates_severity_score_with_crowd_consensus(): void
    {
        $service = new UrlSanitizerService;

        $single = $service->calculateSeverity(ReportCategory::GamblingSite, 1, 1, null);
        $crowded = $service->calculateSeverity(ReportCategory::PaymentAccount, 10, 3, 'DANA');

        $this->assertSame('medium', $single['level']);
        $this->assertSame('critical', $crowded['level']);
        $this->assertGreaterThanOrEqual(80, $crowded['score']);
    }

    public function test_it_neutralizes_csv_formula_injection(): void
    {
        $service = new UrlSanitizerService;

        $this->assertSame("'=CMD|'/C calc'!A0", $service->neutralizeCsvCell("=CMD|'/C calc'!A0"));
        $this->assertSame('Normal Text', $service->neutralizeCsvCell('Normal Text'));
    }
}
