<?php

namespace App\Livewire\Admin\Categories\Features;

use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CategoryFeature;
use App\Models\Category;

class Index extends Component
{
    use WithPagination;

    public $name;
    public $featureId;
    public $categoryId;
    public $selectedCategoryName;

    protected $paginationTheme = 'bootstrap';

    // ولیدیشن rules و پیام‌ها
    protected function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('category_features', 'name')
                    ->where(function ($query) {
                        return $query->where('category_id', $this->categoryId);
                    })
                    ->ignore($this->featureId) // برای حالت ویرایش
            ],
            'categoryId' => 'required|exists:categories,id',
        ];
    }


    protected $messages = [
        'name.required' => 'وارد کردن نام ویژگی الزامی است.',
        'name.max' => 'نام ویژگی نباید بیشتر از ۲۵۵ کاراکتر باشد.',
        'name.unique' => 'این ویژگی قبلاً برای این دسته‌بندی ثبت شده است.',
        'categoryId.required' => 'دسته‌بندی انتخاب نشده است.',
        'categoryId.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
    ];


    public function mount($category = null)
    {
        if ($category) {
            $this->categoryId = $category;
            $cat = Category::find($category);
            $this->selectedCategoryName = $cat ? $cat->name : null;
        }
    }

    public function render()
    {
        $query = CategoryFeature::query();

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        $features = $query->latest()->paginate(10);

        return view('livewire.admin.categories.features.index', compact('features'))
            ->layout('layouts.admin.app');
    }

    public function submit()
    {
        // ولیدیشن با پیام‌ها
        $this->validate();

        if ($this->featureId) {
            $this->updateFeature();
        } else {
            $this->createFeature();
        }

        $this->resetInput();
    }

    private function createFeature()
    {
        CategoryFeature::create([
            'name' => $this->name,
            'category_id' => $this->categoryId,
        ]);

        session()->flash('success', 'ویژگی با موفقیت اضافه شد.');
    }


    private function updateFeature()
    {
        $feature = CategoryFeature::findOrFail($this->featureId);
        $feature->update([
            'name' => $this->name,
        ]);
        session()->flash('success', 'ویژگی با موفقیت ویرایش شد.');
    }

    public function edit($id)
    {
        $feature = CategoryFeature::findOrFail($id);
        $this->featureId = $feature->id;
        $this->name = $feature->name;
    }

    public function delete($id)
    {
        CategoryFeature::findOrFail($id)->delete();
        session()->flash('success', 'ویژگی حذف شد.');
        $this->resetInput();
    }

    private function resetInput()
    {
        $this->name = '';
        $this->featureId = null;
    }
}
