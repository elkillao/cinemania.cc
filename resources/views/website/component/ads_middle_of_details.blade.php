@php
    $middleAd = get_ads('movie_details_middle', '728x90', 'object');
@endphp
@if ($middleAd)
    <div class="ads__area my-5 d-flex justify-content-center text-center">
        @if ($middleAd->type == 'google' || $middleAd->type == 'adsterra')
            <div class="ads__google" id="middle-ad-container"></div>
            <script>
                window.addEventListener('load', function() {
                    var container = document.getElementById('middle-ad-container');
                    if (container) {
                        var iframe = document.createElement('iframe');
                        iframe.width = 728;
                        iframe.height = 90;
                        iframe.style.border = 'none';
                        iframe.scrolling = 'no';
                        container.appendChild(iframe);
                        
                        var content = {!! json_encode($middleAd->google_ads_code) !!};
                        var doc = iframe.contentWindow.document;
                        doc.open();
                        doc.write(content);
                        doc.close();
                    }
                });
            </script>
        @elseif ($middleAd->type == 'mp4')
            <video class="ads__video" width="100%" height="100" autoplay loop muted>
                <source src="{{ $middleAd->video_link }}" type="video/mp4">
            </video>
        @elseif ($middleAd->type == 'local')
            <a href="{{ $middleAd->url ?? '#' }}" class="ads__mid">
                <img src="{{ $middleAd->image_url }}" alt="ads" />
            </a>
        @endif
    </div>
@endif
