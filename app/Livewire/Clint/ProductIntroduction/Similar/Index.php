<?php

namespace App\Livewire\Clint\ProductIntroduction\Similar;

use Livewire\Component;
use App\Models\Product;

class Index extends Component
{
    public $product;

    public function render()
    {
        if (!$this->product) {
            return view('livewire.clint.product-introduction.similar.index', [
                'similarProducts' => collect(),
            ]);
        }

        $similarProducts = Product::where('category_id', $this->product->category_id)
            ->where('id', '!=', (int) $this->product->id)
            ->select('id', 'name', 'price', 'discount', 'p_code')
            ->with(['images:id,product_id,path,size,is_cover'])
            ->get()
            ->map(function ($product) {
                // 🔹 انتخاب عکس مناسب
                $image = $product->images
                    ->where('size', 'large')
                    ->where('is_cover', true)
                    ->first()
                    ?? $product->images->where('size', 'large')->first()
                    ?? $product->images->where('is_cover', true)->first()
                    ?? $product->images->first();

                // 🔹 مسیر عکس (فرض بر اینکه داخل public ذخیره شده)
                $product->display_image = $image
                    ? asset($image->path)
                    : asset('images/no-image.png');

                // 🔹 محاسبه تخفیف و قیمت نهایی
                $discount = $product->discount ?? 0;
                $price = $product->price;

                if ($discount > 0) {
                    $product->final_price = $price - ($price * $discount / 100);
                    $product->has_discount = true;
                } else {
                    $product->final_price = $price;
                    $product->has_discount = false;
                }

                return $product;
            });

        return view('livewire.clint.product-introduction.similar.index', [
            'similarProducts' => $similarProducts,
        ])->layout('layouts.client.app');
    }
}
