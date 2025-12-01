<?php

namespace App\Repositories\Eloquent;

use App\Models\City;

class CityRepository
{
    public function paginate($perPage = 5)
    {
        return City::with('state')->paginate($perPage);
    }

    public function create(array $data)
    {
        return City::create($data);
    }

    public function find($id)
    {
        return City::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $city = $this->find($id);
        $city->update($data);
        return $city;
    }

    public function delete($id)
    {
        $city = $this->find($id);
        return $city->delete();
    }
}
