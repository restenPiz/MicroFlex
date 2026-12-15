@php
    $metricAccentClasses = [
        'teal' => 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300',
        'blue' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300',
        'violet' => 'bg-violet-50 text-violet-700 dark:bg-violet-950/60 dark:text-violet-300',
        'amber' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
    ];
@endphp
<div class="space-y-7">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-medium text-teal-700 dark:text-teal-300">{{ now()->format('l, F j, Y') }}</p>
                <flux:badge color="amber" size="sm">{{ __('Sample workspace') }}</flux:badge>
            </div>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-zinc-950 dark:text-white">{{ __('Good morning, :name', ['name' => str(auth()->user()->name)->before(' ')]) }}</h1>
            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Here is what is happening across your credit portfolio today.') }}</p>
        </div>
        <div class="flex gap-2">
            <flux:button href="{{ route('clients.index') }}" variant="ghost" icon="users">{{ __('View clients') }}</flux:button>
            <flux:button href="{{ route('loans.index') }}" icon="document-text">{{ __('Explore loans') }}</flux:button>
        </div>
    </div>

    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-900/70 dark:bg-amber-950/40 dark:text-amber-200">
        <span class="font-semibold">{{ __('Design preview') }}</span>
        <span class="ml-1">{{ __('Figures and records on this screen are illustrative and are not connected to live data.') }}</span>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => __('Active portfolio'), 'value' => 'USD 684,200', 'change' => '+5.8%', 'caption' => __('vs. last month'), 'icon' => 'wallet', 'accent' => 'teal'],
            ['label' => __('Collected this month'), 'value' => 'USD 128,420', 'change' => '+9.1%', 'caption' => __('vs. last month'), 'icon' => 'arrow-trending-up', 'accent' => 'blue'],
            ['label' => __('Active loans'), 'value' => '846', 'change' => '+32', 'caption' => __('new this month'), 'icon' => 'document-text', 'accent' => 'violet'],
            ['label' => __('Portfolio at risk'), 'value' => '3.8%', 'change' => '-0.6%', 'caption' => __('improved this month'), 'icon' => 'shield-check', 'accent' => 'amber'],
        ] as $metric)
            <article class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-950/[0.02] dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $metric['label'] }}</p>
                    <span @class(['flex size-9 items-center justify-center rounded-lg', $metricAccentClasses[$metric['accent']]])>
                        <flux:icon :name="$metric['icon']" class="size-4" />
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight tabular-nums">{{ $metric['value'] }}</p>
                <p class="mt-2 text-xs"><span class="font-semibold text-emerald-700 dark:text-emerald-400">{{ $metric['change'] }}</span><span class="ml-1 text-zinc-500 dark:text-zinc-400">{{ $metric['caption'] }}</span></p>
            </article>
        @endforeach
    </section>

    <section class="grid gap-5 xl:grid-cols-[minmax(0,1.7fr)_minmax(300px,0.9fr)]">
        <article class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-950/[0.02] sm:p-6 dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold">{{ __('Collections overview') }}</h2>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Collections and disbursements over the last 7 months') }}</p>
                </div>
                <flux:badge color="zinc" size="sm">{{ __('Jul – Dec 2026') }}</flux:badge>
            </div>
            <div class="mt-7 flex h-56 items-end gap-3 border-b border-zinc-100 px-1 pb-3 sm:gap-5 dark:border-zinc-800">
                @foreach ([
                    ['month' => 'Jul', 'collected' => 46, 'disbursed' => 32],
                    ['month' => 'Aug', 'collected' => 58, 'disbursed' => 42],
                    ['month' => 'Sep', 'collected' => 51, 'disbursed' => 39],
                    ['month' => 'Oct', 'collected' => 70, 'disbursed' => 49],
                    ['month' => 'Nov', 'collected' => 64, 'disbursed' => 45],
                    ['month' => 'Dec', 'collected' => 88, 'disbursed' => 59],
                ] as $bar)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <div class="flex h-[88%] w-full max-w-12 items-end justify-center gap-1">
                            <span class="w-2/5 rounded-t bg-teal-600/90 dark:bg-teal-500" style="height: {{ $bar['collected'] }}%"></span>
                            <span class="w-2/5 rounded-t bg-teal-200 dark:bg-teal-900" style="height: {{ $bar['disbursed'] }}%"></span>
                        </div>
                        <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ $bar['month'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 flex flex-wrap items-center gap-5 text-xs text-zinc-500 dark:text-zinc-400">
                <span class="inline-flex items-center gap-2"><i class="size-2.5 rounded-sm bg-teal-600 dark:bg-teal-500"></i>{{ __('Collections') }}</span>
                <span class="inline-flex items-center gap-2"><i class="size-2.5 rounded-sm bg-teal-200 dark:bg-teal-900"></i>{{ __('Disbursements') }}</span>
                <span class="ml-auto">{{ __('Illustrative amounts · USD') }}</span>
            </div>
        </article>

        <article class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-950/[0.02] sm:p-6 dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-base font-semibold">{{ __('Today’s collections') }}</h2>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('A quick view of your daily target') }}</p>
                </div>
                <span class="flex size-9 items-center justify-center rounded-lg bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300"><flux:icon name="banknotes" class="size-4" /></span>
            </div>
            <div class="mt-7 flex items-end justify-between">
                <div>
                    <p class="text-3xl font-semibold tracking-tight tabular-nums">USD 6,840</p>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('of USD 10,000 target') }}</p>
                </div>
                <p class="text-sm font-semibold text-teal-700 dark:text-teal-300">68.4%</p>
            </div>
            <div class="mt-4 h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                <div class="h-full w-[68.4%] rounded-full bg-teal-600 dark:bg-teal-500"></div>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800/70">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Payments received') }}</p>
                    <p class="mt-1 text-lg font-semibold">42</p>
                </div>
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800/70">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Still expected') }}</p>
                    <p class="mt-1 text-lg font-semibold">USD 3,160</p>
                </div>
            </div>
        </article>
    </section>

    <section class="grid gap-5 xl:grid-cols-[minmax(0,1.55fr)_minmax(300px,0.8fr)]">
        <article class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm shadow-zinc-950/[0.02] dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 px-5 py-4 sm:px-6 dark:border-zinc-800">
                <div>
                    <h2 class="text-base font-semibold">{{ __('Upcoming installments') }}</h2>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Collections that need attention today') }}</p>
                </div>
                <flux:button href="{{ route('installments.index') }}" variant="ghost" size="sm">{{ __('View schedule') }}</flux:button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-zinc-50 text-xs font-medium uppercase tracking-wide text-zinc-500 dark:bg-zinc-800/60 dark:text-zinc-400">
                        <tr><th class="px-5 py-3 sm:px-6">{{ __('Client') }}</th><th class="px-4 py-3">{{ __('Due time') }}</th><th class="px-4 py-3">{{ __('Amount') }}</th><th class="px-5 py-3 sm:px-6">{{ __('Status') }}</th></tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ([
                            ['name' => 'Amara Ndlovu', 'loan' => 'LN-00482 · Weekly', 'time' => '10:30 AM', 'amount' => 'USD 120', 'status' => 'Due today', 'color' => 'amber'],
                            ['name' => 'Tariro Moyo', 'loan' => 'LN-00476 · Monthly', 'time' => '2:00 PM', 'amount' => 'USD 245', 'status' => 'Due today', 'color' => 'amber'],
                            ['name' => 'Rudo Chikore', 'loan' => 'LN-00459 · Weekly', 'time' => '4 days overdue', 'amount' => 'USD 180', 'status' => 'Overdue', 'color' => 'red'],
                        ] as $row)
                            <tr class="hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40">
                                <td class="px-5 py-3.5 sm:px-6"><p class="font-medium">{{ $row['name'] }}</p><p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">{{ $row['loan'] }}</p></td>
                                <td class="px-4 py-3.5 text-zinc-600 dark:text-zinc-300">{{ $row['time'] }}</td>
                                <td class="px-4 py-3.5 font-medium tabular-nums">{{ $row['amount'] }}</td>
                                <td class="px-5 py-3.5 sm:px-6"><flux:badge :color="$row['color']" size="sm">{{ $row['status'] }}</flux:badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>

        <article class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-950/[0.02] sm:p-6 dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold">{{ __('Portfolio health') }}</h2>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Loan repayment status') }}</p>
                </div>
                <flux:button href="{{ route('loans.index') }}" variant="ghost" size="sm">{{ __('Details') }}</flux:button>
            </div>
            <div class="mt-6 space-y-5">
                @foreach ([
                    ['label' => __('On track'), 'amount' => 'USD 592,360', 'percent' => 74, 'color' => 'bg-teal-600 dark:bg-teal-500'],
                    ['label' => __('Due soon'), 'amount' => 'USD 61,580', 'percent' => 16, 'color' => 'bg-amber-400'],
                    ['label' => __('Past due'), 'amount' => 'USD 30,260', 'percent' => 10, 'color' => 'bg-rose-500'],
                ] as $health)
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                            <span class="font-medium">{{ $health['label'] }}</span>
                            <span class="text-zinc-500 tabular-nums dark:text-zinc-400">{{ $health['amount'] }}</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800"><div class="h-full rounded-full {{ $health['color'] }}" style="width: {{ $health['percent'] }}%"></div></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 rounded-lg border border-zinc-100 bg-zinc-50 px-3 py-2.5 text-xs text-zinc-500 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-400">
                {{ __('Portfolio figures are sample data for layout review.') }}
            </div>
        </article>
    </section>
</div>
