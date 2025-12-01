<section class="form-section">
    <h2>لیست دسته‌بندی‌ها</h2>



        <ul>
            @foreach($categories as $category)
                <li>
                    <div class="actions">
                        <button wire:click="edit({{ $category->id }})" class="icon-btn">✏️</button>
                        <button wire:click="delete({{ $category->id }})" class="icon-btn">🗑️</button>
                    </div>
                    <span class="country-name">
                        <span class="state">دسته: {{ $category->name }}</span>
                        @if($category->parent)
                            <span class="separator"> از </span>
                            <span class="country">والد: {{ $category->parent->name }}</span>
                        @endif
                    </span>

                    <a id="btn-feature" href="/admin/{{ $category->id }}/features">
                        <span>✨ ویژگی ها</span>
                    </a>
                </li>
            @endforeach
        </ul>

        {{ $categories->links('layouts.admin.pagination.pagination') }}



</section>
