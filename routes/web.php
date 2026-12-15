<?php

use App\Livewire\Dashboard;
use App\Livewire\Workspace\Page;
use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\client;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::livewire('/client', 'pages::client')->name('clients.index');
    Route::get('employees', Page::class)->defaults('section', 'employees')->name('employees.index');
    Route::get('installments', Page::class)->defaults('section', 'installments')->name('installments.index');
    Route::get('payments', Page::class)->defaults('section', 'payments')->name('payments.index');
    Route::get('loans', Page::class)->defaults('section', 'loans')->name('loans.index');
    Route::get('finance', Page::class)->defaults('section', 'finance')->name('finance.index');
    Route::get('reports', Page::class)->defaults('section', 'reports')->name('reports.index');
});

require __DIR__.'/settings.php';
