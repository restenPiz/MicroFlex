<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class Welcome extends Component
{
    public function render(): View
    {
        return view('welcome')->layout('layouts.app', ['title' => __('Welcome')]);
    }
}
