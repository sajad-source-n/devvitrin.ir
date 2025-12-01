<?php

namespace App\Livewire\Admin\Products\Content;

use App\Repositories\Contracts\ProductRepositoryInterface;
use Livewire\Component;


class Index extends Component
{
    public $p_code;
    public $product;
    public $longDescription;
    public $short_description;

    protected ProductRepositoryInterface $products;

    public function boot(ProductRepositoryInterface $products)
    {
        $this->products = $products;
    }

    public function mount($p_code)
    {






        $this->product = $this->products->getByCode($p_code);
        $this->longDescription = $this->product->long_description ?? '';
        $this->short_description = $this->product->short_description ?? '';
    }

    public function save()
    {

        $this->validate([
            'longDescription' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
        ]);

        $this->products->updateContent($this->product, [
            'long_description' => $this->longDescription,
            'short_description' => $this->short_description,
        ]);

        session()->flash('success', 'توضیحات محصول با موفقیت ذخیره شد ✅');

        return redirect()->route('ProductsShow');
    }

    public function render()
    {
        return view('livewire.admin.products.content.index')
            ->layout('layouts.admin.app');
    }
}
