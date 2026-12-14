<?php

namespace App\Http\Requests;

use App\Enums\ReportStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportStatusRequest extends FormRequest
{
    /**
     * Only authenticated verifiers or authority officers can update report status.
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
            'status' => ['required', Rule::enum(ReportStatus::class)],
            'target_authority' => ['required', 'string', 'max:64'],
            'modus_classification' => ['nullable', 'string', 'max:100'],
            'official_resolution_note' => ['required', 'string', 'min:10', 'max:1500'],
        ];
    }

    /**
     * Custom Indonesian validation messages for officers.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Pilih status tindak lanjut laporan.',
            'target_authority.required' => 'Pilih instansi otoritas tujuan.',
            'official_resolution_note.required' => 'Catatan resmi tindak lanjut wajib diisi demi transparansi publik (SDG 16).',
            'official_resolution_note.min' => 'Catatan resmi minimal 10 karakter.',
        ];
    }
}
