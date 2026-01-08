<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Config;
use App\Models\AutoAddLog;
use App\Models\Movie;
use App\Models\TvShow;
use App\Repositories\Admin\ImporterRepository;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class AutoAddContent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:auto-add-content {--force} {--type=} {--daemon}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically add content based on settings';

    protected $importer;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(ImporterRepository $importer)
    {
        parent::__construct();
        $this->importer = $importer;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $daemon = $this->option('daemon');
        $typeOption = $this->option('type'); // 'movie', 'tv', or null (both)

        do {
            $apiKey = Config::where('title', 'tmdb_api_key')->value('value');
            if (!$apiKey) {
                $this->error('TMDB API Key not found.');
                if ($daemon) {
                    sleep(60);
                    continue;
                }
                return;
            }

            $shouldContinue = true;

            if (!$typeOption || $typeOption == 'movie') {
                if (!$this->checkAndProcess('movie', $apiKey, $this->option('force'))) {
                    $shouldContinue = false;
                }
            }

            if (!$typeOption || $typeOption == 'tv') {
                if (!$this->checkAndProcess('tv', $apiKey, $this->option('force'))) {
                    $shouldContinue = false;
                }
            }

            if ($daemon) {
                // If disabled, exit the daemon
                if (!$shouldContinue) {
                    $this->info("Auto-add disabled in settings. Exiting daemon.");
                    break;
                }
                $this->info("Sleeping for 10 seconds...");
                sleep(10);
            }
            
        } while ($daemon);

        $this->info('Auto-add scan completed.');
    }

    private function checkAndProcess($type, $apiKey, $force)
    {
        $prefix = $type == 'movie' ? 'auto_add_movie_' : 'auto_add_tv_';
        $lastRunKey = $type == 'movie' ? 'last_auto_add_movie_run' : 'last_auto_add_tv_run';

        // Re-fetch enabled status every loop iteration
        $enabled = (bool) Config::where('title', $prefix . 'enabled')->value('value');
        if (!$enabled && !$force) return false;

        $interval = (int) Config::where('title', $prefix . 'interval')->value('value');
        if ($interval <= 0 && !$force) return false;

        if (!$force) {
            $lastRun = Config::where('title', $lastRunKey)->value('value');
            // If last run is recent, skip processing but return true to keep daemon alive (unless disabled)
            if ($lastRun && Carbon::parse($lastRun)->addMinutes($interval)->isFuture()) {
                return true;
            }
        }

        $this->info("Starting Auto-add scan for {$type}...");
        
        // Update last run time
        Config::updateOrCreate(['title' => $lastRunKey], ['value' => now()]);

        $fetchMode = Config::where('title', $prefix . 'fetch_mode')->value('value') ?? 'popular';
        $startYear = Config::where('title', $prefix . 'year_start')->value('value') ?? date('Y');
        $endYear = Config::where('title', $prefix . 'year_end')->value('value') ?? date('Y');

        $this->processDiscovery($type, $apiKey, $startYear, $endYear, $fetchMode);
        
        return true;
    }

    private function processDiscovery($type, $apiKey, $startYear, $endYear, $fetchMode)
    {
        $page = 1;
        $maxPages = 5; 
        
        for ($i = 1; $i <= $maxPages; $i++) {
            $url = "";
            
            if ($fetchMode == 'trending') {
                $mediaType = $type == 'movie' ? 'movie' : 'tv';
                $url = "https://api.themoviedb.org/3/trending/{$mediaType}/week?api_key={$apiKey}&language=en-US&page={$i}";
            } else {
                $sortBy = 'popularity.desc';
                $extraParams = '';
                
                switch ($fetchMode) {
                    case 'top_rated':
                        $sortBy = 'vote_average.desc';
                        $extraParams = '&vote_count.gte=200';
                        break;
                    case 'blockbuster':
                        $sortBy = ($type == 'movie') ? 'revenue.desc' : 'popularity.desc';
                        break;
                    case 'recommended':
                        $sortBy = 'vote_count.desc';
                        break;
                    default: // popular
                        $sortBy = 'popularity.desc';
                        break;
                }

                $url = "https://api.themoviedb.org/3/discover/{$type}?api_key={$apiKey}&language=en-US&sort_by={$sortBy}&page={$i}{$extraParams}";

                if ($type == 'movie') {
                    $url .= "&primary_release_date.gte={$startYear}-01-01&primary_release_date.lte={$endYear}-12-31";
                } else {
                    $url .= "&first_air_date.gte={$startYear}-01-01&first_air_date.lte={$endYear}-12-31";
                }
            }

            try {
                $response = Http::timeout(30)->get($url);
                if ($response->successful()) {
                    $results = $response->json()['results'] ?? [];
                    foreach ($results as $item) {
                        $tmdbId = $item['id'];
                        $title = $item['title'] ?? $item['name'];
                        
                        // Check if exists
                        $exists = false;
                        if ($type == 'movie') {
                            $exists = Movie::where('tmdb_id', $tmdbId)->exists();
                        } else {
                            $exists = TvShow::where('tmdb_id', $tmdbId)->exists();
                        }

                        if (!$exists) {
                            $this->info("Importing: {$title} ({$tmdbId})");
                            
                            $importType = ($type == 'movie') ? 'movies_by_title' : 'tvshows_by_title';
                            
                            try {
                                $result = $this->importer->importFromTMDB('en-US', $importType, $tmdbId);
                                
                                if (isset($result['status']) && $result['status']) {
                                     AutoAddLog::create([
                                         'content_type' => $type,
                                         'content_title' => $title,
                                         'tmdb_id' => $tmdbId,
                                         'status' => 'success',
                                         'message' => 'Imported successfully via Auto-Add'
                                    ]);
                                    // Stop after one successful import to respect the interval
                                    return;
                               } else {
                                    AutoAddLog::create([
                                         'content_type' => $type,
                                         'content_title' => $title,
                                         'tmdb_id' => $tmdbId,
                                         'status' => 'failed',
                                         'message' => 'Import failed (Repository returned false)'
                                     ]);
                                }
                            } catch (\Exception $e) {
                                AutoAddLog::create([
                                     'content_type' => $type,
                                     'content_title' => $title,
                                     'tmdb_id' => $tmdbId,
                                     'status' => 'failed',
                                     'message' => 'Exception: ' . $e->getMessage()
                                 ]);
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                $this->error($e->getMessage());
            }
            
            sleep(1);
        }
    }
}
