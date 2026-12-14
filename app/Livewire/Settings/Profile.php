<?php

namespace App\Livewire\Settings;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Profile extends Component
{
    public function render(): View
    {
        return view('settings.profile', [
            'mustVerifyEmail' => auth()->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ])->layout('layouts.app', ['title' => __('Profile settings')]);
    }
}
