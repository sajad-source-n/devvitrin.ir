<div class="form-wrapper">

    <section class="form-section" style="max-height: 400px;">
        <h2>مدیریت روش‌های ارسال</h2>

        <form wire:submit.prevent="submit">

            <label id="lab-n" for="name">نام روش ارسال:</label>
            <input type="text" id="name" wire:model="name" placeholder="مثلاً پست پیشتاز" autocomplete="off">
            @error('name')
            <div style="top: -9px;right: 5px" id="mas-red" wire:loading.remove>
                {{ $message }}
            </div>
            @enderror

            <!-- فیلد قیمت -->
            <label id="lab-n" for="price">هزینه ارسال (تومان):</label>
            <input type="number" id="price" wire:model="price" placeholder="مثلاً 35000" autocomplete="off">
            @error('price')
            <div style="top: -9px;right: 5px" id="mas-red" wire:loading.remove>
                {{ $message }}
            </div>
            @enderror
            <button id="btn-add" wire:loading.remove type="submit">
                ➕ {{ $editId ? 'ویرایش روش ارسال' : 'افزودن روش ارسال' }}
            </button>


            <!-- پیام موفقیت -->
            @if (session()->has('success'))
                <div style="top: 15px ;right: 5px;position: relative"  id="mas-green" wire:loading.remove>
                    {{ session('success') }}
                </div>
            @endif

            <!-- دکمه ثبت -->


            <div wire:loading class="loader"></div>
        </form>
    </section>

    <section class="form-section">
        <h2>لیست روش‌های ارسال</h2>
        <ul>
            @foreach($methods as $method)
                <li>
                    <div class="actions">
                        <button wire:click="edit({{ $method->id }})" class="icon-btn">✏️</button>
                        <button wire:click="delete({{ $method->id }})" class="icon-btn">🗑️</button>
                    </div>

                    <span class="country-name">{{ $method->name }}</span>
                    <span class="country-name">{{ number_format($method->price) }} تومان</span>
                </li>
            @endforeach
        </ul>

        {{ $methods->links('layouts.admin.pagination.pagination') }}
    </section>
</div>
