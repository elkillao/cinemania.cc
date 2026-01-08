@php
    $sidebarAd1 = get_ads('movie_details_sidebar_1', '300x250', 'object');
    $sidebarAd2 = get_ads('movie_details_sidebar_2', '300x600', 'object');
@endphp

@if ($sidebarAd1)
    <div class="mb-4 d-flex justify-content-center text-center">
        @if ($sidebarAd1->type == 'google' || $sidebarAd1->type == 'adsterra')
            <div class="ads__google" id="sidebar-ad1-container"></div>
            <script>
                window.addEventListener('load', function() {
                    var container = document.getElementById('sidebar-ad1-container');
                    if (container) {
                        var iframe = document.createElement('iframe');
                        iframe.width = 300;
                        iframe.height = 250;
                        iframe.style.border = 'none';
                        iframe.scrolling = 'no';
                        container.appendChild(iframe);
                        
                        var content = {!! json_encode($sidebarAd1->google_ads_code) !!};
                        var doc = iframe.contentWindow.document;
                        doc.open();
                        doc.write(content);
                        doc.close();
                    }
                });
            </script>
        @elseif ($sidebarAd1->type == 'mp4')
            <video class="ads__video" width="100%" height="250" autoplay loop muted>
                <source src="{{ $sidebarAd1->video_link }}" type="video/mp4">
            </video>
        @elseif ($sidebarAd1->type == 'local')
            <a href="{{ $sidebarAd1->url ?? '#' }}" class="ads__mid">
                <img src="{{ $sidebarAd1->image_url }}" alt="ads-img" />
            </a>
        @endif
    </div>
@endif

@if ($sidebarAd2)
    <div class="d-flex justify-content-center text-center">
        @if ($sidebarAd2->type == 'google' || $sidebarAd2->type == 'adsterra')
            <div class="ads__google" id="sidebar-ad2-container"></div>
            <script>
                window.addEventListener('load', function() {
                    var container = document.getElementById('sidebar-ad2-container');
                    if (container) {
                        var iframe = document.createElement('iframe');
                        iframe.width = 300;
                        iframe.height = 600;
                        iframe.style.border = 'none';
                        iframe.scrolling = 'no';
                        container.appendChild(iframe);
                        
                        var content = {!! json_encode($sidebarAd2->google_ads_code) !!};
                        var doc = iframe.contentWindow.document;
                        doc.open();
                        doc.write(content);
                        doc.close();
                    }
                });
            </script>
        @elseif ($sidebarAd2->type == 'mp4')
            <video class="ads__video" width="300" height="600" autoplay loop muted>
                <source src="{{ $sidebarAd2->video_link }}" type="video/mp4">
            </video>
        @elseif ($sidebarAd2->type == 'local')
            <a href="{{ $sidebarAd2->url ?? '#' }}" class="ads__mid">
                <img src="{{ $sidebarAd2->image_url }}" alt="ads-img" />
            </a>
        @endif
    </div>
@endif
