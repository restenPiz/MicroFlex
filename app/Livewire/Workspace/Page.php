<?php

namespace App\Livewire\Workspace;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;

class Page extends Component
{
    public string $section = '';

    public string $search = '';

    /**
     * @var array<string, array{
     *     title: string,
     *     eyebrow: string,
     *     description: string,
     *     action: string,
     *     metrics: array<int, array{label: string, value: string, change: string, tone: string}>,
     *     columns: array<int, string>,
     *     rows: array<int, array{primary: string, secondary: string, amount: string, date: string, status: string, tone: string, meta: string}>,
     *     note: string
     * }>
     */
    private const PAGES = [
        'clients' => [
            'title' => 'Clients',
            'eyebrow' => 'Client portfolio',
            'description' => 'Keep client profiles, active borrowing, and repayment health in view.',
            'action' => 'Add client',
            'metrics' => [
                ['label' => 'Total clients', 'value' => '1,284', 'change' => '+8.2% this month', 'tone' => 'teal'],
                ['label' => 'Active borrowers', 'value' => '846', 'change' => '65.8% of portfolio', 'tone' => 'blue'],
                ['label' => 'New this month', 'value' => '96', 'change' => '+12 from last month', 'tone' => 'violet'],
            ],
            'columns' => ['Client', 'Outstanding', 'Last activity', 'Portfolio status'],
            'rows' => [
                ['primary' => 'Amara Ndlovu', 'secondary' => 'MF-002481 · Gweru', 'amount' => 'USD 1,240', 'date' => 'Today, 09:42', 'status' => 'Active', 'tone' => 'green', 'meta' => '2 active loans'],
                ['primary' => 'Tariro Moyo', 'secondary' => 'MF-002480 · Harare', 'amount' => 'USD 860', 'date' => 'Today, 08:15', 'status' => 'Active', 'tone' => 'green', 'meta' => '1 active loan'],
                ['primary' => 'Kudakwashe Dube', 'secondary' => 'MF-002479 · Bulawayo', 'amount' => 'USD 0', 'date' => 'Yesterday', 'status' => 'In good standing', 'tone' => 'blue', 'meta' => 'No outstanding loans'],
                ['primary' => 'Rudo Chikore', 'secondary' => 'MF-002478 · Mutare', 'amount' => 'USD 2,150', 'date' => 'Dec 11, 2026', 'status' => 'Review needed', 'tone' => 'amber', 'meta' => '1 payment overdue'],
                ['primary' => 'Tawanda Muchengeti', 'secondary' => 'MF-002477 · Masvingo', 'amount' => 'USD 430', 'date' => 'Dec 10, 2026', 'status' => 'Active', 'tone' => 'green', 'meta' => '1 active loan'],
            ],
            'note' => 'Example names and balances are illustrative only.',
        ],
        'employees' => [
            'title' => 'Employees',
            'eyebrow' => 'Your team',
            'description' => 'Manage field officers and understand how your team is supporting clients.',
            'action' => 'Add employee',
            'metrics' => [
                ['label' => 'Team members', 'value' => '24', 'change' => 'Across 6 branches', 'tone' => 'teal'],
                ['label' => 'Field officers', 'value' => '18', 'change' => '75% of your team', 'tone' => 'blue'],
                ['label' => 'Collections this month', 'value' => 'USD 48.6k', 'change' => '+6.4% this month', 'tone' => 'violet'],
            ],
            'columns' => ['Employee', 'Portfolio', 'Collected this month', 'Status'],
            'rows' => [
                ['primary' => 'Nyasha Chirwa', 'secondary' => 'EMP-0018 · Harare Central', 'amount' => '86 clients', 'date' => 'USD 18,420', 'status' => 'On track', 'tone' => 'green', 'meta' => 'Field officer'],
                ['primary' => 'Farai Moyo', 'secondary' => 'EMP-0017 · Bulawayo', 'amount' => '72 clients', 'date' => 'USD 14,850', 'status' => 'On track', 'tone' => 'green', 'meta' => 'Branch manager'],
                ['primary' => 'Tendai Ncube', 'secondary' => 'EMP-0016 · Gweru', 'amount' => '61 clients', 'date' => 'USD 9,260', 'status' => 'Needs attention', 'tone' => 'amber', 'meta' => 'Field officer'],
                ['primary' => 'Rutendo Sibanda', 'secondary' => 'EMP-0015 · Mutare', 'amount' => '54 clients', 'date' => 'USD 6,140', 'status' => 'On track', 'tone' => 'green', 'meta' => 'Credit officer'],
            ],
            'note' => 'Example employee details and collection figures are illustrative only.',
        ],
        'installments' => [
            'title' => 'Installments & due dates',
            'eyebrow' => 'Repayment schedule',
            'description' => 'See upcoming collections and overdue installments before they slip.',
            'action' => 'View collection plan',
            'metrics' => [
                ['label' => 'Due today', 'value' => 'USD 8,420', 'change' => '32 installments', 'tone' => 'teal'],
                ['label' => 'Due this week', 'value' => 'USD 31,680', 'change' => '118 installments', 'tone' => 'blue'],
                ['label' => 'Past due', 'value' => 'USD 4,260', 'change' => '17 installments', 'tone' => 'rose'],
            ],
            'columns' => ['Client / loan', 'Amount due', 'Due date', 'Status'],
            'rows' => [
                ['primary' => 'Amara Ndlovu', 'secondary' => 'LN-00482 · Weekly', 'amount' => 'USD 120', 'date' => 'Today · 10:30', 'status' => 'Due today', 'tone' => 'amber', 'meta' => 'Officer: Nyasha'],
                ['primary' => 'Tariro Moyo', 'secondary' => 'LN-00476 · Monthly', 'amount' => 'USD 245', 'date' => 'Today · 14:00', 'status' => 'Due today', 'tone' => 'amber', 'meta' => 'Officer: Farai'],
                ['primary' => 'Rudo Chikore', 'secondary' => 'LN-00459 · Weekly', 'amount' => 'USD 180', 'date' => 'Overdue · 4 days', 'status' => 'Overdue', 'tone' => 'rose', 'meta' => 'Officer: Tendai'],
                ['primary' => 'Tawanda Muchengeti', 'secondary' => 'LN-00455 · Bi-weekly', 'amount' => 'USD 95', 'date' => 'Tomorrow · 09:00', 'status' => 'Upcoming', 'tone' => 'blue', 'meta' => 'Officer: Rutendo'],
            ],
            'note' => 'Illustrative repayment schedule. Due dates are not connected to a live calendar.',
        ],
        'payments' => [
            'title' => 'Payments',
            'eyebrow' => 'Collections',
            'description' => 'Review recent repayments and reconcile collections across channels.',
            'action' => 'Record payment',
            'metrics' => [
                ['label' => 'Collected today', 'value' => 'USD 6,840', 'change' => '42 transactions', 'tone' => 'teal'],
                ['label' => 'Collected this month', 'value' => 'USD 128.4k', 'change' => '+9.1% vs last month', 'tone' => 'blue'],
                ['label' => 'Awaiting reconciliation', 'value' => '8', 'change' => 'USD 1,260 total', 'tone' => 'amber'],
            ],
            'columns' => ['Payment / client', 'Amount', 'Received', 'Method'],
            'rows' => [
                ['primary' => 'PMT-01842 · Amara Ndlovu', 'secondary' => 'Applied to LN-00482', 'amount' => 'USD 120', 'date' => 'Today · 09:42', 'status' => 'Mobile money', 'tone' => 'blue', 'meta' => 'Receipt #R-1842'],
                ['primary' => 'PMT-01841 · Tariro Moyo', 'secondary' => 'Applied to LN-00476', 'amount' => 'USD 245', 'date' => 'Today · 08:15', 'status' => 'Cash', 'tone' => 'violet', 'meta' => 'Receipt #R-1841'],
                ['primary' => 'PMT-01840 · Kudakwashe Dube', 'secondary' => 'Applied to LN-00469', 'amount' => 'USD 85', 'date' => 'Yesterday · 16:30', 'status' => 'Bank transfer', 'tone' => 'teal', 'meta' => 'Receipt #R-1840'],
                ['primary' => 'PMT-01839 · Rudo Chikore', 'secondary' => 'Applied to LN-00459', 'amount' => 'USD 180', 'date' => 'Yesterday · 14:06', 'status' => 'Mobile money', 'tone' => 'blue', 'meta' => 'Receipt #R-1839'],
            ],
            'note' => 'Example payments are not real transactions.',
        ],
        'loans' => [
            'title' => 'Loans',
            'eyebrow' => 'Credit portfolio',
            'description' => 'Track loan applications, active balances, and repayments in one place.',
            'action' => 'Create loan',
            'metrics' => [
                ['label' => 'Active portfolio', 'value' => 'USD 684.2k', 'change' => '+5.8% this month', 'tone' => 'teal'],
                ['label' => 'Active loans', 'value' => '846', 'change' => 'Across 5 products', 'tone' => 'blue'],
                ['label' => 'Awaiting approval', 'value' => '28', 'change' => 'USD 36.4k requested', 'tone' => 'amber'],
            ],
            'columns' => ['Loan / client', 'Principal', 'Repayment progress', 'Status'],
            'rows' => [
                ['primary' => 'LN-00482 · Amara Ndlovu', 'secondary' => 'Business growth · 12 months', 'amount' => 'USD 2,400', 'date' => '8 of 12 installments', 'status' => 'On track', 'tone' => 'green', 'meta' => 'Next: USD 120 · Today'],
                ['primary' => 'LN-00476 · Tariro Moyo', 'secondary' => 'Working capital · 6 months', 'amount' => 'USD 1,200', 'date' => '4 of 6 installments', 'status' => 'On track', 'tone' => 'green', 'meta' => 'Next: USD 245 · Today'],
                ['primary' => 'LN-00459 · Rudo Chikore', 'secondary' => 'Micro enterprise · 9 months', 'amount' => 'USD 3,600', 'date' => '5 of 9 installments', 'status' => 'Past due', 'tone' => 'rose', 'meta' => '4 days overdue'],
                ['primary' => 'LN-00455 · Tawanda Muchengeti', 'secondary' => 'Agriculture · 12 months', 'amount' => 'USD 1,800', 'date' => '2 of 12 installments', 'status' => 'On track', 'tone' => 'green', 'meta' => 'Next: USD 95 · Tomorrow'],
            ],
            'note' => 'Illustrative loan portfolio only; no loan records are stored in the application yet.',
        ],
        'finance' => [
            'title' => 'Financial management',
            'eyebrow' => 'Cash & performance',
            'description' => 'A clear view of cash movement, operating costs, and portfolio yield.',
            'action' => 'Export summary',
            'metrics' => [
                ['label' => 'Cash received', 'value' => 'USD 128.4k', 'change' => '+9.1% vs last month', 'tone' => 'teal'],
                ['label' => 'Loans disbursed', 'value' => 'USD 94.8k', 'change' => '76 loans this month', 'tone' => 'blue'],
                ['label' => 'Operating expenses', 'value' => 'USD 18.6k', 'change' => '14.5% of collections', 'tone' => 'violet'],
                ['label' => 'Net cash movement', 'value' => '+USD 15.0k', 'change' => 'After disbursements & costs', 'tone' => 'green'],
            ],
            'columns' => ['Cash movement', 'Amount', 'Period', 'Type'],
            'rows' => [
                ['primary' => 'Loan repayments', 'secondary' => 'Principal + interest collected', 'amount' => '+USD 128,400', 'date' => 'December 2026', 'status' => 'Inflow', 'tone' => 'green', 'meta' => 'Collections'],
                ['primary' => 'New loan disbursements', 'secondary' => '76 approved loans', 'amount' => '−USD 94,800', 'date' => 'December 2026', 'status' => 'Outflow', 'tone' => 'blue', 'meta' => 'Credit book'],
                ['primary' => 'Branch operating costs', 'secondary' => 'Payroll, transport, rent', 'amount' => '−USD 18,600', 'date' => 'December 2026', 'status' => 'Outflow', 'tone' => 'violet', 'meta' => 'Operations'],
            ],
            'note' => 'All amounts are illustrative. This preview is not an accounting ledger.',
        ],
        'reports' => [
            'title' => 'Reports',
            'eyebrow' => 'Insights & exports',
            'description' => 'Turn portfolio activity into clear operational and financial insights.',
            'action' => 'Create report',
            'metrics' => [
                ['label' => 'Reports available', 'value' => '12', 'change' => 'Across 4 categories', 'tone' => 'teal'],
                ['label' => 'Last generated', 'value' => 'Today', 'change' => 'Portfolio summary · 09:30', 'tone' => 'blue'],
                ['label' => 'Scheduled reports', 'value' => '4', 'change' => 'Next delivery tomorrow', 'tone' => 'violet'],
            ],
            'columns' => ['Report', 'Frequency', 'Updated', 'Status'],
            'rows' => [
                ['primary' => 'Portfolio performance', 'secondary' => 'Active balance, yield & PAR', 'amount' => 'Monthly', 'date' => 'Today · 09:30', 'status' => 'Ready', 'tone' => 'green', 'meta' => 'PDF · XLSX'],
                ['primary' => 'Repayment collections', 'secondary' => 'Collections by date & branch', 'amount' => 'Daily', 'date' => 'Today · 08:00', 'status' => 'Ready', 'tone' => 'green', 'meta' => 'PDF · XLSX'],
                ['primary' => 'Loan aging', 'secondary' => 'Overdue balances by aging band', 'amount' => 'Weekly', 'date' => 'Yesterday · 17:00', 'status' => 'Ready', 'tone' => 'green', 'meta' => 'PDF · XLSX'],
                ['primary' => 'Branch productivity', 'secondary' => 'Disbursement & collection trends', 'amount' => 'Monthly', 'date' => 'Dec 01, 2026', 'status' => 'Scheduled', 'tone' => 'blue', 'meta' => 'PDF'],
            ],
            'note' => 'Report rows are design examples; export and scheduling are not connected.',
        ],
    ];

    public function mount(string $section): void
    {
        abort_unless(array_key_exists($section, self::PAGES), 404);

        $this->section = $section;
    }

    public function render(): View
    {
        $page = self::PAGES[$this->section];
        $query = Str::lower(trim($this->search));

        if ($query !== '') {
            $rows = [];

            foreach ($page['rows'] as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $searchable = implode(' ', array_values($row));

                if (Str::contains(Str::lower($searchable), $query)) {
                    $rows[] = $row;
                }
            }

            $page['rows'] = $rows;
        }

        return view('workspace.'.$this->section, ['page' => $page])
            ->layout('layouts.app', ['title' => $page['title']]);
    }
}
