<?php

namespace App\Repositories\Interfaces\Admin;

interface StaffInterface {
    public function all();

    public function store($request);

    public function update($request, $id);
}