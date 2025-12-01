
<section class="form-section">
    <h2>لیست استان ها</h2>
    <ul>
        @foreach($states as $state)
            <li>
                <div class="actions">
                    <button wire:click="edit({{ $state->id }})" class="icon-btn">✏️</button>
                    <button wire:click="delete({{ $state->id }})" class="icon-btn">🗑️</button>
                </div>
                <span class="country-name">
                        <span class="state">استان: {{ $state->name }}</span>
                        <span class="separator"> از </span>
                        <span class="country">کشور: {{ $state->country?->name }}</span>
                    </span>
            </li>
        @endforeach
    </ul>
    {{$states->links('layouts.admin.pagination.pagination')}}
</section>
