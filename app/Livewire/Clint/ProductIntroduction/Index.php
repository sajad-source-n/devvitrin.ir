<?php

namespace App\Livewire\Clint\ProductIntroduction;

use App\Models\Product;
use Livewire\Component;

class Index extends Component
{
    public $product;


    public function mount($p_code)
    {

        $this->product = Product::select('id', 'name', 'short_title', 'price', 'discount', 'p_code', 'featured', 'stock', 'short_description', 'long_description','category_id')
            ->with(['images:id,path,is_cover,product_id,size'])
            ->where('p_code', $p_code)
            ->firstOrFail();
        $this->coverImage = $this->product->images
            ->where('is_cover', true)
            ->first();
    }

    public function render()
    {
        return view('livewire.clint.product-introduction.index', [
            'product' => $this->product,
        ])->layout('layouts.client.app');
    }
}
