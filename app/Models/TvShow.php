<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TvShow extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'seo_title',
        'description',
        'stars',
        'director',
        'writer',
        'rating',
        'release',
        'country',
        'genre',
        'language',
        'video_type',
        'runtime',
        'video_quality',
        'is_free',
        'is_featured',
        'is_original',
        'is_blockbuster',
        'is_real_life_story',
        'status',
        'trailer',
        'trailler_youtube_source',
        'enable_download',
        'focus_keyword',
        'meta_description',
        'tags',
        'imdb_rating',
        'is_tvseries',
        'total_rating',
        'today_view',
        'weekly_view',
        'monthly_view',
        'total_view',
        'last_ep_added',
        'imdbid',
        'thumbnail',
        'poster',
        'tmdb_id',
        'is_recommended',
        'is_popular',
        'rental_duration',
        'rental_price',
        'rental_type',
        'is_rental',
        'is_free'
    ];

    public function quality()
    {
        return $this->belongsTo(VideoQuality::class, 'video_quality', 'id');
    }
    public function type()
    {
        return $this->belongsTo(Category::class, 'video_type', 'id');
    }

    public function getRelatedSeasonsAttribute()
    {
        return Season::whereJsonContains('tv_show_id', $this->id)
            ->orderBy('order')
            ->get();
    }

    public function seasons()
    {
        return Season::whereJsonContains('tv_show_id', (string) $this->id)
            ->orderBy('order');
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class, 'series_id', 'id')->latest();
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorite_tv_shows');
    }
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
    public function isFavoritedByLoggedInUser()
    {
        return $this->favoritedByUsers->contains(auth()->id());
    }

    protected static function booted()
    {
        static::deleting(function ($tvShow) {
            $tvShow->episodes()->delete();
            
            $seasons = Season::whereJsonContains('tv_show_id', (string)$tvShow->id)->get();
            foreach ($seasons as $season) {
                $ids = json_decode($season->tv_show_id, true) ?? [];
                $newIds = array_values(array_filter($ids, function($id) use ($tvShow) {
                    return (string)$id !== (string)$tvShow->id;
                }));
                
                if (empty($newIds)) {
                    $season->delete();
                } else {
                    $season->tv_show_id = json_encode($newIds);
                    $season->save();
                }
            }
        });
    }
}
