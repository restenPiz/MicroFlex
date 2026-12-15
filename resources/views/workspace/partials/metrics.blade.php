@php
    $statusClasses = [
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-600/15 dark:bg-blue-950/50 dark:text-blue-300 dark:ring-blue-400/20',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-950/50 dark:text-amber-300 dark:ring-amber-400/20',
        'teal' => 'bg-teal-50 text-teal-700 ring-teal-600/15 dark:bg-teal-950/50 dark:text-teal-300 dark:ring-teal-400/20',
        'violet' => 'bg-violet-50 text-violet-700 ring-violet-600/15 dark:bg-violet-950/50 dark:text-violet-300 dark:ring-violet-400/20',
    ];
    $metricIcons = ['clients' => 'users', 'employees' => 'user-group', 'installments' => 'calendar-days', 'payments' => 'banknotes', 'loans' => 'document-text', 'finance' => 'chart-pie', 'reports' => 'chart-bar'];
    $metricAccents = ['teal', 'blue', 'violet', 'amber'];
@endphp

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
