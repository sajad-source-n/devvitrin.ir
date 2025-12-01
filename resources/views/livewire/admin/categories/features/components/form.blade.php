<section id="section-1" class="form-section">
    <h2>مدیریت ویژگی‌ها</h2>

    <form wire:submit.prevent="submit">
        <label for="name">
            <span class="country-name-l"> اسم ویژگی:</span>
            <span class="SE">{{ $selectedCategoryName ?? '' }}</span>
        </label>
        <input type="text" id="name" wire:model="name" placeholder="نام ویژگی را وارد کنید" autocomplete="off">
        @error('name')
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror

        @if (session()->has('success'))
            <div id="mas-green" wire:loading.remove>{{ session('success') }}</div>
        @endif


        @error('categoryId')
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror

        <button id="btn-add" type="submit" wire:loading.remove>
            ➕افزودن
        </button>

        <div wire:loading class="loader"></div>
    </form>
</section>
