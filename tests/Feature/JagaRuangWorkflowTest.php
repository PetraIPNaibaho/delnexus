<?php

namespace Tests\Feature;

use App\Enums\DocumentType;
use App\Enums\PlatformSource;
use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Report;
use App\Models\ReportDocument;
use App\Models\ReportEvidence;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JagaRuangWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portal_and_threat_checker_return_safe_verdict_and_defanged_previews(): void
    {
        $report = Report::factory()->create([
            'tracking_token' => 'JR-2026-FOR01',
            'target_normalized' => 'pola-slot88.test',
            'target_defanged' => 'hxxps://pola-slot88[.]test',
            'target_raw_hash' => hash('sha256', 'pola-slot88.test'),
            'status' => ReportStatus::Forwarded,
            'target_authority' => 'Komdigi',
            'report_count' => 14,
            'severity_score' => 92,
            'severity_level' => 'critical',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('JagaRuang')
            ->assertSee('Lindungi Ruang Digital Kita.')
            ->assertSee('Beranda &amp; Cek Target', false)
            ->assertSee('Lapor Anonim')
            ->assertSee('Lacak Tiket')
            ->assertSee('Panduan Perlindungan')
            ->assertSee('Portal Otoritas')
            ->assertSee('Peta Sebaran Platform &amp; Jalur Pembayaran', false)
            ->assertSee('Aduan Konten Komdigi (aduankonten.id)')
            ->assertDontSee('pola-slot88[.]test')
            ->assertDontSee('Techcomfest')
            ->assertDontSee('href="https://pola-slot88.test"', false);

        // Matched high-risk threat returns Citizen Safety Verdict Card fields.
        $this->getJson(route('checker.search', ['q' => 'https://www.pola-slot88.test']))
            ->assertOk()
            ->assertJson([
                'found' => true,
                'verdict_level' => 'danger',
                'verdict_label' => 'Terindikasi Judi / Penipuan',
                'query_defanged' => 'hxxps://pola-slot88[.]test',
            ])
            ->assertJsonPath('matches.0.tracking_token', $report->tracking_token)
            ->assertJsonPath('matches.0.target_defanged', 'hxxps://pola-slot88[.]test')
            ->assertJsonPath('matches.0.authority_action_status', 'Diajukan Blokir ke Komdigi')
            ->assertJsonPath('matches.0.timeline_stage', 3);

        // Unrecorded URL still returns a safe defanged preview and prefill link.
        $this->getJson(route('checker.search', ['q' => 'https://situs-baru-aman.example/promo']))
            ->assertOk()
            ->assertJson([
                'found' => false,
                'verdict_level' => 'safe',
                'verdict_label' => 'Aman / Belum Tercatat',
                'query_defanged' => 'hxxps://situs-baru-aman[.]example/promo',
            ]);
    }

    public function test_live_forensic_privacy_shield_inspects_evidence_and_returns_sha256(): void
    {
        $screenshot = UploadedFile::fake()->image('bukti-layar.png', 320, 200);

        $response = $this->postJson(route('reports.inspect-evidence'), [
            'evidence' => $screenshot,
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'forensics' => [
                    'exif_bytes_remaining' => 0,
                    'privacy_shield_verified' => true,
                    'is_image' => true,
                ],
            ]);

        $hash = $response->json('forensics.sha256_hash');
        $this->assertIsString($hash);
        $this->assertSame(64, strlen($hash));
    }

    public function test_citizen_multi_document_submission_stores_tagged_documents_and_deduplicates(): void
    {
        Storage::fake('local');

        $screenshot = UploadedFile::fake()->image('tangkapan-layar.jpg', 320, 220);
        $chronologyPdf = UploadedFile::fake()->create('kronologi-laporan.pdf', 120, 'application/pdf');
        $letterDocx = UploadedFile::fake()->create('catatan-bukti.docx', 85, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $response = $this->post(route('reports.store'), [
            'category' => ReportCategory::GamblingSite->value,
            'platform_source' => PlatformSource::InstagramTiktok->value,
            'target_input' => 'https://www.slot-uji99.test/daftar?utm_source=ads',
            'modus_classification' => 'Situs Slot / Kasino Online',
            'description' => 'Ditemukan iklan slot online yang mengarahkan ke halaman deposit e-wallet secara otomatis.',
            'documents' => [$screenshot, $chronologyPdf, $letterDocx],
            'document_categories' => [
                DocumentType::ScreenshotBukti->value,
                DocumentType::MutasiRekening->value,
                DocumentType::KronologiDokumen->value,
            ],
            'reporter_contact' => 'pelapor.rahasia@proton.me',
            'confirm_truthful' => '1',
        ]);

        $report = Report::query()->first();

        $this->assertNotNull($report);
        $this->assertSame('slot-uji99.test/daftar', $report->target_normalized);
        $this->assertSame('hxxps://slot-uji99[.]test/daftar', $report->target_defanged);
        $this->assertSame(1, $report->report_count);
        $this->assertSame('pelapor.rahasia@proton.me', $report->decryptReporterContact());

        $response->assertRedirect(route('reports.success', ['token' => $report->tracking_token]));

        // Confirmation receipt shows token, SHA-256 fingerprint, and EXIF confirmation.
        $this->get(route('reports.success', ['token' => $report->tracking_token]))
            ->assertOk()
            ->assertSee($report->tracking_token)
            ->assertSee('0 Bytes Metadata EXIF')
            ->assertSee('Unduh Tanda Terima (.PNG)');

        $documents = $report->documents()->orderBy('id')->get();
        $this->assertCount(3, $documents);
        $this->assertSame(DocumentType::ScreenshotBukti, $documents[0]->document_category);
        $this->assertSame(DocumentType::MutasiRekening, $documents[1]->document_category);
        $this->assertSame(DocumentType::KronologiDokumen, $documents[2]->document_category);
        $this->assertTrue($documents[0]->is_image);
        $this->assertTrue($documents[0]->exif_stripped);
        $this->assertFalse($documents[2]->is_image);
        $this->assertFalse($documents[2]->exif_stripped);

        foreach ($documents as $doc) {
            $this->assertSame('reporter', $doc->uploaded_by_role);
            $this->assertFalse($doc->is_public);
            $this->assertSame(64, strlen($doc->sha256_hash));
            Storage::disk('local')->assertExists($doc->stored_path);
        }

        // Submit duplicate target with another document to confirm Smart Duplicate Consolidation.
        $extraScreenshot = UploadedFile::fake()->image('bukti-tambahan.png', 300, 200);

        $this->post(route('reports.store'), [
            'category' => ReportCategory::GamblingSite->value,
            'platform_source' => PlatformSource::Telegram->value,
            'target_input' => 'hxxps://slot-uji99[.]test/daftar/',
            'description' => 'Laporan kedua dari masyarakat yang melampirkan bukti tambahan domain mirror aktif.',
            'documents' => [$extraScreenshot],
            'document_categories' => [DocumentType::ScreenshotBukti->value],
            'confirm_truthful' => '1',
        ])->assertRedirect(route('reports.success', ['token' => $report->tracking_token]));

        $report->refresh();
        $this->assertSame(1, Report::query()->count());
        $this->assertSame(2, $report->report_count);
        $this->assertSame(4, $report->documents()->count());
    }

    public function test_tracking_displays_sha256_chain_of_custody_and_official_resolution_certificate(): void
    {
        $resolvedReport = Report::factory()->create([
            'tracking_token' => 'JR-2026-RES01',
            'target_defanged' => 'hxxps://terblokir-resmi[.]test',
            'status' => ReportStatus::Resolved,
            'target_authority' => 'Komdigi',
            'official_resolution_note' => 'Domain berhasil diblokir pada seluruh jaringan ISP nasional.',
            'resolved_at' => now(),
        ]);

        $evidence = ReportEvidence::factory()->create([
            'report_id' => $resolvedReport->id,
            'exif_stripped' => true,
        ]);

        $pendingReport = Report::factory()->create([
            'tracking_token' => 'JR-2026-PND01',
            'status' => ReportStatus::Received,
        ]);

        // Tracking page shows SHA-256 verification hash and certificate download link for resolved case.
        $this->get(route('tracking.index', ['token' => $resolvedReport->tracking_token]))
            ->assertOk()
            ->assertSee('Verifikasi Bukti SHA-256')
            ->assertSee($evidence->sha256_hash)
            ->assertSee('Surat Keterangan Tindak Lanjut');

        // Printable official Surat Keterangan Tindak Lanjut works for resolved tickets.
        $this->get(route('tracking.certificate', ['token' => $resolvedReport->tracking_token]))
            ->assertOk()
            ->assertSee('SURAT KETERANGAN TINDAK LANJUT')
            ->assertSee($resolvedReport->tracking_token)
            ->assertSee($resolvedReport->target_defanged)
            ->assertSee($evidence->sha256_hash);

        // Unresolved tickets cannot access the resolution certificate.
        $this->get(route('tracking.certificate', ['token' => $pendingReport->tracking_token]))
            ->assertForbidden();
    }

    public function test_authority_officer_can_upload_preview_and_release_official_documents(): void
    {
        Storage::fake('local');

        $report = Report::factory()->create([
            'tracking_token' => 'JR-2026-DOC99',
            'target_defanged' => 'hxxps://target-dokumen[.]test',
            'status' => ReportStatus::Forwarded,
        ]);

        Storage::disk('local')->put('report_documents/private-citizen.png', 'citizen-image-bytes');
        $citizenDoc = ReportDocument::factory()->create([
            'report_id' => $report->id,
            'document_category' => DocumentType::ScreenshotBukti,
            'stored_path' => 'report_documents/private-citizen.png',
            'uploaded_by_role' => 'reporter',
            'is_public' => false,
        ]);

        // Public users CANNOT download private citizen documents even with valid token.
        $this->get(route('tracking.documents.download', [
            'document' => $citizenDoc,
            'token' => $report->tracking_token,
        ]))->assertForbidden();

        // Officer uploads an official follow-up document.
        $officer = User::factory()->authorityOfficer()->create();
        $officialPdf = UploadedFile::fake()->create('surat-komdigi.pdf', 150, 'application/pdf');

        $this->actingAs($officer)
            ->post(route('authority.documents.store', $report), [
                'document_title' => 'Surat Rekomendasi Blokir Komdigi',
                'document_category' => DocumentType::DokumenTindakLanjut->value,
                'document_file' => $officialPdf,
                'is_public' => '1',
            ])
            ->assertRedirect();

        $officialDoc = $report->documents()->where('uploaded_by_role', 'officer')->first();
        $this->assertNotNull($officialDoc);
        $this->assertSame('Surat Rekomendasi Blokir Komdigi', $officialDoc->document_title);
        $this->assertTrue($officialDoc->is_public);
        Storage::disk('local')->assertExists($officialDoc->stored_path);

        // Officer can preview & download both citizen and official documents.
        $this->actingAs($officer)
            ->get(route('authority.documents.preview', $officialDoc))
            ->assertOk();

        $this->actingAs($officer)
            ->get(route('authority.documents.download', $citizenDoc))
            ->assertOk();

        // Public tracking page shows attached doc counts & official release.
        $this->get(route('tracking.index', ['token' => $report->tracking_token]))
            ->assertOk()
            ->assertSee('JR-2026-DOC99')
            ->assertSee('Tangkapan Layar Situs/Chat')
            ->assertSee('Surat Rekomendasi Blokir Komdigi');

        // Public user CAN download official public release document with matching ticket token.
        $this->get(route('tracking.documents.download', [
            'document' => $officialDoc,
            'token' => $report->tracking_token,
        ]))->assertOk();

        // Wrong token is rejected with 403.
        $this->get(route('tracking.documents.download', [
            'document' => $officialDoc,
            'token' => 'JR-2026-WRONG',
        ]))->assertForbidden();
    }

    public function test_officer_login_account_choosers_and_strict_role_separation(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Portal Masuk Terpadu Otoritas')
            ->assertDontSee('Akses Cepat Lintas Instansi (1-Klik)')
            ->assertDontSee('nama@jagaruang.id')
            ->assertDontSee('nama@komdigi.go.id')
            ->assertDontSee('nrp@polri.go.id')
            ->assertDontSee('nama@ppatk.go.id')
            ->assertSee('atau masuk dengan')
            ->assertSee('Google')
            ->assertSee('Apple')
            ->assertSee('Pilih akun')
            ->assertSee('Gunakan akun lain')
            ->assertSee('Masuk dengan ID Apple')
            ->assertSee('Sembunyikan Email Saya')
            ->assertSee('Verifikator')
            ->assertSee('Komdigi')
            ->assertSee('Polri')
            ->assertSee('PPATK');

        // Google Account Chooser supports custom email login for selected role.
        $this->followingRedirects()
            ->post(route('login.social.redirect', ['provider' => 'google']), [
                'selected_role' => UserRole::Komdigi->value,
                'social_email' => 'tim.ais.custom@gmail.com',
                'social_name' => 'Tim AIS Custom',
            ])
            ->assertOk()
            ->assertSee('Masuk melalui SSO Google (tim.ais.custom@gmail.com)');

        $this->assertAuthenticated();
        $this->assertSame(UserRole::Komdigi, auth()->user()->role);
        $this->assertSame('tim.ais.custom@gmail.com', auth()->user()->email);

        // Apple Account Chooser supports Hide My Email privacy relay for selected role.
        $this->post(route('logout'));
        $this->followingRedirects()
            ->post(route('login.social.redirect', ['provider' => 'apple']), [
                'selected_role' => UserRole::Ppatk->value,
                'social_email' => 'ppatk.jagaruang@icloud.com',
                'hide_email' => '1',
            ])
            ->assertOk()
            ->assertSee('Masuk melalui SSO Apple')
            ->assertSee('@privaterelay.appleid.com');

        $this->assertAuthenticated();
        $this->assertSame(UserRole::Ppatk, auth()->user()->role);
        $this->assertStringEndsWith('@privaterelay.appleid.com', auth()->user()->email);
        $this->post(route('logout'));

        $paymentReport = Report::factory()->create([
            'tracking_token' => 'JR-2026-PPK01',
            'category' => ReportCategory::PaymentAccount,
            'status' => ReportStatus::Forwarded,
            'target_defanged' => 'BCA • 8820-1948-21',
            'target_authority' => 'PPATK & Polri',
            'report_count' => 19,
        ]);

        $siteReport = Report::factory()->create([
            'tracking_token' => 'JR-2026-KDG01',
            'category' => ReportCategory::GamblingSite,
            'status' => ReportStatus::Verified,
            'target_defanged' => 'hxxps://domain-komdigi[.]test',
            'target_authority' => 'Komdigi',
            'report_count' => 12,
        ]);

        $unverifiedReport = Report::factory()->create([
            'tracking_token' => 'JR-2026-VER01',
            'category' => ReportCategory::GamblingSite,
            'status' => ReportStatus::Received,
            'target_defanged' => 'hxxps://belum-verif[.]test',
            'target_authority' => 'Komdigi',
            'report_count' => 3,
        ]);

        // PPATK sees ONLY payment cases with "Bekukan / Analisis Transaksi" and NO cleaned-up UI elements or Verifikasi button.
        $this->post(route('login.quick'), ['selected_role' => UserRole::Ppatk->value])
            ->assertRedirect(route('authority.dashboard'));

        $this->get(route('authority.dashboard'))
            ->assertOk()
            ->assertSee('Penelusuran Aliran Dana &amp; Pembekuan Aset', false)
            ->assertSee('Bekukan / Analisis Transaksi')
            ->assertSee($paymentReport->tracking_token)
            ->assertDontSee($siteReport->tracking_token)
            ->assertDontSee($unverifiedReport->tracking_token)
            ->assertDontSee('Ruang Kerja:')
            ->assertDontSee('Ganti Peran Instansi (1-Klik)')
            ->assertDontSee('Konsolidasi Cerdas:')
            ->assertDontSee('Konsolidasi &amp; Berkas', false)
            ->assertDontSee('Terkonsolidasi Otomatis')
            ->assertDontSee('>Verifikasi<', false);

        // PPATK is strictly forbidden from opening or updating Komdigi's site-only case.
        $this->get(route('authority.reports.show', $siteReport))->assertForbidden();
        $this->patch(route('authority.reports.update-status', $paymentReport), [
            'status' => ReportStatus::Verifying->value,
            'official_resolution_note' => 'Mencoba status di luar wewenang PPATK.',
        ])->assertSessionHasErrors('status');

        $this->post(route('logout'))->assertRedirect(route('home'));

        // Komdigi sees verified site cases with "Blokir / Takedown" and cannot access unverified or payment-only cases.
        $this->post(route('login.quick'), ['selected_role' => UserRole::Komdigi->value])
            ->assertRedirect(route('authority.dashboard'));

        $this->get(route('authority.dashboard'))
            ->assertOk()
            ->assertSee('Penindakan Pemblokiran Situs &amp; Akun Promosi', false)
            ->assertSee('Blokir / Takedown')
            ->assertSee($siteReport->tracking_token)
            ->assertDontSee($paymentReport->tracking_token)
            ->assertDontSee($unverifiedReport->tracking_token)
            ->assertDontSee('>Verifikasi<', false);

        $this->get(route('authority.reports.show', $unverifiedReport))->assertForbidden();
        $this->get(route('authority.reports.show', $paymentReport))->assertForbidden();

        // Standard email/password login for Polri enters Dittipidsiber workspace with "Proses Lidik / Sidik".
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'selected_role' => UserRole::Polri->value,
            'email' => 'penyidik.baru@polri.go.id',
            'password' => 'rahasia123',
        ])->assertRedirect(route('authority.dashboard'));

        $polriUser = User::query()->where('email', 'penyidik.baru@polri.go.id')->first();
        $this->assertNotNull($polriUser);
        $this->assertSame(UserRole::Polri, $polriUser->role);
        $this->assertAuthenticatedAs($polriUser);

        $this->get(route('authority.dashboard'))
            ->assertOk()
            ->assertSee('Penyelidikan &amp; Penindakan Tindak Pidana Siber', false)
            ->assertSee('Proses Lidik / Sidik')
            ->assertSee($paymentReport->tracking_token)
            ->assertDontSee($siteReport->tracking_token)
            ->assertDontSee('>Verifikasi<', false);
    }

    public function test_open_threat_feed_api_and_education_page_remain_functional(): void
    {
        Report::factory()->create([
            'tracking_token' => 'JR-2026-API01',
            'target_defanged' => 'hxxps://terblokir88[.]test',
            'status' => ReportStatus::Resolved,
            'reporter_contact_encrypted' => Crypt::encryptString('rahasia@proton.me'),
        ]);

        $feedResponse = $this->getJson(route('api.public-threats'))
            ->assertOk()
            ->assertJsonPath('total_indicators', 1)
            ->assertJsonPath('indicators.0.tracking_token', 'JR-2026-API01');

        $this->assertStringNotContainsString('rahasia@proton.me', $feedResponse->getContent());

        $this->get(route('education'))
            ->assertOk()
            ->assertSee('Panduan Perlindungan')
            ->assertSee('Cara Mengenali &amp; Menghindari Jerat Judi Daring', false);

        $this->get(route('tracking.index'))
            ->assertOk()
            ->assertSee('Lacak Progres Laporan Anda');
    }

    public function test_authority_dashboard_workflow_rbac_and_dossier_exports(): void
    {
        Storage::fake('local');

        $report = Report::factory()->create([
            'tracking_token' => 'JR-2026-AUTH1',
            'target_defanged' => 'hxxps://bandar-situs[.]test',
            'status' => ReportStatus::Received,
            'reporter_contact_encrypted' => Crypt::encryptString('rahasia@proton.me'),
        ]);

        // Guest redirected to login.
        $this->get(route('authority.dashboard'))->assertRedirect(route('login'));

        // Verifier cannot see decrypted whistleblower contact, cannot resolve directly, but can verify & dispatch.
        $verifier = User::factory()->create();
        $this->actingAs($verifier)
            ->get(route('authority.reports.show', $report))
            ->assertOk()
            ->assertSee('JR-2026-AUTH1')
            ->assertDontSee('rahasia@proton.me');

        $this->actingAs($verifier)
            ->patch(route('authority.reports.update-status', $report), [
                'status' => ReportStatus::Resolved->value,
                'target_authority' => 'Komdigi',
                'official_resolution_note' => 'Verifikator tidak boleh langsung memblokir.',
            ])
            ->assertSessionHasErrors('status');

        $this->actingAs($verifier)
            ->patch(route('authority.reports.update-status', $report), [
                'status' => ReportStatus::Forwarded->value,
                'target_authority' => 'Komdigi',
                'modus_classification' => 'Situs Slot / Mirror',
                'official_resolution_note' => 'Bukti valid dan telah diteruskan ke Ditjen Aptika Komdigi.',
            ])
            ->assertRedirect(route('authority.dashboard'));

        // Authority officer (Komdigi) can now open the forwarded site report, decrypt whistleblower contact, view PDF dossier, and download CSV.
        $officer = User::factory()->authorityOfficer()->create();

        $this->actingAs($officer)
            ->get(route('authority.reports.show', $report))
            ->assertOk()
            ->assertSee('rahasia@proton.me')
            ->assertSee('Tindakan Pemblokiran &amp; Takedown', false);

        $this->actingAs($officer)
            ->patch(route('authority.reports.update-status', $report), [
                'status' => ReportStatus::Resolved->value,
                'official_resolution_note' => 'Domain resmi diblokir oleh Komdigi melalui TrustPositif.',
            ])
            ->assertRedirect(route('authority.reports.show', $report));

        $this->assertSame(ReportStatus::Resolved, $report->fresh()->status);

        $this->actingAs($officer)
            ->get(route('authority.dossier.pdf'))
            ->assertOk()
            ->assertSee('LAPORAN REKAPITULASI BUKTI DIGITAL')
            ->assertSee('hxxps://bandar-situs[.]test');

        $csvResponse = $this->actingAs($officer)
            ->get(route('authority.dossier.csv'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->assertStringContainsString('JR-2026-AUTH1', $csvResponse->streamedContent());
    }
}
