<?php

namespace App\Livewire\Admin\UserList;

use Livewire\Component;
use App\Models\User;

class Index extends Component
{
public $search;


    public function render()
    {
        $users = User::query()
            ->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
                    ->orWhere('mobile', 'like', "%{$this->search}%");
            })
            ->select('name', 'email', 'mobile', 'picture', 'updated_at')
            ->get();

        return view('livewire.admin.user-list.index', compact('users'));
    }
}
