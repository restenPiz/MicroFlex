<?php

namespace App\Livewire\Settings;

use App\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Features;
use Livewire\Component;

class Security extends Component
{
    public bool $canManageTwoFactor = false;

    public bool $canManagePasskeys = false;

    /** @var array<int, array{id: int, name: string, authenticator: string|null, created_at_diff: string, last_used_at_diff: string|null}> */
    public array $passkeys = [];

    public string $passwordRules;

    public bool $twoFactorEnabled = false;

    public bool $requiresConfirmation = false;

    public function mount(TwoFactorAuthenticationRequest $request): void
    {
        $user = $request->user();
        $this->canManageTwoFactor = Features::canManageTwoFactorAuthentication();
        $this->canManagePasskeys = Features::canManagePasskeys();
        $this->passwordRules = Password::defaults()->toPasswordRulesString();

        if ($this->canManagePasskeys) {
            $this->passkeys = $user->passkeys()
                ->select(['id', 'name', 'credential', 'created_at', 'last_used_at'])
                ->latest()
                ->get()
                ->map(fn ($passkey) => [
                    'id' => $passkey->id,
                    'name' => $passkey->name,
                    'authenticator' => $passkey->authenticator,
                    'created_at_diff' => $passkey->created_at->diffForHumans(),
                    'last_used_at_diff' => $passkey->last_used_at?->diffForHumans(),
                ])
                ->values()
                ->all();
        }

        if ($this->canManageTwoFactor) {
            $request->ensureStateIsValid();

            $this->twoFactorEnabled = $user->hasEnabledTwoFactorAuthentication();
            $this->requiresConfirmation = Features::optionEnabled(
                Features::twoFactorAuthentication(),
                'confirm',
            );
        }
    }

    public function render(): View
    {
        return view('settings.security')
            ->layout('layouts.app', ['title' => __('Security settings')]);
    }
}
