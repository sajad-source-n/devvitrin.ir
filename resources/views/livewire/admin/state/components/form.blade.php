<section id="section-1" class="form-section">
    <h2>مدیریت استان ها</h2>

    <form wire:submit.prevent="submit">
        <!-- نام استان -->
        <label for="name">اسم استان:</label>
        <input type="text" id="name" wire:model="name" placeholder="نام استان را وارد کنید" autocomplete="address-level2">
        @error('name')
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror

        <!-- پیام موفقیت -->
        @if (session()->has('success'))
            <div id="mas-green" wire:loading.remove>{{ session('success') }}</div>
        @endif

        <!-- انتخاب کشور -->
        <label for="country">کشور :</label>
        <div class="select-wrapper">
            <select  id="country" class="countrySelect" wire:model="countryId" autocomplete="country">
                <option value="">انتخاب کشور</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                @endforeach
            </select>
        </div>

        @error('countryId')
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror

        <button id="btn-add" wire:loading.remove type="submit">➕ افزودن</button>
        <div wire:loading class="loader"></div>
    </form>
</section>
