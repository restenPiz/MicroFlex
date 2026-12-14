<main class="{{--mx-auto max-w-6xl px-6 py-10--}}mx-auto">
    {{-- <header class="flex flex-wrap items-center justify-between gap-4">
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
        <p class="mt-2 text-sm text-muted-foreground">{{ __('Manage your account, security, and appearance from the
            settings pages.') }}</p>
    </section> --}}
    <flux:header class="bg-zinc-50 dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        <flux:brand href="#" logo="https://fluxui.dev/img/demo/logo.png" name="Acme Inc."
            class="max-lg:hidden dark:hidden" />
        <flux:brand href="#" logo="https://fluxui.dev/img/demo/dark-mode-logo.png" name="MicroFlex"
            class="max-lg:hidden! hidden dark:flex" />
        <flux:navbar class="-mb-px max-lg:hidden">
            <flux:navbar.item icon="home" href="#" current>Dashboard</flux:navbar.item>
            <flux:navbar.item icon="inbox" badge="12" href="#">Clientes</flux:navbar.item>
            <flux:navbar.item icon="document-text" href="#">Funcionarios</flux:navbar.item>
            <flux:navbar.item icon="calendar" href="#">Prestacoes e Vencimento</flux:navbar.item>
            <flux:navbar.item icon="calendar" href="#">Pagamentos</flux:navbar.item>
            {{-- Divider Line --}}
            <flux:separator vertical variant="subtle" class="my-2" />
            {{-- End of divider line --}}
            <flux:dropdown class="max-lg:hidden">
                <flux:navbar.item icon:trailing="chevron-down">Emprestimo</flux:navbar.item>
                <flux:navmenu>
                    <flux:navmenu.item href="#">Marketing site</flux:navmenu.item>
                    <flux:navmenu.item href="#">Android app</flux:navmenu.item>
                    <flux:navmenu.item href="#">Brand guidelines</flux:navmenu.item>
                </flux:navmenu>
            </flux:dropdown>
            <flux:dropdown class="max-lg:hidden">
                <flux:navbar.item icon:trailing="chevron-down">Gestao Financeira</flux:navbar.item>
                <flux:navmenu>
                    <flux:navmenu.item href="#">Marketing site</flux:navmenu.item>
                    <flux:navmenu.item href="#">Android app</flux:navmenu.item>
                    <flux:navmenu.item href="#">Brand guidelines</flux:navmenu.item>
                </flux:navmenu>
            </flux:dropdown>
            <flux:dropdown class="max-lg:hidden">
                <flux:navbar.item icon:trailing="chevron-down">Relatorios</flux:navbar.item>
                <flux:navmenu>
                    <flux:navmenu.item href="#">Marketing site</flux:navmenu.item>
                    <flux:navmenu.item href="#">Android app</flux:navmenu.item>
                    <flux:navmenu.item href="#">Brand guidelines</flux:navmenu.item>
                </flux:navmenu>
            </flux:dropdown>

        </flux:navbar>
        <flux:spacer />
        <flux:navbar class="mr-4">
            {{--
            <flux:navbar.item icon="magnifying-glass" href="#" label="Search" /> --}}
            <flux:navbar.item class="max-lg:hidden" icon="cog-6-tooth" href="#" label="Settings" />
            <flux:navbar.item class="max-lg:hidden" icon="information-circle" href="#" label="Help" />
        </flux:navbar>
        <flux:dropdown position="top" align="start">
            <flux:profile avatar="https://fluxui.dev/img/demo/user.png" />
            <flux:menu>
                <flux:menu.radio.group>
                    <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                    <flux:menu.radio>Truly Delta</flux:menu.radio>
                </flux:menu.radio.group>
                <flux:menu.separator />
                <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
            </flux:menu>
        </flux:dropdown>
    </flux:header>
    <flux:sidebar sticky collapsible="mobile" class="lg:hidden bg-zinc-50 dark:bg-zinc-900">
        <flux:sidebar.header>
            <flux:sidebar.brand href="#" logo="https://fluxui.dev/img/demo/logo.png"
                logo:dark="https://fluxui.dev/img/demo/dark-mode-logo.png" name="Acme Inc." />
            <flux:sidebar.collapse
                class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        </flux:sidebar.header>
        <flux:sidebar.nav>
            <flux:sidebar.item icon="home" href="#" current>Home</flux:sidebar.item>
            <flux:sidebar.item icon="inbox" badge="12" href="#">Inbox</flux:sidebar.item>
            <flux:sidebar.item icon="document-text" href="#">Documents</flux:sidebar.item>
            <flux:sidebar.item icon="calendar" href="#">Calendar</flux:sidebar.item>
            <flux:sidebar.group expandable heading="Favorites" class="grid">
                <flux:sidebar.item href="#">Marketing site</flux:sidebar.item>
                <flux:sidebar.item href="#">Android app</flux:sidebar.item>
                <flux:sidebar.item href="#">Brand guidelines</flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>
        <flux:sidebar.spacer />
        <flux:sidebar.nav>
            <flux:sidebar.item icon="cog-6-tooth" href="#">Settings</flux:sidebar.item>
            <flux:sidebar.item icon="information-circle" href="#">Help</flux:sidebar.item>
        </flux:sidebar.nav>
    </flux:sidebar>
    <flux:main inset container class="lg:mt-0">
        <flux:heading size="xl" level="1">Good afternoon, Olivia</flux:heading>
        <flux:text class="mt-2 mb-6 text-base">Here's what's new today</flux:text>
        <flux:separator variant="subtle" />
    </flux:main>
</main>