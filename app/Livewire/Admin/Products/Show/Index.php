<?php

namespace App\Livewire\Admin\Products\Show;

use Livewire\Component;
use Livewire\WithPagination;
use App\Repositories\Contracts\ProductRepositoryInterface;

class Index extends Component
{
    use WithPagination;

    private ProductRepositoryInterface $repo;
    public int $perPage = 10;

    public function boot(ProductRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }



    public function delete($id)
    {
        $this->repo->deleteById($id);
        session()->flash('success', 'محصول با موفقیت حذف شد.');
    }

    public function render()
    {
        $products = $this->repo->paginateWithRelations($this->perPage);

        return view('livewire.admin.products.show.index', [
            'products' => $products,
        ])->layout('layouts.admin.app');
    }

}
