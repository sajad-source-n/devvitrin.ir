<section class="form-section">
    <h2>لیست شهرها</h2>
    <ul>
        @foreach($cities as $city)
            <li>
                <div class="actions">
                    <button wire:click="edit({{ $city->id }})" class="icon-btn">✏️</button>
                    <button wire:click="delete({{ $city->id }})" class="icon-btn">🗑️</button>
                </div>
                <span class="country-name">
                        <span class="state">شهر: {{ $city->name }}</span>
                        <span class="separator"> از </span>
                        <span class="country">استان: {{ $city->state?->name ?? '' }}</span>
                    </span>
            </li>
        @endforeach
    </ul>

    {{$cities->links('layouts.admin.pagination.pagination')}}
</section>
