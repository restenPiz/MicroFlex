<main class="mx-auto max-w-6xl px-6 py-10">
    <header class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm text-muted-foreground">{{ __('Welcome back') }}</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight">{{ auth()->user()->name }}</h1>
        </div>
        <nav class="flex flex-wrap items-center gap-2">
            <flux:button href="{{ route('profile.edit') }}" variant="ghost">{{ __('Profile') }}</flux:button>
            <flux:button href="{{ route('security.edit') }}" variant="ghost">{{ __('Security') }}</flux:button>
            <flux:button href="{{ route('appearance.edit') }}" variant="ghost">{{ __('Appearance') }}</flux:button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button type="submit" variant="ghost">{{ __('Log out') }}</flux:button>
            </form>
        </nav>
    </header>

    <section class="mt-10 rounded-xl border border-border bg-card p-6 shadow-sm">
        <h2 class="text-lg font-medium">{{ __('Your workspace is ready') }}</h2>
        <p class="mt-2 text-sm text-muted-foreground">{{ __('Manage your account, security, and appearance from the settings pages.') }}</p>
    </section>
</main>
