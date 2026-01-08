<?php

namespace App\Repositories\Interfaces\Admin;

interface CountryInterface {
    public function all();

    public function store($request);

    public function update($request, $id);
}