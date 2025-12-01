<section id="section-1" class="form-section">
    <h2>مدیریت دسته‌بندی‌ها</h2>

    <form wire:submit.prevent="submit">

        <label for="name">اسم دسته‌بندی:</label>
        <input type="text" id="name" wire:model="name" placeholder="نام دسته‌بندی را وارد کنید" autocomplete="categories">
        @error('name')
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror


        @if (session()->has('success'))
            <div id="mas-green" wire:loading.remove>{{ session('success') }}</div>
        @endif


        <label for="parent">دسته‌بندی والد:</label>
        <div class="select-wrapper">
            <select  id="parent" class="parentSelect" wire:model="parentId">
                <option value="">بدون والد</option>
                @foreach($allCategories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        @if (session()->has('error'))
            <div id="mas-red" wire:loading.remove>{{ session('error') }}</div>
        @endif


        <button id="btn-add" wire:loading.remove type="submit">➕ افزودن</button>
        <div wire:loading class="loader"></div>
    </form>
</section>
