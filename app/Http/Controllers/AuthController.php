<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the split-screen multi-role officer/authority login portal with 1-click evaluation mode.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('authority.dashboard');
        }

        return view('authority.login', [
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Authenticate or automatically provision an active authority officer account for the selected role.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'selected_role' => ['required', Rule::enum(UserRole::class)],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'selected_role.required' => 'Pilih peran instansi terlebih dahulu sebelum masuk.',
            'selected_role.enum' => 'Peran instansi yang dipilih tidak valid.',
            'email.required' => 'Alamat email dinas wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $selectedRole = UserRole::from($validated['selected_role']);
        $agency = $this->agencyNameForRole($selectedRole);

        $user = User::query()->where('email', $email)->first();

        if ($user !== null) {
            if ($user->role !== $selectedRole) {
                $user->update([
                    'role' => $selectedRole,
                    'agency' => $agency,
                    'badge_number' => $this->badgeNumberForRole($selectedRole),
                ]);
            }
        } else {
            $namePrefix = Str::before($email, '@');
            $displayName = Str::headline(str_replace(['.', '_', '-'], ' ', $namePrefix));

            $user = User::query()->create([
                'name' => $displayName !== '' ? $displayName : $selectedRole->label(),
                'email' => $email,
                'password' => Hash::make($validated['password']),
                'role' => $selectedRole,
                'agency' => $agency,
                'badge_number' => $this->badgeNumberForRole($selectedRole),
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('authority.dashboard'));
    }

    /**
     * One-click Open Evaluation sign-in for effortless multi-agency workflow inspection.
     */
    public function quickLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'selected_role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $selectedRole = UserRole::from($validated['selected_role']);
        $profile = $this->defaultOfficerProfile($selectedRole);

        $user = User::query()->firstOrCreate(
            ['email' => $profile['email']],
            [
                'name' => $profile['name'],
                'password' => Hash::make(Str::random(24)),
                'role' => $selectedRole,
                'agency' => $profile['agency'],
                'badge_number' => $profile['badge_number'],
                'email_verified_at' => now(),
            ],
        );

        if ($user->role !== $selectedRole) {
            $user->update([
                'role' => $selectedRole,
                'agency' => $profile['agency'],
                'badge_number' => $profile['badge_number'],
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('authority.dashboard')
            ->with('status_updated', "Masuk dalam Mode Evaluasi sebagai {$user->role->label()} ({$user->agency}).");
    }

    /**
     * Initiate Google or Apple SSO authentication after the user picks/confirms an account
     * inside the Account Chooser modal (uses Laravel Socialite when configured, otherwise Demo SSO).
     */
    public function socialRedirect(Request $request, string $provider): RedirectResponse
    {
        $validated = $request->validate([
            'selected_role' => ['nullable', Rule::enum(UserRole::class)],
            'social_email' => ['nullable', 'email', 'max:255'],
            'social_name' => ['nullable', 'string', 'max:120'],
            'hide_email' => ['nullable', 'boolean'],
        ], [
            'social_email.email' => 'Format alamat email akun tidak valid.',
        ]);

        $selectedRole = UserRole::tryFrom((string) ($validated['selected_role'] ?? 'verifier'))
            ?? UserRole::Verifier;

        $request->session()->put('social_selected_role', $selectedRole->value);

        if (filled($validated['social_email'] ?? null)) {
            $request->session()->put('social_chosen_email', mb_strtolower(trim((string) $validated['social_email'])));
        } else {
            $request->session()->forget('social_chosen_email');
        }

        if (filled($validated['social_name'] ?? null)) {
            $request->session()->put('social_chosen_name', trim((string) $validated['social_name']));
        } else {
            $request->session()->forget('social_chosen_name');
        }

        $request->session()->put('social_hide_email', (bool) ($validated['hide_email'] ?? false));

        $clientId = config("services.{$provider}.client_id");
        if (filled($clientId) && class_exists(\Laravel\Socialite\Facades\Socialite::class)) {
            return \Laravel\Socialite\Facades\Socialite::driver($provider)->redirect();
        }

        return redirect()->route('login.social.callback', [
            'provider' => $provider,
            'selected_role' => $selectedRole->value,
        ]);
    }

    /**
     * Handle Google or Apple SSO callback (supports real Socialite payload or Account Chooser Demo SSO).
     */
    public function socialCallback(Request $request, string $provider): RedirectResponse
    {
        $roleValue = (string) ($request->query('selected_role')
            ?: $request->session()->pull('social_selected_role', 'verifier'));
        $selectedRole = UserRole::tryFrom($roleValue) ?? UserRole::Verifier;
        $providerLabel = $provider === 'apple' ? 'Apple' : 'Google';
        $profile = $this->defaultOfficerProfile($selectedRole);

        $chosenEmail = $request->session()->pull('social_chosen_email');
        $chosenName = $request->session()->pull('social_chosen_name');
        $hideEmail = (bool) $request->session()->pull('social_hide_email', false);

        $email = is_string($chosenEmail) && $chosenEmail !== '' ? $chosenEmail : $profile['email'];
        $name = is_string($chosenName) && $chosenName !== '' ? $chosenName : null;

        if ($provider === 'apple' && $hideEmail) {
            $relayHash = substr(hash('sha256', $email.'-'.$selectedRole->value), 0, 10);
            $email = "jagaruang.{$relayHash}@privaterelay.appleid.com";
        }

        $clientId = config("services.{$provider}.client_id");
        if (
            filled($clientId)
            && $request->has('code')
            && class_exists(\Laravel\Socialite\Facades\Socialite::class)
        ) {
            $socialUser = \Laravel\Socialite\Facades\Socialite::driver($provider)->user();
            $email = mb_strtolower(trim((string) ($socialUser->getEmail() ?: $email)));
            $name = trim((string) ($socialUser->getName() ?: ($name ?? $profile['name'])));
        }

        if ($name === null) {
            $name = $email === $profile['email']
                ? $profile['name']
                : (Str::headline(str_replace(['.', '_', '-'], ' ', Str::before($email, '@'))) ?: $selectedRole->label());
        }

        $user = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make(Str::random(24)),
                'role' => $selectedRole,
                'agency' => $profile['agency'],
                'badge_number' => $profile['badge_number'],
                'email_verified_at' => now(),
            ],
        );

        if ($user->role !== $selectedRole) {
            $user->update([
                'role' => $selectedRole,
                'agency' => $profile['agency'],
                'badge_number' => $profile['badge_number'],
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('authority.dashboard')
            ->with('status_updated', "Masuk melalui SSO {$providerLabel} ({$email}) sebagai {$user->role->label()}.");
    }

    /**
     * Seamlessly switch the active officer's agency role directly from the authority dashboard.
     */
    public function switchRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'selected_role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $selectedRole = UserRole::from($validated['selected_role']);
        $user = $request->user();

        if ($user !== null && $user->role !== $selectedRole) {
            $user->update([
                'role' => $selectedRole,
                'agency' => $this->agencyNameForRole($selectedRole),
                'badge_number' => $this->badgeNumberForRole($selectedRole),
            ]);
        }

        return redirect()
            ->route('authority.dashboard')
            ->with('status_updated', "Ruang kerja dialihkan ke {$selectedRole->label()}.");
    }

    /**
     * Log the officer out of the authority dashboard.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Map an operational UserRole to its official agency display label.
     */
    private function agencyNameForRole(UserRole $role): string
    {
        return match ($role) {
            UserRole::Verifier => 'Tim Verifikasi Intelijen',
            UserRole::Komdigi => 'Ditjen Aptika Komdigi RI',
            UserRole::Polri => 'Dittipidsiber Bareskrim Polri',
            UserRole::Ppatk => 'Analisis Transaksi Keuangan PPATK',
        };
    }

    /**
     * Canonical officer profile per role used by One-Click Open Evaluation Mode.
     *
     * @return array{email: string, name: string, agency: string, badge_number: string}
     */
    private function defaultOfficerProfile(UserRole $role): array
    {
        return match ($role) {
            UserRole::Verifier => [
                'email' => 'verifikator@jagaruang.id',
                'name' => 'Raka Pratama',
                'agency' => 'Tim Verifikasi Intelijen JagaRuang',
                'badge_number' => 'VR-014',
            ],
            UserRole::Komdigi => [
                'email' => 'komdigi@jagaruang.id',
                'name' => 'Dinda Kusuma, S.Kom.',
                'agency' => 'Ditjen Aptika Komdigi RI',
                'badge_number' => 'KDG-208',
            ],
            UserRole::Polri => [
                'email' => 'siber@jagaruang.id',
                'name' => 'AKP Bagus Wijaya',
                'agency' => 'Dittipidsiber Bareskrim Polri',
                'badge_number' => 'POL-419',
            ],
            UserRole::Ppatk => [
                'email' => 'ppatk@jagaruang.id',
                'name' => 'Budi Santoso, M.Ak.',
                'agency' => 'Analisis Transaksi Keuangan PPATK',
                'badge_number' => 'PPK-305',
            ],
        };
    }

    /**
     * Generate a clean agency-prefixed officer badge number.
     */
    private function badgeNumberForRole(UserRole $role): string
    {
        $prefix = match ($role) {
            UserRole::Verifier => 'VR',
            UserRole::Komdigi => 'KDG',
            UserRole::Polri => 'POL',
            UserRole::Ppatk => 'PPK',
        };

        return $prefix.'-'.str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
    }
}
