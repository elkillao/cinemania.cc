@foreach($tv_channels as $channel)
    <a href="{{ route('live.tv.details', ['slug' => $channel->slug]) }}" class="channel__card">
        <div class="card__thumb">
            <img src="{{ getFileLink('thumbnail', $channel->thumbnail, 'live_tv_thumbs', '400x320') }}"
                alt="{{ $channel->title }}">
        </div>
    </a>
@endforeach