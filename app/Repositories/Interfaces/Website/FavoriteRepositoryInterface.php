<?php
namespace App\Repositories\Interfaces\Website;

interface FavoriteRepositoryInterface
{
    public function getfavorites();

    public function toggleFavorite(string $type, int $id);
}
