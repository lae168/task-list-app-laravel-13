<?php

namespace App\Contracts\Services;

interface TaskServiceInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);
}
