<main class="mx-auto max-w-4xl px-6 py-10" x-data x-on:appearance-updated.window="window.Flux.applyAppearance($event.detail.appearance)">
    <header>
        <a href="{{ route('dashboard') }}" class="text-sm text-muted-foreground hover:text-foreground">{{ __('Back to dashboard') }}</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight">{{ __('Appearance') }}</h1>
        <p class="mt-2 text-sm text-muted-foreground">{{ __('Choose how MicroFlex looks on this device.') }}</p>
    </header>

    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        @foreach (['light' => __('Light'), 'dark' => __('Dark'), 'system' => __('System')] as $value => $label)
            <button
                type="button"
                wire:click="setAppearance('{{ $value }}')"
                class="rounded-xl border p-5 text-left transition hover:border-primary {{ $appearance === $value ? 'border-primary bg-muted' : 'border-border bg-card' }}"
                aria-pressed="{{ $appearance === $value ? 'true' : 'false' }}"
            >
                <span class="block font-medium">{{ $label }}</span>
                <span class="mt-1 block text-sm text-muted-foreground">
                    @if ($value === 'light')
                        {{ __('Always use the light theme.') }}
                    @elseif ($value === 'dark')
                        {{ __('Always use the dark theme.') }}
                    @else
                        {{ __('Follow your system preference.') }}
                    @endif
                </span>
            </button>
        @endforeach
    </section>
</main>
