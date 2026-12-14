<main class="mx-auto max-w-4xl px-6 py-10">
    <header class="mb-8">
        <a href="{{ route('dashboard') }}" class="text-sm text-muted-foreground hover:text-foreground">{{ __('Back to dashboard') }}</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight">{{ __('Profile settings') }}</h1>
        <p class="mt-2 text-sm text-muted-foreground">{{ __('Update your name and email address.') }}</p>
    </header>

    @if ($status === 'profile-updated')
        <p class="mb-6 rounded-lg bg-muted p-3 text-sm">{{ __('Profile updated.') }}</p>
    @endif

    <section class="rounded-xl border border-border bg-card p-6 shadow-sm">
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PATCH')
            <div>
                <label class="text-sm font-medium" for="name">{{ __('Name') }}</label>
                <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                @error('name') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="email">{{ __('Email address') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email" class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                @error('email') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
            </div>
            <flux:button type="submit">{{ __('Save changes') }}</flux:button>
        </form>

        @if ($mustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
            <div class="mt-5 text-sm">
                <p class="text-muted-foreground">{{ __('Your email address is unverified.') }}</p>
                <form method="POST" action="{{ route('verification.send') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="underline underline-offset-4">{{ __('Click here to resend the verification email.') }}</button>
                </form>
                @if ($status === 'verification-link-sent')
                    <p class="mt-2 text-sm">{{ __('A new verification link has been sent to your email address.') }}</p>
                @endif
            </div>
        @endif
    </section>

        <section class="mt-8 rounded-xl border border-destructive/40 bg-card p-6 shadow-sm">
            <h2 class="text-lg font-semibold">{{ __('Delete account') }}</h2>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('Deleting your account permanently removes your data. Enter your password to confirm.') }}</p>
            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 space-y-4">
                @csrf
                @method('DELETE')
                <div>
                    <label class="text-sm font-medium" for="delete-password">{{ __('Password') }}</label>
                    <input id="delete-password" name="password" type="password" required autocomplete="current-password" class="mt-1 w-full max-w-md rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    @error('password') <p class="mt-1 text-sm text-destructive">{{ $message }}</p> @enderror
                </div>
                <flux:button type="submit" variant="danger">{{ __('Delete account') }}</flux:button>
            </form>
        </section>
</main>
