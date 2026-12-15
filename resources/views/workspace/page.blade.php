<div class="space-y-7">
    @php
        $statusClasses = [
            'green' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/15 dark:bg-emerald-950/50 dark:text-emerald-300 dark:ring-emerald-400/20',
            'blue' => 'bg-blue-50 text-blue-700 ring-blue-600/15 dark:bg-blue-950/50 dark:text-blue-300 dark:ring-blue-400/20',
            'amber' => 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-950/50 dark:text-amber-300 dark:ring-amber-400/20',
            'rose' => 'bg-rose-50 text-rose-700 ring-rose-600/15 dark:bg-rose-950/50 dark:text-rose-300 dark:ring-rose-400/20',
            'violet' => 'bg-violet-50 text-violet-700 ring-violet-600/15 dark:bg-violet-950/50 dark:text-violet-300 dark:ring-violet-400/20',
            'teal' => 'bg-teal-50 text-teal-700 ring-teal-600/15 dark:bg-teal-950/50 dark:text-teal-300 dark:ring-teal-400/20',
        ];
        $metricIcons = ['clients' => 'users', 'employees' => 'user-group', 'installments' => 'calendar-days', 'payments' => 'banknotes', 'loans' => 'document-text', 'finance' => 'chart-pie', 'reports' => 'chart-bar'];
        $metricAccents = ['teal', 'blue', 'violet', 'amber'];
    @endphp

    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-medium text-teal-700 dark:text-teal-300">{{ $page['eyebrow'] }}</p>
                <flux:badge color="amber" size="sm">{{ __('Sample data') }}</flux:badge>
            </div>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-zinc-950 dark:text-white">{{ $page['title'] }}</h1>
            <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">{{ $page['description'] }}</p>
        </div>
        <flux:button type="button" disabled icon="plus" title="{{ __('Actions will be enabled when records are connected.') }}">{{ $page['action'] }}</flux:button>
    </header>

    @if ($section === 'installments')
        <section class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-950/[0.02] dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold">{{ __('Collection calendar') }}</h2>
                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('A sample week at a glance') }}</p>
                </div>
                <span class="text-sm font-medium">{{ now()->format('F Y') }}</span>
            </div>
            <div class="mt-4 grid grid-cols-7 gap-2">
                @foreach ([32, 18, 24, 12, 27, 8, 4] as $index => $dueCount)
                    @php($calendarDate = now()->startOfWeek()->addDays($index))
                    <div @class(['rounded-lg border p-2.5 text-center sm:p-3', 'border-teal-200 bg-teal-50 dark:border-teal-800 dark:bg-teal-950/40' => $calendarDate->isToday(), 'border-zinc-100 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/50' => ! $calendarDate->isToday()])>
                        <p class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">{{ $calendarDate->format('D') }}</p>
                        <p class="mt-1 text-lg font-semibold">{{ $calendarDate->format('j') }}</p>
                        <p class="mt-1 hidden text-[11px] text-zinc-500 sm:block dark:text-zinc-400">{{ $dueCount }} {{ __('due') }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="grid gap-4 sm:grid-cols-2 {{ count($page['metrics']) > 3 ? 'xl:grid-cols-4' : 'xl:grid-cols-3' }}">
        @foreach ($page['metrics'] as $index => $metric)
            @php($accent = $metricAccents[$index % count($metricAccents)])
            <article class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-950/[0.02] dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $metric['label'] }}</p>
                    <span @class(['flex size-9 items-center justify-center rounded-lg', $statusClasses[$accent]])><flux:icon :name="$metricIcons[$section]" class="size-4" /></span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight tabular-nums">{{ $metric['value'] }}</p>
                <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">{{ $metric['change'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm shadow-zinc-950/[0.02] dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex flex-col gap-4 border-b border-zinc-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-zinc-800">
            <div>
                <h2 class="font-semibold">{{ $section === 'installments' ? __('Upcoming & overdue') : __('Latest records') }}</h2>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $page['note'] }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <label class="relative block min-w-56">
                    <span class="sr-only">{{ __('Search records') }}</span>
                    <flux:icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 z-10 size-4 -translate-y-1/2 text-zinc-400" />
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('Search :section…', ['section' => str($page['title'])->lower()]) }}" class="w-full rounded-lg border border-zinc-200 bg-white py-2 pl-9 pr-3 text-sm outline-none transition placeholder:text-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/15 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white">
                </label>
                <flux:button variant="ghost" size="sm" icon="funnel" disabled title="{{ __('Filters will be available when live records are connected.') }}">{{ __('Filter') }}</flux:button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[740px] text-left text-sm">
                <thead class="bg-zinc-50 text-xs font-medium uppercase tracking-wide text-zinc-500 dark:bg-zinc-800/60 dark:text-zinc-400">
                    <tr>
                        @foreach ($page['columns'] as $column)
                            <th scope="col" class="px-5 py-3 first:pl-6 last:pr-6">{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($page['rows'] as $row)
                        <tr class="transition hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40">
                            <td class="px-5 py-4 pl-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-teal-50 text-xs font-semibold text-teal-800 dark:bg-teal-950 dark:text-teal-200">{{ str($row['primary'])->substr(0, 2)->upper() }}</span>
                                    <span class="min-w-0">
                                        <span class="block truncate font-medium text-zinc-900 dark:text-zinc-100">{{ $row['primary'] }}</span>
                                        <span class="mt-0.5 block truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $row['secondary'] }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="font-medium tabular-nums text-zinc-800 dark:text-zinc-200">{{ $row['amount'] }}</span>
                                <span class="mt-0.5 block text-xs text-zinc-500 dark:text-zinc-400">{{ $row['meta'] }}</span>
                            </td>
                            <td class="px-5 py-4 text-zinc-600 dark:text-zinc-300">{{ $row['date'] }}</td>
                            <td class="px-5 py-4 pr-6">
                                <span @class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset', $statusClasses[$row['tone']]])>{{ $row['status'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($page['columns']) }}" class="px-6 py-14 text-center">
                                <span class="mx-auto flex size-11 items-center justify-center rounded-full bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400"><flux:icon name="magnifying-glass" class="size-5" /></span>
                                <p class="mt-3 font-medium">{{ __('No matching records') }}</p>
                                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Try a different search term.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-100 px-5 py-3 text-xs text-zinc-500 sm:px-6 dark:border-zinc-800 dark:text-zinc-400">
            <span>{{ __('Showing :count sample records', ['count' => count($page['rows'])]) }}</span>
            <span>{{ __('Pagination will be connected when live records are added.') }}</span>
        </footer>
    </section>
</div>
