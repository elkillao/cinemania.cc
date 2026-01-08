@foreach ($videos as $video)
    <div class="video__card video_poster">
        @if($video instanceof \App\Models\TvShow)
            <a href="{{ route('series.details', ['slug' => $video->slug]) }}" class="video__thumb">
        @else
            <a href="{{ route('movie.details', ['slug' => $video->slug]) }}" class="video__thumb">
        @endif
            <img src="{{ getFileLink('poster', $video->poster, 'movies', '500x750') }}" alt="video" />
        </a>
    </div>
@endforeach
