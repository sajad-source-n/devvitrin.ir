<?php

namespace App\Livewire\Clint\ShoppingCart;

use Livewire\Component;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $cartItems = [];
    public $subtotal = 0;       // جمع کل بدون تخفیف
    public $totalDiscount = 0;  // میزان کل تخفیف
    public $totalAmount = 0;    // مبلغ نهایی بعد از تخفیف

    public function mount()
    {
        $user = Auth::user();

        if ($user) {
            // گرفتن آیتم‌های سبد خرید با تصاویر محصول
            $this->cartItems = Cart::where('user_id', $user->id)
                ->with(['product.images' => function ($query) {
                    $query->where('size', 'medium')->orderBy('id', 'asc');
                }])
                ->get();

            $this->calculateCartTotals();
        }
    }

    /**
     * محاسبه قیمت نهایی، تخفیف و جمع کل سبد
     */
    private function calculateCartTotals()
    {
        $this->subtotal = 0;
        $this->totalDiscount = 0;
        $this->totalAmount = 0;

        foreach ($this->cartItems as $item) {
            $product = $item->product;
            $quantity = $item->quantity ?? 1;

            // قیمت پایه
            $originalPrice = $product->price;

            // درصد تخفیف (در اولویت از محصول، سپس آیتم سبد)
            $discountPercent = $product->discount ?? $item->discount ?? 0;

            // محاسبه مبلغ تخفیف و قیمت نهایی هر عدد
            $discountAmount = ($originalPrice * $discountPercent) / 100;
            $discountedPrice = $originalPrice - $discountAmount;

            // جمع مبلغ نهایی برای کل تعداد آن آیتم
            $finalPrice = $discountedPrice * $quantity;

            // ذخیره مقادیر محاسبه‌شده در خود آیتم
            $item->discount = $discountPercent;
            $item->unit_price = $originalPrice;
            $item->discounted_price = $discountedPrice;
            $item->final_price = $finalPrice;

            $this->subtotal += $originalPrice * $quantity;
            $this->totalDiscount += $discountAmount * $quantity;
            $this->totalAmount += $finalPrice;

            session([
                'cart.subtotal' => $this->subtotal,
                'cart.totalDiscount' => $this->totalDiscount,
                'cart.totalAmount' => $this->totalAmount,
                'cart.items' => $this->cartItems->toArray(),
            ]);
        }
    }

    public function increaseQuantity($itemId)
    {
        $item = Cart::find($itemId);
        if ($item) {
            $item->quantity++;
            $item->save();
            $this->mount(); // دوباره محاسبه شود
        }
    }


    public function decreaseQuantity($itemId)
    {
        $item = Cart::find($itemId);
        if ($item && $item->quantity > 1) {
            $item->quantity--;
            $item->save();
            $this->mount();
        } elseif ($item && $item->quantity == 1) {
            $item->delete();
            $this->mount();
        }
    }


    public function removeItem($itemId)
    {
        $item = Cart::find($itemId);
        if ($item) {
            $item->delete();
            $this->mount();
        }
    }

    public function render()
    {
        return view('livewire.clint.shopping-cart.index', [
            'cartItems' => $this->cartItems,
            'subtotal' => $this->subtotal,
            'totalDiscount' => $this->totalDiscount,
            'totalAmount' => $this->totalAmount,
        ])->layout('layouts.client.app');
    }
}
