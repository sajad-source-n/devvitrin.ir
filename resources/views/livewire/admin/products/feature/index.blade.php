<div>
<form wire:submit.prevent="saveFeatures" >
    <h3 class="form-title">
        ثبت ویژگی برای محصول: {{$product->name}}
    </h3>
    <p class="product-category">دسته‌بندی: {{ $product->category?->name ?? '---' }}</p>
    <div class="form-grid">
        @foreach($features as $i => $feature)
            <div class="form-group">
                <label class="form-label">
                    {{ $feature['title'] }}
                </label>

                <select wire:model="features.{{ $i }}.value_id" class="form-select">
                    <option value="">-- انتخاب کنید --</option>
                    @foreach($feature['values'] as $id => $title)
                        <option value="{{ $id }}">{{ $title }}</option>
                    @endforeach
                </select>

                @error("features.$i.value_id")
                <div class="error-message">
                    {{ $message }}
                </div>
                @enderror
            </div>
        @endforeach
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-save">
            ذخیره ویژگی‌ها
        </button>
    </div>

    @if (session()->has('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif
</form>


<style>
    /* کانتینر فرم */
    .form-container {
        max-width: 800px;
        margin: 30px auto;
        padding: 20px;
        border-radius: 10px;

        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        font-family: sans-serif;
    }

    /* عنوان */
    .form-title {
        margin-bottom: 20px;
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    /* گرید */
    .form-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .form-group {
        flex: 1 1 calc(33.3% - 20px);
        min-width: 220px;
        display: flex;
        flex-direction: column;
    }

    .form-label {
        margin-bottom: 6px;
        font-weight: bold;
        font-size: 14px;
        color: #444;
    }

    .form-select {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.2s ease;
    }

    .form-select:focus {
        border-color: #6d28d9;
        outline: none;
        box-shadow: 0 0 0 3px rgba(109,40,217,0.15);
    }

    /* دکمه‌ها */
    .form-actions {
        margin-top: 25px;
        text-align: center;
    }

    .btn-save {
        background: #6d28d9;
        color: #fff;
        padding: 10px 25px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .btn-save:hover {
        background: #5b21b6;
        transform: translateY(-2px);
    }

    /* پیام‌ها */
    .error-message {
        color: red;
        font-size: 13px;
        margin-top: 4px;
    }

    .success-message {
        margin-top: 15px;
        text-align: center;
        color: green;
        font-weight: 600;
    }
</style>
</div>
