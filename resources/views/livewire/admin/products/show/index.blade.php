<div class="product-page">
    {{-- دکمه افزودن محصول جدید --}}
    <a class="edit-btn" style="text-decoration: none" href="{{ route('ProductsCreate') }}">➕ اضافه کردن محصول</a>

    <h1 class="page-title">محصولات</h1>
    <br>

    <div class="products">
        @foreach($products as $product)
            <div class="product-card">
                @if($product->coverImage)
                    <img src="{{ asset($product->coverImage->path) }}?v={{ time() }}"
                         alt="{{ $product->name }}" class="product-image">
                @else
                    <img src="/no-image.png" alt="بدون تصویر" class="product-image">
                @endif

                <div class="product-info">
                    <h2 class="product-title">
                        {{ $product->name }}

                    </h2>

                    <p class="product-stock">موجودی: {{ $product->stock }}
                        @if($product->featured)
                            <span class="special-icon" title="ویژه">⭐</span>
                        @endif
                    </p>
                    <p class="product-stock">قیمت: {{ number_format($product->price) }} تومان</p>
                    <p class="product-category">دسته‌بندی: {{ $product->category?->name ?? '---' }}</p>
                    <p class="product-seller">فروشنده: {{ $product->seller?->name ?? '---' }}</p>
                    <p class="product-stock">شناسه محصول: {{ $product->p_code }}</p>


                    <div class="action-buttons">
                        <a href="{{ route('products.edit', $product->p_code) }}">✏️ ویرایش</a>
                        <a wire:click="delete({{ $product->id }})">🗑️ حذف</a>
                        <a href="{{route('ProductsFeature',$product->p_code)}}">✨ ویژگی‌ها</a>
                        <a href="{{route('ProductsContent',$product->p_code)}}">📝 محتوا</a>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    <style>
        .product-card {
            background: #111827; /* پس‌زمینه خیلی دارک */
            color: #f9fafb; /* متن روشن */
            border-radius: 12px;
            padding: 18px;
            margin: 15px;
            width: 270px;
            display: inline-block;
            vertical-align: top;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.6);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 20px rgba(239, 68, 68, 0.4);
        }

        .product-image {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ef4444; /* حاشیه قرمز دور عکس */
        }

        .action-buttons {
            margin-top: 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
        }

        .action-buttons a {
            flex: 1;
            text-align: center;
            background: #1f2937;
            color: #f3f4f6;
            padding: 9px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.25s ease;
            border: 1px solid transparent;
        }

        .action-buttons a:hover {
            background: #ef4444;
            color: #fff;
            border: 1px solid #b91c1c;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.6);
        }
    </style>

    {{ $products->links('layouts.admin.pagination.pagination') }}
</div>
