<?php

namespace App\Repositories\Eloquent;

use App\Models\Country;
use App\Repositories\Contracts\CountryRepositoryInterface;

class CountryRepository implements CountryRepositoryInterface
{
    public function all()
    {
        return Country::all();
    }

    public function paginate($perPage = 5)
    {
        return Country::latest()->paginate($perPage);
    }

    public function findById($id)
    {
        return Country::findOrFail($id);
    }

    public function create(array $data)
    {
        return Country::create($data);
    }

    public function update($id, array $data)
    {
        $country = $this->findById($id);
        $country->update($data);
        return $country;
    }

    public function delete($id)
    {
        $country = $this->findById($id);
        return $country->delete();
    }
}

