<?php

namespace App\Livewire\Clint\Home\MostViewedItem;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.clint.home.most-viewed-item.index')->layout('layouts.client.app');
    }
}
