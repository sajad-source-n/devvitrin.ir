






<section id="section-1" class="form-section">
    <h2>مدیریت مقادیر ویژگی</h2>

    <form wire:submit.prevent="submit">
        <label for="value">
            <span class="country-name-l"> مقدار ویژگی:</span>
            <span class="SE">{{ $selectedFeatureName ?? '' }}</span>
        </label>
        <input type="text" id="value" wire:model="value" placeholder="مقدار ویژگی را وارد کنید" autocomplete="features-values">
        @error('value')
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror

        @if (session()->has('success'))
            <div id="mas-green" wire:loading.remove>{{ session('success') }}</div>
        @endif

        @error('featureId')
        <div id="mas-red" wire:loading.remove>{{ $message }}</div>
        @enderror

        <button id="btn-add" type="submit" wire:loading.remove>
            ➕ افزودن مقدار
        </button>

        <div wire:loading class="loader"></div>
    </form>
</section>
