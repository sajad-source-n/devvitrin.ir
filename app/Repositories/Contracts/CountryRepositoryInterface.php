<?php

namespace App\Repositories\Contracts;

interface CountryRepositoryInterface
{
    public function all();
    public function paginate($perPage = 5);
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
