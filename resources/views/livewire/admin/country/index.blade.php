<div class="form-wrapper">

    <section class="form-section">
        <h2>مدیریت کشورها</h2>
        <form wire:submit.prevent="submit">
            <label id="lab-n" for="name">اسم کشور:</label>
            <input  type="text" id="name" wire:model="name" placeholder="نام کشور را وارد کنید" autocomplete="address-level1">

            @error("name")
            <div id="mas-red" wire:loading.remove>
                {{$message}}
            </div>
            @enderror

            @if (session()->has('success'))
                <div id="mas-green" wire:loading.remove>
                    {{ session('success') }}
                </div>
            @endif


            <button id="btn-add"  wire:loading.remove type="submit">➕ افزودن</button>

            <div wire:loading class="loader"></div>


        </form>
    </section>


    <section class="form-section">
        <h2>لیست کشورها</h2>
        <ul>
            @foreach($countries as $Country)
                <li>
                    <div class="actions">
                        <button wire:click="edit({{ $Country->id }})" class="icon-btn">✏️</button>
                        <button wire:click="delete({{$Country->id}})" class="icon-btn">🗑️</button>


                    </div>

                    <span class="country-name">{{ $Country->name }}</span>

                </li>
            @endforeach
        </ul>
        {{$countries->links('layouts.admin.pagination.pagination')}}
    </section>

</div>
