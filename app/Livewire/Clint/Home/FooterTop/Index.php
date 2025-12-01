<?php

namespace App\Livewire\Clint\Home\FooterTop;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Livewire\Component;

class Index extends Component
{
    public $isSearching = false;

      public $query = '';
      
    public $results = [];

    public $cartCount = 0;

    protected $listeners = ['cartUpdated' => 'updateCartCount'];

    public function mount()
    {
        $this->updateCartCount();
    }
public function updatedQuery()
{
    $this->isSearching = true;

    if (strlen($this->query) < 2) {
        $this->results = [];
        return;
    }

    $q = '%' . $this->query . '%';

    // استفاده درست از where
    $this->results = Product::with([
        'images' => function ($q) {
            $q->where('is_cover', 1)->select('id', 'product_id', 'path');
        },
        'seo:id,slug'
    ])
    ->where(function ($query) use ($q) {
        $query->where('name', 'like', $q)
            ->orWhere('short_title', 'like', $q)
            ->orWhere('short_description', 'like', $q)
            ->orWhere('long_description', 'like', $q)
            ->orWhere('p_code', 'like', $q);
    })
    ->select([
        'id',
        'name',
        'short_title',
        'price',
        'discount',
        'short_description',
        'p_code',
        'stock'
    ])
    ->take(10)
    ->get();
}








    public function updateCartCount($count = null)
    {
        if ($count !== null) {
            $this->cartCount = $count;
        } else {
            $this->cartCount = Auth::check()
                ? Cart::where('user_id', Auth::id())
                    ->distinct('product_id')
                    ->count('product_id')
                : 0;
        }
    }


    public function getProfileImageAttribute()

    {

        $user = Auth::user();

        if ($user && $user->picture) {
            return asset($user->picture);
        }

        return asset('layouts/client/icons/png/user.png');
    }

    public function render()
    {
        return view('livewire.clint.home.footer-top.index')->layout('layouts.client.app');
    }
}
