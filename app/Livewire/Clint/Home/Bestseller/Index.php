<?php

namespace App\Livewire\Clint\Home\Bestseller;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.clint.home.bestseller.index')->layout('layouts.client.app');
    }
}
