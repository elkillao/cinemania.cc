<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

echo "Checking Stranger Things and Greys Anatomy...\n";

$stranger = App\Models\TvShow::where('title', 'like', '%Stranger Things%')->first();
$greys = App\Models\TvShow::where('title', 'like', '%Grey\'s Anatomy%')->first();

if ($stranger) {
    echo "Stranger Things ID: " . $stranger->id . "\n";
} else {
    echo "Stranger Things not found.\n";
}

if ($greys) {
    echo "Grey's Anatomy ID: " . $greys->id . "\n";
} else {
    echo "Grey's Anatomy not found.\n";
}

if ($stranger && $greys) {
    echo "\nChecking Episodes for Stranger Things (ID: {$stranger->id}):\n";
    $episodes = App\Models\Episode::where('series_id', $stranger->id)->get();
    foreach ($episodes as $ep) {
        echo "Ep: {$ep->episode_name} (ID: {$ep->id}) - SeasonID: {$ep->season_id}\n";
        $season = App\Models\Season::find($ep->season_id);
        if ($season) {
            echo "  -> Linked Season: {$season->season_name} (ID: {$season->id}) - TVShowIDs in Season: {$season->tv_show_id}\n";
        }
    }

    echo "\nChecking Episodes for Grey's Anatomy (ID: {$greys->id}):\n";
    $episodes = App\Models\Episode::where('series_id', $greys->id)->get();
    foreach ($episodes as $ep) {
        echo "Ep: {$ep->episode_name} (ID: {$ep->id}) - SeasonID: {$ep->season_id}\n";
        $season = App\Models\Season::find($ep->season_id);
        if ($season) {
            echo "  -> Linked Season: {$season->season_name} (ID: {$season->id}) - TVShowIDs in Season: {$season->tv_show_id}\n";
        }
    }
    
    echo "\nChecking 'Chapter One: Madmax' specifically:\n";
    $madmax = App\Models\Episode::where('episode_name', 'like', '%Chapter One: Madmax%')->first();
    if ($madmax) {
        echo "Found 'Chapter One: Madmax':\n";
        echo "  Episode ID: {$madmax->id}\n";
        echo "  Series ID: {$madmax->series_id}\n";
        echo "  Season ID: {$madmax->season_id}\n";
        
        $season = App\Models\Season::find($madmax->season_id);
        if ($season) {
            echo "  Season Name: {$season->season_name}\n";
            echo "  Season TV Show IDs: {$season->tv_show_id}\n";
        }
    } else {
        echo "Episode 'Chapter One: Madmax' not found.\n";
    }
}
