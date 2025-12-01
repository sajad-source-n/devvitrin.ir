<div>

    <form class="payment-section" wire:submit.prevent="saveAddress">

        <h2>روش ارسال</h2>

        <!-- لیست آدرس‌ها -->
        <div class="address-list" id="addressList">

            <button type="button" class="add-address-btn" wire:click="openModal">➕ افزودن آدرس جدید</button>

            @forelse($addresses as $address)
                <div
                    class="address-item {{ $selectedAddress == $address->id ? 'active' : '' }}"
                    wire:click="$set('selectedAddress', {{ $address->id }})"
                >

                    <div class="address-info">
                        <strong>
                            {{ $address->state->name ?? '' }}،
                            {{ $address->city->name ?? '' }}
                        </strong>
                        <p> {{ $address->address }}</p>
                        <small> کد پستی: {{ $address->postal_code }}</small>
                    </div>

                    <div class="address-actions">
                        <button
                            type="button"
                            class="edit-btn"
                            wire:click="editAddress( {{ $address->id }} )"
                        >
                            ✏️ ویرایش
                        </button>
                    </div>
                </div>
            @empty
                <div class="no-address">
                    <p>هنوز هیچ آدرسی ثبت نکرده‌اید.</p>
                </div>
            @endforelse
        </div>

        <style>
            .shipping-list {
                display: flex;
                flex-direction: column;
                gap: 0.75rem;
                margin-bottom: 1.5rem;
            }

            .shipping-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.9rem 1.2rem;
                border: 1.5px solid #ddd;
                border-radius: 0.8rem;
                background: #fff;
                color: #333;
                font-size: 0.95rem;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.25s ease;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            }

            .shipping-item:hover {
                border-color: #ff4d4d;
                box-shadow: 0 3px 10px rgba(255, 0, 0, 0.1);
                transform: translateY(-1px);
            }

            .shipping-item.active {
                border-color: #ff0033;
                background: rgba(255, 0, 0, 0.06);
                box-shadow: 0 4px 15px rgba(255, 0, 0, 0.15);
                color: #c7001a;
                font-weight: 600;
            }

            .shipping-item.active .shipping-price {
                color: #ff0033;
                font-weight: 600;
            }

            .shipping-price {
                font-size: 0.9rem;
                color: #555;
            }
        </style>
        <h3 class="section-title">روش ارسال</h3>
        <div class="shipping-list" id="shippingList">
            @forelse($deliveryMethods as $method)
                <div
                    class="shipping-item {{ $selectedDelivery == $method->id ? 'active' : '' }}"
                    wire:click="selectDelivery({{ $method->id }})"
                >
                    {{ $method->name }}
                    <span class="shipping-price">{{ number_format($method->price) }} تومان</span>
                </div>
                <br>
            @empty
                <div class="no-address">
                    <p>فعلاً سایت توانایی ارسال محصول رو نداره.</p>
                </div>
            @endforelse

        </div>
        @if (session()->has('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-error">
                ⚠️ {{ session('error') }}
            </div>
        @endif


        <button  type="submit" class="btn">ادامه به پرداخت</button>
    </form>
    <style>
        .text-danger {
            color: #d1001f;
            font-weight: 500;
            background: rgba(255, 0, 0, 0.05);
            border: 1px solid rgba(255, 0, 0, 0.15);
            padding: 0.2rem 0.4rem; /* نصف قبلی */
            border-radius: 0.3rem;
            display: inline-block;
            text-align: center;
            font-size: 0.7rem; /* بسیار کوچک */
            box-shadow: 0 0 3px rgba(255, 0, 0, 0.05);
            line-height: 1.2;
            transition: all 0.3s ease;
        }

        .text-danger:hover {
            background: rgba(255, 0, 0, 0.1);
            box-shadow: 0 0 5px rgba(255, 0, 0, 0.15);
        }

        .text-danger i {
            margin-left: 0.25rem;
            color: #ff0033;
            font-size: 0.8rem;
            vertical-align: middle;
        }

        .no-address {
            text-align: center;
            background: rgba(255, 240, 240, 0.7);
            border: 1.5px dashed rgba(255, 0, 0, 0.4);
            color: #d1001f;
            border-radius: 0.8rem;
            padding: 2rem 1.5rem;
            margin-bottom: 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }

        .no-address:hover {
            background: rgba(255, 230, 230, 0.9);
            box-shadow: 0 0 25px rgba(255, 0, 0, 0.2);
            transform: translateY(-2px);
        }

        .no-address i {
            display: block;
            font-size: 2.2rem;
            color: #ff0033;
            margin-bottom: 0.7rem;
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.25);
        }

        .no-address span {
            display: block;
            margin-top: 0.4rem;
            font-size: 0.95rem;
            color: #666;
        }
    </style>

    @if($showModal)
        <div class="modal active" id="addressModal" wire:ignore.self>
            <div class="modal-content">
                <button class="close-modal" wire:click="closeModal">&times;</button>
                <h3 class="modal-title">
                    {{ $editMode ? 'ویرایش آدرس' : 'افزودن آدرس جدید' }}
                </h3>


                {{-- انتخاب استان --}}
                <div class="form-group mt-2">
                    <label>استان</label>
                    <select wire:model="selectedState" wire:change="loadCities($event.target.value)">
                        <option value="">یک استان انتخاب کنید</option>
                        @foreach($states as $state)
                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                        @endforeach
                    </select>
                    @error('selectedState') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                {{-- انتخاب شهر --}}
                <div class="form-group mt-2">
                    <label>شهر</label>
                    <select wire:model="selectedCity" @disabled(!$cities)>
                        <option value="">ابتدا استان را انتخاب کنید</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                    @error('selectedCity') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <style>/* استایل کلی فرم */

                    label {
                        display: block;
                        font-weight: 600;
                        color: #333;
                        margin-bottom: 8px;
                    }


                    .select-wrapper {
                        position: relative;
                        display: inline-block;
                        width: 100%;
                    }

                    /* استایل اصلی Select */
                    select {
                        width: 100%;
                        padding: 12px 40px 12px 12px;
                        border: 1.5px solid #ccc;
                        border-radius: 12px;
                        background-color: #fff;
                        color: #333;
                        font-size: 15px;
                        appearance: none;
                        outline: none;
                        transition: all 0.3s ease;
                        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
                        cursor: pointer;
                    }

                    /* فلش زیبا برای Select */
                    .select-wrapper::after {
                        content: "▼";
                        font-size: 12px;
                        color: #555;
                        position: absolute;
                        top: 50%;
                        right: 15px;
                        transform: translateY(-50%);
                        pointer-events: none;
                        transition: color 0.3s ease;
                    }

                    /* حالت فوکوس */
                    select:focus {
                        border-color: #4f46e5;
                        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
                    }

                    /* وقتی disabled است */
                    select:disabled {
                        background-color: #f3f4f6;
                        color: #888;
                        cursor: not-allowed;
                    }

                    /* استایل option‌ها */
                    option {
                        padding: 10px;
                        background: #fff;
                    }

                    /* حالت hover روی option‌ها در برخی مرورگرها */
                    select:hover {
                        border-color: #6366f1;
                    }

                    /* متن خطا */
                    .error {
                        color: #dc2626;
                        font-size: 13px;
                        margin-top: 5px;
                        display: block;
                    }
                </style>

                <div class="form-group">
                    <label>آدرس دقیق</label>
                    <input type="text" wire:model="address" placeholder="مثلاً: خیابان ولیعصر، پلاک 12">
                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror

                    <div class="form-group">
                        <label>کد پستی</label>
                        <input type="text" wire:model="postal" placeholder="مثلاً: 1234567890">
                        @error('postal') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <button class="btn mt-3" type="button" wire:click="saveAddress">
                        {{ $editMode ? 'ذخیره تغییرات' : 'ذخیره آدرس' }}
                    </button>


                    @if (session()->has('success'))
                        <div class="success-message mt-2">{{ session('success') }}</div>
                    @endif
                </div>
            </div>
            @endif

        </div>
