<?php

namespace App\Repositories\Interfaces\Admin;

interface BlogCategoryInterface {
    public function all();

    public function store($request);

    public function update($request, $id);
}