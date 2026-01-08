<?php

namespace App\Repositories\Interfaces\Admin;

interface MovieIndustryInterface
{
    public function store($request);

    public function update($request, $id);
}