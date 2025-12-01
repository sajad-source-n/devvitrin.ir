<div class="summary-section">
    <h3>صورت‌حساب</h3>
    <style>
        .product-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            max-width: 400px;
            transition: all 0.3s ease;
        }

        .product-info strong {
            display: block;
            color: #333;
            font-size: 16px;
        }

        .product-info small {
            color: #777;
            font-size: 13px;
        }

        .product-price {
            text-align: left;
        }

        .product-price span {
            font-weight: bold;
            color: #222;
            font-size: 15px;
        }

        .product-price .discount {
            color: #1e9b2b;
            font-size: 13px;
            margin-top: 3px;
        }
    </style>
    <ul class="summary-list">
        <li>
            <div class="item-info">
                @foreach ($cartItems as $item)

                    <div class="product-card">
                        <div class="product-info">
                            <strong style="    max-width: 60%;">  {{ $item['name'] ?? 'بدون نام' }}  </strong>
                            <small>تعداد: {{ $item['quantity'] ?? 0 }}</small>
                        </div>
                        <div class="product-price">
                            <span> {{ number_format($item['price']) }}    تومان</span>
                            <div class="discount">({{ $item['discount'] }}٪ تخفیف)</div>
                        </div>
                    </div>

                @endforeach

            </div>

        <li>
            <span>هزینه ارسال</span>
            <span>{{ number_format($shippingPrice) }} تومان</span>
        </li>

        <li class="text-success">
            <div class="profit-box" style=" gap: 6px;">
                <span>سود شما از این خرید</span>
                <span class="discount"> : {{ number_format($totalDiscount) }} تومان</span>
            </div>
            <style>
                .coupon-result {
                    margin-top: 10px;
                    padding: 15px;
                    background-color: #f7f7f7; /* رنگ پس‌زمینه روشن */
                    border: 1px solid #ccc; /* حاشیه نازک */
                    border-radius: 8px; /* گوشه‌های گرد */
                    font-size: 16px;
                    color: #333; /* رنگ متن تیره */
                    text-align: center;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* سایه برای عمق بیشتر */
                    transition: background-color 0.3s, transform 0.3s; /* انیمیشن برای تغییرات */
                }

                .coupon-result.success {
                    background-color: #d4edda; /* پس‌زمینه سبز روشن برای موفقیت */
                    border-color: #c3e6cb; /* حاشیه سبز */
                    color: #155724; /* رنگ متن سبز */
                }

                .coupon-result.error {
                    background-color: #f8d7da; /* پس‌زمینه قرمز روشن برای خطا */
                    border-color: #f5c6cb; /* حاشیه قرمز */
                    color: #721c24; /* رنگ متن قرمز */
                }

                .coupon-result:hover {
                    transform: translateY(-2px); /* جابه‌جایی جزئی به سمت بالا هنگام هاور */
                }

                * {
                    user-select: none;
                    direction: ltr;
                }

                .profit-box {
                    display: flex;
                    justify-content: space-between; /* فاصله بین دو span */
                    align-items: center; /* تراز عمودی وسط */
                    background-color: #f8f9fa; /* رنگ پس‌زمینه ملایم */
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    padding: 10px 15px;
                    font-family: "IRANSans", sans-serif;
                    font-size: 15px;
                    color: #333;
                }

                .profit-box .discount {
                    color: #e53935; /* قرمز برای عدد منفی */
                    font-weight: 600;
                }

            </style>
        </li>

        <div class="coupon-section">
            <div class="coupon-input-box">
                <h4>🎁 ثبت کد تخفیف</h4>

                <div class="coupon-form">
                    <input type="text" wire:model.defer="couponInput" placeholder="کد تخفیف را وارد کنید"/>
                    <button type="button" wire:click="couponCode" class="apply-coupon-btn">
                        اعمال کد
                    </button>
                </div>

                <small class="coupon-hint">
                    اگر کد تخفیف دارید ، آن را وارد کرده و روی دکمه "اعمال کد" بزنید.
                </small>
                @if($couponMessage)
                    <div class="coupon-result {{ $couponMessage['status'] }}">
                        {{ $couponMessage['message'] }}
                    </div>
                @endif

            </div>
        </div>

        @if($discountAmount > 0)
            <ul class="coupon-summary">
                <li class="coupon-line">
                    <span>کد تخفیف {{ $couponInput }}</span>
                    <span>-{{ number_format($discountAmount) }} تومان</span>
                </li>
            </ul>
        @endif


        <style>
            /* 🎨 ساختار کلی */
            .coupon-section {
                direction: rtl;
                font-family: 'Vazirmatn', sans-serif;
                max-width: 550px;
                margin: 40px auto;
            }

            /* 🎁 باکس ورودی کد تخفیف */
            .coupon-input-box {
                background: #ffffff;
                border-radius: 18px;
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
                padding: 25px 30px;
                text-align: right;
                transition: all 0.3s ease-out;
            }

            .coupon-input-box:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            }

            .coupon-input-box h4 {
                margin-bottom: 15px;
                font-size: 1.15rem;
                color: #222;
                font-weight: 600;
            }

            .coupon-form {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            /* ✨ فیلد ورودی */
            .coupon-form input {
                flex: 1;
                padding: 12px 14px;
                border-radius: 12px;
                border: 2px solid #e5e5e5;
                background: #fafafa;
                font-size: 1rem;
                color: #333;
                transition: all 0.3s ease;
            }

            .coupon-form input::placeholder {
                color: #999;
            }

            .coupon-form input:focus {
                border-color: #ffd95a;
                background: #fffef5;
                box-shadow: 0 0 8px rgba(255, 217, 90, 0.4);
                outline: none;
                transform: scale(1.02);
            }

            /* 🔘 دکمه اعمال */
            .apply-coupon-btn {
                background: linear-gradient(90deg, #ffb347, #ffcc33);
                border: none;
                color: #222;
                font-weight: 600;
                border-radius: 12px;
                padding: 12px 20px;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 10px rgba(255, 200, 50, 0.4);
                position: relative;
                overflow: hidden;
                min-width: 120px;
                text-align: center;
            }

            .apply-coupon-btn::before {
                content: "";
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.4);
                transform: skewX(-20deg);
                transition: left 0.5s ease;
            }

            .apply-coupon-btn:hover::before {
                left: 120%;
            }

            .apply-coupon-btn:hover {
                transform: translateY(-2px) scale(1.05);
                box-shadow: 0 6px 15px rgba(255, 200, 50, 0.6);
            }

            .coupon-hint {
                display: block;
                color: #777;
                font-size: 0.85rem;
                margin-top: 8px;
            }

            /* 💸 لیست نمایش تخفیف */
            .coupon-summary {
                list-style: none;
                padding: 0;
                margin-top: 20px;
            }

            /* 🎫 استایل کوپن اعمال‌شده */
            .coupon-line {
                background: linear-gradient(90deg, #fff6d6, #fffbea);
                border: 1.5px dashed #ffcb42;
                border-radius: 14px;
                padding: 14px 18px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                color: #444;
                font-size: 1rem;
                box-shadow: 0 4px 12px rgba(255, 200, 50, 0.15);
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .coupon-line::before {
                content: "";
                position: absolute;
                top: 0;
                left: -120%;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.4);
                transform: skewX(-20deg);
                transition: left 0.6s ease;
            }

            .coupon-line:hover::before {
                left: 130%;
            }

            .coupon-line:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 20px rgba(255, 200, 50, 0.25);
            }

            /* ✨ متن‌ها */
            .coupon-line span:first-child {
                font-weight: 600;
                margin-top: 6px;
                color: #222;
            }

            .coupon-line span:last-child {
                font-weight: 700;
                color: #d93f00;
                background: #fff0d0;
                padding: 6px 12px;
                border-radius: 10px;
                box-shadow: inset 0 0 5px rgba(255, 180, 60, 0.3);
            }

            /* 📱 ریسپانسیو */
            @media (max-width: 600px) {
                .coupon-form {
                    flex-direction: column;
                    gap: 12px;
                }

                .apply-coupon-btn {
                    width: 100%;
                }

                .coupon-line {
                    flex-direction: column;
                    gap: 8px;
                    text-align: center;
                    font-size: 0.95rem;
                }
            }
        </style>


    </ul>

    <div class="summary-totals">
        <div class="summary-row">
            <span class="label">قیمت کل بدون تخفیف:</span>
            <span class="value original">{{ number_format($subtotal + $discountAmount + $shippingPrice) }} تومان</span>
        </div>
        <hr>
        <div class="summary-row">
            <span class="label">جمع پس از تخفیف:</span>
            <span class="value discounted">{{ number_format($totalAmount) }} تومان</span>
        </div>
        <hr>
        <div class="summary-row">
            <span class="label">هزینه ارسال:</span>
            <span class="value shipping">{{ number_format($shippingPrice ?? 0) }} تومان</span>
        </div>

        <div class="summary-row total">
            <span class="label">مبلغ قابل پرداخت:</span>
            <strong class="value final">{{ number_format($totalAmount) }} تومان</strong>
        </div>
    </div>

    <style>
        .summary-totals {
            direction: rtl;
            text-align: right;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            font-family: "IRANSans", sans-serif;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 6px 0;
            padding: 4px 0;
        }

        .summary-row .label {
            color: #555;
            font-size: 14px;
        }

        .summary-row .value {
            font-weight: bold;
            font-size: 14px;
        }

        .summary-row .value.original {
            color: #999; /* خاکستری روشن برای قیمت قبل از تخفیف */
            text-decoration: line-through;
        }

        .summary-row .value.discounted {
            color: #d9534f; /* قرمز ملایم برای جمع پس از تخفیف */
        }

        .summary-row .value.shipping {
            color: #007bff; /* آبی برای هزینه ارسال */
        }

        .summary-row.total {
            font-size: 16px;
            font-weight: bold;
            color: #28a745; /* سبز زیبا برای مبلغ نهایی */
            border-top: 2px solid #ccc;
            padding-top: 10px;
            margin-top: 10px;
        }

        .summary-row.total .value.final {
            color: #28a745;
        }

        .summary-section {
            margin: 0 !important;
            width: 427px !important;
        }
    </style>


    <style>

        .summary-section {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            padding: 25px 30px;
            margin-top: 25px;
            font-family: 'Vazirmatn', sans-serif;
            direction: rtl;
            color: #333;
            transition: all 0.4s ease-out;
        }

        .summary-section:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }

        .summary-section h3 {
            font-size: 1.45rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #f3f3f3;
            padding-bottom: 10px;
            color: #111;
            position: relative;
        }

        .summary-section h3::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #f9d423, #ff4e50);
            border-radius: 5px;
        }

        /* 📋 لیست محصولات */
        .summary-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .summary-list li {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 12px 5px;
            border-bottom: 1px dashed #e5e5e5;
            transition: all 0.25s ease-out;
            border-radius: 10px;
        }

        .product-card:hover {
            background-color: #fafafa;
            transform: translateX(-5px);

            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .summary-list li strong {
            font-weight: 600;
            color: #222;
            display: block;
        }

        .summary-list li small {
            display: block;
            color: #777;
            font-size: 0.85rem;
            margin-top: 4px;
        }

        .summary-list li span {
            font-weight: 500;
        }

        /* ✅ متن سود یا تخفیف */
        .text-success {
            color: #0fa958 !important;
            font-weight: 600;
        }

        .text-sm {
            font-size: 0.9rem;
        }

        .coupon-line span:first-child {
            color: #444;
        }

        /* 💰 بخش جمع نهایی */
        .summary-totals {
            margin-top: 25px;
            background: #f9fafc;
            border-radius: 15px;
            padding: 18px 20px;
            box-shadow: inset 0 0 8px rgba(0, 0, 0, 0.03);
            animation: fadeIn 0.5s ease-out;
        }

        .summary-totals p {
            margin: 6px 0;
            font-size: 0.95rem;
            display: flex;
            justify-content: space-between;
            color: #444;
        }

        .summary-totals hr {
            margin: 15px 0;
            border: none;
            height: 1px;
            background: linear-gradient(to right, #ddd, #ccc, #ddd);
        }

        /* 💎 مبلغ نهایی */
        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.15rem;
            font-weight: 600;
            color: #111;
            background: linear-gradient(90deg, #ffef9f, #ffd95a);
            padding: 14px 18px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(255, 217, 90, 0.4);
            transition: all 0.3s ease-out;
        }

        .summary-total strong {
            color: #c0392b;
            font-weight: 700;
        }

        .summary-total:hover {
            background: linear-gradient(90deg, #fff3b8, #ffcf40);
            transform: scale(1.02);
            box-shadow: 0 6px 15px rgba(255, 207, 64, 0.5);
        }

        /* ✨ انیمیشن نرم */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .summary-list li {
            animation: fadeIn 0.4s ease-out;
        }
    </style>

</div>

