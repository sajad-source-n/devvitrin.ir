<div class="sidebar" id="sidebar">

    <style>

#sidebar{
    overflow-x:hidden ;
}
        /* کارت در عرض 210px جا می‌گیرد */
        .card-m {

                width: 210px;
                padding: 10px 12px;
                background: #11182d;
                border-radius: 10px;
                box-shadow: 0 0 10px #0004;
                display: flex;
                align-items: center;
                gap: 20px;
                border: 1px solid #ffffff0d;
                position: relative;
                right: -11px;

        }

        /* آیکون کوچک‌تر */
        .icon-wrap {
            width: 55px;
            height: 55px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .icon-wrap::before {
            content: "";
            position: absolute;
            width: 50px;
            height: 100%;
            border-radius: 50%;
            background: linear-gradient(145deg, #3af7ff, #c084fc);
            -webkit-mask:
                radial-gradient(farthest-side, #000 94%, transparent 100%) content-box,
                radial-gradient(farthest-side, #000 94%, transparent 100%);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            padding: 1.8px;
            box-shadow:
                0 0 8px #3af7ff88,
                0 0 10px #c084fc66,
                0 0 15px #3af7ff44 inset;
            animation: pulse 2.4s infinite ease-in-out;
        }

        .icon {
            width: 38%;
            z-index: 3;
            filter: drop-shadow(0 0 4px #3af7ffaa);
        }

        /* متن‌ها کوچک‌تر */
        .texts {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .name-glow {
            font-size: 11px;
            font-weight: 800;
            background: linear-gradient(90deg, #3af7ff, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow:
                0 0 5px #3af7ff55,
                0 0 10px #c084fc44;
        }

        .role-glow {
            font-size: 6.5px;
            font-weight: 500;
            background: linear-gradient(90deg, #c084fc, #3af7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow:
                0 0 4px #c084fc55,
                0 0 6px #3af7ff55;
            letter-spacing: 0.4px;
        }

        /* دکمه خروج کوچک‌تر */
        .logout-btn {
            margin-right: auto;
            padding: 4px 8px;
            border-radius: 5px;
            border: none;
            background: linear-gradient(90deg, #ff4e6e, #ff8ab4);
            color: white;
            font-size: 6.8px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 0 4px #ff4e6e55;
            transition: 0.3s;
        }

        .logout-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 0 7px #ff4e6e99;
        }

    </style>


    <div class="card-m">
        <button style="width: 40px" class="logout-btn" wire:click="logout">خروج</button>

        <div class="icon-wrap">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <defs>
                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#3af7ff"/>
                        <stop offset="100%" stop-color="#c084fc"/>
                    </linearGradient>
                </defs>
                <circle cx="12" cy="8" r="4" stroke="url(#grad1)" />
                <path d="M4 20c1.5-4 4.5-6 8-6s6.5 2 8 6" stroke="url(#grad1)" />
            </svg>
        </div>

        <div class="texts">
            <div class="name-glow">{{ $admin->name }}</div>
            <div class="role-glow">{{ $admin->role }}</div>
        </div>
    </div>

    <br>

    <h2>مدیریت سایت</h2>


    {{-- Dashboard --}}
    @can('dashboard.view')
        <a href="/admin" wire:navigate
           class="{{ request()->is('admin') ? 'active' : '' }}">
            📊 داشبورد مدیریتی


        </a>
    @endcan

    {{-- Users --}}
    @can('users.view')
        <a href="{{ route('UserListIndex') }}" wire:navigate
           class="{{ request()->is('admin/user') ? 'active' : '' }}">
            🗂 لیست کاربران
        </a>
    @endcan

    {{-- Admins --}}
    @can('admin.view')
        <a href="{{ route('AdminListIndex') }}" wire:navigate
           class="{{ request()->is('admin/admin') ? 'active' : '' }}">
            🗂 لیست ادمین ها
        </a>
    @endcan

    {{-- Categories --}}
    @can('categories.view')
        <a href="/admin/categories" wire:navigate
           class="{{ request()->is('admin/categories') ? 'active' : '' }}">
            🗂 مدیریت دسته‌بندی‌ها
        </a>
    @endcan

    {{-- Story --}}
    @can('story.view')
        <a href="/admin/story" wire:navigate
           class="{{ request()->is('admin/story') ? 'active' : '' }}">
            📖 مدیریت استوری‌ها
        </a>
    @endcan

    {{-- Slider --}}
    @can('slider.view')
        <a href="{{ route('SliderCcontainer') }}" wire:navigate
           class="{{ request()->is('admin/slider') ? 'active' : '' }}">
            🖼️ مدیریت اسلایدرها
        </a>
    @endcan

    {{-- Coupon --}}
    @can('coupon.view')
        <a href="{{ route('CouponIndex') }}" wire:navigate
           class="{{ request()->is('admin/coupon') ? 'active' : '' }}">
            🎟️ کدهای تخفیف
        </a>
    @endcan

    {{-- Products --}}
    @can('products.view')
        <a href="/admin/products" wire:navigate
           class="{{ request()->is('admin/products') ? 'active' : '' }}">
            🛒 مدیریت محصولات
        </a>
    @endcan

    {{-- Delivery --}}
    @can('delivery.view')
        <a href="{{ route('deliver') }}" wire:navigate
           class="{{ request()->is('admin/delivery') ? 'active' : '' }}">
            🚚 روش‌های ارسال
        </a>
    @endcan

    {{-- Payments (اگر permission ندارید، حذف کنید) --}}
    <a href="/admin/payments" wire:navigate
       class="{{ request()->is('admin/payments') ? 'active' : '' }}">
        💳 پرداخت‌ها
    </a>

    {{-- Transactions (اگر permission تعریف شود اضافه کن) --}}
    <a href="/admin/transactions" wire:navigate
       class="{{ request()->is('admin/transactions') ? 'active' : '' }}">
        💰 تراکنش‌ها
    </a>

    {{-- Orders (permission در Seeder نیست → برای super-admin همیشه مجاز است) --}}
    <a href="/admin/orders" wire:navigate
       class="{{ request()->is('admin/orders') ? 'active' : '' }}">
        📦 سفارش‌ها
    </a>

    {{-- Country --}}
    @can('country.view')
        <a href="/admin/country" wire:navigate
           class="{{ request()->is('admin/country') ? 'active' : '' }}">
            🌍 کشورها
        </a>
    @endcan

    {{-- State --}}
    @can('state.view')
        <a href="/admin/state" wire:navigate
           class="{{ request()->is('admin/state') ? 'active' : '' }}">
            🗺️ استان‌ها
        </a>
    @endcan

    {{-- City --}}
    @can('city.view')
        <a href="/admin/city" wire:navigate
           class="{{ request()->is('admin/city') ? 'active' : '' }}">
            🌆 شهرها
        </a>
    @endcan

    {{-- Settings (permission برایش در Seeder تعریف نشده → برای super-admin همیشه آزاد) --}}
    <a href="/admin/settings" wire:navigate
       class="{{ request()->is('admin/settings') ? 'active' : '' }}">
        ⚙️ تنظیمات سایت
    </a>

</div>


