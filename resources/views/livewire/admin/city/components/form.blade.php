<section id="section-1" class="form-section">
    <h2>مدیریت شهرها</h2>

    <form wire:submit.prevent="submit">
        <label for="name">اسم شهر:</label>
        <input type="text" id="name" wire:model="name" placeholder="نام شهر را وارد کنید" autocomplete="address-level3">
        @error("name")
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror

        @if (session()->has('success'))
            <div id="mas-green" wire:loading.remove>{{ session('success') }}</div>
        @endif

        <label for="state">استان :</label>
        <div class="select-wrapper">
            <select id="state" class="countrySelect" wire:model="stateId">
                <option value="">انتخاب استان</option>
                @foreach($states as $state)
                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                @endforeach
            </select>
        </div>


        @error("stateId")
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror

        <button id="btn-add" wire:loading.remove type="submit">➕ افزودن</button>
        <div wire:loading class="loader"></div>
    </form>
</section>
