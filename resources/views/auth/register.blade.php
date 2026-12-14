<x-layouts.app :title="__('Create account')">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12">
        <a href="{{ route('home') }}" class="mb-8 text-center text-xl font-semibold">{{ config('app.name') }}</a>
        <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold">{{ __('Create an account') }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('Enter your details to get started.') }}</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-medium" for="name">{{ __('Name') }}</label>
                    <input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('name') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium" for="email">{{ __('Email address') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('email') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium" for="password">{{ __('Password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" aria-describedby="password-rules" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    <p id="password-rules" class="mt-1 text-xs text-muted-foreground">{{ $passwordRules }}</p>
                    @error('password') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium" for="password_confirmation">{{ __('Confirm password') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <flux:button type="submit" class="w-full">{{ __('Create account') }}</flux:button>
            </form>

            <p class="mt-5 text-center text-sm text-muted-foreground">
                {{ __('Already have an account?') }}
                <a href="{{ route('login') }}" class="underline underline-offset-4">{{ __('Log in') }}</a>
            </p>
        </section>
    </main>
</x-layouts.app>
