<?php

namespace App\Repositories\Interfaces\Admin;

interface GenreInterface {
    public function all();

    public function store($request);

    public function update($request, $id);
}