<div>

    <footer id="footer">
        <div class="footer-top">
            <div class="left-section">
                <a class="cart-btn" href="{{route('CartIndex')}}">
                    <style>
                        .cart-container {
                            position: relative;
                            display: inline-block;
                            cursor: pointer;
                        }

                        .cart-icon {
                            width: 32px;
                            height: 32px;
                            transition: transform 0.3s ease;
                            fill: #c59d5f;
                            position: relative;
                            top: 3px;
                        }

                        .cart-container:hover .cart-icon {
                            transform: scale(1.1);
                            fill: #8c6239;
                        }

                        .cart-badge {
                            position: absolute;
                            top: -3px;
                            right: -6px;
                            background: #ff4757;
                            color: #fff;
                            font-size: 12px;
                            font-weight: bold;
                            border-radius: 50%;
                            width: 18px;
                            height: 18px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            animation: pop 0.4s ease-in-out;
                        }

                        @keyframes pop {
                            0% {
                                transform: scale(0);
                            }
                            50% {
                                transform: scale(1.3);
                            }
                            100% {
                                transform: scale(1);
                            }
                        }
                    </style>

                    <div class="cart-container">
                        <!-- آیکون SVG مدرن -->
                        <svg class="cart-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10
             0c-1.1 0-1.99.9-1.99 2S15.9 22 17
             22s2-.9 2-2-.9-2-2-2zM7.16 14.26L7.9
             16h8.45c.75 0 1.41-.41
             1.75-1.03l3.58-6.49A1
             1 0 0 0 20.9 7H6.21l-.94-2H2v2h2l3.6
             7.59-1.35 2.44c-.16.28-.25.61-.25.97
             0 1.1.9 2 2 2h12v-2H7.42c-.14
             0-.25-.11-.25-.25 0-.04.01-.08.03-.11l.96-1.73z"/>
                        </svg>

                        <!-- عدد تعداد محصولات -->
                        <div class="cart-badge">{{ $cartCount }}</div>
                    </div>
                </a>
                    <img wire:ignore class="sun-icon toggle-theme" src="{{ asset('layouts/client/icons/png/sun.png') }}" alt="">
                    <img   wire:ignore class="moon-icon toggle-theme" src="{{ asset('layouts/client/icons/png/moon.png') }}" alt="">

                <div class="user-access">
                    @auth
                        <a href="" class="user-profile">
                            @if (Auth::user()->picture)
                                <img class="user-avatar"
                                     src="{{ asset(Auth::user()->picture) }}"
                                     alt="User Avatar">
                            @else

                                <img class="user-avatar"
                                     src="{{ Auth::user()->profile_image ?? asset('layouts/client/icons/png/user.png') }}"
                                     alt="User Avatar">

                            @endif

                            <span class="user-name">{{ Auth::user()->name }}</span>
                        </a>
                        <a href="{{route('logout')}}" class="logout-btn">خروج</a>
                    @else
                        <a href="{{ route('login') }}" class="login-btn">
                            <img src="{{ asset('layouts/client/icons/png/login.png') }}" alt="" class="login-icon">
                            ورود
                        </a>

                    @endauth
                </div>


                <style>
                    :root {
                        --main-color: #d32f2f;
                        --main-hover: #b71c1c;
                        --text-light: #fff;
                        --text-dark: #222;
                        --border: rgba(0, 0, 0, .1);
                        --bg-light: #fff;
                        --bg-hover: #f8f8f8;
                        --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    }

                    body.dark-mode {
                        --main-color: #ff5c5c;
                        --main-hover: #d64444;
                        --text-light: #eee;
                        --text-dark: #ccc;
                        --border: rgba(255, 255, 255, .1);
                        --bg-light: #2a2a2a;
                        --bg-hover: #333;
                        --shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                    }

                    .user-access {
                        display: flex;
                        align-items: center;
                        gap: 0.8rem;
                        font-family: 'Vazir', sans-serif;
                    }

                    .user-access a {
                        text-decoration: none;
                        display: flex;
                        align-items: center;
                        gap: 0.6rem;
                        border-radius: 14px;
                        transition: all 0.25s ease;
                        border: 1px solid var(--border);
                        background: var(--bg-light);
                        color: var(--text-dark);
                        font-weight: 500;
                        box-shadow: var(--shadow);
                    }

                    /* --- کاربر وارد شده --- */
                    .user-profile {
                        padding: 6px 14px;
                    }

                    .user-avatar {
                        width: 38px;
                        height: 38px;
                        border-radius: 50%;
                        object-fit: cover;
                        border: 2px solid var(--main-color);
                        transition: all .3s ease;
                    }

                    .user-profile:hover {
                        background: var(--bg-hover);
                        transform: translateY(-2px);
                    }

                    .user-profile:hover .user-avatar {
                        border-color: var(--main-hover);
                    }

                    .user-name {
                        font-size: 0.95rem;
                    }

                    /* --- دکمه خروج --- */
                    .logout-btn {
                        background: linear-gradient(135deg, var(--main-color), var(--main-hover));
                        color: var(--text-light);
                        padding: 8px 18px;
                        font-weight: 600;
                        border: none;
                        box-shadow: 0 4px 10px rgba(211, 47, 47, 0.35);
                    }

                    .logout-btn:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 6px 16px rgba(211, 47, 47, 0.45);
                    }

                    /* --- ورود و ثبت‌نام --- */
                    .login-btn, .signup-btn {
                        padding: 8px 18px;
                        border: 1px solid var(--border);
                        background: var(--bg-light);
                        color: var(--text-dark);
                    }

                    .login-btn:hover, .signup-btn:hover {
                        background: var(--main-color);
                        color: var(--text-light);
                        border-color: var(--main-color);
                        transform: translateY(-2px);
                        box-shadow: 0 6px 14px rgba(211, 47, 47, 0.3);
                    }

                    .login-icon {
                        width: 18px;
                        height: 18px;
                        filter: invert(0.4);
                        transition: filter .3s ease;
                    }

                    .login-btn:hover .login-icon {
                        filter: invert(1);
                    }

                    /* --- واکنش‌گرا --- */
                    @media (max-width: 600px) {
                        .user-access {
                            flex-direction: column;
                            gap: 0.6rem;
                        }

                        .user-profile, .login-btn, .signup-btn, .logout-btn {
                            width: 100%;
                            justify-content: center;
                        }
                    }
                </style>


            </div>
            <div class="right-section">

 <div class="search-logo-wrapper">

