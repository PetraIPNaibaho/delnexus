<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'agency', 'badge_number'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * Determine whether the user holds any authorized verifier or agency role.
     */
    public function hasAuthorityAccess(): bool
    {
        return $this->role instanceof UserRole;
    }

    /**
     * Determine whether the user belongs to an authority agency (Komdigi, Polri, PPATK)
     * permitted to decrypt optional encrypted whistleblower contacts.
     */
    public function isAuthorityOfficer(): bool
    {
        return $this->role?->isAuthorityAgency() ?? false;
    }

    /**
     * Get formatted actor badge label for public audit logs.
     */
    public function officerLabel(): string
    {
        $badge = $this->badge_number ? " #{$this->badge_number}" : '';
        $agency = $this->agency ? " ({$this->agency})" : '';

        return "{$this->name}{$badge}{$agency}";
    }

    /**
     * Reports verified by this officer.
     *
     * @return HasMany<Report, $this>
     */
    public function verifiedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'verified_by');
    }
}
