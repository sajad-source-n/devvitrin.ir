<?php

namespace App\Livewire\Clint\ProductIntroduction\Details;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public $product;
    public $price;
    public $product_id;
    public $finalPrice;

    public $inCart = false;
    public $quantity = 0;

    public function mount($product)
    {
        $this->product = $product;
        $this->product_id = $product->id;
        $this->price = $product->price;

        $this->finalPrice = $product->discount > 0
            ? $product->price - ($product->price * $product->discount / 100)
            : $product->price;

        $this->checkCart();
    }

    public function checkCart()
    {
        if (!Auth::check()) {
            $this->inCart = false;
            $this->quantity = 0;
            return;
        }

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $this->product_id)
            ->first();

        if ($cartItem) {
            $this->inCart = true;
            $this->quantity = $cartItem->quantity;
        } else {
            $this->inCart = false;
            $this->quantity = 0;
        }
    }

    public function addToCart()
    {
        if (!Auth::check()) {
            session()->flash('error', 'لطفاً ابتدا وارد شوید.');
            return redirect()->route('login');
        }

        $cartItem = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $this->product_id,
        ]);

        $cartItem->quantity = ($cartItem->quantity ?? 0) + 1;
        $cartItem->save();

        $this->checkCart();
        $this->updateCartCount();

        session()->flash('success', 'محصول با موفقیت به سبد خرید اضافه شد ✅');
    }

    public function increaseQty()
    {
        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $this->product_id)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
            $this->checkCart();
            $this->updateCartCount();
        }
    }

    public function decreaseQty()
    {
        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $this->product_id)
            ->first();

        if ($cartItem) {
            if ($cartItem->quantity > 1) {
                $cartItem->decrement('quantity');
            } else {
                $cartItem->delete();
            }

            $this->checkCart();
            $this->updateCartCount();
        }
    }

    public function removeFromCart()
    {
        Cart::where('user_id', Auth::id())
            ->where('product_id', $this->product_id)
            ->delete();

        $this->checkCart();
        $this->updateCartCount();
    }

    protected function updateCartCount()
    {
        $totalCount = Auth::check()
            ? Cart::where('user_id', Auth::id())
                ->distinct('product_id')
                ->count('product_id')
            : 0;

        $this->dispatch('cartUpdated', count: $totalCount);
    }

    // ✅ متد محاسبه وضعیت موجود بودن کالا
    public function getIsAvailableProperty()
    {
        return $this->product && $this->product->stock > 0;
    }

    // ✅ حالا پراپرتی isAvailable رو به ویو پاس می‌دیم
    public function render()
    {
        return view('livewire.clint.product-introduction.details.index', [
            'isAvailable' => $this->isAvailable, // حالا توی blade می‌تونی ازش استفاده کنی
        ])->layout('layouts.client.app');
    }
}
