<?php

namespace App\Repositories\Interfaces\Admin;

interface VideoQualityInterface {
    public function all();

    public function store($request);

    public function update($request, $id);
}