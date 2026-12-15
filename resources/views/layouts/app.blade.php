<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') === 'dark'])>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' · ' . config('app.name', 'MicroFlex') : config('app.name', 'MicroFlex') }}
    </title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    @livewireStyles
</head>

<body class="min-h-dvh bg-zinc-50 font-sans text-zinc-950 antialiased dark:bg-zinc-950 dark:text-zinc-50">
    @auth
        <div class="flex min-h-dvh">
            <flux:sidebar sticky collapsible="mobile"
                class="shrink-0 border-e border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-950 lg:w-[260px]">
                <flux:sidebar.header class="px-3 py-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-1">
                        <span
                            class="flex size-10 items-center justify-center rounded-xl bg-teal-700 text-sm font-bold tracking-tight text-white">MF</span>
                        <span>
                            <span
                                class="block text-base font-semibold tracking-tight text-zinc-950 dark:text-white">MicroFlex</span>
                            <span
                                class="block text-xs text-zinc-500 dark:text-zinc-400">{{ __('Credit operations') }}</span>
                        </span>
                    </a>
                </flux:sidebar.header>

                <div class="px-3 pt-2">
                    <div
                        class="rounded-xl border border-teal-100 bg-teal-50/80 px-3 py-2.5 dark:border-teal-900 dark:bg-teal-950/40">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-teal-800 dark:text-teal-300">
                            {{ __('Workspace') }}
                        </p>
                        <p class="mt-1 truncate text-sm font-medium text-zinc-900 dark:text-zinc-100">
                            {{ config('app.name', 'MicroFlex') }}
                        </p>
                    </div>
                </div>

                <flux:sidebar.nav class="px-2 pt-3">
                    <flux:sidebar.group heading="{{ __('Overview') }}" class="grid">
                        <flux:sidebar.item href="{{ route('dashboard') }}" icon="squares-2x2"
                            :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>

                    <flux:sidebar.group heading="{{ __('People') }}" class="grid">
                        <flux:sidebar.item href="{{ route('clients.index') }}" icon="users"
                            :current="request()->routeIs('clients.*')" wire:navigate>{{ __('Clients') }}</flux:sidebar.item>
                        <flux:sidebar.item href="{{ route('employees.index') }}" icon="user-group"
                            :current="request()->routeIs('employees.*')" wire:navigate>{{ __('Employees') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>

                    <flux:sidebar.group heading="{{ __('Credit operations') }}" class="grid">
                        <flux:sidebar.item href="{{ route('loans.index') }}" icon="document-text"
                            :current="request()->routeIs('loans.*')" wire:navigate>{{ __('Loans') }}</flux:sidebar.item>
                        <flux:sidebar.item href="{{ route('installments.index') }}" icon="calendar-days"
                            :current="request()->routeIs('installments.*')" wire:navigate>
                            {{ __('Installments & due dates') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item href="{{ route('payments.index') }}" icon="banknotes"
                            :current="request()->routeIs('payments.*')" wire:navigate>{{ __('Payments') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>

                    <flux:sidebar.group heading="{{ __('Insights') }}" class="grid">
                        <flux:sidebar.item href="{{ route('finance.index') }}" icon="chart-pie"
                            :current="request()->routeIs('finance.*')" wire:navigate>{{ __('Financial management') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item href="{{ route('reports.index') }}" icon="chart-bar"
                            :current="request()->routeIs('reports.*')" wire:navigate>{{ __('Reports') }}</flux:sidebar.item>
                    </flux:sidebar.group>
                </flux:sidebar.nav>

                <flux:spacer />

                <div class="mx-3 mb-2 rounded-xl bg-zinc-50 p-3 dark:bg-zinc-900">
                    <div class="flex items-center gap-2">
                        <span
                            class="flex size-8 shrink-0 items-center justify-center rounded-full bg-teal-100 text-xs font-semibold text-teal-800 dark:bg-teal-900 dark:text-teal-200">{{ str($userName = auth()->user()->name)->substr(0, 1)->upper() }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">{{ $userName }}</p>
                            <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="rounded-lg p-2 text-zinc-500 transition hover:bg-white hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-white"
                                aria-label="{{ __('Log out') }}">
                                <flux:icon.arrow-right-start-on-rectangle class="size-4" />
                            </button>
                        </form>
                    </div>
                </div>
            </flux:sidebar>

            <div class="flex min-w-0 flex-1 flex-col">
                <flux:header
                    class="sticky top-0 z-10 border-b border-zinc-200 bg-white/90 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/90">
                    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
                    <flux:spacer />
                    <span
                        class="hidden text-sm text-zinc-500 sm:block dark:text-zinc-400">{{ now()->format('D, M j, Y') }}</span>
                    <flux:separator vertical class="mx-2 hidden h-6 sm:block" />
                    <flux:button href="{{ route('profile.edit') }}" variant="ghost" size="sm" icon="cog-6-tooth"
                        aria-label="{{ __('Account settings') }}" />
                    <span
                        class="ml-1 flex size-9 items-center justify-center rounded-full bg-teal-100 text-sm font-semibold text-teal-800 dark:bg-teal-900 dark:text-teal-200">{{ str(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                </flux:header>

                <main class="mx-auto w-full max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        <main class="min-h-dvh">
            {{ $slot }}
        </main>
    @endauth

    @livewireScripts
    @fluxScripts
</body>

</html>