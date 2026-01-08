<?php

namespace App\Repositories\Interfaces\Admin;

interface FaqInterface {
    public function all();

    public function store($request);

    public function update($request, $id);
}