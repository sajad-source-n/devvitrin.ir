<div>
    <div class="container-o" id="offerBox-o">
        <div class="overlay"></div>
        <div class="end-message-o" id="endMessage-o">اتمام</div>

        <div class="header-o">
            <a class="title-o" href="#">پیشنهاد شگفت‌انگیز</a>
        </div>

        <div id="sliderBox-o" class="slider-container-o">
            <ul id="initialList-o" style="display:none">

                @foreach ($products as $product)
                    <li class="product-item-new">
                        <a href="{{ route('ProductIntroduction', ['p_code' => $product['p_code'], 'slug' => $product['slug']]) }}">
                            <div class="product-card" style="cursor: pointer; user-select: none">
                                <img class="product-img" src="{{ asset($product['cover_image']) }}" alt="{{ $product['name'] }}">
                            </div>
                        </a>

                        @if ($product['discount'] > 0)
                            <h3 class="product-name" style="width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $product['name'] }}
                            </h3>

                            <div class="price-wrapper">
                                <span class="old-price">{{ number_format($product['price']) }} تومان</span>
                                <span class="final-price">{{ number_format($product['final_price']) }} تومان</span>
                                <span class="discount-badge">{{ $product['discount'] }}٪ تخفیف</span>
                                <p class="remaining-time">تا {{ $product['remaining_time'] }}</p>
                            </div>
                        @else
                            <h3 class="product-name" style="width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $product['name'] }}
                            </h3>

                            <p class="final-price">
                                {{ number_format($product['price']) }} تومان
                            </p>
                        @endif
                    </li>
                @endforeach

                <style>
                    /* کلیت طراحی */
                    .product-item-new {
                        list-style: none;
                        padding: 10px;
                        margin: 10px 0;
                        background-color: #fff;
                        border-radius: 12px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                        overflow: hidden;
                        position: relative;
                        transition: transform 0.4s ease, box-shadow 0.3s ease, background-color 0.3s ease;
                    }

                    /* افکت hover برای محصول */
                    .product-item-new {
                        transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
                    }

                    .product-item-new:hover {
                        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
                        background-color: #f0f0f0;
                    }

                    /* کارت محصول */
                    .product-card {
                        position: relative;
                        padding: 15px;
                        text-align: center;
                        transition: transform 0.4s ease;
                        display: flex;
                        flex-direction: column;
                        justify-content: space-between;
                        height: 100%;
                    }

                    /* تصویر محصول */
                    .product-img {
                        width: 100%;
                        max-height: 250px;
                        height: auto;
                        border-radius: 10px;
                        transition: transform 0.3s ease, filter 0.3s ease;
                    }

                    /* افکت hover برای تصویر */
                    .product-img:hover {
                        transform: scale(1.1);
                        filter: brightness(1.1);
                    }

                    /* نام محصول */
                    .product-name {
                        font-size: 1.5rem;
                        font-weight: 700;
                        margin-top: 15px;
                        color: #333;
                        text-align: center;
                        transition: color 0.3s ease;
                    }

                    .product-name:hover {
                        color: #e91e63;
                    }

                    /* جعبه قیمت */
                    .price-wrapper {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        margin-top: 15px;
                    }

                    /* قیمت قدیمی */
                    .old-price {
                        text-decoration: line-through;
                        font-size: 1rem;
                        color: #aaa;
                        margin-bottom: 8px;
                    }

                    /* قیمت نهایی */
                    .final-price {
                        font-size: 1.8rem;
                        font-weight: 700;
                        color: #e91e63;
                        margin-bottom: 10px;
                        transition: color 0.3s ease;
                    }

                    .final-price:hover {
                        color: #d81b60;
                    }

                    /* نشانگر تخفیف */
                    .discount-badge {
                        background-color: #ff4081;
                        color: #fff;
                        padding: 8px 16px;
                        border-radius: 20px;
                        font-size: 1.2rem;
                        margin-bottom: 10px;
                        display: inline-block;
                        opacity: 0;
                        animation: fadeIn 0.5s forwards;
                    }

                    /* زمان باقی‌مانده */
                    .remaining-time {
                        font-size: 1.2rem;
                        color: #333;
                        margin-top: 8px;
                        font-weight: 500;
                    }

                    /* قیمت بدون تخفیف */
                    .price {
                        font-size: 1.8rem;
                        font-weight: 700;
                        color: #333;
                        margin-top: 20px;
                    }

                    /* انیمیشن Fade In برای Badge تخفیف */
                    @keyframes fadeIn {
                        from { opacity: 0; }
                        to { opacity: 1; }
                    }

                    /* افکت hover برای کل کارت */
                    .product-card:hover .product-img {
                        transform: scale(1.1);
                        filter: brightness(1.2);
                    }

                    /* طراحی واکنش‌گرا */
                    @media screen and (max-width: 768px) {
                        .product-item-new {
                            margin: 10px;
                            padding: 15px;
                        }
                        .product-card { padding: 10px; }
                        .product-name { font-size: 1.3rem; }
                        .final-price, .price { font-size: 1.5rem; }
                    }

                    @media screen and (max-width: 480px) {
                        .product-item-new {
                            margin: 10px 0;
                            padding: 12px;
                        }
                        .product-name { font-size: 1.2rem; }
                        .final-price { font-size: 1.4rem; }
                        .product-img { max-height: 200px; }
                        .discount-badge { font-size: 1rem; }
                    }
                </style>
            </ul>

            <div id="slidesRoot-o" class="slides-o" aria-live="polite"></div>
        </div>

        <div class="dots-o" id="dots-o"></div>
    </div>

    <script>
        (() => {
            const sliderBox = document.getElementById('sliderBox-o');
            const endMsg = document.getElementById('endMessage-o');
            const dotsContainer = document.getElementById('dots-o');
            const initialItems = document.querySelectorAll('#initialList-o li');
            const slidesRoot = document.getElementById('slidesRoot-o');

            let slideIndex = 0;
            const slidesData = [];
            let slideInterval;

            if (!initialItems.length) {
                endMsg.style.display = 'block';
                sliderBox.classList.add('disabled-o');
                dotsContainer.classList.add('disabled-o');
                return;
            }

            // تقسیم محصولات به گروه‌های چهارتایی
            for (let i = 0; i < initialItems.length; i += 4) {
                const chunk = Array.from(initialItems).slice(i, i + 4);
                slidesData.push(chunk);
            }

            const renderSlides = () => {
                slidesRoot.innerHTML = '';
                dotsContainer.innerHTML = '';

                slidesData.forEach((group, idx) => {
                    const slide = document.createElement('div');
                    slide.className = 'slide-o';

                    const ul = document.createElement('ul');
                    group.forEach(li => ul.appendChild(li.cloneNode(true)));
                    slide.appendChild(ul);
                    slidesRoot.appendChild(slide);

                    const dot = document.createElement('span');
                    dot.className = `dot-o${idx === slideIndex ? ' active-o' : ''}`;
                    dot.addEventListener('click', () => {
                        if (!sliderBox.classList.contains('disabled-o')) {
                            slideIndex = idx;
                            clearInterval(slideInterval);
                            updateSlide();
                            setTimeout(startAutoSlide, 3000);
                        }
                    });
                    dotsContainer.appendChild(dot);
                });
            };

            const updateSlide = () => {
                slidesRoot.style.transform = `translateX(-${slideIndex * 100}%)`;
                document.querySelectorAll('.dot-o').forEach((d, i) =>
                    d.classList.toggle('active-o', i === slideIndex)
                );
            };

            const startAutoSlide = () => {
                slideInterval = setInterval(() => {
                    slideIndex = (slideIndex + 1) % slidesData.length;
                    updateSlide();
                }, 5000);
            };

            renderSlides();
            updateSlide();
            startAutoSlide();
        })();
    </script>
</div>
