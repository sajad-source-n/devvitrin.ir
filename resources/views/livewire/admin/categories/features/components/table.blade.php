<section class="form-section">
    <h2>لیست ویژگی‌ها</h2>

    @if(!$features || $features->isEmpty())
        <div class="mas-lode">😅 خوشتیپ! لیست خالیه، بیا پرش کنیم ✨</div>
    @else

        <ul>
            @foreach($features as $feature)
                <li>
                    <div class="actions">
                        <button wire:click="edit({{ $feature->id }})" class="icon-btn">✏️</button>
                        <button wire:click="delete({{ $feature->id }})" class="icon-btn">🗑️</button>
                    </div>
                    <span class="feature-name country-name">
                        <span class="name country">ویژگی: {{ $feature->name }}</span>
                    </span>

                    <a id="btn-feature"
                       href="{{ route('features.values', ['category' => $feature->category_id, 'feature' => $feature->id]) }}">
                        <span>✨ مقادیر </span>
                    </a>
                </li>
            @endforeach
        </ul>

        {{ $features->links('layouts.admin.pagination.pagination') }}
    @endif
</section>
