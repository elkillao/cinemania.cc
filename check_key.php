<?php
use App\Models\MovieFile;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$key = '23298650-eb97-4c10-9a2a-e5eb548cb95f';
echo "Checking key: '$key'\n";

$file = MovieFile::where('stream_key', $key)->first();

if ($file) {
    echo "Found file!\n";
    echo "ID: " . $file->id . "\n";
    echo "Video ID: " . $file->video_id . "\n";
    echo "File URL: " . $file->file_url . "\n";
    echo "Source: " . $file->file_source . "\n";
} else {
    echo "File NOT found for key.\n";
    
    // Check if there are ANY files for Zootopia 2
    $slug = 'zootopia-2';
    $movie = \App\Models\Movie::where('slug', $slug)->first();
    if ($movie) {
        echo "Movie found: " . $movie->title . " (ID: " . $movie->id . ")\n";
        $files = MovieFile::where('video_id', $movie->id)->get();
        echo "Files for this movie: " . $files->count() . "\n";
        foreach ($files as $f) {
            echo " - ID: " . $f->id . ", Key: '" . $f->stream_key . "'\n";
        }
    } else {
        echo "Movie not found.\n";
    }
}
