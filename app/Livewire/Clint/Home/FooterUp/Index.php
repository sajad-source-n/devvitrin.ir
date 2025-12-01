<?php

namespace App\Livewire\Clint\Home\FooterUp;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.clint.home.footer-up.index')->layout('layouts.client.app');
    }
}
