@foreach ($videos as $video)
    <div class="video__card video_poster">
        <a href="{{ route('series.details', ['slug' => $video->slug]) }}" class="video__thumb">
            <img src="{{ getFileLink('poster', $video->poster, 'movies', '500x750') }}" alt="video" />
        </a>
    </div>
@endforeach