<?php

namespace App\Livewire\Clint\Home\SliderContainer;

use Livewire\Component;
use App\Models\Slider;

class Index extends Component
{
    public $slides = [];

    public function mount()
    {

        $this->slides = Slider::where('status', true)
            ->select('title', 'image')
            ->get()
            ->map(function ($slide) {
                return [
                    'title' => $slide->title,
                    'url'   => asset($slide->image), // مسیر کامل عکس
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.clint.home.slider-container.index', [
            'slides' => $this->slides,
        ])->layout('layouts.client.app');
    }
}
