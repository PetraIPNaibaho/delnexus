<?php

namespace Database\Seeders;

use App\Enums\DocumentType;
use App\Enums\PlatformSource;
use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Report;
use App\Models\ReportDocument;
use App\Models\ReportEvidence;
use App\Models\ReportLog;
use App\Models\User;
use App\Services\UrlSanitizerService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with safe RFC-2606 (.test/.example) threat intelligence records.
     */
    public function run(): void
    {
        $sanitizer = app(UrlSanitizerService::class);

        $verifier = User::query()->updateOrCreate(
            ['email' => 'verifikator@jagaruang.id'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => UserRole::Verifier,
                'agency' => 'Tim Verifikasi Intelijen JagaRuang',
                'badge_number' => 'VR-014',
                'email_verified_at' => now(),
            ],
        );

        $komdigiOfficer = User::query()->updateOrCreate(
            ['email' => 'komdigi@jagaruang.id'],
            [
                'name' => 'Dinda Kusuma, S.Kom.',
                'password' => Hash::make('password'),
                'role' => UserRole::Komdigi,
                'agency' => 'Ditjen Aptika Komdigi RI',
                'badge_number' => 'KDG-208',
                'email_verified_at' => now(),
            ],
        );

        $polriOfficer = User::query()->updateOrCreate(
            ['email' => 'siber@jagaruang.id'],
            [
                'name' => 'AKP Bagus Wijaya',
                'password' => Hash::make('password'),
                'role' => UserRole::Polri,
                'agency' => 'Dittipidsiber Bareskrim Polri',
                'badge_number' => 'POL-419',
                'email_verified_at' => now(),
            ],
        );

        $ppatkAnalyst = User::query()->updateOrCreate(
            ['email' => 'ppatk@jagaruang.id'],
            [
                'name' => 'Budi Santoso, M.Ak.',
                'password' => Hash::make('password'),
                'role' => UserRole::Ppatk,
                'agency' => 'Pusat Pelaporan dan Analisis Transaksi Keuangan (PPATK)',
                'badge_number' => 'PPK-305',
                'email_verified_at' => now(),
            ],
        );

        $sampleReports = [
            [
                'tracking_token' => 'JR-2026-8F92A',
                'category' => ReportCategory::GamblingSite,
                'platform_source' => PlatformSource::InstagramTiktok,
                'target_input' => 'https://pola-slot88.test/daftar',
                'payment_channel' => 'DANA',
                'account_holder_name' => null,
                'modus_classification' => 'Situs Slot / Link Alternatif Mirror',
                'description' => 'Situs judi slot daring dipromosikan melalui iklan video pendek berkedok gim kasual. Tautan mengarahkan pengunjung ke halaman pendaftaran dan pengisian deposit e-wallet otomatis.',
                'contact' => 'pelapor.terlindungi@proton.me',
                'report_count' => 38,
                'status' => ReportStatus::Resolved,
                'target_authority' => 'Komdigi',
                'official_resolution_note' => 'Domain utama dan 2 subdomain mirror telah masuk daftar TrustPositif Komdigi dan berhasil diblokir pada seluruh jaringan ISP nasional.',
                'officer' => $komdigiOfficer,
                'days_ago' => 14,
            ],
            [
                'tracking_token' => 'JR-2026-4C19D',
                'category' => ReportCategory::PaymentAccount,
                'platform_source' => PlatformSource::Telegram,
                'target_input' => '8820194821',
                'payment_channel' => 'BCA',
                'account_holder_name' => 'PT NUSA DIGITAL KREASI',
                'modus_classification' => 'Rekening Penampung Deposit Bandar',
                'description' => 'Nomor rekening bank digunakan secara aktif sebagai tujuan transfer deposit pada bot Telegram taruhan daring. Bukti tangkapan layar kasir dan mutasi terlampir.',
                'contact' => null,
                'report_count' => 27,
                'status' => ReportStatus::Forwarded,
                'target_authority' => 'PPATK & Polri',
                'official_resolution_note' => 'Berkas intelijen aliran dana beserta 4 bukti tangkapan layar tervalidasi telah diteruskan ke PPATK dan Dittipidsiber Polri untuk permintaan pembekuan rekening.',
                'officer' => $polriOfficer,
                'days_ago' => 9,
            ],
            [
                'tracking_token' => 'JR-2026-9B73E',
                'category' => ReportCategory::PaymentAccount,
                'platform_source' => PlatformSource::Whatsapp,
                'target_input' => '081200094821',
                'payment_channel' => 'DANA',
                'account_holder_name' => 'AGEN DEPOSIT CEPAT',
                'modus_classification' => 'E-Wallet Penampung Deposit Cepat',
                'description' => 'Akun e-wallet DANA disebar melalui pesan WhatsApp blast berantai yang menawarkan bonus saldo deposit awal.',
                'contact' => null,
                'report_count' => 19,
                'status' => ReportStatus::Verified,
                'target_authority' => 'PPATK & Polri',
                'official_resolution_note' => 'Bukti tangkapan layar dan nomor e-wallet telah terverifikasi valid. Siap diteruskan pada batch dossier minggu ini.',
                'officer' => $verifier,
                'days_ago' => 5,
            ],
            [
                'tracking_token' => 'JR-2026-6K41M',
                'category' => ReportCategory::GamblingSite,
                'platform_source' => PlatformSource::Website,
                'target_input' => 'https://mirror-gacor77.example/login',
                'payment_channel' => 'QRIS',
                'account_holder_name' => null,
                'modus_classification' => 'Link Alternatif / Domain Mirror',
                'description' => 'Tautan mirror baru menggantikan situs sebelumnya yang sudah diblokir. Menggunakan gerbang QRIS dinamis berkedok merchant toko pulsa.',
                'contact' => null,
                'report_count' => 24,
                'status' => ReportStatus::Forwarded,
                'target_authority' => 'Komdigi & Polri',
                'official_resolution_note' => 'Diteruskan ke Tim AIS Komdigi untuk pemblokiran DNS dan penelusuran penyedia gerbang QRIS terkait.',
                'officer' => $komdigiOfficer,
                'days_ago' => 6,
            ],
            [
                'tracking_token' => 'JR-2026-2P85R',
                'category' => ReportCategory::PromoAccount,
                'platform_source' => PlatformSource::InstagramTiktok,
                'target_input' => '@promo_cuan_indo',
                'payment_channel' => null,
                'account_holder_name' => null,
                'modus_classification' => 'Endorse Influencer & Bot Komentar',
                'description' => 'Akun media sosial rutin mengunggah potongan video kemenangan rekayasa dan menyematkan tautan situs judi pada profil bio serta kolom komentar unggahan populer.',
                'contact' => null,
                'report_count' => 15,
                'status' => ReportStatus::Resolved,
                'target_authority' => 'Komdigi',
                'official_resolution_note' => 'Permintaan takedown akun telah ditindaklanjuti oleh penyelenggara platform dan akun sudah dinonaktifkan.',
                'officer' => $komdigiOfficer,
                'days_ago' => 18,
            ],
            [
                'tracking_token' => 'JR-2026-7W32N',
                'category' => ReportCategory::MessagingGroup,
                'platform_source' => PlatformSource::Telegram,
                'target_input' => 'https://t.me/vip_pola_harian',
                'payment_channel' => 'OVO',
                'account_holder_name' => null,
                'modus_classification' => 'Channel Telegram / Grup WA Blast',
                'description' => 'Channel Telegram beranggotakan ribuan akun menyebarkan link mirror baru setiap pagi dan membagikan nomor e-wallet tujuan deposit.',
                'contact' => null,
                'report_count' => 22,
                'status' => ReportStatus::Verifying,
                'target_authority' => 'Polri (Dittipidsiber)',
                'official_resolution_note' => 'Tim verifikator sedang mencocokkan pengelola channel dengan jaringan rekening penampung terkait.',
                'officer' => $verifier,
                'days_ago' => 3,
            ],
            [
                'tracking_token' => 'JR-2026-5T68V',
                'category' => ReportCategory::PaymentAccount,
                'platform_source' => PlatformSource::Website,
                'target_input' => '003401009821502',
                'payment_channel' => 'BRI',
                'account_holder_name' => 'CV MAJU KARYA MANDIRI',
                'modus_classification' => 'Rekening Penampung Deposit Bandar',
                'description' => 'Nomor rekening BRI tercantum pada menu kasir situs taruhan bola ilegal. Dilaporkan berulang kali oleh masyarakat dalam 48 jam terakhir.',
                'contact' => null,
                'report_count' => 31,
                'status' => ReportStatus::Resolved,
                'target_authority' => 'PPATK & Polri',
                'official_resolution_note' => 'Rekening penampung telah dibekukan berdasarkan koordinasi OJK, PPATK, dan bank penerbit.',
                'officer' => $polriOfficer,
                'days_ago' => 21,
            ],
            [
                'tracking_token' => 'JR-2026-3H94X',
                'category' => ReportCategory::GamblingSite,
                'platform_source' => PlatformSource::YoutubeFacebook,
                'target_input' => 'https://kasino-live99.test',
                'payment_channel' => 'GoPay',
                'account_holder_name' => null,
                'modus_classification' => 'Phishing / Redirect Iklan Game',
                'description' => 'Dipromosikan melalui siaran langsung gim yang disusupi banner situs judi dan tautan di komentar tersemat.',
                'contact' => null,
                'report_count' => 11,
                'status' => ReportStatus::Verified,
                'target_authority' => 'Komdigi',
                'official_resolution_note' => 'Domain terkonfirmasi aktif memuat konten perjudian daring dan masuk daftar eksekusi pemblokiran.',
                'officer' => $verifier,
                'days_ago' => 4,
            ],
            [
                'tracking_token' => 'JR-2026-9M27C',
                'category' => ReportCategory::MessagingGroup,
                'platform_source' => PlatformSource::Whatsapp,
                'target_input' => 'https://chat.whatsapp.com/GrupPolaHarian88',
                'payment_channel' => 'ShopeePay',
                'account_holder_name' => null,
                'modus_classification' => 'Channel Telegram / Grup WA Blast',
                'description' => 'Nomor acak mengundang warga ke grup WhatsApp yang langsung mengirimkan tautan situs judi serta panduan deposit via ShopeePay.',
                'contact' => null,
                'report_count' => 9,
                'status' => ReportStatus::Received,
                'target_authority' => 'Polri (Dittipidsiber)',
                'official_resolution_note' => null,
                'officer' => null,
                'days_ago' => 1,
            ],
            [
                'tracking_token' => 'JR-2026-4D53B',
                'category' => ReportCategory::PaymentAccount,
                'platform_source' => PlatformSource::InstagramTiktok,
                'target_input' => '1320019847261',
                'payment_channel' => 'Mandiri',
                'account_holder_name' => 'UD BERKAH SENTOSA',
                'modus_classification' => 'Rekening Penampung Deposit Bandar',
                'description' => 'Digunakan sebagai rekening utama pengisian saldo situs togel daring yang diiklankan di story media sosial.',
                'contact' => null,
                'report_count' => 14,
                'status' => ReportStatus::Forwarded,
                'target_authority' => 'PPATK & Polri',
                'official_resolution_note' => 'Berkas telah dikirim ke unit analisis transaksi keuangan untuk permintaan pembekuan sementara.',
                'officer' => $ppatkAnalyst,
                'days_ago' => 7,
            ],
            [
                'tracking_token' => 'JR-2026-8Q16F',
                'category' => ReportCategory::GamblingSite,
                'platform_source' => PlatformSource::Other,
                'target_input' => 'https://spin-kilat88.example/promo',
                'payment_channel' => 'BNI',
                'account_holder_name' => null,
                'modus_classification' => 'Phishing / Redirect Iklan Game',
                'description' => 'Tautan pendek dikirim melalui SMS masking ke nomor acak masyarakat dengan iming-iming voucher pulsa yang mengarah ke situs judi.',
                'contact' => null,
                'report_count' => 17,
                'status' => ReportStatus::Resolved,
                'target_authority' => 'Komdigi',
                'official_resolution_note' => 'Domain telah diblokir Komdigi dan operator seluler telah menindaklanjuti laporan SMS spam terkait.',
                'officer' => $komdigiOfficer,
                'days_ago' => 25,
            ],
            [
                'tracking_token' => 'JR-2026-6N81J',
                'category' => ReportCategory::PromoAccount,
                'platform_source' => PlatformSource::YoutubeFacebook,
                'target_input' => '@info_scatter_id',
                'payment_channel' => null,
                'account_holder_name' => null,
                'modus_classification' => 'Endorse Influencer & Bot Komentar',
                'description' => 'Halaman media sosial mempromosikan aplikasi judi berkedok kuis berhadiah dengan iklan berbayar menyasar pengguna lokal.',
                'contact' => null,
                'report_count' => 6,
                'status' => ReportStatus::Verifying,
                'target_authority' => 'Komdigi & Polri',
                'official_resolution_note' => 'Sedang dalam proses validasi bukti tangkapan layar dan penelusuran domain tujuan.',
                'officer' => $verifier,
                'days_ago' => 2,
            ],
        ];

        foreach ($sampleReports as $item) {
            /** @var ReportCategory $category */
            $category = $item['category'];
            /** @var PlatformSource $platform */
            $platform = $item['platform_source'];
            /** @var ReportStatus $status */
            $status = $item['status'];

            $normalized = $sanitizer->normalize($item['target_input'], $category, $item['payment_channel']);
            $defanged = $sanitizer->defang($item['target_input'], $category, $item['payment_channel']);
            $hash = $sanitizer->hashNormalized($normalized);
            $severity = $sanitizer->calculateSeverity($category, $item['report_count'], 2, $item['payment_channel']);

            $createdAt = now()->subDays($item['days_ago']);
            $verifiedAt = in_array($status, [ReportStatus::Verified, ReportStatus::Forwarded, ReportStatus::Resolved], true)
                ? $createdAt->copy()->addHours(6)
                : null;
            $forwardedAt = in_array($status, [ReportStatus::Forwarded, ReportStatus::Resolved], true)
                ? $createdAt->copy()->addHours(18)
                : null;
            $resolvedAt = $status === ReportStatus::Resolved
                ? $createdAt->copy()->addDays(2)
                : null;

            $report = Report::query()->updateOrCreate(
                ['target_raw_hash' => $hash],
                [
                    'tracking_token' => $item['tracking_token'],
                    'category' => $category,
                    'platform_source' => $platform,
                    'target_normalized' => $normalized,
                    'target_defanged' => $defanged,
                    'payment_channel' => $item['payment_channel'],
                    'account_holder_name' => $item['account_holder_name'],
                    'modus_classification' => $item['modus_classification'],
                    'description' => $item['description'],
                    'reporter_contact_encrypted' => $item['contact'] ? Crypt::encryptString($item['contact']) : null,
                    'report_count' => $item['report_count'],
                    'severity_score' => $severity['score'],
                    'severity_level' => $severity['level'],
                    'status' => $status,
                    'target_authority' => $item['target_authority'],
                    'official_resolution_note' => $item['official_resolution_note'],
                    'verified_by' => $item['officer']?->id,
                    'verified_at' => $verifiedAt,
                    'forwarded_at' => $forwardedAt,
                    'resolved_at' => $resolvedAt,
                    'created_at' => $createdAt,
                    'updated_at' => $resolvedAt ?? $forwardedAt ?? $verifiedAt ?? $createdAt,
                ],
            );

            if ($report->evidences()->doesntExist()) {
                $evidenceMeta = $this->createSanitizedEvidencePreview(
                    $report->tracking_token,
                    $defanged,
                    $category->label(),
                );

                ReportEvidence::query()->create([
                    'report_id' => $report->id,
                    'file_path' => $evidenceMeta['file_path'],
                    'original_filename' => $evidenceMeta['original_filename'],
                    'mime_type' => 'image/png',
                    'file_size' => $evidenceMeta['file_size'],
                    'sha256_hash' => $evidenceMeta['sha256_hash'],
                    'exif_stripped' => true,
                    'exif_metadata_summary' => 'Metadata EXIF, GPS, & informasi perangkat dibersihkan otomatis (0 byte EXIF).',
                    'submitted_note' => 'Bukti awal pelapor terverifikasi aman dan disanitasi oleh brankas digital.',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            if ($report->documents()->doesntExist()) {
                $primaryEvidence = $report->evidences()->first();
                $primaryType = $category === ReportCategory::PaymentAccount
                    ? DocumentType::MutasiRekening
                    : DocumentType::ScreenshotBukti;

                if ($primaryEvidence !== null) {
                    ReportDocument::query()->create([
                        'report_id' => $report->id,
                        'document_category' => $primaryType,
                        'document_title' => $primaryType === DocumentType::MutasiRekening
                            ? 'Bukti Transfer '.($report->payment_channel ?? 'Bank')
                            : 'Tangkapan Layar Bukti Utama',
                        'original_filename' => $primaryEvidence->original_filename,
                        'stored_path' => $primaryEvidence->file_path,
                        'mime_type' => $primaryEvidence->mime_type,
                        'file_size' => $primaryEvidence->file_size,
                        'sha256_hash' => $primaryEvidence->sha256_hash,
                        'exif_stripped' => true,
                        'uploaded_by_role' => 'reporter',
                        'uploaded_by_user_id' => null,
                        'is_public' => false,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }

                if (in_array($status, [ReportStatus::Forwarded, ReportStatus::Resolved], true)) {
                    $officialTitle = $status === ReportStatus::Resolved
                        ? 'Berita Acara Pemblokiran & Penyelesaian Kasus'
                        : 'Surat Rekomendasi Tindak Lanjut '.$report->target_authority;

                    $pdfMeta = $this->createOfficialResolutionPdf(
                        $report->tracking_token,
                        $officialTitle,
                        $defanged,
                        $report->target_authority ?? 'Komdigi',
                    );

                    ReportDocument::query()->create([
                        'report_id' => $report->id,
                        'document_category' => DocumentType::DokumenTindakLanjut,
                        'document_title' => $officialTitle,
                        'original_filename' => $pdfMeta['original_name'],
                        'stored_path' => $pdfMeta['file_path'],
                        'mime_type' => 'application/pdf',
                        'file_size' => $pdfMeta['file_size'],
                        'sha256_hash' => $pdfMeta['file_hash'],
                        'exif_stripped' => true,
                        'uploaded_by_role' => 'officer',
                        'uploaded_by_user_id' => $item['officer']?->id,
                        'is_public' => true,
                        'created_at' => $resolvedAt ?? $forwardedAt ?? $createdAt,
                        'updated_at' => $resolvedAt ?? $forwardedAt ?? $createdAt,
                    ]);
                }
            }

            if ($report->logs()->doesntExist()) {
                $this->seedLogsForReport($report, $item['officer'], $createdAt, $verifiedAt, $forwardedAt, $resolvedAt);
            }
        }
    }

    /**
     * Generate a clean, valid minimal PDF representing an official follow-up resolution letter.
     *
     * @return array{file_path: string, original_name: string, file_size: int, file_hash: string}
     */
    private function createOfficialResolutionPdf(
        string $token,
        string $title,
        string $defangedTarget,
        string $authority,
    ): array {
        $path = "documents/official/dokumen-resmi-{$token}.pdf";
        $filename = "dokumen-resmi-{$token}.pdf";

        $escape = fn (string $text): string => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $streamLines = [
            'BT',
            '/F1 14 Tf',
            '50 760 Td',
            '('.$escape('JAGARUANG - DOKUMEN RESMI TINDAK LANJUT').') Tj',
            '/F1 10 Tf',
            '0 -26 Td',
            '('.$escape('Judul Dokumen : '.$title).') Tj',
            '0 -18 Td',
            '('.$escape('Kode Tiket    : '.$token).') Tj',
            '0 -18 Td',
            '('.$escape('Target Aman   : '.$defangedTarget).') Tj',
            '0 -18 Td',
            '('.$escape('Instansi      : '.$authority).') Tj',
            '0 -24 Td',
            '('.$escape('Dokumen ini diterbitkan secara elektronik melalui sistem JagaRuang.').') Tj',
            'ET',
        ];
        $stream = implode("\n", $streamLines);

        $pdf = "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            .'4 0 obj << /Length '.strlen($stream)." >> stream\n{$stream}\nendstream endobj\n"
            ."5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
            ."xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000600 00000 n \n"
            ."trailer << /Size 6 /Root 1 0 R >>\nstartxref\n670\n%%EOF";

        Storage::disk('local')->put($path, $pdf);

        return [
            'file_path' => $path,
            'original_name' => $filename,
            'file_size' => strlen($pdf),
            'file_hash' => hash('sha256', $pdf),
        ];
    }

    /**
     * Generate a clean, compliant digital evidence vault preview image with zero gambling visuals.
     *
     * @return array{file_path: string, original_filename: string, file_size: int, sha256_hash: string}
     */
    private function createSanitizedEvidencePreview(string $token, string $defangedTarget, string $categoryLabel): array
    {
        $path = "evidences/vault/{$token}.png";
        $filename = "bukti-tersanitasi-{$token}.png";

        if (! function_exists('imagecreatetruecolor')) {
            $fallback = 'JagaRuang Sanitized Evidence Record '.$token;
            Storage::disk('local')->put($path, $fallback);

            return [
                'file_path' => $path,
                'original_filename' => $filename,
                'file_size' => strlen($fallback),
                'sha256_hash' => hash('sha256', $fallback),
            ];
        }

        $img = imagecreatetruecolor(860, 480);
        $navy = imagecolorallocate($img, 11, 17, 32);
        $slateCard = imagecolorallocate($img, 30, 41, 59);
        $cobalt = imagecolorallocate($img, 29, 78, 216);
        $emerald = imagecolorallocate($img, 16, 185, 129);
        $white = imagecolorallocate($img, 248, 250, 252);
        $muted = imagecolorallocate($img, 148, 163, 184);

        imagefilledrectangle($img, 0, 0, 860, 480, $navy);
        imagefilledrectangle($img, 36, 36, 824, 444, $slateCard);
        imagefilledrectangle($img, 36, 36, 824, 96, $cobalt);

        imagestring($img, 5, 58, 56, 'JAGARUANG DIGITAL EVIDENCE VAULT - SANITIZED ARTIFACT', $white);
        imagestring($img, 4, 58, 124, 'KODE TIKET   : '.$token, $white);
        imagestring($img, 4, 58, 158, 'KATEGORI     : '.$categoryLabel, $white);
        imagestring($img, 4, 58, 192, 'TARGET AMAN  : '.substr($defangedTarget, 0, 58), $emerald);
        imagestring($img, 3, 58, 250, 'STATUS PRIVASI: EXIF / GPS / XMP / DEVICE METADATA STRIPPED (0 BYTE EXIF)', $emerald);
        imagestring($img, 3, 58, 286, 'ARSIP FORENSIK TERENKRIPSI UNTUK VERIFIKASI KOMDIGI, POLRI, DAN PPATK', $muted);
        imagestring($img, 3, 58, 316, 'Konten grafis promosi perjudian diredaksi sesuai kepatuhan UU ITE & hukum RI.', $muted);
        imagestring($img, 3, 58, 384, 'CHAIN OF CUSTODY: TERVERIFIKASI SHA-256 PADA SISTEM JAGARUANG (SDG 16)', $white);

        ob_start();
        imagepng($img, null, 6);
        $binary = (string) ob_get_clean();
        imagedestroy($img);

        Storage::disk('local')->put($path, $binary);

        return [
            'file_path' => $path,
            'original_filename' => $filename,
            'file_size' => strlen($binary),
            'sha256_hash' => hash('sha256', $binary),
        ];
    }

    /**
     * Populate realistic chronological audit logs matching the report's current lifecycle stage.
     */
    private function seedLogsForReport(
        Report $report,
        ?User $officer,
        Carbon $createdAt,
        ?Carbon $verifiedAt,
        ?Carbon $forwardedAt,
        ?Carbon $resolvedAt,
    ): void {
        ReportLog::query()->create([
            'report_id' => $report->id,
            'actor_label' => 'Sistem Otomatis JagaRuang',
            'status_from' => null,
            'status_to' => ReportStatus::Received,
            'title' => 'Laporan Anonim Diterima & Disanitasi',
            'note' => "Target di-defang menjadi {$report->target_defanged}. Metadata EXIF bukti dibersihkan otomatis (0 byte EXIF).",
            'is_public' => true,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        if ($report->report_count > 5) {
            $corroboratedAt = $createdAt->copy()->addHours(2);
            ReportLog::query()->create([
                'report_id' => $report->id,
                'actor_label' => 'Mesin Deduplikasi JagaRuang',
                'status_from' => ReportStatus::Received,
                'status_to' => ReportStatus::Received,
                'title' => "Konsensus Publik Meningkat ({$report->report_count} Laporan)",
                'note' => 'Laporan duplikat dari masyarakat digabungkan secara otomatis untuk menaikkan skor prioritas penanganan.',
                'is_public' => true,
                'created_at' => $corroboratedAt,
                'updated_at' => $corroboratedAt,
            ]);
        }

        if ($report->status === ReportStatus::Verifying) {
            ReportLog::query()->create([
                'report_id' => $report->id,
                'user_id' => $officer?->id,
                'actor_label' => $officer?->officerLabel() ?? 'Tim Verifikator JagaRuang',
                'status_from' => ReportStatus::Received,
                'status_to' => ReportStatus::Verifying,
                'title' => 'Validasi Bukti & Ekstraksi Data Intelijen',
                'note' => $report->official_resolution_note ?? 'Sedang dilakukan pengecekan bukti digital dan klasifikasi modus.',
                'is_public' => true,
                'created_at' => $createdAt->copy()->addHours(4),
                'updated_at' => $createdAt->copy()->addHours(4),
            ]);
        }

        if ($verifiedAt !== null) {
            ReportLog::query()->create([
                'report_id' => $report->id,
                'user_id' => $officer?->id,
                'actor_label' => $officer?->officerLabel() ?? 'Tim Verifikator JagaRuang',
                'status_from' => ReportStatus::Verifying,
                'status_to' => ReportStatus::Verified,
                'title' => 'Bukti Tervalidasi & Berkas Intelijen Dikemas',
                'note' => 'Bukti digital memenuhi standar validasi dan target telah diklasifikasikan ke dalam berkas otoritas.',
                'is_public' => true,
                'created_at' => $verifiedAt,
                'updated_at' => $verifiedAt,
            ]);
        }

        if ($forwardedAt !== null) {
            ReportLog::query()->create([
                'report_id' => $report->id,
                'user_id' => $officer?->id,
                'actor_label' => $officer?->officerLabel() ?? 'Petugas Otoritas',
                'status_from' => ReportStatus::Verified,
                'status_to' => ReportStatus::Forwarded,
                'title' => "Diteruskan ke Otoritas ({$report->target_authority})",
                'note' => 'Berkas rekapitulasi resmi beserta hash integritas SHA-256 telah diteruskan ke instansi berwenang.',
                'is_public' => true,
                'created_at' => $forwardedAt,
                'updated_at' => $forwardedAt,
            ]);
        }

        if ($resolvedAt !== null) {
            ReportLog::query()->create([
                'report_id' => $report->id,
                'user_id' => $officer?->id,
                'actor_label' => $officer?->officerLabel() ?? 'Petugas Otoritas',
                'status_from' => ReportStatus::Forwarded,
                'status_to' => ReportStatus::Resolved,
                'title' => 'Tindak Lanjut Pemblokiran / Pembekuan Selesai',
                'note' => $report->official_resolution_note ?? 'Target telah ditindaklanjuti oleh otoritas terkait.',
                'is_public' => true,
                'created_at' => $resolvedAt,
                'updated_at' => $resolvedAt,
            ]);
        }
    }
}
