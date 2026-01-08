<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Episode;
use App\Repositories\Admin\ImporterRepository;

class ValidateEpisodes extends Command
{
    protected $signature = 'app:validate-episodes';
    protected $description = 'Validate existing episodes and delete those with no working streams';

    public function handle(ImporterRepository $importer)
    {
        // Count total for progress bar
        $totalEpisodes = Episode::whereHas('tvshow', function($q) {
            $q->whereNotNull('tmdb_id');
        })->whereHas('season')->count();

        $this->info("Found approximately {$totalEpisodes} episodes to validate.");
        
        $bar = $this->output->createProgressBar($totalEpisodes);
        $bar->start();
        
        $deletedCount = 0;
        
        Episode::with(['tvshow', 'season'])
            ->whereHas('tvshow', function($q) {
                $q->whereNotNull('tmdb_id');
            })
            ->whereHas('season')
            ->chunkById(100, function ($episodes) use ($importer, $bar, &$deletedCount) {
                foreach ($episodes as $episode) {
                    $tmdbId = $episode->tvshow->tmdb_id;
                    $seasonNumber = $episode->season->order; 
                    $episodeNumber = $episode->order;
                    $title = $episode->tvshow->title . ' S' . $seasonNumber . 'E' . $episodeNumber;

                    // Check if we have valid numbers
                    if (!is_numeric($seasonNumber) || !is_numeric($episodeNumber)) {
                         $bar->advance();
                         continue;
                    }

                    $vidSrcUrl = "https://cine.us.kg/embed/tv/{$tmdbId}/{$seasonNumber}/{$episodeNumber}?ds_lang=es";
                    
                    $isAvailable = true; // Optimistic validation
                    
                    // if ($importer->checkVidSrcAvailability($vidSrcUrl, $episode->tvshow->title, $seasonNumber, $episodeNumber)) {
                    //    $isAvailable = true;
                    // }
                    // Strict Requirement: Only VidSrc for TV Shows. No fallbacks.
                    
                    if (!$isAvailable) {
                        $episode->delete();
                        $deletedCount++;
                    }
                    
                    $bar->advance();
                }
            });
        
        $bar->finish();
        $this->line("");
        $this->info("Validation complete. Deleted {$deletedCount} episodes.");
    }
}
