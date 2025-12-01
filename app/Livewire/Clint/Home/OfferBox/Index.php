<?php

namespace App\Livewire\Clint\Home\OfferBox;

use Livewire\Component;
use App\Models\Product;
use Carbon\Carbon;

class Index extends Component
{
    public function render()
    {
        $today = Carbon::now();

        $products = Product::with([
            'seo:id,ref_id,slug',
            'images' => function ($q) {
                $q->where('is_cover', true)
                    ->select('id', 'product_id', 'path');
            }
        ])
            ->where('featured', 1)
            ->whereDate('discount_duration', '>=', $today)
            ->select('id', 'name', 'p_code', 'price', 'discount', 'stock', 'discount_duration')

            ->get()
            ->map(function ($product) {

                $finalPrice = $product->discount > 0
                    ? $product->price - ($product->price * $product->discount / 100)
                    : $product->price;


                Carbon::setLocale('fa');


                $remainingTime = Carbon::parse($product->discount_duration)->diffForHumans([
                    'parts' => 3,
                    'short' => true,
                    'syntax' => Carbon::DIFF_RELATIVE_TO_NOW,
                ]);
                return [
                    'name'           => $product->name,
                    'p_code'=>$product->p_code,
                    'price'          => $product->price,
                    'final_price'    => $finalPrice,
                    'discount'       => $product->discount,
                    'stock'          => $product->stock,
                    'slug'           => $product->seo?->slug,
                    'cover_image'    => $product->images->first()?->path,
                    'remaining_time' => $remainingTime,
                ];
            });

        return view('livewire.clint.home.offer-box.index', [
            'products' => $products,


        ])->layout('layouts.client.app');
    }
}
