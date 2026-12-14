<?php

namespace App\Http\Requests;

use App\Enums\DocumentType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAuthorityDocumentRequest extends FormRequest
{
    /**
     * Only authenticated verifiers and authority officers may attach official documents.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasAuthorityAccess() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'document_title' => ['required_without:document_label', 'nullable', 'string', 'min:4', 'max:150'],
            'document_label' => ['required_without:document_title', 'nullable', 'string', 'min:4', 'max:150'],
            'document_category' => ['nullable', Rule::enum(DocumentType::class)],
            'document_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx', 'max:10240'],
            'is_public' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Custom Indonesian validation messages for official document uploads.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'document_title.required_without' => 'Masukkan judul dokumen tindak lanjut (mis. Surat Rekomendasi Blokir Komdigi).',
            'document_label.required_without' => 'Masukkan judul dokumen tindak lanjut (mis. Surat Rekomendasi Blokir Komdigi).',
            'document_file.required' => 'Pilih berkas dokumen tindak lanjut untuk diunggah.',
            'document_file.mimes' => 'Format dokumen harus berupa PDF, DOC, DOCX, JPG, PNG, atau WEBP.',
            'document_file.max' => 'Ukuran dokumen maksimal 10 MB.',
        ];
    }
}
