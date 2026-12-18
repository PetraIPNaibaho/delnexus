<?php

namespace App\Http\Requests;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Report;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportStatusRequest extends FormRequest
{
    /**
     * Strictly authorize only officers whose RBAC role has jurisdiction over the target report.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null || ! $user->hasAuthorityAccess()) {
            return false;
        }

        $report = $this->route('report');

        if ($report instanceof Report) {
            return $user->role->canHandleReport($report);
        }

        return true;
    }

    /**
     * Get the validation rules that apply to the request, strictly scoped to the acting role's allowed statuses.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $role = $this->user()?->role ?? UserRole::Verifier;
        $allowedStatusValues = array_map(
            fn (ReportStatus $status): string => $status->value,
            $role->allowedStatuses(),
        );

        return [
            'status' => ['required', Rule::enum(ReportStatus::class), Rule::in($allowedStatusValues)],
            'target_authority' => $role->canAssignAuthority()
                ? ['required', 'string', 'max:64']
                : ['nullable', 'string', 'max:64'],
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
            'status.in' => 'Peran instansi Anda tidak berwenang menetapkan status tersebut.',
            'target_authority.required' => 'Pilih instansi otoritas tujuan disposisi.',
            'official_resolution_note.required' => 'Catatan resmi tindak lanjut wajib diisi demi transparansi publik (SDG 16).',
            'official_resolution_note.min' => 'Catatan resmi minimal 10 karakter.',
        ];
    }
}
