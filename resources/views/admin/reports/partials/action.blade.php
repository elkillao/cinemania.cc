@if ($report->status === 'pending')
@can('admin.report.update')
<button type="button" class="btn btn-sm btn-success report-action me-2 text-white" data-id="{{ $report->id }}"
        data-status="resolved">
        {{ __('mark_as_resolved') }}
</button>
@endcan
@else
<span class="text-success">
        {{ ucfirst(__($report->status)) }}
</span>
@endif