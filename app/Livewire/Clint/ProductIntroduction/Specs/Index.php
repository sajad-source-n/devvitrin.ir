<?php

namespace App\Livewire\Clint\ProductIntroduction\Specs;

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;

class Index extends Component
{
    public $product;
    public $productId;
    public function mount($product)
    {

        $this->product = $product;
    }

    public function render()
    {

        $product = Product::with([
            'features.categoryFeature',
            'features.categoryFeatureValue'
        ])->find($this->productId);

        $categories = Category::with('features.values')->get();

        return view('livewire.clint.product-introduction.specs.index', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }
}
