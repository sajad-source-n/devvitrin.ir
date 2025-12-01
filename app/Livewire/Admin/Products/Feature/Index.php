<?php

namespace App\Livewire\Admin\Products\Feature;

use App\Repositories\Contracts\ProductCRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Livewire\Component;


class Index extends Component
{
    public $p_code;
    public $product;
    public $features = [];

    protected ProductCRepositoryInterface $repository;

    public function boot(ProductCRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function mount($p_code)
    {




        $this->p_code = $p_code;
        $this->loadFeatures();
    }

    private function loadFeatures()
    {
        // دریافت اطلاعات محصول
        $this->product = $this->repository->getProductByCode($this->p_code);

        // بررسی تغییر دسته‌بندی و حذف رکوردهای مربوطه
        $oldCategoryId = DB::table('product_feature_values')
            ->where('product_id', $this->product->id)
            ->join('category_features', 'category_features.id', '=', 'product_feature_values.category_feature_id')
            ->select('category_features.category_id')
            ->value('category_features.category_id');

        if ($oldCategoryId && $oldCategoryId != $this->product->category_id) {
            // اگر دسته‌بندی محصول تغییر کرده، ویژگی‌های قبلی حذف می‌شوند
            DB::table('product_feature_values')
                ->where('product_id', $this->product->id)
                ->delete();
        }

        // سپس ویژگی‌های جدید لود می‌شوند
        $this->features = $this->repository
            ->getCategoryFeaturesWithValues($this->product->category_id)
            ->map(function ($feature) {
                $existing = $this->repository->getExistingFeatureValue($this->product->id, $feature->id);

                return [
                    'id' => $existing?->id,
                    'feature_id' => $feature->id,
                    'title' => $feature->name,
                    'value_id' => $existing?->category_feature_value_id,
                    'values' => $feature->values->pluck('value', 'id')->toArray(),
                ];
            })
            ->toArray();
    }

    protected function rules()
    {
        $rules = [];

        foreach ($this->features as $index => $feature) {
            $rules["features.$index.value_id"] = [
                'nullable',
                'integer',
                function ($attribute, $value, $fail) use ($feature) {
                    if ($value) {

                        $isValid = \DB::table('category_feature_values')
                            ->where('id', $value)
                            ->where('category_feature_id', $feature['feature_id'])
                            ->exists();

                        if (!$isValid) {
                            $fail("مقدار انتخاب‌شده برای ویژگی «{$feature['title']}» معتبر نیست.");
                        }
                    }
                },
            ];
        }

        return $rules;
    }



    public function saveFeatures()
    {
        $this->validate();

        foreach ($this->features as $feature) {
            if ($feature['value_id']) {
                $this->repository->updateOrCreateFeatureValue(
                    $this->product->id,
                    $feature['feature_id'],
                    $feature['value_id']
                );
            }
        }

        session()->flash('success', 'ویژگی‌ها با موفقیت ذخیره شدند ✅');
        return redirect()->route('ProductsShow', $this->p_code);
    }

    public function render()
    {
        return view('livewire.admin.products.feature.index')
            ->layout('layouts.admin.app');
    }
}
