<?php

namespace App\Livewire\Clint\Home;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public function logout()
    {
        Auth::guard('web')->logout();


        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('home');
    }
    public function render()
    {
        return view('livewire.clint.home.index')->layout('layouts.client.app');
    }
}
