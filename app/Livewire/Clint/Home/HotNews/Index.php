<?php

namespace App\Livewire\Clint\Home\HotNews;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.clint.home.hot-news.index')->layout('layouts.client.app');
    }
}
