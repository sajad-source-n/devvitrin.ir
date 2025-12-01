<?php

namespace App\Repositories\Contracts;

interface CategoriesRepositoryInterface
{
    public function all($exceptId = null);
    public function paginate($perPage = 10);
    public function find($id);
    public function createOrUpdate($data, $id = null);
    public function delete($id);
    public function getAllByFeature($featureId, $perPage = 10);
    public function findD($id);
    public function create($data);
    public function update($id, $data);
    public function deleteD($id);
    public function paginateByFeatureId($featureId, $perPage = 10);

    public function createS(array $data);
    public function findS($id);
    public function updateS($id, array $data);
    public function deleteS($id);
}
