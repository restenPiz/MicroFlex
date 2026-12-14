<main class="mx-auto flex min-h-screen max-w-5xl flex-col px-6 py-8">
    <header class="flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-lg font-semibold">{{ config('app.name') }}</a>
        <nav class="flex items-center gap-3">
            @auth
                <flux:button href="{{ route('dashboard') }}">{{ __('Dashboard') }}</flux:button>
            @else
                <flux:button href="{{ route('login') }}" variant="ghost">{{ __('Log in') }}</flux:button>
                @if (Route::has('register'))
                    <flux:button href="{{ route('register') }}">{{ __('Create account') }}</flux:button>
                @endif
            @endauth
        </nav>
    </header>

    <section class="flex flex-1 flex-col items-center justify-center py-20 text-center">
        <p class="mb-3 text-sm font-medium uppercase tracking-[0.2em] text-muted-foreground">{{ config('app.name') }}</p>
        <h1 class="max-w-3xl text-4xl font-semibold tracking-tight sm:text-6xl">{{ __('Build and manage your work in one place.') }}</h1>
        <p class="mt-6 max-w-xl text-lg text-muted-foreground">{{ __('A secure workspace for your team and the tools you use every day.') }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @auth
                <flux:button href="{{ route('dashboard') }}">{{ __('Go to dashboard') }}</flux:button>
            @else
                <flux:button href="{{ route('register') }}">{{ __('Get started') }}</flux:button>
                <flux:button href="{{ route('login') }}" variant="ghost">{{ __('Sign in') }}</flux:button>
            @endauth
        </div>
    </section>
</main>
