<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Movie;
use App\Models\MovieFile;
use App\Models\Episode;
use App\Models\Season;
use App\Models\TvShow;
use App\Repositories\Admin\ImporterRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class StrictCleanup extends Command
{
    protected $signature = 'app:strict-cleanup';
    protected $description = 'Meticulously verify and cleanup movies and episodes based on strict source rules.';

    public function handle(ImporterRepository $importer)
    {
        $this->info("Starting Strict Cleanup...");

        // 1. Movies
        $this->cleanupMovies($importer);

        // 2. Episodes
        $this->cleanupEpisodes($importer);

        $this->info("Cleanup Complete.");
    }

    private function cleanupMovies(ImporterRepository $importer)
    {
        $this->info("--- Cleaning Movies ---");
        $movies = Movie::whereNotNull('tmdb_id')->get();
        $bar = $this->output->createProgressBar($movies->count());
        $bar->start();

        foreach ($movies as $movie) {
            // Get all files
            $files = MovieFile::where('video_id', $movie->id)->get();
            $hasValidLink = false;

            foreach ($files as $file) {
                $url = $file->file_url;
                $isValidSource = false;
                $isWorking = false;

                // Check Source Type (VidSrc ONLY)
                if (strpos($url, 'cine.us.kg') !== false || strpos($url, 'vidsrc') !== false) {
                    // VidSrc - Check availability
                    if ($importer->checkVidSrcAvailability($url)) {
                        $isValidSource = true;
                        $isWorking = true;
                    }
                }

                if ($isValidSource && $isWorking) {
                    $hasValidLink = true;
                } else {
                    // Remove invalid or disallowed source
                    $file->delete();
                }
            }

            // If no valid link found, try to generate one (VidSrc ONLY)
            if (!$hasValidLink) {
                // Try VidSrc
                $vidSrcUrl = "https://cine.us.kg/embed/movie/{$movie->tmdb_id}?ds_lang=es";
                
                // Only create if valid
                if ($importer->checkVidSrcAvailability($vidSrcUrl)) {
                    MovieFile::create([
                        'video_id' => $movie->id,
                        'label' => 'Standard',
                        'file_source' => 'embed',
                        'source_type' => 'embed',
                        'file_url' => $vidSrcUrl,
                        'order' => 1,
                        'stream_key' => Str::uuid()
                    ]);
                    $hasValidLink = true;
                }
            }

            // Final Check
            if (!$hasValidLink) {
                $this->error("Deleting Movie: {$movie->title} (No valid streams)");
                $movie->delete();
            }

            $bar->advance();
        }
        $bar->finish();
        $this->line("");
    }

    private function cleanupEpisodes(ImporterRepository $importer)
    {
        $this->info("--- Cleaning Episodes ---");
        // Get all TV Shows first to ensure context
        $shows = TvShow::whereNotNull('tmdb_id')->get();
        $bar = $this->output->createProgressBar($shows->count());
        $bar->start();

        foreach ($shows as $show) {
            $seasons = Season::whereJsonContains('tv_show_id', (string)$show->id)->get();
            $hasEpisodes = false;

            foreach ($seasons as $season) {
                $episodes = Episode::where('season_id', $season->id)->get();
                
                foreach ($episodes as $episode) {
                    $url = $episode->file_url;
                    $isValid = false;

                    // Enforce VidSrc ONLY
                    // Check if current URL is VidSrc
                    if (!empty($url) && (strpos($url, 'cine.us.kg') !== false || strpos($url, 'vidsrc') !== false)) {
                        // Check availability
                        if ($importer->checkVidSrcAvailability($url)) {
                            $isValid = true;
                        }
                    }

                    // If invalid (even if it WAS VidSrc), try to generate new Standard VidSrc URL
                    // This handles cases where format is wrong (e.g. 1-1 vs 1/1) or link is broken but standard one works
                    if (!$isValid) {
                        $vidSrcUrl = "https://cine.us.kg/embed/tv/{$show->tmdb_id}/{$season->order}/{$episode->order}?ds_lang=es";
                        // Check availability before saving
                        if ($importer->checkVidSrcAvailability($vidSrcUrl)) {
                            $episode->file_url = $vidSrcUrl;
                            $episode->source_type = 'embed';
                            $episode->save();
                            $isValid = true;
                        }
                    }

                    if (!$isValid) {
                        // Delete Episode
                        // $this->warn("Deleting Episode: {$show->title} S{$season->order}E{$episode->order}");
                        $episode->delete();
                    } else {
                        $hasEpisodes = true;
                    }
                    // usleep(50000); // 50ms delay
                }

                // Clean up empty seasons
                if ($season->episodes()->count() == 0) {
                    $season->delete();
                }
            }

            // Clean up empty shows
            if ($show->seasons()->count() == 0) {
                $this->error("Deleting TV Show: {$show->title} (No valid episodes)");
                $show->delete();
            }

            $bar->advance();
        }
        $bar->finish();
        $this->line("");
    }
}
