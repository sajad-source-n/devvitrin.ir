<?php

namespace App\Livewire\Clint\Home\TheLatestProducts;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.clint.home.the-latest-products.index')->layout('layouts.client.app');
    }
}
