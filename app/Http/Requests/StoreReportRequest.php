<?php

namespace App\Http\Requests;

use App\Enums\DocumentType;
use App\Enums\PlatformSource;
use App\Enums\ReportCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    /**
     * Anyone may submit an anonymous crowdsourced report without an account.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::enum(ReportCategory::class)],
            'platform_source' => ['required', Rule::enum(PlatformSource::class)],
            'target_input' => ['required', 'string', 'min:4', 'max:255'],
            'payment_channel' => [
                Rule::requiredIf(fn (): bool => $this->input('category') === ReportCategory::PaymentAccount->value),
                'nullable',
                'string',
                'max:64',
            ],
            'account_holder_name' => ['nullable', 'string', 'max:120'],
            'modus_classification' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:15', 'max:2000'],
            'documents' => ['required_without:evidence', 'array', 'min:1', 'max:5'],
            'documents.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx', 'max:10240'],
            'document_categories' => ['nullable', 'array'],
            'document_categories.*' => ['nullable', Rule::enum(DocumentType::class)],
            'document_types' => ['nullable', 'array'],
            'document_types.*' => ['nullable', Rule::enum(DocumentType::class)],
            'document_titles' => ['nullable', 'array'],
            'document_titles.*' => ['nullable', 'string', 'max:150'],
            'evidence' => ['required_without:documents', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx', 'max:10240'],
            'reporter_contact' => ['nullable', 'string', 'max:160'],
            'confirm_truthful' => ['accepted'],
        ];
    }

    /**
     * Custom Indonesian validation messages for clear public UX.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.required' => 'Pilih kategori target yang ingin dilaporkan.',
            'platform_source.required' => 'Pilih sumber platform tempat temuan berasal.',
            'target_input.required' => 'Masukkan URL situs, nomor rekening/e-wallet, atau nama akun target.',
            'target_input.min' => 'Target laporan terlalu pendek (minimal 4 karakter).',
            'payment_channel.required' => 'Pilih nama bank atau penyedia e-wallet untuk kategori Rekening / E-Wallet.',
            'description.required' => 'Tuliskan kronologi singkat temuan agar verifikator dapat memproses laporan.',
            'description.min' => 'Kronologi singkat minimal 15 karakter agar bukti dapat divalidasi.',
            'documents.required_without' => 'Unggah minimal satu dokumen atau tangkapan layar bukti (JPG/PNG/PDF/DOC).',
            'documents.max' => 'Maksimal 5 dokumen pendukung dapat diunggah dalam satu pengiriman.',
            'documents.*.mimes' => 'Format berkas harus berupa JPG, PNG, WEBP, PDF, DOC, atau DOCX.',
            'documents.*.max' => 'Ukuran setiap berkas maksimal 10 MB.',
            'evidence.required_without' => 'Unggah minimal satu berkas bukti pendukung.',
            'evidence.mimes' => 'Format berkas harus berupa JPG, PNG, WEBP, PDF, DOC, atau DOCX.',
            'evidence.max' => 'Ukuran berkas bukti maksimal 10 MB.',
            'confirm_truthful.accepted' => 'Centang pernyataan kebenaran laporan sebelum mengirimkan berkas.',
        ];
    }
}
