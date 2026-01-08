<?php
use App\Models\Episode;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$episode = Episode::first();
if ($episode) {
    echo "Episode found: " . $episode->episode_name . "\n";
    echo "Attributes: " . implode(', ', array_keys($episode->getAttributes())) . "\n";
    echo "Source Type: " . $episode->source_type . "\n";
    // Check if file_source exists
    echo "File Source: " . ($episode->file_source ?? 'N/A') . "\n";
} else {
    echo "No episodes found.\n";
}
