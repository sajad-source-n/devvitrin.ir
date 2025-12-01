<?php

namespace App\Livewire\Admin\Categories\FeaturesValues;

use App\Repositories\Contracts\CategoriesRepositoryInterface;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CategoryFeature;
class Index extends Component
{
    use WithPagination;

    public $value;
    public $featureId;
    public $selectedFeatureName;
    public $editId = null;

    protected $repository;

    protected $rules = [
        'value' => 'required|string|max:255',
        'featureId' => 'required|exists:category_features,id',
    ];

    protected $messages = [
        'value.required'   => 'وارد کردن مقدار الزامی است',
        'value.string'     => 'مقدار باید رشته‌ای باشد',
        'value.max'        => 'مقدار نباید بیشتر از ۲۵۵ کاراکتر باشد',
        'featureId.required' => 'انتخاب ویژگی الزامی است',
        'featureId.exists'   => ' ویژگی انتخاب شده معتبر نیست، به عقب برگردید',
    ];

    private $flashMessages = [
        'create' => 'مقدار جدید با موفقیت ثبت شد ✅',
        'update' => 'مقدار با موفقیت ویرایش شد ✏️',
        'delete' => 'مقدار با موفقیت حذف شد 🗑️',
    ];

    public function boot(CategoriesRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function mount($category, $feature)
    {
        $this->featureId = $feature;
        $this->selectedFeatureName = CategoryFeature::find($feature)?->name ?? '';
    }

    public function submit()
    {
        $this->validate();

        if ($this->editId) {
            $this->repository->updateS($this->editId, ['value' => $this->value]);
            $this->flash('update');
        } else {
            $this->repository->createS([
                'category_feature_id' => $this->featureId,
                'value' => $this->value,
            ]);
            $this->flash('create');
        }

        $this->resetInput();
    }

    public function edit($id)
    {
        $item = $this->repository->findS($id);
        $this->editId = $item->id;
        $this->value = $item->value;
    }

    public function delete($id)
    {
        $this->repository->deleteS($id);
        $this->flash('delete');
        $this->resetInput();
    }

    private function resetInput()
    {
        $this->value = '';
        $this->editId = null;
    }

    private function flash($type)
    {
        if (isset($this->flashMessages[$type])) {
            session()->flash('success', $this->flashMessages[$type]);
        }
    }

    public function render()
    {
        $values = $this->repository->paginateByFeatureId($this->featureId, 10);

        return view('livewire.admin.categories.features-values.index', [
            'values' => $values,
        ])->layout('layouts.admin.app');
    }
}
