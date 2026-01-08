<?php

namespace App\Repositories\Admin;

use App\Models\Category;
use App\Models\Config;
use App\Models\Country;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\MovieFile;
use App\Models\MovieLanguage;
use App\Models\Star;
use App\Models\TvShow;
use App\Models\Season;
use App\Models\Episode;
use App\Models\VideoQuality;
use App\Repositories\Interfaces\Admin\ImporterInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tmdb\Laravel\Facades\Tmdb;
use Carbon\Carbon;

class ImporterRepository implements ImporterInterface
{

    public function getMovieDetails($movie_id, $data = null)
    {
        $apiKey = Config::where('title', 'tmdb_api_key')->value('value');
        $url = "https://api.themoviedb.org/3/movie/" . $movie_id . "?api_key={$apiKey}&append_to_response=credits,release_dates";
        $response = Http::withOptions(['verify' => false,])->timeout(60)->get($url);
        $movieDetails = $response->json();
        if ($data) {
            return $movieDetails[$data];
        } else {
            return $movieDetails;
        }
    }


    public function getTvShowDetails($show_id, $data = null)
    {
        $apiKey = Config::where('title', 'tmdb_api_key')->value('value');
        $url = "https://api.themoviedb.org/3/tv/" . $show_id . "?api_key={$apiKey}&append_to_response=credits,release_dates,external_ids";
        $response = Http::withOptions(['verify' => false,])->timeout(60)->get($url);
        $movieDetails = $response->json();
        if ($data) {
            return $movieDetails[$data];
        } else {
            return $movieDetails;
        }
    }
    public function importFromTMDB($language, $type, $id)
    {
        if (in_array($type, [
            'movies_by_title',
            'popular_movies',
            'top_rated_movies',
            'upcoming_movies',
            'movies_by_year',
            'movies_by_genre',
            'movies_by_keyword',
            'movies_by_people',
        ])) {
            $type = 'movie';
            $details = $this->getMovieDetails($id);

            $genres_ids = $this->insertGenres($details['genres']);
            $country_ids = $this->insertCountries($details['production_countries']);
            $languages_ids = $this->insertLanguages($details['spoken_languages']);
            $actor_ids = $this->insertActors($details['credits']['cast']);
            $director_ids = $this->insertDirectors($details['credits']['crew']);
            $writer_ids = $this->insertWriters($details['credits']['crew']);
            $trailers = '';

            $formatted_keywords = '';
            $formatted_response = $this->TMDBDataFormatForSingleData($this->getMovieDetails($id));

            $video = $this->storeMovieToDBFromTMDB(
                $formatted_response,
                $type,
                $actor_ids,
                $director_ids,
                $writer_ids,
                $country_ids,
                $genres_ids,
                $languages_ids,
                $trailers,
                $formatted_keywords
            );

            if (!$video) return ['status' => false];
            
            $source = 'vidsrc';
            if (isset($video->preferred_source) && $video->preferred_source == 'superembed') {
                $source = 'superembed';
            }
            
            return ['status' => true, 'source' => $source];
        }
        if (in_array($type, [
            'tvshows_by_title',
            'popular_tvshows',
            'top_rated_tvshows',
            'on_air_tvshows',
            'tvshows_by_year',
            'tvshows_latest',
            'tvshows_by_people',
        ])) {
            $type = 'tv_show';
            // dd($this->getTvShowDetails($id));
            $details = $this->getTvShowDetails($id);

            $genres_ids = $this->insertGenres($details['genres']);
            $country_ids = $this->insertCountries($details['production_countries']);
            $languages_ids = $this->insertLanguages($details['spoken_languages']);
            $actor_ids = $this->insertActors($details['credits']['cast']);
            $director_ids = $this->insertDirectors($details['credits']['crew']);
            $writer_ids = $this->insertWriters($details['credits']['crew']);

            $trailers = '';

            $formatted_keywords = '';
            $formatted_response = $this->TMDBDataFormatForSingleData($this->getTvShowDetails($id), 'tv_show');

            $video = $this->storeMovieToDBFromTMDB(
                $formatted_response,
                $type,
                $actor_ids,
                $director_ids,
                $writer_ids,
                $country_ids,
                $genres_ids,
                $languages_ids,
                $trailers,
                $formatted_keywords
            );

            if (!$video) return ['status' => false];

            if ($type == 'tv_show' && isset($details['seasons'])) {
                $this->importSeasonsAndEpisodes($video, $details['seasons']);
            }

            $source = 'vidsrc';
            
            return ['status' => true, 'source' => $source];
        }
    }
    private function insertGenres($genres)
    {
        $ids = [];
        foreach ($genres as $value):
            $genre = Genre::where('name', $value['name'])->first();
            if (!$genre):
                $genre = new Genre();
                $genre->name = $value['name'];
                $genre->slug = Str::slug($value['name']);
                $genre->save();
                $ids[] = json_encode($genre->id);
            else:
                $ids[] = json_encode($genre->id);
            endif;
        endforeach;
        return $ids;
    }
    private function insertCountries($contries)
    {
        $ids = [];
        foreach ($contries as $value):
            $country = Country::where('name', $value['name'])->first();
            if (!$country):
                $country = new Country();
                $country->name = $value['name'];
                $country->slug = Str::slug($value['name']);
                $country->save();
                $ids[] = json_encode($country->id);
            else:
                $ids[] = json_encode($country->id);
            endif;
        endforeach;
        return $ids;
    }
    private function insertLanguages($languages)
    {
        $ids = [];
        foreach ($languages as $value):
            $language = MovieLanguage::where('name', $value['english_name'])->first();
            if (!$language):
                $language = new MovieLanguage();
                $language->name = $value['english_name'];
                $language->slug = Str::slug($value['english_name']);
                $language->save();
                $ids[] = json_encode($language->id);
            else:
                $ids[] = json_encode($language->id);
            endif;
        endforeach;
        return $ids;
    }
    private function insertActors($casts)
    {
        $ids = [];
        foreach ($casts as $value):
            if ($value['known_for_department'] == 'Acting') {
                $star = Star::where('star_type', 'actor')->where('star_name', $value['name'])->first();
                if (!$star):
                    $star = new Star();
                    $star->star_name = $value['name'];
                    $star->slug = Str::slug($value['name']);
                    $star->star_type = $value['known_for_department'] == 'Acting' ? 'actor' : '';
                    $star->star_image = json_encode(['original_image' => TMDBImageUrl($value['profile_path'], 'w154')]);
                    $star->save();
                    $ids[] = json_encode($star->id);
                else:
                    $ids[] = json_encode($star ? $star->id : null);
                endif;
            }
        endforeach;
        return $ids;
    }
    private function insertDirectors($casts)
    {
        $ids = [];
        foreach ($casts as $value):
            if ($value['known_for_department'] == 'Directing' || $value['known_for_department'] == 'Art') {
                $star = Star::where('star_type', 'director')->where('star_name', $value['name'])->first();
                if (!$star):
                    $star = new Star();
                    $star->star_name = $value['name'];
                    $star->slug = Str::slug($value['name']);
                    $star->star_type = $value['known_for_department'] == 'Directing' ? 'director' : ($value['known_for_department'] == 'Art' ? 'director' : '');
                    $star->star_image = json_encode(['original_image' => TMDBImageUrl($value['profile_path'], 'w154')]);
                    $star->save();
                    $ids[] = json_encode($star->id);
                else:
                    $ids[] = json_encode($star ? $star->id : null);
                endif;
            }
        endforeach;
        return $ids;
    }
    private function insertWriters($casts)
    {
        $ids = [];
        foreach ($casts as $value):
            if ($value['known_for_department'] == 'Writing') {
                $star = Star::where('star_type', 'writer')->where('star_name', $value['name'])->first();
                if (!$star):
                    $star = new Star();
                    $star->star_name = $value['name'];
                    $star->slug = Str::slug($value['name']);
                    $star->star_type = $value['known_for_department'] == 'Writing' ? 'writer' : '';
                    $star->star_image = $value['profile_path'];
                    $star->save();
                    $ids[] = json_encode($star->id);
                else:
                    $ids[] = json_encode($star ? $star->id : null);
                endif;
            }
        endforeach;
        return $ids;
    }

