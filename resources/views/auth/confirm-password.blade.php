<x-layouts.app :title="__('Confirm password')">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12">
        <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold">{{ __('Confirm your password') }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('For your security, please confirm your password before continuing.') }}</p>

            @if (Laravel\Fortify\Features::canManagePasskeys())
                <div class="mt-6 space-y-3">
                    <button
                        type="button"
                        data-passkey-verify
                        data-options="{{ route('passkey.confirm-options') }}"
                        data-submit="{{ route('passkey.confirm') }}"
                        class="w-full rounded-lg border border-border px-4 py-2.5 text-sm font-medium hover:bg-muted"
                    >{{ __('Confirm with a passkey') }}</button>
                    <p data-passkey-error class="hidden text-sm text-destructive" role="alert"></p>
                </div>
            @endif

            <form method="POST" action="{{ route('password.confirm.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-medium" for="password">{{ __('Password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" autofocus class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('password') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <flux:button type="submit" class="w-full">{{ __('Confirm password') }}</flux:button>
            </form>
        </section>
    </main>
</x-layouts.app>
