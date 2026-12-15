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
