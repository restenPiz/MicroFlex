<main class="mx-auto max-w-4xl px-6 py-10">
    <header class="mb-8">
        <a href="{{ route('dashboard') }}" class="text-sm text-muted-foreground hover:text-foreground">{{ __('Back to dashboard') }}</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight">{{ __('Security settings') }}</h1>
        <p class="mt-2 text-sm text-muted-foreground">{{ __('Manage your password and account security.') }}</p>
    </header>

    @if (session('status') === 'password-updated')
        <p class="mb-6 rounded-lg bg-muted p-3 text-sm">{{ __('Password updated.') }}</p>
    @endif

        <section class="rounded-xl border border-border bg-card p-6 shadow-sm">
            <h2 class="text-lg font-semibold">{{ __('Update password') }}</h2>
            <form method="POST" action="{{ route('user-password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="text-sm font-medium" for="current_password">{{ __('Current password') }}</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="mt-1 w-full max-w-xl rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('current_password') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium" for="password">{{ __('New password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" aria-describedby="password-rules" class="mt-1 w-full max-w-xl rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    <p id="password-rules" class="mt-1 text-xs text-muted-foreground">{{ $passwordRules }}</p>
                    @error('password') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium" for="password_confirmation">{{ __('Confirm new password') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-1 w-full max-w-xl rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <flux:button type="submit">{{ __('Save password') }}</flux:button>
            </form>
        </section>

        @if ($canManageTwoFactor)
            <section
                class="mt-8 rounded-xl border border-border bg-card p-6 shadow-sm"
                data-two-factor
                data-enabled="{{ $twoFactorEnabled ? 'true' : 'false' }}"
                data-requires-confirmation="{{ $requiresConfirmation ? 'true' : 'false' }}"
                data-enable-url="{{ route('two-factor.enable') }}"
                data-disable-url="{{ route('two-factor.disable') }}"
                data-qr-url="{{ route('two-factor.qr-code') }}"
                data-secret-url="{{ route('two-factor.secret-key') }}"
                data-confirm-url="{{ route('two-factor.confirm') }}"
                data-recovery-url="{{ route('two-factor.recovery-codes') }}"
                data-regenerate-url="{{ route('two-factor.regenerate-recovery-codes') }}"
            >
                <h2 class="text-lg font-semibold">{{ __('Two-factor authentication') }}</h2>
                <p class="mt-2 text-sm text-muted-foreground">{{ __('Add an extra layer of security using an authenticator app.') }}</p>
                <p data-two-factor-error class="mt-3 hidden text-sm text-destructive" role="alert"></p>

                <div class="mt-5" data-two-factor-controls>
                    @if ($twoFactorEnabled)
                        <flux:button type="button" variant="danger" data-two-factor-disable>{{ __('Disable two-factor authentication') }}</flux:button>
                    @else
                        <flux:button type="button" data-two-factor-enable>{{ __('Enable two-factor authentication') }}</flux:button>
                    @endif
                </div>

                <div class="mt-5 hidden space-y-4" data-two-factor-setup>
                    <p class="text-sm">{{ __('Scan this QR code or enter the setup key in your authenticator app.') }}</p>
                    <div class="w-56 rounded-lg bg-white p-3" data-two-factor-qr aria-label="{{ __('Authenticator QR code') }}"></div>
                    <div>
                        <p class="text-sm font-medium">{{ __('Setup key') }}</p>
                        <code class="mt-1 block break-all rounded bg-muted p-3 text-sm" data-two-factor-secret></code>
                    </div>
                    <form class="space-y-3" data-two-factor-confirm>
                        <div>
                            <label class="text-sm font-medium" for="two-factor-code">{{ __('Authentication code') }}</label>
                            <input id="two-factor-code" name="code" inputmode="numeric" autocomplete="one-time-code" required class="mt-1 w-full max-w-sm rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                        </div>
                        <flux:button type="submit">{{ __('Confirm setup') }}</flux:button>
                    </form>
                </div>

                @if ($twoFactorEnabled)
                    <div class="mt-6 border-t border-border pt-5">
                        <h3 class="font-medium">{{ __('Recovery codes') }}</h3>
                        <p class="mt-1 text-sm text-muted-foreground">{{ __('Store these codes safely. Each code can be used once if you lose access to your authenticator.') }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <flux:button type="button" variant="ghost" data-recovery-load>{{ __('View recovery codes') }}</flux:button>
                            <flux:button type="button" variant="ghost" data-recovery-regenerate>{{ __('Regenerate codes') }}</flux:button>
                        </div>
                        <pre class="mt-3 hidden whitespace-pre-wrap rounded-lg bg-muted p-4 font-mono text-sm" data-recovery-codes></pre>
                    </div>
                @endif
            </section>
        @endif

        @if ($canManagePasskeys)
            <section class="mt-8 rounded-xl border border-border bg-card p-6 shadow-sm">
                <h2 class="text-lg font-semibold">{{ __('Passkeys') }}</h2>
                <p class="mt-2 text-sm text-muted-foreground">{{ __('Manage passkeys for passwordless sign-in.') }}</p>

                @if (count($passkeys))
                    <ul class="mt-5 divide-y divide-border rounded-lg border border-border">
                        @foreach ($passkeys as $passkey)
                            <li class="flex flex-wrap items-center justify-between gap-3 p-4">
                                <div>
                                    <p class="font-medium">{{ $passkey['name'] }}</p>
                                    <p class="mt-1 text-sm text-muted-foreground">
                                        {{ __('Added :date', ['date' => $passkey['created_at_diff']]) }}
                                        @if ($passkey['last_used_at_diff'])
                                            · {{ __('Last used :date', ['date' => $passkey['last_used_at_diff']]) }}
                                        @endif
                                    </p>
                                </div>
                                <form method="POST" action="{{ route('passkey.destroy', $passkey['id']) }}" onsubmit="return confirm('Remove this passkey?')">
                                    @csrf
                                    @method('DELETE')
                                    <flux:button type="submit" variant="danger">{{ __('Remove') }}</flux:button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-5 rounded-lg border border-dashed border-border p-6 text-center text-sm text-muted-foreground">{{ __('No passkeys yet. Add one to sign in without a password.') }}</p>
                @endif

                <form class="mt-5 flex flex-wrap items-end gap-3" data-passkey-register>
                    <div class="min-w-52 flex-1">
                        <label class="text-sm font-medium" for="passkey-name">{{ __('Passkey name') }}</label>
                        <input id="passkey-name" name="name" required maxlength="255" placeholder="{{ __('e.g. Work laptop') }}" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                    <flux:button type="submit">{{ __('Add passkey') }}</flux:button>
                </form>
                <p data-passkey-error class="mt-3 hidden text-sm text-destructive" role="alert"></p>
                <p data-passkey-unsupported class="mt-3 hidden text-sm text-muted-foreground">{{ __('Passkeys are not supported in this browser.') }}</p>
            </section>
        @endif
</main>
