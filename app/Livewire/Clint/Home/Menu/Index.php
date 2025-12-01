<?php

namespace App\Livewire\Clint\Home\Menu;

use Livewire\Component;
use App\Models\Category;

class Index extends Component
{
    public function render()
    {
        // گرفتن دسته‌بندی‌های اصلی (category_id = null)
        // به همراه زیرمجموعه‌ها (children)
        $categories = Category::whereNull('category_id')
            ->with('children')
            ->get();

        return view('livewire.clint.home.menu.index', [
            'categories' => $categories,
        ])->layout('layouts.client.app');
    }
}
