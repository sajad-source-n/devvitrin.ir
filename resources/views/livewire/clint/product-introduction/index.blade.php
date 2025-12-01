<div>
    <link rel="stylesheet" href="{{ asset('layouts/client/css/auth.css') }}">
    <script src="{{asset('layouts/client/JavaScript/JavaScript.js')}}"></script>
    <style>


        .container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        /* گالری */
        .gallery {
            flex: 1 1 350px;
        }

        .gallery img.main {
            width: 100%;
            border-radius: 16px;
            border: 1px solid #222;
            box-shadow: 0 0 25px rgba(255, 255, 255, 0.05);
            transition: transform 0.3s ease;
        }

        .gallery img.main:hover {
            transform: scale(1.02);
        }

        .thumbs {
            margin-top: 12px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .thumbs img {
            width: 65px;
            height: 65px;
            border-radius: 10px;
            border: 1px solid #333;
            cursor: pointer;
            object-fit: cover;
            transition: all 0.3s ease;
            opacity: 0.7;
        }

        .thumbs img:hover {
            transform: scale(1.1);
            opacity: 1;
            border-color: #e6123d;
        }

        /* جزئیات محصول */
        .details {
            flex: 2 1 500px;
            background: #1b1b1b;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .product-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #fff;
        }

        .short-desc {
            color: #aaa;
            font-size: 15px;
            margin-bottom: 25px;
        }

        .price-box {
            background: #151515;
            border: 1px solid #333;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .price-box .price {
            font-size: 24px;
            font-weight: bold;
            color: #e6123d;
        }

        .btn-buy {
            background: #e6123d;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-buy:hover {
            background: #ff2853;
            box-shadow: 0 0 15px rgba(230, 18, 61, 0.6);
        }

        ul {
            list-style-type: disc;
            padding-right: 20px;
            color: #ccc;
        }

        /* کارت‌های توضیحات */
        .card {
            background: #151515;
            width: 90%;
            max-width: 900px;
            border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
            padding: 30px;
            margin: 40px auto;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 30px rgba(255, 255, 255, 0.05);
        }

        h1 {
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            color: #fff;
            margin-top: 60px;
        }

        h2 {
            font-size: 22px;
            border-right: 4px solid #e6123d;
            padding-right: 10px;
            margin-bottom: 15px;
            color: #fff;
        }

        .review {
            background: #222;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 10px;
            color: #bbb;
        }


        .old-price {
            text-decoration: line-through;
            font-size: 1rem;
            color: #aaa;
            margin-bottom: 8px;
        }

        .stok {

            font-size: 1rem;
            color: #aaa;
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .details {
                padding: 20px;
            }
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3; /* تعداد خطوط قابل نمایش */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-none {
            display: block;
        }

        .show-more-SM {
            color: #facc15; /* زرد */
            cursor: pointer;
            font-weight: 600;
            margin-top: 8px;
            display: inline-block;
            transition: color 0.2s;
        }

        .show-more-SM:hover {
            color: #eab308; /* کمی تیره‌تر هنگام hover */
        }

    </style>
    <style>
        :root {
            --orange: #ff8800;
            --red: #ff2200;
            --bg-dark: radial-gradient(circle at top right, #1a0000, #000);
            --bg-light: #f2f3f7;
            --text-dark: #1a1a1a;
            --text-light: #fefefe;
            --card-bg-dark: rgba(255, 255, 255, 0.08);
            --card-bg-light: #ffffff;
            --accent-glow: 0 0 35px rgba(255, 120, 0, 0.6);
        }


        body.light-mode-SM {
            background: var(--bg-light);
            color: var(--text-dark);
        }

        .container-SM {
            max-width: 1100px;
            margin: 60px auto;
            padding: 20px;
            animation: fadeIn 1s ease;
        }
        :root {
            --orange: #ff8800;
            --red: #ff2200;
            --bg-dark: radial-gradient(circle at top right, #1a0000, #000);
            /* LIGHT MODE GREY */
            --bg-light: #e5e5e5; /* softer grey */
            --text-dark: #1a1a1a;
            --text-light: #fefefe;
            --card-bg-dark: rgba(255, 255, 255, 0.08);
            --card-bg-light: #f3f3f3; /* grey card */
            --accent-glow: 0 0 35px rgba(255, 120, 0, 0.6);
        }

        body.light-mode-SM {
            background: var(--bg-light);
            color: var(--text-dark);
        }

        /* Keep all other code unchanged, only edited light mode section below */

        body.light-mode-SM .card-SM {
            background: #f3f3f3; /* grey */
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            color: #222;
        }

        body.light-mode-SM .tabs-SM {
            background: #f0f0f0;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        body.light-mode-SM .tab-SM {
            color: #333;
        }

        body.light-mode-SM .tab-SM.active-SM {
            background: linear-gradient(90deg, #ffa244, #ff4f1f);
            color: #fff;
        }

        body.light-mode-SM li {
            background: #eeeeee;
            border-right: 4px solid #ff7b00;
            color: #333;
        }

        body.light-mode-SM li:hover {
            background: #e0e0e0;
        }

        body.light-mode-SM .review-SM {
            background: #f5f5f5;
            border-right-color: #ffae00;
        }

        body.light-mode-SM .add-review-SM textarea {
            background: #eaeaea;
            color: #333;
        }

        body.light-mode-SM .theme-toggle-SM {
            background: rgba(0, 0, 0, 0.05);
            color: #333;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.12);
        }

        h1 {
            text-align: center;
            font-size: 3rem;
            background: linear-gradient(90deg, #ffb300, #ff3c00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        p.subtitle-SM {
            text-align: center;
            color: #ffd9b3;
            margin-bottom: 40px;
        }

        .theme-toggle-SM {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            border-radius: 50%;
            width: 55px;
            height: 55px;
            cursor: pointer;
            color: #fff;
            font-size: 1.5rem;
            box-shadow: 0 0 25px rgba(255, 100, 0, 0.4);
            backdrop-filter: blur(8px);
            transition: 0.4s ease;
            z-index: 100;
        }

        .theme-toggle-SM:hover {
            transform: rotate(25deg) scale(1.1);
            box-shadow: 0 0 30px rgba(255, 150, 0, 0.8);
        }

        .tabs-SM {
            display: flex;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }

        .tab-SM {
            flex: 1;
            text-align: center;
            padding: 15px;
            cursor: pointer;
            font-weight: bold;
            color: #ffd9b3;
            transition: all 0.3s;
            position: relative;
        }

        .tab-SM.active-SM {
            color: #fff;
            background: linear-gradient(90deg, #ff9100, #ff2b00);
            box-shadow: inset 0 -4px 20px rgba(0, 0, 0, 0.2);
        }

        .tab-SM:hover:not(.active-SM) {
            background: rgba(255, 255, 255, 0.15);
        }

        .tab-content-SM {
            display: none;
            animation: slideUp 0.6s ease;
        }

        .tab-content-SM.active-SM {
            display: block;
        }

        .card-SM {
            background: var(--card-bg-dark);
            border-radius: 22px;
            padding: 30px;
            backdrop-filter: blur(10px);
            box-shadow: var(--accent-glow);
            transition: 0.4s;
        }
        .details{
            background: none!important;
        }
        .card-SM:hover {
            transform: translateY(-6px);
            box-shadow: 0 0 40px rgba(255, 140, 0, 0.6);
        }

        .card-SM h2 {
            font-size: 1.8rem;
            background: linear-gradient(90deg, #ffa600, #ff3d00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 18px;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        .li-SM {
            background: rgba(255, 255, 255, 0.1);
            padding: 12px 16px;
            margin-bottom: 10px;
            border-right: 4px solid #ff6600;
            border-radius: 12px;
            transition: 0.3s;
        }

        .liSM:hover {
            transform: translateX(-5px);
            background: rgba(255, 255, 255, 0.25);
        }

        .show-more-SM {
            display: inline-block;
            margin-top: 15px;
            background: linear-gradient(90deg, #ff7b00, #ff2b00);
            padding: 10px 22px;
            border-radius: 30px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 0 20px rgba(255, 80, 0, 0.5);
            transition: all 0.3s ease;
        }

        .show-more-SM:hover {
            transform: scale(1.08);
            box-shadow: 0 0 30px rgba(255, 100, 0, 0.8);
        }

        .review-SM {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            padding: 15px;
            margin-bottom: 14px;
            border-right: 4px solid transparent;
        }

        .review-SM.positive-SM {
            border-right-color: #ffb300;
        }

        .review-SM.negative-SM {
            border-right-color: #ff4a4a;
        }

        .review-SM img {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            border: 2px solid #ff6a00;
        }

        .username-SM {
            font-weight: bold;
            color: #ffcc99;
        }

        .add-review-SM {
            margin-top: 30px;
            text-align: center;
        }

        .add-review-SM textarea {
            width: 100%;
            border-radius: 10px;
            padding: 12px;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            resize: none;
            font-family: inherit;
            margin-bottom: 12px;
        }

        .add-review-SM button {
            background: linear-gradient(90deg, #ff7b00, #ff1a00);
            border: none;
            color: #fff;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 0 20px rgba(255, 70, 0, 0.6);
        }

        .add-review-SM button:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(255, 100, 0, 0.9);
        }

        body.light-mode-SM .card-SM {
            background: #ffffff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            color: #222;
        }

        body.light-mode-SM h1 {
            background: linear-gradient(90deg, #ff6a00, #e53935);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        body.light-mode-SM p.subtitle-SM {
            color: #555;
        }

        body.light-mode-SM .tabs-SM {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        body.light-mode-SM .tab-SM {
            color: #444;
        }

        body.light-mode-SM .tab-SM.active-SM {
            background: linear-gradient(90deg, #ff9100, #ff3b00);
            color: #fff;
            box-shadow: inset 0 -4px 15px rgba(0, 0, 0, 0.15);
        }

        body.light-mode-SM .tab-SM:hover:not(.active-SM) {
            background: rgba(255, 140, 0, 0.1);
        }

        body.light-mode-SM li {
            background: #fafafa;
            border-right: 4px solid #ff7b00;
            color: #333;
        }

        body.light-mode-SM li:hover {
            background: #fff3e0;
        }

        body.light-mode-SM .show-more-SM {
            background: linear-gradient(90deg, #ff7b00, #ff2b00);
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 100, 0, 0.5);
        }

        body.light-mode-SM .review-SM {
            background: #ffffff;
            border-right-color: #ffc107;
        }

        body.light-mode-SM .username-SM {
            color: #e65100;
        }

        body.light-mode-SM .add-review-SM textarea {
            background: #f6f6f6;
            color: #333;
        }

        body.light-mode-SM .add-review-SM button {
            background: linear-gradient(90deg, #ff7b00, #ff3d00);
            color: #fff;
        }

        body.light-mode-SM .theme-toggle-SM {
            background: rgba(0, 0, 0, 0.05);
            color: #333;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2.2rem;
            }

            .card-SM {
                padding: 20px;
            }

            .tab-SM {
                font-size: 0.9rem;
                padding: 12px;
            }
        }
    </style>
    <livewire:clint.home.footer-top/>
    <livewire:clint.home.menu/>

    <div class="container">

        <livewire:clint.product-introduction.gallery :images="$product->images"/>

        <livewire:clint.product-introduction.details :product="$product"/>
    </div>


    <div class="container-SM" x-data="{ activeTab: 'desc-SM'}">


        <h1>{{ $product->name }}</h1>

        <div
            x-data="{ activeTab: 'desc-SM', expandedIntro: false, expandedReview: false }"
            class="product-tabs-wrapper"
        >

            <div class="tabs-SM">
                @if(!empty($product->short_description) || !empty($product->long_description))
                    <div
                        class="tab-SM"
                        :class="{ 'active-SM': activeTab === 'desc-SM' }"
                        @click="activeTab = 'desc-SM'">
                        توضیحات
                    </div>
                @endif

                <div
                    class="tab-SM"
                    :class="{ 'active-SM': activeTab === 'specs-SM' }"
                    @click="activeTab = 'specs-SM'">
                    مشخصات فنی
                </div>

                <div
                    class="tab-SM"
                    :class="{ 'active-SM': activeTab === 'reviews-SM' }"
                    @click="activeTab = 'reviews-SM'">
                    نظرات کاربران
                </div>
            </div>


            <livewire:clint.product-introduction.description :product="$product"/>


            <livewire:clint.product-introduction.specs :product="$product"/>


            <livewire:clint.product-introduction.reviews :product="$product"/>
        </div>
    </div>


    <livewire:clint.product-introduction.similar :product="$product" :images="$product->images"/>
    <livewire:clint.home.footer-up/>


</div>
