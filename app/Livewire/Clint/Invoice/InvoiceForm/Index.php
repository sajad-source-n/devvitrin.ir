<?php

namespace App\Livewire\Clint\Invoice\InvoiceForm;

use App\Models\Coupons;
use Livewire\Component;
use App\Models\Product;
use App\Models\DeliveryMethod;
use Carbon\Carbon;

class Index extends Component
{
    /**
     * 🛒 داده‌های مربوط به فاکتور و سبد خرید
     */
    public $cartItems = [];
    public $subtotal = 0;
    public $totalDiscount = 0;
    public $totalAmount = 0;
    public $couponInput;
    public $couponMessage;
    public $discountAmount = 0;

    /**
     * 🚚 داده‌های مربوط به ارسال و روش تحویل
     */
    public $selectedDelivery = null;
    public $shippingPrice = 0;
    public $deliveryMethods = [];

    /**
     * mount() — مقداردهی اولیه کامپوننت
     */
    public function mount()
    {
        // بررسی وجود سبد خرید در سشن
        if (!session()->has('cart.items') || empty(session('cart.items'))) {
            return redirect()->route('cart.index');
        }

        // دریافت اقلام سبد خرید و محاسبه قیمت‌ها
        $this->cartItems = collect(session('cart.items'))->map(function ($item) {
            $product = Product::find($item['product_id']);

            if (!$product) {
                return [
                    'product_id' => $item['product_id'],
                    'name' => 'محصول حذف شده',
                    'quantity' => $item['quantity'],
                    'price' => 0,
                    'discount' => 0,
                    'final_price' => 0,
                ];
            }

            $price = $product->price;
            $discountPercent = $product->discount ?? 0;
            $discountedPrice = $price - ($price * $discountPercent / 100);

            return [
                'product_id' => $product->id,
                'name' => $product->name,
                'quantity' => $item['quantity'],
                'price' => $price,
                'discount' => $discountPercent,
                'final_price' => $discountedPrice,
            ];
        })->toArray();

        // محاسبه جمع کل‌ها
        $this->subtotal = collect($this->cartItems)->sum(fn($item) => $item['price'] * $item['quantity']);
        $this->totalAmount = collect($this->cartItems)->sum(fn($item) => $item['final_price'] * $item['quantity']);
        $this->totalDiscount = $this->subtotal - $this->totalAmount;

        // دریافت روش‌های ارسال
        $this->deliveryMethods = DeliveryMethod::all();
    }

    /**
     * 🎧 گوش دادن به رویداد تغییر قیمت ارسال
     */
    protected $listeners = ['shippingPriceUpdated' => 'updateShippingPrice'];

    public function couponCode()
    {
        $this->validate([
            'couponInput' => 'required|string',
        ], [
            'couponInput.required' => 'لطفاً کد تخفیف را وارد کنید',
        ]);

        $coupon = Coupons::where('code', $this->couponInput)->first();

        // بررسی وجود کوپن
        if (!$coupon) {
            $this->couponMessage = ['message' => 'کد تخفیف وارد شده معتبر نیست', 'status' => 'error'];
            $this->discountAmount = 0;
            return;
        }

        // بررسی فعال بودن
        if (!$coupon->is_active) {
            $this->couponMessage = ['message' => 'این کد تخفیف غیرفعال است', 'status' => 'error'];
            $this->discountAmount = 0;
            return;
        }

        // بررسی انقضا
        if ($coupon->expires_at && Carbon::parse($coupon->expires_at)->isPast()) {
            $this->couponMessage = ['message' => 'مهلت استفاده از این کد تمام شده است', 'status' => 'error'];
            $this->discountAmount = 0;
            return;
        }

        // بررسی حداقل مبلغ خرید
        if ($coupon->min_purchase && $this->totalAmount < $coupon->min_purchase) {
            $this->couponMessage = ['message' => "حداقل مبلغ خرید برای این کد {$coupon->min_purchase} تومان است", 'status' => 'warning'];
            $this->discountAmount = 0;
            return;
        }

        // بررسی محدودیت استفاده
        if ($coupon->limit !== null && $coupon->limit <= 0) {
            $this->couponMessage = ['message' => 'تعداد استفاده از این کد به پایان رسیده است', 'status' => 'error'];
            $this->discountAmount = 0;
            return;
        }

        // محاسبه مقدار تخفیف
        if ($coupon->type === 'percent') {
            $this->discountAmount = ($this->totalAmount * $coupon->value) / 100;
        } else {
            $this->discountAmount = $coupon->value;
        }

        // کاهش سقف استفاده (اختیاری)
        $coupon->decrement('limit');

        // بروزرسانی مبلغ نهایی
        $this->totalAmount = max(0, $this->totalAmount - $this->discountAmount);

        $this->couponMessage = ['message' => "کد تخفیف با موفقیت اعمال شد! مبلغ تخفیف: " . number_format($this->discountAmount) . " تومان", 'status' => 'success'];
    }


    /**
     * بروزرسانی هزینه ارسال و جمع نهایی
     */
    public function updateShippingPrice($price)
    {
        $this->shippingPrice = $price;
        $this->totalAmount = collect($this->cartItems)
                ->sum(fn($item) => $item['final_price'] * $item['quantity'])
            + $this->shippingPrice;
    }

    /**
     * رندر کردن ویو
     */
    public function render()
    {
        return view('livewire.clint.invoice.invoice-form.index', [
            'cartItems' => $this->cartItems,
            'subtotal' => $this->subtotal,
            'totalDiscount' => $this->totalDiscount,
            'totalAmount' => $this->totalAmount,
            'shippingPrice' => $this->shippingPrice,
            'deliveryMethods' => $this->deliveryMethods,
        ])->layout('layouts.client.app');
    }
}
