<div class="space-y-7">
    @include('workspace.partials.page-header')
    @include('workspace.partials.collection-calendar')
    @include('workspace.partials.metrics')
    @include('workspace.partials.records-table', ['heading' => __('Upcoming & overdue')])
</div>
