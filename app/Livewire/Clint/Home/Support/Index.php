<?php

namespace App\Livewire\Clint\Home\Support;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.clint.home.support.index')->layout('layouts.client.app');
    }
}
