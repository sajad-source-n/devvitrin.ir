<div>

    <style>


        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }


        /* --- فرم اصلی --- */
        .form-wrapper {
            background: #1e293b;
            backdrop-filter: blur(18px);
            border-radius: 25px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            padding: 40px 35px;
            display: block !important;
            max-width: 460px;
            color: #fff;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* --- ورودی‌ها --- */
        .input-group {
            position: relative;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-size: 15px;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus {
            background: rgba(255, 255, 255, 0.35);
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.4);
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        label {
            position: absolute;
            top: 12px;
            right: 15px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.85);
            pointer-events: none;
            transition: all 0.3s ease;
            background: transparent;
        }

        input:focus + label,
        input:not(:placeholder-shown) + label {
            top: -8px;
            right: 10px;
            font-size: 12px;
            background: rgba(255, 255, 255, 0.15);
            padding: 0 6px;
            border-radius: 8px;
            color: #ffeaea;
        }

        /* --- کنترل عددی --- */
        .number-buttons {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .number-buttons button {
            background: rgba(255, 255, 255, 0.3);
            border: none;
            color: #fff;
            width: 20px;
            height: 14px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 10px;
            transition: all 0.2s;
        }

        .number-buttons button:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        /* --- ورودی تاریخ شمسی --- */
        .date-input-group {
            position: relative;
        }

        .date-input-group input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: none;
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            outline: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .date-input-group input:focus {
            background: rgba(255, 255, 255, 0.35);
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.4);
        }

        .calendar-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: rgba(255, 255, 255, 0.85);
            pointer-events: none;
        }

        /* --- دکمه ارسال --- */
        button.submit {
            background: #fff;
            color: #e63946;
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button.submit:hover {
            background: #ffeaea;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
        }
    </style>
    <style>
        body {
            background-color: #0f172a; /* رنگ پس‌زمینه کلی */
            font-family: "Vazirmatn", sans-serif;
            color: #e2e8f0;
            direction: rtl;
        }

        .discount-list {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #1e293b;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        }

        .discount-list h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #f8fafc;
        }

        .input-group input:focus,
        .input-group input:not(:placeholder-shown) {
            background-color: #1e293b;color:#7ddd87;
        }

        input:-webkit-autofill {
            background-color: #7ddd87 !important;
            -webkit-text-fill-color: #7ddd87 !important; /* رنگ متن دلخواه */
            box-shadow: 0 0 0px 1000px #1e293b inset !important;

        }


        .discount-item {
            background-color: #273549;
            border: 1px solid #334155;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: 0.3s;
        }

        .discount-item:hover {
            background-color: #324158;
            transform: translateY(-3px);
        }

        .discount-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .discount-row div {
            flex: 1 1 30%;
            margin-bottom: 0.3rem;
            color: #e2e8f0;
            font-size: 0.95rem;
        }

        .discount-row strong {
            color: #94a3b8;
        }

        .discount-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .edit-btn, .delete-btn {
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            color: #fff;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .edit-btn {
            background-color: #2563eb;
        }

        .edit-btn:hover {
            background-color: #1d4ed8;
            transform: scale(1.05);
        }

        .delete-btn {
            background-color: #dc2626;
            width: 74px;
        }

        .delete-btn:hover {
            background-color: #b91c1c;
            transform: scale(1.05);
        }
    </style>
    <style>

        .form-wrapper, .discount-list {
            flex: 1;
            padding: 15px;
            box-sizing: border-box;
        }

        .discount-list {
            margin-top: 0 !important; /* 👈 این باعث بالا و پایین شدن میشه */
        }

        .container {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .container {
            direction: rtl;
        }

        .form-wrapper {
            width: 40%;
        }

        .discount-list {
            width: 60%;
        }

    </style>
    <style>
        :root {
            --toggle-width: 60px;
            --toggle-height: 32px;
            --toggle-padding: 3px;
            --toggle-bg-off: #9ca3af; /* خاکستری */
            --toggle-bg-on: #22c55e; /* سبز */
            --toggle-circle-size: calc(var(--toggle-height) - var(--toggle-padding) * 2);
            --toggle-transition: 0.3s ease;
            --toggle-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .toggle-btn {
            width: var(--toggle-width);
            height: var(--toggle-height);
            background-color: var(--toggle-bg-off);
            border-radius: var(--toggle-height);
            position: relative;
            cursor: pointer;
            transition: background-color var(--toggle-transition);
            box-shadow: var(--toggle-shadow);
            display: inline-block;
        }

        .toggle-btn::before {
            content: "";
            position: absolute;
            top: var(--toggle-padding);
            left: var(--toggle-padding);
            width: var(--toggle-circle-size);
            height: var(--toggle-circle-size);
            background: linear-gradient(145deg, #ffffff, #e5e7eb);
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.25);
            transition: all var(--toggle-transition);
        }

        /* حالت فعال */
        .toggle-btn.active {
            background-color: var(--toggle-bg-on);
        }

        .toggle-btn.active::before {
            left: calc(100% - var(--toggle-circle-size) - var(--toggle-padding) - 1px); /* دقیق تنظیم شده */
            background: linear-gradient(145deg, #f9fafb, #d1fae5);
        }

        /* افکت کلیک */
        .toggle-btn:active::before {
            transform: scale(0.93);
        }

        /* فوکوس برای دسترس‌پذیری */

    </style>


    <div class="container">
        <div class="form-wrapper">

            <form wire:submit.prevent="save">
                <div class="input-group">
                    <input type="text" id="code" placeholder=" " wire:model.defer="code">
                    <label for="code">کد تخفیف</label>
                    @error('code') <small id="mas-red" style="position: relative;top: -10px">{{ $message }}</small> @enderror
                </div>

                <div class="input-group">
                    <input type="number" id="value" placeholder=" " wire:model.defer="value">
                    <label for="value">درصد یا مقدار تخفیف</label>
                    @error('value') <small id="mas-red" style="position: relative;top: -10px">{{ $message }}</small> @enderror
                    <div class="number-buttons"></div>
                </div>

                <div class="input-group">
                    <input type="number" id="limit" placeholder=" " wire:model.defer="limit">
                    <label for="limit">تعداد دفعات مجاز استفاده</label>
                    @error('limit') <small id="mas-red" style="position: relative;top: -10px">{{ $message }}</small> @enderror
                    <div class="number-buttons"></div>
                </div>

                <div class="input-group">
                    <input type="number" id="min_purchase" placeholder=" " wire:model.defer="min_purchase">
                    <label for="min_purchase">حداقل مبلغ خرید</label>
                    @error('min_purchase') <small id="mas-red" style="position: relative;top: -10px">{{ $message }}</small> @enderror
                    <div class="number-buttons"></div>
                </div>

                <div class="input-group">
                    <input type="text" id="expire_date" placeholder=" " wire:model.defer="expire_date">
                    <label for="expire_date">تاریخ</label>
                    @error('expire_date') <small id="mas-red" style="position: relative;top: -10px">{{ $message }}</small> @enderror
                </div>

                <button wire:loading.remove type="submit" class="submit">ثبت</button>
                <button wire:loading type="submit" class="submit">در حال بررسی...</button>
            </form>

        </div>

        <div class="discount-list">
            <h2>لیست کدهای تخفیف</h2>

            @forelse($coupons as $coupon)
                <div class="discount-item">
                    <div class="discount-row">
                        <div><strong>کد تخفیف:</strong> {{ $coupon->code }}</div>
                        <div><strong>مقدار:</strong>
                            @if($coupon->type === 'percent')
                                {{ $coupon->value }}٪
                            @else
                                {{ number_format($coupon->value) }} تومان
                            @endif
                        </div>
                        <div><strong>تعداد مجاز:</strong> {{ $coupon->limit }}</div>
                    </div>



                    <div class="discount-row">
                        <div><strong>حداقل خرید:</strong> {{ number_format($coupon->min_purchase) }} تومان</div>
                        <div>
                            <strong>تاریخ:</strong>
                            {{ optional(\Carbon\Carbon::parse($coupon->expires_at))->format('Y/m/d') ?? '—' }}

                        </div>
                    </div>

                    <div class="discount-actions">

                        <div
                            wire:click="toggleStatus({{ $coupon->id }})"
                            class="toggle-btn {{ $couponsStates[$coupon->id] ? 'active' : '' }}"
                            style="cursor:pointer;"
                        >
                        </div>


                        <button type="button" class="delete-btn" wire:click="deleteCoupon({{ $coupon->id }})">
                            حذف
                        </button>

                    </div>
                </div>
            @empty
                <p>هیچ کد تخفیفی ثبت نشده است.</p>
            @endforelse
        </div>



    </div>
</div>
