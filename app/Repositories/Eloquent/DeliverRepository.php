<?php

namespace App\Repositories\Eloquent;

use App\Models\DeliveryMethod;
use App\Repositories\Contracts\DeliverRepositoryInterface;

class DeliverRepository implements DeliverRepositoryInterface
{
    public function paginate($perPage = 3)
    {
        return DeliveryMethod::orderByDesc('id')->paginate($perPage);
    }

    public function find($id)
    {
        return DeliveryMethod::findOrFail($id);
    }

    public function create(array $data)
    {
        return DeliveryMethod::create($data);
    }

    public function update($id, array $data)
    {
        $method = $this->find($id);
        $method->update($data);
        return $method;
    }

    public function delete($id)
    {
        return DeliveryMethod::findOrFail($id)->delete();
    }
}
