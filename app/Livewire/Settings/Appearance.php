<?php

namespace App\Livewire\Settings;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Appearance extends Component
{
    public string $appearance = 'system';

    public function mount(): void
    {
        $appearance = request()->cookie('appearance');

        if (is_string($appearance) && in_array($appearance, ['light', 'dark', 'system'], true)) {
            $this->appearance = $appearance;
        }
    }

    public function setAppearance(string $appearance): void
    {
        if (! in_array($appearance, ['light', 'dark', 'system'], true)) {
            throw ValidationException::withMessages([
                'appearance' => __('Choose a valid appearance.'),
            ]);
        }

        $this->appearance = $appearance;

        Cookie::queue(cookie('appearance', $appearance, 60 * 24 * 365));

        $this->dispatch('appearance-updated', appearance: $appearance);
    }

    public function render(): View
    {
        return view('settings.appearance')
            ->layout('layouts.app', ['title' => __('Appearance settings')]);
    }
}