@if (Request::is('/') || $isSearching)


  
                    <div class="search-box" id="searchBox" wire:ignore>

                    <input type="search"
                               wire:model.live="query"
                               placeholder="جستجو کنید..." dir="rtl">

                        <img class="icon-search" src="{{ asset('layouts/client/icons/png/search.png') }}" alt="">
                    </div>


                    <style>

                        :root {
                            --fire: #ff5e00;
                            --purple: #b026ff;


                        }

                        /* Auto theme */
                        @media (prefers-color-scheme: dark) {
                            :root {
                                --bg: var(--bg-dark);
                                --bg-hover: var(--bg-hover-dark);
                                --text: var(--text-dark);
                                --border: var(--border-dark);
                            }
                        }
                        @media (prefers-color-scheme: light) {
                            :root {
                                --bg: var(--bg-light);
                                --bg-hover: var(--bg-hover-light);
                                --text: var(--text-light);
                                --border: var(--border-light);
                            }
                        }

                        /* Manual override */
                        body.light-mode {
                            --bg: var(--bg-light);
                            --bg-hover: var(--bg-hover-light);
                            --text: var(--text-light);
                            --border: var(--border-light);
                        }
                        body.dark-mode {
                            --bg: var(--bg-dark);
                            --bg-hover: var(--bg-hover-dark);
                            --text: var(--text-dark);
                            --border: var(--border-dark);
                        }

                        /* =====================
                           LIVE SEARCH DROPDOWN
                           ===================== */
                        .live-search-results {
                            position: absolute;
                            top: 100%;
                            right: 0;
                            width: 100%;
                            max-height: 350px;
                            background: var(--bg);
                            border-radius: 20px;
                            border: 1px solid var(--border);
                            margin-top: 12px;
                            padding: 12px 0;
                            backdrop-filter: blur(16px);
                            animation: fadeIn .35s ease-out;overflow-y: auto;
                            overflow-x: hidden;
                            outline: 3px solid var(--border);
                            outline-offset: -3px;
                            z-index: 999;
                            box-shadow:
                                0 0 22px rgba(176, 38, 255, 0.2),
                                0 0 28px rgba(255, 94, 0, 0.12);
                        }

                        /* Scrollbar */
                        .live-search-results::-webkit-scrollbar {
                            width: 8px;
                        }
                        .live-search-results::-webkit-scrollbar-thumb {
                            background: var(--purple);
                            border-radius: 20px;
                        }

                        /* =====================
                           RESULT ITEM
                           ===================== */
                        .result-item {
                            padding: 12px 14px;
                            display: flex;
                            align-items: center;
                            gap: 14px;
                            cursor: pointer;
                            color: var(--text);
                            font-size: 14px;
                            transition: .25s ease;
                            border-radius: 12px;
                            min-height: 78px;
                        }
                        .result-item:hover {
                            background: var(--bg-hover);
                            transform: translateX(-3px);
                            box-shadow:
                                inset -2px 0 8px var(--purple),
                                0 0 8px rgba(255, 94, 0, .25);
                        }

                        /* Image */
                        .result-item img {
                            width: 64px;
                            height: 64px;
                            border-radius: 12px;
                            object-fit: cover;
                            border: 1px solid var(--border);
                            transition: .25s ease;
                            flex-shrink: 0;
                        }
                        .result-item:hover img {
                            transform: scale(1.05);
                            box-shadow: 0 0 14px rgba(176, 38, 255, .35);
                        }

                        /* Info */
                        .product-info {
                            display: flex;
                            flex-direction: column;
                            gap: 4px;
                        }
                        .product-title {
                            font-size: 14px;
                            font-weight: 600;
                            line-height: 1.4;
                        }

                        /* Price */
                        .product-price-box {
                            display: flex;
                            align-items: center;
                            gap: 6px;
                        }
                        .product-price,
                        .product-price-discount {
                            color: var(--fire);
                            font-size: 13px;
                            font-weight: bold;
                        }
                        .product-price-old {
                            font-size: 11px;
                            color: #999;
                            text-decoration: line-through;
                        }
                        .discount-badge-m {
                            background: var(--purple);
                            padding: 2px 6px;
                            border-radius: 8px;
                            font-size: 10px;
                            color: #fff;
                        }

                        /* Codes & Stock */
                        .product-code {
                            font-size: 11px;
                            color: #aaa;
                        }
                        .in-stock {
                            font-size: 11px;
                            color: var(--fire);
                            font-weight: bold;
                        }
                        .out-stock {
                            font-size: 11px;
                            color: #ff3b3b;
                            font-weight: bold;
                        }

                        .no-result {
                            padding: 25px;
                            text-align: center;
                            color: #777;
                        }

                        /* Animations */
                        @keyframes fadeIn {
                            from { opacity: 0; transform: translateY(12px); }
                            to   { opacity: 1; transform: translateY(0); }
                        }
                    </style>




                @if(strlen($query) > 1)
                        <div class="live-search-results">

                            @forelse($results as $item)
                            <a  style=" text-decoration: none !important;" href="{{ route('ProductIntroduction', ['p_code' => $item->p_code, 'slug' => $item->seo->slug ?? null]) }}">
                                <div class="result-item">


                                    <img src="{{ asset($item->images->first()->path ?? 'no-image.png') }}">


                                    <div class="product-info">

                                      
                                        <div class="product-title">
                                            {{ $item->short_title ?? $item->name }}
                                        </div>

                                       
                                        <div class="product-price-box">

                                            @if($item->discount > 0)
                                                <span class="product-price-discount">
                                {{ number_format($item->price - ($item->price * $item->discount / 100)) }}
                                تومان
                            </span>

                                                <span class="product-price-old">
                                {{ number_format($item->price) }}
                            </span>

                                                <span class="discount-badge-m">
                                %{{ $item->discount }}
                            </span>
                                            @else
                                                <span class="product-price">
                                {{ number_format($item->price) }} تومان
                            </span>
                                            @endif
                                        </div>

                                         کد محصول
                                        <div class="product-code">
                                            کد: {{ $item->p_code }}
                                        </div>

                                         موجودی
                                        <div class="product-stock
                        {{ $item->stock > 0 ? 'in-stock' : 'out-stock' }}">
                                            {{ $item->stock > 0 ? 'موجود' : 'ناموجود' }}
                                        </div>

                                    </div>

                                </div>
                                </a>
                            @empty
                                <div class="no-result">هیچ نتیجه‌ای یافت نشد.</div>
                            @endforelse
                        </div>
                    @endif

 @endif
                </div>
              
            </div>
        </div>
    </footer>

</div>


{{--                    <div class="logo-container">--}}
{{--                        <img src="{{ asset('layouts') }}" alt=""--}}
{{--                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">--}}
{{--                        <div class="logo-fallback">لوگو</div>--}}
{{--                    </div>--}}
