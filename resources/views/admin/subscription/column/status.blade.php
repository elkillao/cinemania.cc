<td class="text-center">
    @if($subscription->status == 0)
        <span class="badge rounded-pill badge subscription-status bg-warning bg-opacity-75">{{ __('pending')}}</span>
    @elseif($subscription->status == 1)
        <span class="badge rounded-pill badge subscription-status bg-opacity-75">{{ __('active')}}</span>
    @elseif($subscription->status == 2)
        <span class="badge rounded-pill badge subscription-status bg-danger bg-opacity-75">{{ __('rejected')}}</span>
    @elseif($subscription->status == 3)
        <span class="badge rounded-pill badge subscription-status bg-secondary bg-opacity-75">{{ __('inactive')}}</span>
    @endif
</td>