    private function storeMovieToDBFromTMDB(
        $movie_response,
        $type,
        $actor_ids,
        $director_ids,
        $writer_ids,
        $country_ids,
        $genres_ids,
        $languages_ids,
        $trailers,
        $formatted_keywords = ''
    ) {

        // Validate VidSrc Availability
        $preferredSource = 'vidsrc';
        if ($type == 'movie') {
             $embedUrl = "https://cine.us.kg/embed/movie/{$movie_response['id']}?ds_lang=es";
             if (!$this->checkVidSrcAvailability($embedUrl)) {
                 // Strict Requirement: Only VidSrc for Movies.
                 return null;
             }
        } elseif ($type == 'tv_show') {
             // Check S1E1 as a proxy for TV show availability
             $embedUrl = "https://cine.us.kg/embed/tv/{$movie_response['id']}/1/1?ds_lang=es";
             if (!$this->checkVidSrcAvailability($embedUrl)) {
                 // Strict Requirement: Only VidSrc for TV Shows.
                 return null;
             }
        }
        
        if ($type == 'tv_show') {
            $video = TvShow::where('tmdb_id', $movie_response['id'])->first();
            if (!$video) {
                $video = new TvShow();
            }
        } else {
            $video = Movie::where('tmdb_id', $movie_response['id'])->first();
            if (!$video) {
                $video = new Movie();
            }
        }

        $video->tmdb_id = $movie_response['id'];
        $video->imdbid = isset($movie_response['imdb_id']) ? $movie_response['imdb_id'] : null;
        $video->title = $movie_response['name'];

        // Generate Unique Slug
        $slug = Str::slug($movie_response['name']);
        $query = $type == 'tv_show' ? TvShow::query() : Movie::query();
        if ($video->exists) {
            $query->where('id', '!=', $video->id);
        }
        
        if ($query->where('slug', $slug)->exists()) {
            $year = substr($movie_response['release_date'], 0, 4);
            if ($year) {
                $slug = $slug . '-' . $year;
            } else {
                $slug = $slug . '-' . uniqid();
            }
            
            // Double check
            $query = $type == 'tv_show' ? TvShow::query() : Movie::query();
            if ($video->exists) {
                $query->where('id', '!=', $video->id);
            }
            if ($query->where('slug', $slug)->exists()) {
                 $slug = Str::slug($movie_response['name']) . '-' . uniqid();
            }
        }
        $video->slug = $slug;

        $video->description = $movie_response['overview'];
        $video->stars = json_encode($actor_ids);
        $video->director = json_encode($director_ids);
        $video->writer = json_encode($writer_ids);
        $video->rating = isset($movie_response['imdb_rating']) ? $movie_response['imdb_rating'] : null;
        $video->release = $movie_response['release_date'];
        $video->country = json_encode($country_ids);
        $video->genre = json_encode($genres_ids);
        $video->language = json_encode($languages_ids);
        $video->runtime = $movie_response['runtime'];
        $video->description = $movie_response['overview'];
        $video->imdb_rating = $movie_response['vote_average'];
        
        // Match video_type (Category) to the first Genre
        $videoTypeID = null;
        if (!empty($genres_ids)) {
            $mainGenreId = json_decode($genres_ids[0]);
            $mainGenre = Genre::find($mainGenreId);
            if ($mainGenre) {
                $category = Category::where('slug', $mainGenre->slug)->first();
                if (!$category) {
                    $category = new Category();
                    $category->video_type = $mainGenre->name;
                    $category->slug = $mainGenre->slug;
                    $category->thumbnail_style = 1; 
                    $category->save();
                }
                $videoTypeID = $category->id;
            }
        }

        if (!$videoTypeID) {
            $defaultCategory = Category::first();
            $videoTypeID = $defaultCategory ? $defaultCategory->id : null;
        }
        $video->video_type = $videoTypeID;

        $fullHd = VideoQuality::where('quality', 'Full HD')->first();
        $video->video_quality = $fullHd ? $fullHd->id : VideoQuality::first()->id;

        $video->status = 1;
        $video->enable_download = 1;
        $video->is_free = 1;
        $video->is_tvseries = $type == 'tv_show' ? 1 : 0;

        $trailer_url = $type == 'movie' ?
            (isset($trailers['youtube'][0]['source']) ? "https://www.youtube.com/watch?v=" . $trailers['youtube'][0]['source'] : null) : (isset($trailers['results'][0]['key']) ? "https://www.youtube.com/watch?v=" . $trailers['results'][0]['key'] : null);

        $video->trailler_youtube_source = $trailer_url;
        $video->trailer = $trailer_url != '' ? 1 : 0;
        $video->seo_title = $movie_response['name'];
        $video->meta_description = $movie_response['overview'];
        $video->focus_keyword = $formatted_keywords;
        $video->tags = $formatted_keywords;
        $video->thumbnail = json_encode(['original_image' => TMDBImageUrl($movie_response['poster_path'], 'w342')]);
        $video->poster = json_encode(['original_image' => TMDBImageUrl($movie_response['backdrop_path'], 'w500')]);
        
        // Update created_at to ensure it appears in Latest but reflect Release Date
        $video->created_at = isset($movie_response['release_date']) && !empty($movie_response['release_date']) 
            ? Carbon::parse($movie_response['release_date']) 
            : now();
        $video->save();
        
        // Cleanup orphaned data if ID was reused (prevents ghost episodes from deleted shows)
        if ($video->wasRecentlyCreated && $type == 'tv_show') {
             Episode::where('series_id', $video->id)->delete();
             
             $orphanedSeasons = Season::whereJsonContains('tv_show_id', (string)$video->id)->get();
             foreach ($orphanedSeasons as $season) {
                 $ids = json_decode($season->tv_show_id, true) ?? [];
                 $newIds = array_values(array_filter($ids, function($id) use ($video) {
                     return (string)$id !== (string)$video->id;
                 }));
                 
                 if (empty($newIds)) {
                     $season->delete();
                 } else {
                     $season->tv_show_id = json_encode($newIds);
                     $season->save();
                 }
             }
        }
        
        // Temporarily store preferred source for episode import (not saved to DB)
        $video->preferred_source = $preferredSource;

        // Add VidSrc Embed Link
        if ($type == 'movie' && !empty($video->tmdb_id)) {
             $embedUrl = "https://cine.us.kg/embed/movie/{$video->tmdb_id}?ds_lang=es";
             // Always add VidSrc link without checking availability
             $exists = MovieFile::where('video_id', $video->id)
                                ->where('file_url', $embedUrl)
                                ->exists();
             if (!$exists) {
                 MovieFile::create([
                     'video_id' => $video->id,
                     'label' => '⚡ Play (Best)',
                     'file_source' => 'embed',
                     'source_type' => 'embed',
                     'file_url' => $embedUrl,
                     'order' => 1,
                     'stream_key' => Str::uuid()
                 ]);
             }
        }

        // Fetch YTS Download Links
        if ($type == 'movie' && !empty($video->imdbid)) {
            try {
                $ytsResponse = Http::timeout(30)->get('https://yts.lt/api/v2/list_movies.json', [
                    'query_term' => $video->imdbid,
                    'limit' => 1
                ]);

                if ($ytsResponse->successful()) {
                    $ytsData = $ytsResponse->json();
                    if (isset($ytsData['data']['movies'][0]['torrents'])) {
                        $torrents = $ytsData['data']['movies'][0]['torrents'];
                        foreach ($torrents as $torrent) {
                            $quality = $torrent['quality'] ?? 'Unknown';
                            $videoType = $torrent['type'] ?? 'BluRay';
                            $title = "$quality.$videoType";
                            
                            // Check for duplicate link
                            $exists = $video->downloadLinks()->where('link', $torrent['url'])->exists();
                            
                            if (!$exists) {
                                $video->downloadLinks()->create([
                                    'title' => $title,
                                    'resolution' => $quality,
                                    'file_size' => $torrent['size'] ?? '0MB',
                                    'link' => $torrent['url'],
                                    'status' => 1
                                ]);
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                // Log error if needed, but don't stop the import
                // \Illuminate\Support\Facades\Log::error('YTS Import Error: ' . $e->getMessage());
            }
        }
        
        return $video;
    }

    private function importSeasonsAndEpisodes($video, $seasons)
    {
        $apiKey = Config::where('title', 'tmdb_api_key')->value('value');
        
        foreach ($seasons as $seasonData) {
            $seasonNumber = $seasonData['season_number'];

            // Skip special seasons (Season 0)
            if ($seasonNumber == 0) {
                continue;
            }

            $seasonName = $seasonData['name'];
            
            // Check if season exists
            $season = Season::where('order', $seasonNumber)
                            ->whereJsonContains('tv_show_id', (string)$video->id)
                            ->first();
                            
            if (!$season) {
                $season = Season::create([
                    'season_name' => $seasonName,
                    'order' => $seasonNumber,
                    'tv_show_id' => json_encode([(string)$video->id]),
                    'slug' => Str::slug($seasonName . '-' . $video->id),
                ]);
            }
            
            // Fetch Episodes
            $epUrl = "https://api.themoviedb.org/3/tv/{$video->tmdb_id}/season/{$seasonNumber}?api_key={$apiKey}";
            $epResponse = Http::withOptions(['verify' => false])->timeout(30)->get($epUrl);
            
            if ($epResponse->successful()) {
                $epData = $epResponse->json();
                if (isset($epData['episodes'])) {
                    foreach ($epData['episodes'] as $episodeData) {
                        // Skip future episodes
                        if (isset($episodeData['air_date']) && !empty($episodeData['air_date'])) {
                            if (Carbon::parse($episodeData['air_date'])->isFuture()) {
                                continue;
                            }
                        }

                        // Check if episode exists
                        $ep = Episode::where('season_id', $season->id)
                                     ->where('order', $episodeData['episode_number'])
                                     ->first();
                        
                        $idToUse = $video->imdbid ?: $video->tmdb_id;
                        $vidSrcUrl = "https://cine.us.kg/embed/tv/{$idToUse}/{$seasonNumber}/{$episodeData['episode_number']}?ds_lang=es";
                        
                        // Strict check for each episode
                        if (!$this->checkVidSrcAvailability($vidSrcUrl)) {
                            continue;
                        }

                        $finalUrl = $vidSrcUrl;
                        
                        // Always use VidSrc URL without checking availability
                        // User strict requirement: VidSrc for TV Shows.

                        // Skip if no valid URL found
                        if (!$finalUrl) {
                            continue;
                        }

                        if ($ep) {
                            if (empty($ep->file_url)) {
                                $ep->file_url = $finalUrl;
                                $ep->source_type = 'embed';
                                $ep->save();
                            }
                        } else {
                            Episode::create([
                                'episode_name' => $episodeData['name'],
                                'order' => $episodeData['episode_number'],
                                'season_id' => $season->id,
                                'series_id' => $video->id,
                                'description' => $episodeData['overview'],
                                'file_url' => $finalUrl,
                                'source_type' => 'embed',
                                'poster' => isset($episodeData['still_path']) ? json_encode(['original_image' => TMDBImageUrl($episodeData['still_path'], 'w300')]) : '',
                                'slug' => Str::slug($episodeData['name'] ?? 'episode-' . $episodeData['episode_number']) . '-' . $video->id . '-' . uniqid(),
                                'runtime' => $episodeData['runtime'] ?? 0,
                                'created_at' => (isset($episodeData['air_date']) && !empty($episodeData['air_date'])) ? Carbon::parse($episodeData['air_date']) : now(),
                            ]);
                        }
                    }
                }
            }
        }
    }

    public function checkVidSrcAvailability($url, $expectedTitle = null, $season = null, $episode = null)
    {
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
            $output = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // Check for HTTP 200 OK
            if ($httpCode === 200 && $output) {
                // Check Page Title for 404 or Empty
                if (preg_match('/<title>(.*?)<\/title>/', $output, $matches)) {
                    $pageTitle = trim($matches[1]);
                    
                    // VidSrc returns empty title for missing episodes
                    if (empty($pageTitle)) {
                        return false;
                    }

                    // VidSrc returns "404 Not Found" for missing movies
                    if (stripos($pageTitle, '404 Not Found') !== false) {
                        return false;
                    }

                    // If we have expectations, we could verify them, but keeping it simple is more robust
                    // ensuring we don't block valid content due to minor name mismatches.
                    return true;
                } else {
                    // No title tag found? Suspicious.
                    return false;
                }
            }
        } catch (\Exception $e) {
            return false;
        }
        return false;
    }





    private function TMDBDataFormatForSingleData($response, $type = 'movie')
    {

        if ($type == 'tv_show'):

            $formatted_obj['id'] = @$response['id'];
            $formatted_obj['name'] = @$response['name'];
            $formatted_obj['imdb_id'] = @$response['external_ids']['imdb_id'];
            $formatted_obj['origin_country'] = @$response['origin_country'];
            $formatted_obj['original_language'] = @$response['original_language'];
            $formatted_obj['original_name'] = @$response['original_name'];
            $formatted_obj['overview'] = @$response['overview'];
            $formatted_obj['popularity'] = @$response['popularity'];
            $formatted_obj['release_date'] = @$response['first_air_date'];
            $formatted_obj['vote_average'] = @$response['vote_average'];
            $formatted_obj['vote_count'] = @$response['vote_count'];
            $formatted_obj['backdrop_path'] = @$response['backdrop_path'];
            $formatted_obj['poster_path'] = @$response['poster_path'];
            
            $runtime = 0;
            if (isset($response['episode_run_time']) && !empty($response['episode_run_time'])) {
                $runtime = $response['episode_run_time'][0];
            } elseif (isset($response['last_episode_to_air']['runtime']) && !empty($response['last_episode_to_air']['runtime'])) {
                $runtime = $response['last_episode_to_air']['runtime'];
            }
            $formatted_obj['runtime'] = $runtime;

            $formatted_obj['type'] = 'tv_show';

            return $formatted_obj;

        elseif ($type == 'movie'):

            $formatted_obj['id'] = @$response['id'];
            $formatted_obj['name'] = @$response['title'];
            $formatted_obj['imdb_id'] = @$response['imdb_id'];
            $formatted_obj['origin_country'] = @$response['original_language'];
            $formatted_obj['original_language'] = @$response['original_language'];
            $formatted_obj['original_name'] = @$response['original_title'];
            $formatted_obj['overview'] = @$response['overview'];
            $formatted_obj['popularity'] = @$response['popularity'];
            $formatted_obj['release_date'] = @$response['release_date'];
            $formatted_obj['vote_average'] = @$response['vote_average'];
            $formatted_obj['vote_count'] = @$response['vote_count'];
            $formatted_obj['backdrop_path'] = @$response['backdrop_path'];
            $formatted_obj['poster_path'] = @$response['poster_path'];
            $formatted_obj['runtime'] = @$response['runtime'];
            $formatted_obj['type'] = 'movie';

            return $formatted_obj;
        endif;
    }


    public function getTMDBData($request)
    {
        $apiKey = Config::where('title', 'tmdb_api_key')->value('value');
        $language = $request['language'] ?? 'en';
        $type = $request['type'];
        $query = $request['title'] ?? null;
        $tmdb_id = $request['tmdb_id'] ?? null;
        $year = $request['year'] ?? null;
        $page = $request['page'] ?? 1;

        $params = [
            'api_key' => $apiKey,
            'language' => $language,
            'page' => $page,
            'query' => $query,
        ];

        switch ($type) {
            case 'movies_by_title':
            case 'tvshows_by_title':
                $url = $type === 'movies_by_title' ? 'https://api.themoviedb.org/3/search/movie' : 'https://api.themoviedb.org/3/search/tv';
                $params['query'] = $query;
                break;

            case 'movies_by_year':
                $url = 'https://api.themoviedb.org/3/discover/movie';
                $params['year'] = $year;
                break;

            case 'tvshows_by_year':
                $url = 'https://api.themoviedb.org/3/discover/tv';
                $params['year'] = $year;
                break;

            case 'movies_by_genre':
                $url = 'https://api.themoviedb.org/3/discover/movie';
                $params['with_genres'] = $tmdb_id;
                break;

            case 'movies_by_keyword':
                $url = 'https://api.themoviedb.org/3/search/movie';
                $params['query'] = $query;
                break;
            case 'movies_by_people':
                $url = 'https://api.themoviedb.org/3/person/popular';
                $params['query'] = $query;
                break;

            case 'tvshows_by_people':
                $url = 'https://api.themoviedb.org/3/person/popular';
                $params['query'] = $query;
                break;

            case 'popular_movies':
            case 'top_rated_movies':
            case 'upcoming_movies':
                $endpoint = str_replace('_movies', '', $type);
                $url = "https://api.themoviedb.org/3/movie/$endpoint";
                break;

            case 'tvshows_latest':
                $url = 'https://api.themoviedb.org/3/tv/popular';
                break;

            case 'popular_tvshows':
            case 'top_rated_tvshows':
                $endpoint = str_replace('_tvshows', '', $type);
                $url = in_array($endpoint, ['latest', 'on_air'])
                    ? "https://api.themoviedb.org/3/tv/$endpoint"
                    : "https://api.themoviedb.org/3/tv/$endpoint";
                break;
            case 'on_air_tvshows':
                $url = "https://api.themoviedb.org/3/tv/on_the_air";
                break;

            default:
                throw new \Exception('Invalid type');
        }

        $response = Http::withOptions(['verify' => false])->get($url, $params);

        return $response->json();
    }
}
