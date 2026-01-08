<div class="user-info-panel d-flex gap-12 align-items-center">
    <div class="user-img">
        <img src="{{ getFileLink('thumbnail', @$subscription->client->user->image, 'users', '80x80') }}" alt="{{ @$subscription->client->company_name }}">
    </div>
    <div class="user-info">
        <h4>{{ @$subscription->package->name }}</h4>
        <span>{{__('subscribed_by')}} {{ @$subscription->client->first_name.' '.@$subscription->client->last_name }}</span>
    </div>
</div>

