<x-layouts.app :title="__('Two-factor authentication')">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12">
        <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold">{{ __('Two-factor authentication') }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('Enter the authentication code from your authenticator app or one of your recovery codes.') }}</p>
            <form method="POST" action="{{ route('two-factor.login.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-medium" for="code">{{ __('Authentication code') }}</label>
                    <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" autofocus class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('code') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium" for="recovery_code">{{ __('Recovery code') }}</label>
                    <input id="recovery_code" name="recovery_code" type="text" autocomplete="one-time-code" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('recovery_code') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <flux:button type="submit" class="w-full">{{ __('Continue') }}</flux:button>
            </form>
        </section>
    </main>
</x-layouts.app>
