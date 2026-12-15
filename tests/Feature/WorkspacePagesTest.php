<?php

namespace Tests\Feature;

use App\Livewire\Workspace\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WorkspacePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_workspace_sections_are_available_to_authenticated_users(): void
    {
        $user = User::factory()->create();

        foreach ([
            'clients.index' => ['Clients', 'clients', 'Client directory'],
            'employees.index' => ['Employees', 'employees', 'Team directory'],
            'installments.index' => ['Installments & due dates', 'installments', 'Upcoming & overdue'],
            'payments.index' => ['Payments', 'payments', 'Recent payments'],
            'loans.index' => ['Loans', 'loans', 'Loan portfolio'],
            'finance.index' => ['Financial management', 'finance', 'Cash movement'],
            'reports.index' => ['Reports', 'reports', 'Available reports'],
        ] as $route => [$heading, $section, $viewHeading]) {
            $this->actingAs($user)
                ->get(route($route))
                ->assertOk()
                ->assertSee($heading);

            Livewire::actingAs($user)
                ->test(Page::class, ['section' => $section])
                ->assertSee($viewHeading);
        }
    }

    public function test_workspace_page_search_filters_sample_records(): void
    {
        Livewire::actingAs(User::factory()->create())
            ->test(Page::class, ['section' => 'clients'])
            ->assertSee('Amara Ndlovu')
            ->set('search', 'Amara')
            ->assertSee('Amara Ndlovu')
            ->assertDontSee('Tariro Moyo');
    }
}
