<?php

namespace App\Livewire\Clint\ProductIntroduction\Description;

use Livewire\Component;

class Index extends Component
{
    public $product;
    public $short_description;
    public $long_description;
    public function render()
    {
        return view('livewire.clint.product-introduction.description.index')->layout('layouts.client.app');
    }
}
