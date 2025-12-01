<div>


    <form wire:submit.prevent="save" enctype="multipart/form-data">


        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


    @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <strong>خطا در اعتبارسنجی:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="cards-row">

            <!-- اطلاعات عمومی -->
            <div class="card">
                <h3>اطلاعات عمومی</h3>
                <div class="field-grid">

                    <!-- عنوان محصول -->
                    <!-- عنوان محصول -->
                    <div class="field" style="max-width: 100px">
                        <label for="title" style="max-width: 700px; overflow-x: auto; white-space: nowrap;">
                            عنوان محصول
                        </label>
                        <input id="title" type="text" wire:model.defer="title" wire:model.live="title"
                               class="form-control"
                               style="max-width: 700px; overflow-x: auto; white-space: nowrap;">
                        @error('title')
                        <span wire:loading.remove id="mas-red-M">{{ $message }}</span>
                        @enderror

                        <small class="{{ strlen($title) >= 50 ? 'text-red-500' : 'text-gray-500' }}">
                            {{ mb_strlen($title) }}/50
                        </small>
                        <div id="flash">
                            <link rel="stylesheet"
                                  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                function showLampAlert() {
                                    // حذف کلاس unread برای توقف چشمک
                                    document.getElementById("lampIcon").classList.remove("unread");

                                    Swal.fire({
                                        title: '📩 پیام جدید',
                                        text: 'ادمین عزیز، در صورتی که قصد دارید برای محصول محتوای اختصاصی درج کنید، می‌توانید فیلدهای «توضیحات کوتاه» و «توضیحات بلند» را خالی بگذارید. سپس از بخش «نمایش محصولات» محصول مورد نظر را انتخاب کرده و محتوای اختصاصی خود را در قسمت «محتوا» وارد نمایید.',
                                        icon: 'info',
                                        confirmButtonText: 'باشه',
                                        confirmButtonColor: '#f39c12',
                                        background: '#1e1e1e',
                                        color: '#fff',
                                        iconColor: '#f1c40f',
                                        showClass: {
                                            popup: 'animate__animated animate__fadeInDown'
                                        },
                                        hideClass: {
                                            popup: 'animate__animated animate__fadeOutUp'
                                        }
                                    });
                                }
                            </script>
                            <style>
                                .tooltip-lamp-container {
                                    position: relative;
                                    display: inline-block;
                                    cursor: pointer;
                                }

                                .tooltip-lamp-container .lamp-icon {
                                    font-size: 28px;
                                    color: gold;
                                    transition: transform 0.3s ease, text-shadow 0.3s ease;
                                }

                                /* حالت unread -> انیمیشن */
                                .tooltip-lamp-container .lamp-icon.unread {
                                    animation: lampPulse 1s infinite;
                                }

                                @keyframes lampPulse {
                                    0% {
                                        text-shadow: 0 0 4px #ffd700, 0 0 10px #ffec8b;
                                        transform: scale(1);
                                    }
                                    50% {
                                        text-shadow: 0 0 8px #ffd700, 0 0 20px #fff176;
                                        transform: scale(1.1);
                                    }
                                    100% {
                                        text-shadow: 0 0 4px #ffd700, 0 0 10px #ffec8b;
                                        transform: scale(1);
                                    }
                                }

                                /* Tooltip */
                                .tooltip-lamp-container .tooltip-text {
                                    visibility: hidden;
                                    background-color: #333;
                                    color: #fff;
                                    text-align: center;
                                    border-radius: 6px;
                                    padding: 6px 8px;
                                    position: absolute;
                                    z-index: 10;
                                    bottom: 125%;
                                    left: 50%;
                                    transform: translateX(-50%);
                                    opacity: 0;
                                    transition: opacity 0.3s;
                                    font-size: 13px;
                                    white-space: nowrap;
                                }

                                .tooltip-lamp-container .tooltip-text::after {
                                    content: "";
                                    position: absolute;
                                    top: 100%;
                                    left: 50%;
                                    transform: translateX(-50%);
                                    border-width: 6px;
                                    border-style: solid;
                                    border-color: #333 transparent transparent transparent;
                                }

                                .tooltip-lamp-container:hover .tooltip-text {
                                    visibility: visible;
                                    opacity: 1;
                                }
                            </style>
                            <div class="tooltip-lamp-container">
                                <i id="lampIcon" class="fa-solid fa-lightbulb lamp-icon unread" onclick="showLampAlert()"></i>
                            </div>

                        </div>
                    </div>


                    <!-- عنوان کوتاه -->
                    <div class="field">
                        <label for="short-title">عنوان کوتاه</label>
                        <input id="short-title" type="text" wire:model.defer="short_title"
                               placeholder="نام کوتاه برای لیست‌ها">
                        @error('short_title')
                        <span wire:loading.remove id="mas-red-M">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- توضیحات کوتاه -->
                    <div class="field col-span-2">
                        <label for="short-desc">توضیحات کوتاه</label>
                        <textarea id="short-desc" wire:model.defer="short_desc"
                                  placeholder="چند خط توضیح مختصر درباره محصول..."
                                  oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
                        @error('short_desc')
                        <span wire:loading.remove id="mas-red-M-S">{{ $message }}</span>
                        @enderror


                    </div>

                    <!-- توضیحات کامل -->
                    <div class="field col-span-2">
                        <label for="full-desc">توضیحات کامل</label>
                        <textarea id="full-desc" wire:model.defer="full_desc"
                                  placeholder="توضیحات کامل محصول..."
                                  style="min-height: 200px;"
                                  oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
                        @error('full_desc')
                        <span wire:loading.remove id="mas-red-M-S">{{ $message }}</span>
                        @enderror
                    </div>



                    <!-- انتخاب فایل -->
                    <div class="field">
                        <label for="file-upload" class="custom-file-upload">📂 انتخاب فایل‌ها</label>
                        <input id="file-upload" type="file" wire:model="photos" multiple accept="image/*" hidden>
                        @error('photos')
                        <span wire:loading.remove id="mas-red-M-S">{{ $message }}</span>
                        @enderror

                        @error('coverIndex')
                        <span wire:loading.remove id="mas-red-M-S">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- گالری -->
                    <div class="gallery-wrapper">
                        <ul class="preview-gallery">
                            @foreach ($photos as $index => $photo)
                                <li wire:key="photo-{{ $index }}"
                                    class="thumb {{ $coverIndex === $index ? 'is-cover' : '' }}">
                                    <img src="{{ $photo->temporaryUrl() }}" alt="">
                                    <div class="overlay">
                                        @if ($coverIndex === $index)
                                            <button type="button" class="unpin-btn" wire:click="setCover(0)"
                                                    title="برداشتن کاور">❌
                                            </button>
                                        @else
                                            <button type="button" class="pin-btn" wire:click="setCover({{ $index }})"
                                                    title="انتخاب کاور">📌
                                            </button>
                                        @endif
                                        <button type="button" class="delete-btn" wire:click="removePhoto({{ $index }})"
                                                title="حذف">🗑
                                        </button>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>


                </div>

            </div>


            <!-- قیمت و موجودی -->
            <div class="card">
                <h3>قیمت و موجودی</h3>
                <div class="field-grid">

                    <!-- قیمت اصلی -->
                    <div class="field">
                        <label for="price">قیمت اصلی (تومان)</label>
                        <input id="price" type="number" wire:model.defer="price"
                               placeholder="مثلاً: 4500000" wire:model.live="price">
                        @error('price')
                        <span wire:loading.remove id="mas-red-M">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- درصد تخفیف -->
                    <div class="field">
                        <label for="discount">درصد تخفیف</label>
                        <input id="discount" type="number" wire:model.defer="discount"
                               placeholder="مثلاً: 10" wire:model.live="discount">
                        @error('discount')
                        <span wire:loading.remove id="mas-red-M">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- قیمت نهایی -->
                    <div class="field col-span-2">
                        <label>قیمت نهایی بعد از تخفیف:</label>
                        <p class="final-price">
                            {{ number_format($this->finalPrice()) }} تومان
                        </p>
                    </div>

                    <!-- محصول شگفت انگیز -->
                    <div class="publish-row mt-4 col-span-2">
                        <label for="publishSwitch">محصول شگفت‌انگیز</label>
                        <input type="checkbox" id="publishSwitch" wire:model="special" hidden>
                        <label class="switch" for="publishSwitch">
                            <div class="knob"></div>
                        </label>
                    </div>

                    <!-- انتخاب زمان -->
                    <div class="publish-row mt-4 col-span-2">
                        <div class="card" role="main" aria-labelledby="title">
                            <label class="date" for="discount_duration">انتخاب زمان</label>
                            <div class="input-wrap">
                                <input id="discount_duration" name="discount_duration" type="date"
                                       wire:model.defer="discount_duration"/>
                            </div>

                            <div class="result" id="result" aria-live="polite">
                                <div class="line">
                                    <div class="label-date">تاریخ میلادی</div>
                                    <div class="value" id="greg-date">—</div>
                                </div>
                                <hr>
                                <div class="line">
                                    <div class="label-date">تاریخ شمسی</div>
                                    <div class="value" id="jalaali-date">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label for="stock"> موجودی</label>
                        <input id="stock" type="number" wire:model.defer="stock"
                               placeholder="مثلاً: 10">
                        @error('stock')
                        <span wire:loading.remove id="mas-red-M">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>


            <!-- اطلاعات سئو -->
            <div class="card">
                <h3>اطلاعات سئو</h3>
                <div class="field-grid">
                    <div class="field">
                        <label for="meta-title">متا عنوان</label>
                        <input id="meta-title" type="text" wire:model.defer="meta_title" placeholder="Meta Title">
                        @error('meta_title')
                        <span wire:loading.remove id="mas-red-M">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="meta-desc">متا توضیحات</label>
                        <textarea id="meta-desc" wire:model.defer="meta_desc"
                                  placeholder="Meta Description..."
                                  oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
                        @error('meta_desc')
                        <span wire:loading.remove id="mas-red-M-S">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field col-span-2">
                        <label for="slug">آدرس محصول (Slug)</label>
                        <input id="slug" type="text" wire:model="slug" style="max-width: 600px" readonly>
                        <small class="text-muted">
                            ادرس محصول از طریق عنوان محصول ساخته میشود
                        </small>
                        <small class="text-muted">
                            آدرس محصول: <strong>{{ url('product/' . $slug) }}</strong>
                        </small>
                        @error('slug')
                        <span wire:loading.remove id="mas-red-M-S">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>


            <div class="card">
                <h3>دسته‌بندی و فروشنده</h3>
                <div class="field-grid">
                    <div class="field">
                        <label for="category">دسته‌بندی</label>
                        <select id="category" wire:model.defer="category">
                            <option value="">-- انتخاب کنید --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category')
                        <span wire:loading.remove id="mas-red-M-S">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="vendor">فروشنده</label>
                        <select id="vendor" wire:model.defer="vendor">
                            <option value="">-- انتخاب کنید --</option>
                            @foreach ($vendors as $seller)
                                <option value="{{ $seller->id }}">{{ $seller->name }}</option>
                            @endforeach
                        </select>
                        @error('vendor')
                        <span wire:loading.remove id="mas-red-M">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <button type="submit" class="btn btn-primary relative" id="addProductBtn"
                    style="position: relative; right: 50px; width: 90%; min-height: 42px;">
                <span wire:loading.remove>افزودن محصول</span>
                <span wire:loading>
                    در حال ذخیره...
                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                </span>
            </button>
        </div>

    </form>


    <style>
        textarea {
            resize: none;
            overflow: hidden;
        }

        .gallery-wrapper .preview-gallery {
            display: grid;
            grid-template-columns: repeat(4, 100px);
            gap: 12px;
            list-style: none;
            padding: 0;
        }

        .gallery-wrapper .preview-gallery .thumb {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            border: 2px solid #ddd;
            width: 100px;
            height: 100px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery-wrapper .preview-gallery .thumb.is-cover {
            border-color: #16a34a;
            box-shadow: 0 0 10px rgba(22, 163, 74, 0.6);
        }

        .gallery-wrapper .preview-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .gallery-wrapper .preview-gallery .thumb:hover img {
            transform: scale(1.08);
            filter: brightness(0.75);
        }

        .gallery-wrapper .overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .gallery-wrapper .thumb:hover .overlay {
            opacity: 1;
        }

        .gallery-wrapper .overlay button {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .gallery-wrapper .overlay button:hover {
            transform: scale(1.2);
            background: #fff;
        }

        .gallery-wrapper .pin-btn {
            color: #16a34a;
        }

        .gallery-wrapper .unpin-btn {
            color: #f59e0b;
        }

        .gallery-wrapper .delete-btn {
            color: #dc2626;
        }

        .final-price {
            background: linear-gradient(90deg, #ef4444, #22c55e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }

        :root {
            --accent-Date: #22c55e;
            --accent-Date-soft: #4ade80;
            --muted-Date: #a3bfae;
            --glass-Date: rgba(255, 255, 255, 0.03);
        }

        .input-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--glass-Date);
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.03);
        }

        input[type="datetime-local"], input[type="date"] {
            background: transparent;
            border: 0;
            color: inherit;
            font-size: 13px;
            outline: none;
            min-width: 220px;
        }

        .result {
            margin-top: 16px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.01), rgba(255, 255, 255, 0.00));
            padding: 14px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.03);
        }

        .line {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            align-items: center;
            font-size: 14px;
            padding: 6px 0;
        }

        .label-date {
            color: var(--muted-Date);
            font-size: 13px;
        }

        .value {
            font-weight: 600;
            color: #e6ffee;
            text-align: left;
            min-width: 170px;
        }

        .date {
            font-size: 13px;
            color: #d2f1dc;
            width: 120px;
        }
    </style>


    <script>
        document.querySelectorAll("textarea").forEach(el => {
            el.addEventListener("input", () => {
                el.style.height = "auto";
                el.style.height = el.scrollHeight + "px";
            });
        });

        function div(a, b) {
            return Math.floor(a / b);
        }

        function gregorianToJalali(gy, gm, gd) {
            const g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
            let jy, jm, jd;
            let gy2 = (gm > 2) ? (gy + 1) : gy;
            let days = 355666 + (365 * gy) + div((gy2 + 3), 4)
                - div((gy2 + 99), 100) + div((gy2 + 399), 400)
                + gd + g_d_m[gm - 1];
            jy = -1595 + 33 * div(days, 12053);
            days %= 12053;
            jy += 4 * div(days, 1461);
            days %= 1461;
            if (days > 365) {
                jy += div((days - 1), 365);
                days = (days - 1) % 365;
            }
            const jm_arr = [0, 31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];
            for (let i = 1; i <= 12; i++) {
                let v = jm_arr[i];
                if (days < v) {
                    jm = i;
                    jd = days + 1;
                    break;
                }
                days -= v;
            }
            return {jy, jm, jd};
        }

        function z2(n) {
            return (n < 10 ? '0' + n : '' + n);
        }

        const input = document.getElementById('discount_duration');
        const gdEl = document.getElementById('greg-date');
        const jlEl = document.getElementById('jalaali-date');

        function renderFromInput() {
            const val = input.value;
            if (!val) {
                gdEl.textContent = "";
                jlEl.textContent = "";
                return;
            }
            const d = new Date(val);
            if (isNaN(d.getTime())) return;
            const gYear = d.getFullYear();
            const gMonth = d.getMonth() + 1;
            const gDay = d.getDate();
            gdEl.textContent = `${gYear}-${z2(gMonth)}-${z2(gDay)}`;
            const j = gregorianToJalali(gYear, gMonth, gDay);
            const persianMonths = ["فروردین", "اردیبهشت", "خرداد", "تیر",
                "مرداد", "شهریور", "مهر", "آبان", "آذر", "دی", "بهمن", "اسفند"];
            const jmName = persianMonths[(j.jm || 1) - 1] || '';
            jlEl.textContent = `${j.jy}/${z2(j.jm)} (${jmName})/${z2(j.jd)}`;
        }

        input.addEventListener('input', renderFromInput);
        input.addEventListener('change', renderFromInput);
    </script>
</div>
