<?php

namespace App\Repositories\Eloquent;

use App\Models\State;

class StateRepository
{
    public function all()
    {
        return State::with('country')->get();
    }

    public function paginate($perPage = 10)
    {
        return State::with('country')->paginate($perPage);
    }

    public function find($id)
    {
        return State::findOrFail($id);
    }

    public function create(array $data)
    {
        return State::create($data);
    }

    public function update($id, array $data)
    {
        $state = $this->find($id);
        $state->update($data);
        return $state;
    }

    public function delete($id)
    {
        $state = $this->find($id);
        return $state->delete();
    }
}
