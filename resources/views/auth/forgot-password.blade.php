<x-layouts.app :title="__('Forgot password')">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12">
        <a href="{{ route('home') }}" class="mb-8 text-center text-xl font-semibold">{{ config('app.name') }}</a>
        <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold">{{ __('Forgot your password?') }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('Enter your email and we will send you a password reset link.') }}</p>

            @if ($status)
                <p class="mt-4 rounded-lg bg-muted p-3 text-sm">{{ $status }}</p>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-medium" for="email">{{ __('Email address') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('email') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <flux:button type="submit" class="w-full">{{ __('Email password reset link') }}</flux:button>
            </form>

            <p class="mt-5 text-center text-sm"><a href="{{ route('login') }}" class="text-muted-foreground underline underline-offset-4">{{ __('Back to log in') }}</a></p>
        </section>
    </main>
</x-layouts.app>
