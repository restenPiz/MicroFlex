<x-layouts.app :title="__('Verify email')">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12">
        <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold">{{ __('Verify your email address') }}</h1>
            <p class="mt-3 text-sm text-muted-foreground">{{ __('Before continuing, please verify your email address using the link we sent you.') }}</p>

            @if ($status === 'verification-link-sent')
                <p class="mt-4 rounded-lg bg-muted p-3 text-sm">{{ __('A new verification link has been sent to the email address you provided during registration.') }}</p>
            @endif

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <flux:button type="submit">{{ __('Resend verification email') }}</flux:button>
                </form>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:button type="submit" variant="ghost">{{ __('Log out') }}</flux:button>
                </form>
            </div>
        </section>
    </main>
</x-layouts.app>
