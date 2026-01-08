@if ($movieRequest->status === 'pending')
@can('admin.movie_request.update')
<button type="button" class="btn btn-sm btn-success movie-status-action me-2 text-white"
        data-id="{{ $movieRequest->id }}" data-status="approved">
        {{ __('approve') }}
</button>

<button type="button" class="btn btn-sm btn-danger movie-status-action text-white" data-id="{{ $movieRequest->id }}"
        data-status="denied">
        {{ __('deny') }}
</button>
@endcan
@else
<span class=" {{ $movieRequest->status === 'approved' ? 'text-success' : 'text-danger' }}">
        {{ ucfirst(__($movieRequest->status)) }}
</span>
@endif