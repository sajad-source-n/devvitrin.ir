<section class="form-section">
    <h2>📋 لیست مقادیر ویژگی</h2>
    <ul>


        @foreach($values as $value)
            <li>
                <div class="actions">
                    <button wire:click="edit({{ $value->id }})" class="icon-btn">✏️</button>
                    <button wire:click="delete({{ $value->id }})" class="icon-btn">🗑️</button>
                </div>
                <span class="feature-name country-name">
                    <span class="name country">🔹 مقدار: {{ $value->value }}</span>
                </span>
            </li>

        @endforeach
    </ul>

    {{ $values->links('layouts.admin.pagination.pagination') }}
</section>
