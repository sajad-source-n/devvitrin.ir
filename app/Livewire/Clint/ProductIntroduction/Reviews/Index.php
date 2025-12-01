<?php

namespace App\Livewire\Clint\ProductIntroduction\Reviews;

use App\Models\ProductReviews;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $comment = '';
    public $product_id;

    public function mount($product)
    {
        $this->product_id = $product->id;
    }

    public function save()
    {
        if (!Auth::check()) {
            session()->flash('error', 'برای ثبت نظر ابتدا وارد حساب خود شوید.');
            return redirect()->route('login');
        }

        $this->validate([
            'comment' => 'required|min:3',
        ]);

        ProductReviews::create([
            'comment' => $this->comment,
            'product_id' => $this->product_id,
            'user_id' => Auth::id(),
        ]);

        $this->comment = '';

        session()->flash('success', 'نظر شما با موفقیت ثبت شد ✨');
    }

    public function render()
    {
        $reviews = ProductReviews::with('user')
            ->where('product_id', $this->product_id)
            ->latest()
            ->paginate(4);

        return view('livewire.clint.product-introduction.reviews.index', [
            'reviews' => $reviews,
        ])->layout('layouts.client.app');
    }
}
