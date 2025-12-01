<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Models\CategoryFeatureValue;
use App\Repositories\Contracts\CategoriesRepositoryInterface;

class CategoriesRepository implements CategoriesRepositoryInterface
{
    public function all($exceptId = null)
    {
        $query = Category::query();

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        return $query->get();
    }

    public function paginate($perPage = 10)
    {
        return Category::with('parent')->paginate($perPage);
    }

    public function find($id)
    {
        return Category::findOrFail($id);
    }

    public function createOrUpdate($data, $id = null)
    {
        return Category::updateOrCreate(
            ['id' => $id],
            [
                'name' => $data['name'],
                'category_id' => $data['parentId'] ?? null,
            ]
        );
    }

    public function delete($id)
    {
        $category = Category::with('children')->findOrFail($id);

        if ($category->children()->exists()) {
            throw new \Exception('این دسته‌بندی دارای زیرمجموعه است و قابل حذف نیست.');
        }

        return $category->forceDelete();
    }

    public function getAllByFeature($featureId, $perPage = 10)
    {
        return CategoryFeatureValue::where('category_feature_id', $featureId)
            ->latest()
            ->paginate($perPage);
    }

    public function findD($id)
    {
        return CategoryFeatureValue::findOrFail($id);
    }

    public function create($data)
    {
        return CategoryFeatureValue::create([
            'category_feature_id' => $data['featureId'],
            'value' => $data['value'],
        ]);
    }

    public function update($id, $data)
    {
        $item = CategoryFeatureValue::findOrFail($id);
        return $item->update(['value' => $data['value']]);
    }

    public function deleteD($id)
    {
        $item = CategoryFeatureValue::findOrFail($id);
        return $item->delete();
    }


    public function paginateByFeatureId($featureId, $perPage = 10)
    {
        return CategoryFeatureValue::where('category_feature_id', $featureId)
            ->latest()
            ->paginate($perPage);
    }

    public function createS(array $data)
    {
        return CategoryFeatureValue::create($data);
    }

    public function findS($id)
    {
        return CategoryFeatureValue::findOrFail($id);
    }

    public function updateS($id, array $data)
    {
        $item = $this->findS($id);
        $item->update($data);
        return $item;
    }

    public function deleteS($id)
    {
        $item = $this->findS($id);
        return $item->delete();
    }
}
