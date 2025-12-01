<?php

namespace App\Repositories\Contracts;

interface CityRepositoryInterface
{

    public function paginate($perPage = 5);
    public function create(array $data);
    public function find($id);
    public function update($id, array $data);
    public function delete($id);
}
