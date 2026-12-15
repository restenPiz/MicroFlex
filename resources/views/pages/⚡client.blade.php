<?php

use Livewire\Component;

new class extends Component {

};
?>

<div>
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Client portfolio</p>
                <flux:badge color="amber" size="sm">{{ __('Sample data') }}</flux:badge>
            </div>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-zinc-950 dark:text-white">Clients
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">Keep client profiles, active borrowing,
                and repayment health in view.</p>
        </div>
        <flux:button type="button" disabled icon="plus"
            title="{{ __('Actions will be enabled when records are connected.') }}">Add client</flux:button>
    </header>

</div>