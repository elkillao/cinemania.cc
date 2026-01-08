<?php

namespace App\Repositories\Interfaces\Admin;

interface SubscriberInterface {
    public function all();

    public function store($request);

    public function update($request, $id);
}