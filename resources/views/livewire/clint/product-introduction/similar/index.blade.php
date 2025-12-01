<div class="similar">
    <h3>محصولات مشابه</h3>

    <div class="similar-products">@if($similarProducts && count($similarProducts) > 0)
            @foreach($similarProducts as $product)
                <a href="{{ route('ProductIntroduction', [   'p_code' => $product['p_code'],    'slug' => $product['slug']]) }}">


                    <div class="product-card">
                        <img src="{{ $product->display_image }}" alt="{{ $product->name }}">
                        <div class="title">{{ $product->name }}</div>  @if($product->has_discount)
                            <div class="old-price">{{ number_format($product->price) }} تومان</div>
                            <div class="new-price">{{ number_format($product->final_price) }} تومان</div>
                            <div class="discount-badge">٪{{ $product->discount }} تخفیف</div>
                        @else
                            <div class="new-price">{{ number_format($product->final_price) }} تومان</div>
                        @endif
                    </div>
                </a>
            @endforeach
        @else
            <div class="no-product">محصولی وجود ندارد.</div>
        @endif

        <style>



            .price-box {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 5px;
            }

            .old-price {
                color: #888;
                font-size: 14px;
                text-decoration: line-through;
            }

            .new-price {
                color: #e6123d;
                font-weight: bold;
                font-size: 16px;
            }

            .discount-badge {
                background: #e6123d;
                color: #fff;
                font-size: 12px;
                padding: 3px 8px;
                border-radius: 6px;
            }

            a {
                all: unset;
                cursor: pointer;
            }

            a:hover {
                text-decoration: none;
            }

            .similar {
                width: 90%;
                max-width: 1200px;
                margin: 60px auto;
                text-align: right;
            }

            .similar h3 {
                margin-bottom: 25px;
                font-size: 24px;
                background-color: rgb(255 253 255 / 5%);
                position: relative;
                display: inline-block;
                padding-right: 12px;
            }

            .similar h3::before {
                content: "";
                position: absolute;
                right: 0;
                top: 50%;
                transform: translateY(-50%);
                width: 6px;
                height: 26px;
                background: linear-gradient(180deg, #ff0055, #ff7b00);
                border-radius: 4px;
            }

            /* گرید محصولات */
            .similar-products {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
                gap: 25px;
                align-items: stretch; /* همه ستون‌ها هم‌ارتفاع */
            }

            /* کارت محصول */
            .product-card {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 18px;
                text-align: center;
                padding: 25px 20px;
                transition: all 0.4s ease;
                position: relative;
                overflow: hidden;

                display: flex;
                flex-direction: column;
                justify-content: space-between;
                align-items: center;

                min-height: 340px; /* 👈 ارتفاع ثابت کارت‌ها */
            }

            /* افکت نور */
            .product-card::after {
                content: "";
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(circle at 50% 50%, rgba(230, 18, 61, 0.1), transparent 70%);
                transition: opacity 0.4s;
                opacity: 0;
            }

            .product-card:hover::after {
                opacity: 1;
            }

            .product-card:hover {
                transform: translateY(-10px) scale(1.03);
                border-color: rgba(230, 18, 61, 0.5);
                box-shadow: 0 10px 30px rgba(230, 18, 61, 0.2);
            }

            .product-card img {
                width: 100%;
                height: 200px;
                object-fit: cover;
                border-radius: 14px;
                margin-bottom: 15px;
                transition: transform 0.4s ease;
            }

            .product-card:hover img {
                transform: scale(1.05);
            }

            .product-card .title {
                font-size: 16px;
                color: #f5f5f5;
                margin-bottom: 6px;
                line-height: 1.5;
                font-weight: 500;
                flex-grow: 1; /* محتوا وسط می‌مونه */
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
            }

            .product-card .price {
                color: #ff2f5b;
                font-weight: bold;
                font-size: 17px;
            }

            .no-product {
                color: #ccc;
                font-size: 16px;
                text-align: center;
                grid-column: 1 / -1;
                padding: 30px;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 14px;
            }

            /* انیمیشن ورود */
            .product-card {
                opacity: 0;
                transform: translateY(30px);
                animation: fadeUp 0.6s ease forwards;
            }

            .product-card:nth-child(1) {
                animation-delay: 0.1s;
            }

            .product-card:nth-child(2) {
                animation-delay: 0.2s;
            }

            .product-card:nth-child(3) {
                animation-delay: 0.3s;
            }

            .product-card:nth-child(4) {
                animation-delay: 0.4s;
            }

            @keyframes fadeUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        </style>


    </div>
</div>
