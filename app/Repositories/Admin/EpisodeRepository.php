<?php

namespace App\Repositories\Admin;

use App\Models\Episode;
use App\Models\EpisodeDownload;
use App\Models\Season;
use App\Models\TvShow;
use App\Repositories\Interfaces\Admin\EpisodeInterface;
use Carbon\Carbon;
use App\Traits\ImageTrait;
use Illuminate\Http\UploadedFile;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Jobs\ProcessVideoConversion;
use Illuminate\Support\Facades\Storage;

class EpisodeRepository implements EpisodeInterface
{
    use ImageTrait;
    public function all()
    {
        return Episode::get();
    }

    public function store($request)
    {
        try {
            if (isset($request['poster'])) {
                if ($request['poster'] instanceof UploadedFile) {
                    $requestImage = $request['poster'];
                    $response = $this->saveImage($requestImage, '_episode_');
                    $poster = $response['images'];
                } elseif (is_string($request['poster']) && filter_var($request['poster'], FILTER_VALIDATE_URL)) {
                    $response = $this->saveImage(null, '_episode_', false, $request['poster']);
                    if ($response) {
                        $poster = $response['images'];
                    }
                }
            }
            if (isset($request['season_id'])) {
                $season = Season::find($request['season_id']);
                if (!$season) {
                    return false; // Season not found
                } else {
                    $season_ids = json_decode($season->tv_show_id, true) ?? [];
                    if (!in_array($request['tv_series_id'], $season_ids)) {
                        $season_ids[] = $request['tv_series_id'];
                    }
                    $season->tv_show_id = json_encode($season_ids);
                    $season->save();
                }
            }
            $baseSlug = slugify($request['episode_name']);
            $slug = $baseSlug;
            $counter = 1;
            // Step 2: Check for duplicates and increment until unique
            while (Episode::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            // Force VidSrc URL generation
            $tvShow = TvShow::find($request['tv_series_id']);
            $season = Season::find($request['season_id']);
            
            $fileUrl = '';
            $sourceType = 'embed';

            if ($tvShow && ($tvShow->tmdb_id || $tvShow->imdbid) && $season) {
                $seasonNumber = $season->order; 
                $episodeNumber = $request['order']; 
                
                $idToUse = $tvShow->imdbid ?: $tvShow->tmdb_id;
                $fileUrl = "https://cine.us.kg/embed/tv/{$idToUse}/{$seasonNumber}/{$episodeNumber}?ds_lang=es";
            }

            // Check for duplicates based on slug or order+season?
            // Usually we just create.

            $data = [
                'season_id' => $request['season_id'],
                'series_id' => $request['tv_series_id'],
                'episode_name' => $request['episode_name'],
                'slug' => $slug,
                'description' => $request['description'],
                'order' => $request['order'],
                'runtime' => $request['runtime'],
                'file_url' => $fileUrl,
                'source_type' => $sourceType,
                'poster' => isset($poster) ? json_encode($poster) : '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            return Episode::create($data);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function update($request, $id)
    {
        $episode = Episode::find($id);

        if (!$episode) {
            return false; // Episode not found
        }

        // Handle poster update
        if (isset($request['poster']) && $request['poster'] instanceof UploadedFile) {
            $this->imageDelete($id, 'episode', 'poster');
            $requestImage = $request['poster'];
            $response = $this->saveImage($requestImage, '_episode_');
            $poster = $response['images'];
        } else {
            $poster = $episode->poster;
        }

        // Handle slug change if name changed
        if ($episode->episode_name !== $request['episode_name']) {
            $baseSlug = slugify($request['episode_name']);
            $slug = $baseSlug;
            $counter = 1;
            while (
                Episode::where('slug', $slug)
                ->where('id', '!=', $episode->id)
                ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter++;
            }
        } else {
            $slug = $episode->slug;
        }

        // Force VidSrc URL generation logic
        // Ignore file uploads
        
        // Calculate expected URL
        $tvShow = TvShow::find($episode->series_id);
        $season = Season::find($episode->season_id);
        
        $fileUrl = $episode->file_url;
        $sourceType = 'embed';

        if ($tvShow && $tvShow->tmdb_id && $season) {
             $seasonNumber = $season->order; 
             $episodeNumber = $request['order']; // Episode order might have changed
             
             $fileUrl = "https://cine.us.kg/embed/tv/{$tvShow->tmdb_id}/{$seasonNumber}/{$episodeNumber}?ds_lang=es";
        }
        
        // Clean up old files if they existed and were local/cloud
        if ($episode->source_type == 'video' && $episode->file_url) {
            $filePath = public_path($episode->file_url);
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
            $convertedPath = public_path("uploads/episodes/{$episode->id}");
            if (File::exists($convertedPath)) {
                File::deleteDirectory($convertedPath);
            }
        } elseif (in_array($episode->source_type, ['s3', 'wasabi', 'do']) && $episode->file_url) {
            Storage::disk($episode->source_type)->delete($episode->file_url);
        }

        $data = [
            'episode_name' => $request['episode_name'],
            'slug'         => $slug,
            'description'  => $request['description'],
            'order'        => $request['order'],
            'file_url'     => $fileUrl,
            'source_type'  => $sourceType,
            'runtime' => $request['runtime'],
            'poster'       => isset($request['poster']) ? json_encode($poster) : $episode->poster,
            'updated_at'   => Carbon::now(),
        ];

        // Update DB
        $episode->update($data);

        return $episode;
    }



    public function store_download_link($request)
    {
        try {
            $data = [
                'season_id' => $request['season_id'],
                'link_title' => $request['link_title'],
                'resolution' => $request['resolution'],
                'file_size' => $request['file_size'],
                'download_url' => $request['download_url'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            return EpisodeDownload::create($data);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function update_download_link($request, $id)
    {
        try {
            $data = [
                'link_title' => $request['link_title'],
                'resolution' => $request['resolution'],
                'file_size' => $request['file_size'],
                'download_url' => $request['download_url'],
                'updated_at' => Carbon::now(),
            ];
            return EpisodeDownload::where('id', $id)->update($data);
        } catch (\Exception $e) {
            return false;
        }
    }
}
