<?php

namespace App\Livewire\Admin\Layouts;

use Livewire\Component;

class Sidebar extends Component
{
    public $admin;

    public function mount()
    {
        $this->admin = auth('admin')->user();
    }

    public function logout()
    {
        auth('admin')->logout();
        return redirect('/');
    }

    public function render()
    {

        return view('livewire.admin.layouts.sidebar')->layout('layouts.admin.app');
    }
}
