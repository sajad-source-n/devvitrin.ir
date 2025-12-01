<?php

namespace App\Livewire\Admin\Categories;

use App\Repositories\Contracts\CategoriesRepositoryInterface;
use App\Repositories\Eloquent\CategoriesRepository;
use Livewire\Component;
use Livewire\WithPagination;
class Index extends Component
{
    use WithPagination;

    public $name, $parentId, $editingId = null;

    protected CategoriesRepositoryInterface $repository;


    public function boot()
    {

        $this->repository = new CategoriesRepository();
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|min:2|unique:categories,name,' . $this->editingId,
            'parentId' => 'nullable|exists:categories,id',
        ]);

        $this->repository->createOrUpdate([
            'name' => $this->name,
            'parentId' => $this->parentId,
        ], $this->editingId);

        session()->flash('success', 'دسته‌بندی با موفقیت ذخیره شد.');

        $this->reset(['name', 'parentId', 'editingId']);
    }

    public function edit($id)
    {
        $category = $this->repository->find($id);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->parentId = $category->category_id;
    }

    public function delete($id)
    {
        try {
            $this->repository->delete($id);
            session()->flash('success', 'دسته‌بندی با موفقیت حذف شد.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.categories.index', [
            'categories' => $this->repository->paginate(5),
            'allCategories' => $this->repository->all($this->editingId),
        ])->layout('layouts.admin.app');
    }
}
