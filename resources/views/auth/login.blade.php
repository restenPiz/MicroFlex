<x-layouts.app :title="__('Log in')">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12">
        <a href="{{ route('home') }}" class="mb-8 text-center text-xl font-semibold">{{ config('app.name') }}</a>
        <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold">{{ __('Log in to your account') }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('Enter your details below to continue.') }}</p>

            @if ($status)
                <p class="mt-4 rounded-lg bg-muted p-3 text-sm">{{ $status }}</p>
            @endif

            <div class="mt-6 space-y-4">
                <button type="button" data-passkey-verify class="w-full rounded-lg border border-border px-4 py-2.5 text-sm font-medium hover:bg-muted">
                    {{ __('Sign in with a passkey') }}
                </button>
                <p data-passkey-error class="hidden text-sm text-destructive" role="alert"></p>
            </div>

            <div class="my-6 flex items-center gap-3 text-xs text-muted-foreground">
                <span class="h-px flex-1 bg-border"></span>{{ __('or continue with email') }}<span class="h-px flex-1 bg-border"></span>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-medium" for="email">{{ __('Email address') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username webauthn" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('email') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium" for="password">{{ __('Password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('password') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" value="1" class="rounded border-input">
                    {{ __('Remember me') }}
                </label>
                <flux:button type="submit" class="w-full">{{ __('Log in') }}</flux:button>
            </form>

            <div class="mt-5 flex flex-wrap justify-between gap-3 text-sm">
                @if ($canResetPassword)
                    <a href="{{ route('password.request') }}" class="text-muted-foreground underline-offset-4 hover:underline">{{ __('Forgot password?') }}</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="text-muted-foreground underline-offset-4 hover:underline">{{ __('Create an account') }}</a>
                @endif
            </div>
        </section>
    </main>
</x-layouts.app>
