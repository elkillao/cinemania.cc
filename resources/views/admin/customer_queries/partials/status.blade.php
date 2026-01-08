@php
    $status = $customerQuery->status;
@endphp
<span class="badge {{ $status ? 'bg-success' : 'bg-warning' }}">
    {{ $status ? __('Replied') : __('Pending') }}
</span>