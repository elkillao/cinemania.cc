<?php

namespace App\Repositories\Interfaces\Admin;

interface SeasonInterface {
    public function all();

    public function store($request);

    public function update($request, $id);
}