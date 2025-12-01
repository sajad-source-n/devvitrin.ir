<div class="details">
    <div class="product-title">{{ $product->name }}</div>
    <div class="short-desc">
        {{ $product->short_title }}
    </div>

    <style>
        .stock-count {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            user-select: none;
        }

        /* حالت‌های مختلف موجودی */
        .in-stock {
            background: #e8f7ee;
            color: #198754;
            border: 1px solid #bde5c8;
        }

        .low-stock {
            background: #fff6e6;
            color: #ff8c00;
            border: 1px solid #ffd699;
            animation: pulse 1.5s infinite;
        }

        .out-of-stock {
            background: #fde8e8;
            color: #dc3545;
            border: 1px solid #f5b5b5;
        }

        /* انیمیشن ملایم برای موجودی کم */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 140, 0, 0.3);
            }
            70% {
                box-shadow: 0 0 0 8px rgba(255, 140, 0, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 140, 0, 0);
            }
        }

        body {
            user-select: none;
        }

        .product-info {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            font-family: "Vazirmatn", sans-serif;
            direction: rtl;
        }

        .price-old {
            color: #999;
            text-decoration: line-through;
            font-size: 16px;
        }

        .stock-count {
            color: #333;
            background-color: #f2f2f2;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 14px;
        }

        .discount {
            color: #fff;
            background-color: #ff4d4f;
            padding: 3px 10px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
        }

        .amazing-offer {
            color: #fff;
            background-color: #ff9500;
            padding: 3px 10px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.8;
            }
        }

        .price-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            background: linear-gradient(135deg, #0d0d0d 0%, #1a0f0f 40%, #400000 100%);
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            font-family: "Vazirmatn", sans-serif;
            direction: rtl;
        }

        .price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #28a745;
            width: 300px;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.9rem;
        }

        .price-old {
            text-decoration: line-through;
            color: #999;
        }

        .stock-count {
            color: #555;
        }

        .discount {
            background: #ff4757;
            font-weight: bold;
        }

        .amazing-offer {
            background: #ff4757;
            color: #fff;
            padding: 0.3rem 0.6rem;
            border-radius: 0.5rem;
            font-size: 0.85rem;
        }

        /* ====== استایل کلی (دارک) ====== */
        .cart-box {
            text-align: center;
            padding: 15px;
            border-radius: 18px;
            background: linear-gradient(145deg, #1b1b1b, #242424);
            box-shadow: 8px 8px 20px #111, -8px -8px 20px #2e2e2e;
            display: inline-block;
        }

        /* ====== چیدمان ====== */
        .cart-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        /* ====== دکمه‌ها ====== */
        .btn {
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 10px 18px;
            font-size: 16px;
            cursor: pointer;
            color: #fff;
            background: #2c2c2c;
            box-shadow: 3px 3px 8px rgba(0, 0, 0, 0.5),
            -3px -3px 8px rgba(255, 255, 255, 0.05);
            transition: all 0.25s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.2);
        }

        .btn:active {
            transform: scale(0.96);
            box-shadow: inset 2px 2px 6px rgba(0, 0, 0, 0.5),
            inset -2px -2px 6px rgba(255, 255, 255, 0.05);
        }

        /* ====== رنگ دکمه‌ها ====== */
        .btn-increase {
            background: linear-gradient(145deg, #2e7d32, #43a047);
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.5);
        }

        .btn-decrease {
            background: linear-gradient(145deg, #ef6c00, #f57c00);
            box-shadow: 0 0 10px rgba(255, 152, 0, 0.5);
        }

        .btn-remove {
            background: linear-gradient(145deg, #c62828, #e53935);
            box-shadow: 0 0 10px rgba(244, 67, 54, 0.5);
        }


        /* ====== متن ====== */
        .quantity {
            font-size: 18px;
            font-weight: bold;
            color: #f5f5f5;
            min-width: 35px;
            display: inline-block;
        }

        .loading-text {
            color: #bbb;
            font-size: 14px;
        }

        /* ====== انیمیشن لود ====== */
        @keyframes pulse {
            0% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.6;
                transform: scale(1.05);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }



      
        {
            animation: pulse 1s infinite
        ;
        }

        /* ====== افکت نئونی اطراف دکمه‌ها ====== */
        .btn:hover {
            box-shadow: 0 0 15px currentColor, inset 0 0 5px rgba(255, 255, 255, 0.1);
        }


    </style>

    <div class="price-box">
        <div class="product-info">
            {{-- نمایش قیمت در صورت وجود تخفیف --}}
            @if ($product->discount > 0)
                <div class="price" style="font-size: 20px">
                    تومان {{ number_format($finalPrice) }}
                </div>
                <span class="price-old">
                    تومان {{ number_format($price) }}
                </span>

                {{-- وضعیت موجودی --}}
                @if ($product->stock == 0)
                    <span class="stock-count out-of-stock">ناموجود</span>
                @elseif($product->stock < 10)
                    <span class="stock-count low-stock">موجودی کم ({{ $product->stock }})</span>
                @else
                    <span class="stock-count in-stock">موجودی: {{ $product->stock ?? 'نامشخص' }}</span>
                @endif

                <span class="discount">
                    ٪{{ $product->discount }} تخفیف
                </span>

            @else
                <div class="price" style="font-size: 20px">
                    تومان {{ number_format($price) }}
                </div>

                {{-- وضعیت موجودی --}}
                @if ($product->stock == 0)

                @elseif($product->stock < 10)
                    <span class="stock-count low-stock">موجودی کم ({{ $product->stock }})</span>
                @else
                    <span class="stock-count in-stock">موجودی: {{ $product->stock ?? 'نامشخص' }}</span>
                @endif
            @endif

            {{-- نمایش شگفت‌انگیز --}}
            @if ($product->featured == 1 && $product->stock > 0)
                <span class="amazing-offer">شگفت‌انگیز</span>
            @endif

        </div>

        <div class="cart-box" style="padding: 0">
            @if ($inCart)
                <div class="cart-actions">
                    <button wire:click="decreaseQty" wire:loading.attr="disabled" class="btn btn-decrease">-</button>

                    <span wire:loading.remove wire:target="increaseQty,decreaseQty"
                          class="quantity">{{ $quantity }}</span>

                    <span wire:loading wire:target="increaseQty,decreaseQty"
                          class="loading-text">در حال بروزرسانی...</span>

                    <button wire:click="increaseQty" wire:loading.attr="disabled" class="btn btn-increase">+</button>
                    <button wire:click="removeFromCart" wire:loading.attr="disabled" class="btn btn-remove">حذف</button>
                </div>



            @else
                <style>
                    .btn-buy-m {
                        direction: rtl;
                        font-family: "Vazirmatn", sans-serif;
                        font-size: 13px;
                        font-weight: 500;
                        padding: 6px 16px;
                        border: none;
                        border-radius: 12px;
                        background: linear-gradient(135deg, #16a34a, #22c55e);
                        color: #fff;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 6px;
                        box-shadow: 0 4px 10px rgba(34, 197, 94, 0.25);
                        position: relative;
                        overflow: hidden;
                    }

                    /* افکت موجی هنگام hover */
                    .btn-buy-m::before {
                        content: "";
                        position: absolute;
                        top: 0;
                        left: -100%;
                        width: 100%;
                        height: 100%;
                        background: rgba(255, 255, 255, 0.15);
                        transform: skewX(-20deg);
                        transition: 0.5s;
                    }

                    .btn-buy-m:hover::before {
                        left: 120%;
                    }

                    /* انیمیشن hover و کلیک */
                    .btn-buy-m:hover {
                        transform: translateY(-3px) scale(1.05);
                        box-shadow: 0 6px 16px rgba(34, 197, 94, 0.4);
                    }

                    .btn-buy-m:active {
                        transform: scale(0.95);
                    }

                    .btn-buy-m:disabled,
                    .btn-buy-m[disabled] {
                        background: #9ca3af;
                        cursor: not-allowed;
                        box-shadow: none;
                        opacity: 0.7;
                    }
                </style>
                @if ($isAvailable)
                    <button wire:click="addToCart" wire:loading.attr="disabled" class="btn-buy-m">
                        <span wire:loading.remove wire:target="addToCart">افزودن به سبد خرید</span>
                        <span wire:loading wire:target="addToCart" class="loading-text">در حال افزودن...</span>
                    </button>
                @else
                    {{-- 🔴 اگر کالا ناموجود است --}}
                    <button class="btn-buy-m" disabled>ناموجود ❌</button>
                @endif
            @endif

        </div>
    </div>
</div>
