<?php

namespace App\Livewire\Clint\Invoice;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.clint.invoice.index')->layout('layouts.client.app');;
    }
}
