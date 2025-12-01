<div>
    <script>
        function cartStarsHandler() {
            return {
                stars: [],
                init() {
                    this.container = document.getElementById('container-sa');
                    this.starContainer = document.getElementById('stars-sa');
                    this.createStars();
                    this.startMeteors();

                    // 🚀 در هر بار آپدیت Livewire، دوباره بررسی کن
                    document.addEventListener('livewire:update', () => {
                        this.ensureStars();
                    });
                },

                // 🌟 ساخت ستاره‌ها
                createStars() {
                    if (!this.starContainer) return;
                    this.starContainer.innerHTML = '';
                    const starCount = 100;
                    for (let i = 0; i < starCount; i++) {
                        const s = document.createElement('div');
                        s.classList.add('star-sa');
                        s.style.width = s.style.height = `${Math.random() * 2 + 1}px`;
                        s.style.top = `${Math.random() * 100}%`;
                        s.style.left = `${Math.random() * 100}%`;
                        s.style.animationDelay = `${Math.random() * 3}s`;
                        this.starContainer.appendChild(s);
                    }
                },

                // 🧩 اطمینان از وجود ستاره‌ها
                ensureStars() {
                    if (!this.starContainer || this.starContainer.childElementCount < 50) {
                        this.createStars();
                    }
                },

                // 🌠 ایجاد شهاب‌سنگ
                createMeteor() {
                    const meteor = document.createElement('div');
                    meteor.classList.add('meteor-sa');
                    meteor.style.top = `${Math.random() * this.container.offsetHeight / 2}px`;
                    meteor.style.left = `${this.container.offsetWidth}px`;
                    this.container.appendChild(meteor);
                    setTimeout(() => meteor.remove(), 1500);
                },

                // 🌌 شهاب‌سنگ‌های مداوم
                startMeteors() {
                    setInterval(() => {
                        if (this.container.dataset.theme === 'dark' && Math.random() < 0.4) {
                            this.createMeteor();
                        }
                    }, 2500);
                },

                // 🧺 حذف آیتم از سبد خرید
                removeItem(el) {
                    const item = el.closest('.cart-item-sa');
                    if (item) {
                        item.classList.add('fade-out-sa');
                        setTimeout(() => item.remove(), 400);
                    }
                }
            }
        }
    </script>
    <style>
        @media (max-width: 768px) {

            .cart-item-sa {
                grid-template-columns: 1fr;
                padding: 20px 18px;
                min-height: 280px; /* ارتفاع 220 + 60px بیشتر */
                text-align: center;
                position: relative;
            }

            /* آوردن متن‌ها 60px پایین‌تر */
            .item-info-sa h4 {
                position: relative;
                top: 110px;
                right: 0 !important;
                text-align: center;
                justify-content: center;
            }

            .discount-badge-sa {
                right: -70px !important;
                top: 109px !important;
            }
            .quantity-sa{
                right: 122px !important;
                top: -130px !important;
            }
            .remove-sa {
                margin-top: 74px; /* هماهنگ با پایین آمدن متن‌ها */
            }
        }



        .price-sa {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            font-family: inherit;
        }

        .price-top-sa {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .final-price-sa {
            font-size: 1.2rem;
            font-weight: bold;
            color: #d32f2f; /* قرمز خوش‌رنگ برای قیمت نهایی */
        }

        .discount-badge-sa {
            background-color: #ffebee;
            color: #d32f2f;
            border: 1px solid #d32f2f;
            border-radius: 8px;
            padding: 2px 6px;
            font-size: 0.9rem;
            font-weight: 600;
            position: relative;
            right: -200px;
            top: 45px;
        }


        .old-price-sa {
            margin-top: 4px;
            font-size: 0.9rem;
            color: #888;
        }

        /* 🌌 حالت پیش‌فرض (Dark / کهکشانی) */
        :root {
            --bg: radial-gradient(circle at 30% 30%, #050510, #0a1322 60%, #000);
            --bg-accent: rgba(20, 30, 50, 0.75);
            --border: rgba(100, 180, 255, 0.25);
            --text: #e2e8ff;
            --text-accent: #5cc9ff;
            --text-secondary: #aabfff;
            --highlight: #00c6ff;
            --success: #00d9a6;
            --danger: #ff5c5c;
            --shadow: 0 4px 25px rgba(0, 150, 255, 0.15);
            --btn-bg: linear-gradient(90deg, #00d9a6, #00c6ff);
        }

        /* ☀️ حالت روشن (Light Mode) */
        .light-mode {
            --bg: linear-gradient(180deg, #f7faff, #e9f1ff);
            --bg-accent: rgba(255, 255, 255, 0.9);
            --border: rgba(0, 100, 200, 0.1);
            --text: #0b1220;
            --text-accent: #0072ff;
            --text-secondary: #555;
            --highlight: #0072ff;
            --success: #00b686;
            --danger: #ff4b4b;
            --shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            --btn-bg: linear-gradient(90deg, #00c6ff, #0072ff);
        }

        /* ⚙️ ساختار عمومی */
        #container-sa {
            font-family: "Poppins", sans-serif;
            min-height: 100vh;
            overflow: hidden;
            background: var(--bg);
            color: var(--text);
            position: relative;
            transition: background 0.6s ease, color 0.6s ease;
        }

        /* ✨ ستاره‌ها */
        .stars-sa {
            position: absolute;
            inset: 0;
            width: 200%;
            height: 200%;
            overflow: hidden;
            z-index: 0;
        }

        .star-sa {
            position: absolute;
            background: white;
            border-radius: 50%;
            opacity: 0.7;
            animation: twinkle-sa 3s infinite ease-in-out;
        }

        @keyframes twinkle-sa {
            0%, 100% {
                opacity: 0.2;
                transform: scale(0.7);
            }
            50% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        /* 🌠 شهاب‌سنگ‌ها */
        .meteor-sa {
            position: absolute;
            width: 2px;
            height: 120px;
            background: linear-gradient(45deg, #fff, transparent);
            opacity: 0.7;
            transform: rotate(45deg);
            animation: shoot-sa 1.2s linear forwards;
            z-index: 0;
        }

        @keyframes shoot-sa {
            0% {
                transform: translate(0, 0) rotate(45deg);
                opacity: 1;
            }
            100% {
                transform: translate(-600px, 600px) rotate(45deg);
                opacity: 0;
            }
        }

        /* 💫 ساختار اصلی */
        .content-wrapper-sa {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 90vh;
            padding: 60px 0;
            position: relative;
            z-index: 1;
        }

        .cart-container-sa {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            align-items: flex-start;
            gap: 30px;
            width: 90%;
            max-width: 1100px;
        }

        /* 🧾 فاکتور */
        .invoice-sa {
            flex: 1;
            border-radius: 20px;
            padding: 25px;
            background: var(--bg-accent);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            backdrop-filter: blur(12px);
            transition: transform 0.4s, box-shadow 0.4s;
        }

        .invoice-sa:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.25);
        }

        .invoice-sa h3 {
            color: var(--text-accent);
            font-size: 18px;
            text-align: center;
            margin-bottom: 20px;
        }

        .line-sa {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 14px;
        }

        .total-sa {
            border-top: 1px solid var(--border);
            margin-top: 15px;
            padding-top: 10px;
            font-weight: 700;
            color: var(--success);
            text-shadow: 0 0 6px rgba(0, 255, 180, 0.2);
        }

        .checkout-btn-sa {
            background: var(--btn-bg);
            color: #fff;
            border: none;
            padding: 12px 26px;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.35s ease;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }

        .checkout-btn-sa:hover {
            box-shadow: 0 0 20px var(--success);
            transform: translateY(-2px);
        }

        /* 🛍️ آیتم‌های سبد خرید */
        .cart-wrapper-sa {
            flex: 2;
            border-radius: 20px;
            padding: 30px 25px;
            background: var(--bg-accent);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
        }

        h1-sa {
            text-align: center;
            font-size: 24px;
            color: var(--text-accent);
            text-shadow: 0 0 10px rgba(0, 150, 255, 0.3);
            margin-bottom: 30px;
        }

        .cart-item-sa {
            display: grid;
            grid-template-columns: 70px 1fr 90px 35px;
            align-items: center;
            gap: 15px;
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 12px;
            background: rgba(30, 45, 70, 0.6);
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .light-mode .cart-item-sa {
            background: rgba(255, 255, 255, 0.9);
        }

        .cart-item-sa:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 15px rgba(0, 180, 255, 0.25);
        }

        .cart-item-sa img {
            width: 150px;
            height: 110px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border);
            object-position: center;
        }

        .item-info-sa h4 {
            margin: 0;
            font-size: 15px;
            font-weight: 500;
            color: var(--text);
            position: relative;
            right: 80px;
        }

        .quantity-sa {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            position: relative;
            right: 80px;
        }

        .quantity-sa button {
            border: none;
            font-size: 14px;
            width: 26px;
            height: 26px;
            border-radius: 6px;
            cursor: pointer;
            background: var(--highlight);
            color: #fff;
            transition: 0.3s;
        }

        .quantity-sa button:hover {
            filter: brightness(1.2);
        }

        .price-sa {
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            color: var(--success);
        }

        .old-price-sa {
            text-decoration: line-through;
            font-size: 12px;
            color: var(--text-secondary);
        }

        .remove-sa {
            text-align: center;
            font-size: 20px;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s;
        }

        .remove-sa:hover {
            color: var(--danger);
            transform: scale(1.3) rotate(10deg);
        }

        .cart-item-sa.fade-out-sa {
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.4s ease;
        }

        /* 📱 واکنش‌گرایی */
        @media (max-width: 768px) {
            .cart-container-sa {
                flex-direction: column;
                width: 95%;
                gap: 20px;
            }

            .cart-item-sa {
                grid-template-columns: 60px 1fr 60px 30px;
            }

            .invoice-sa, .cart-wrapper-sa {
                padding: 20px;
            }

            h1-sa {
                font-size: 20px;
            }
        }

    </style>
    <div>

        <div>
            <link rel="stylesheet" href="{{ asset('layouts/client/css/auth.css') }}">
            <script src="{{ asset('layouts/client/JavaScript/JavaScript.js') }}"></script>

            <livewire:clint.home.footer-top />
            <livewire:clint.home.menu />

            <div id="container-sa"
                 x-data="cartStarsHandler()"
                 x-init="init()"
                 data-theme="dark">

                <div class="stars-sa" id="stars-sa" wire:ignore></div>

                <div class="content-wrapper-sa">
                    <div class="cart-container-sa">

                        {{-- اگر سبد خرید دارای آیتم باشد --}}
                        @if($cartItems->count() > 0)

                            {{-- 🧾 فاکتور --}}
                            <div class="invoice-sa">
                                <h3>🧾 صورت‌حساب</h3>

                                <div class="line-sa">
                                    <span>جمع جزئی:</span>
                                    <span>{{ number_format($subtotal) }} تومان</span>
                                </div>

                                <div class="line-sa">
                                    <span>تخفیف:</span>
                                    <span>{{ number_format($totalDiscount) }} تومان</span>
                                </div>

                                <div class="line-sa total-sa">
                                    <span>مبلغ نهایی:</span>
                                    <span>{{ number_format($totalAmount) }} تومان</span>
                                </div>

                                <a href="{{ route('InvoiceIndex') }}">
                                    <button class="checkout-btn-sa">ادامه پرداخت</button>
                                </a>
                            </div>

                            {{-- 🛍️ آیتم‌های سبد خرید --}}
                            <div class="cart-wrapper-sa">
                                <h1>🛍️ سبد خرید شما</h1>

                                @foreach($cartItems as $item)
                                    @php
                                        $product = $item->product;
                                        $image = $product->images->first();
                                    @endphp

                                    <div class="cart-item-sa" style="cursor: pointer">
                                        <a href="{{ route('ProductIntroduction', ['p_code' => $product['p_code'], 'slug' => $product['slug']]) }}">
                                            <img src="{{ asset($image->path ?? 'images/default-placeholder.png') }}"
                                                 alt="{{ $product->name }}"
                                                 width="70"
                                                 class="no-zoom">
                                        </a>

                                        <div class="item-info-sa">
                                            <h4>{{ $product->name }}</h4>

                                            {{-- کنترل تعداد --}}
                                            <div class="quantity-sa">

                                                @if ($item->quantity > 1)
                                                    <button wire:click="decreaseQuantity({{ $item->id }})" class="qty-btn-sa">−</button>
                                                @else
                                                    {{-- دکمه حذف --}}
                                                    <span wire:click="removeItem({{ $item->id }})"
                                                          style="
                                                      color: #ff003c;
                                                      cursor: pointer;
                                                      display: inline-flex;
                                                      align-items: center;
                                                      justify-content: center;
                                                      width: 34px;
                                                      height: 34px;
                                                      border-radius: 10px;
                                                      background-color: rgba(255, 0, 60, 0.1);
                                                      box-shadow: 0 0 8px rgba(255, 0, 60, 0.4);
                                                      transition: all 0.25s ease;
                                                  "
                                                          onmouseover="this.style.transform='scale(1.15)'; this.style.backgroundColor='rgba(255,0,60,0.18)'; this.style.boxShadow='0 0 12px rgba(255,0,90,0.6)'"
                                                          onmouseout="this.style.transform='scale(1)'; this.style.backgroundColor='rgba(255,0,60,0.1)'; this.style.boxShadow='0 0 8px rgba(255,0,60,0.4)'">

                                                {{-- آیکون حذف --}}
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     width="20" height="20"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     viewBox="0 0 24 24">
                                                    <path d="M3 6h18"/>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                    <path d="M10 11v6M14 11v6"/>
                                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                                </svg>
                                            </span>
                                                @endif

                                                <span class="qty-count-sa">{{ $item->quantity }}</span>

                                                <button wire:click="increaseQuantity({{ $item->id }})" class="qty-btn-sa">+</button>
                                            </div>
                                        </div>

                                        {{-- قیمت‌ها --}}
                                        <div class="price-sa">
                                            <div class="price-top-sa">
                                                <div class="final-price-sa">
                                                    {{ number_format($item->discounted_price) }} تومان
                                                </div>

                                                @if($item->discount > 0)
                                                    <div class="discount-badge-sa">%{{ $item->discount }} تخفیف</div>
                                                @endif
                                            </div>

                                            @if($item->discount > 0)
                                                <div class="old-price-sa">
                                                    <s>{{ number_format($item->unit_price) }} تومان</s>
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                        @else

                            {{-- وقتی سبد خالی است --}}
                            <div style="width: 100%; text-align: center; padding: 80px 20px; color: var(--text-accent); font-size: 24px; font-weight: 600;">
                                🛒 سبد خرید شما خالی است!
                            </div>

                        @endif

                    </div>
                </div>

            </div>
        </div>



        <livewire:clint.home.footer-up/>
    </div>

</div>

