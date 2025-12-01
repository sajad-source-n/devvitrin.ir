<div>
    <section class="admin-slider">
        <h2>🎞️ مدیریت اسلایدرها</h2>

        <div class="slider-main">


            <div class="slider-add-card">
                <input type="text" wire:model="title" placeholder="عنوان اسلایدر..." class="input"/>

                @error('title')
                <div id="mas-red" style="top: -15px">{{ $message }}</div>
                @enderror
                <div class="upload-box">
                    @if ($cover)
                        <div class="preview-multi">
                            <div class="preview-item">
                                <img src="{{ $cover->temporaryUrl() }}" alt="Preview">
                                <button type="button" class="delete-btn" wire:click="$set('cover', null)">✕</button>
                            </div>
                        </div>
                    @else
                        <div class="upload-area"
                             x-data="{ isUploading: false, progress: 0 }"
                             x-on:livewire-upload-start="isUploading = true"
                             x-on:livewire-upload-finish="isUploading = false"
                             x-on:livewire-upload-progress="progress = $event.detail.progress">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="1.5"
                                 class="upload-icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <p> تصویر را بکشید یا انتخاب کنید</p>

                            <label class="upload-label">
                                <span class="upload-btn-text">انتخاب فایل</span>
                                <input type="file" wire:model="cover" accept="image/*">
                            </label>

                            <div x-show="isUploading" x-cloak class="progress-wrapper">
                                <div class="progress-bar">
                                    <div class="progress-inner" :style="`width: ${progress}%`"></div>
                                </div>
                                <span class="progress-text" x-text="progress + '%'"></span>
                            </div>
                        </div>
                    @endif

                    @error('cover')
                    <div id="mas-red">{{ $message }}</div>
                    @enderror
                </div>


                <button wire:loading.remove wire:click="addSlider" class="btn-primary">➕ افزودن</button>
                <button  wire:loading wire:click="addSlider" class="btn-primary">درحال بارگذاری</button>
            </div>


            <div class="slider-list-row">
                <h3>🖼️ لیست اسلایدرها</h3>
                <div class="slider-list">
                    @foreach($sliders as $item)
                        <div class="slider-card">
                            <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">

                            <button class="delete-btn" wire:click="deleteSlider({{ $item->id }})">
                                <i class="fa fa-trash">✕</i>
                            </button>

                            <label class="toggle-container">
                                <div class="toggle-wrapper">
                                    <input
                                        type="checkbox"
                                        id="toggle-{{ $item->id }}"
                                        wire:change="toggleStatus({{ $item->id }})"
                                        @if($item->status) checked @endif
                                    >
                                    <div class="toggle-switch"></div>
                                </div>
                                <span class="toggle-label">انتشار</span>
                            </label>

                        </div>
                    @endforeach
                </div>
            </div>


            <style>


                .slider-list-row {
                    padding: 20px;
                    color: #eee;
                }

                .slider-list {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr)!important;
                    gap: 20px;
                    margin-top: 20px;
                }

                .slider-card {
                    position: relative;
                    background: #1e1e1e;
                    border-radius: 15px;
                    padding: 15px;
                    overflow: hidden;
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                    width: 200px;
                    height: 200px;

                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                }

                .slider-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
                }


                .slider-card img {
                    width: 100%;
                    height: 200px;
                    object-fit: cover;
                    border-radius: 10px;
                }


                .delete-btn {
                    position: absolute;
                    top: 10px;
                    right: 10px;
                    width: 32px;
                    height: 32px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: rgba(255, 0, 0, 0.8);
                    border: none;
                    border-radius: 8px;
                    color: #fff;
                    font-size: 16px;
                    cursor: pointer;
                    opacity: 0;
                    transition: all 0.3s ease;
                }

                .slider-card:hover .delete-btn {
                    opacity: 1;
                    transform: scale(1.05);
                }

                .delete-btn:hover {
                    background: rgba(255, 60, 60, 1);
                }

                /* سوییچ فعال/غیرفعال */
                .toggle-container {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    margin-top: 15px;
                    font-family: "Poppins", sans-serif;
                    font-size: 14px;
                    color: #eee;
                    justify-content: center;
                }

                .toggle-wrapper {
                    position: relative;
                    width: 48px;
                    height: 26px;
                }

                .toggle-switch {
                    position: absolute;
                    inset: 0;
                    background: linear-gradient(135deg, #555, #333);
                    border-radius: 30px;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    box-shadow: inset 0 1px 4px rgba(0, 0, 0, 0.4);
                }

                .toggle-switch::before {
                    content: "";
                    position: absolute;
                    top: 3px;
                    left: 3px;
                    width: 20px;
                    height: 20px;
                    background: #fff;
                    border-radius: 50%;
                    transition: all 0.3s ease;
                    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
                }

                input[type="checkbox"] {
                    display: none;
                }

                input[type="checkbox"]:checked + .toggle-switch {
                    background: linear-gradient(135deg, #00e676, #00bfa5);
                    box-shadow: 0 0 10px rgba(0, 255, 170, 0.5);
                }

                input[type="checkbox"]:checked + .toggle-switch::before {
                    transform: translateX(22px);
                }

                .toggle-label {
                    color: #ccc;
                    font-weight: 500;
                    user-select: none;
                }

                input[type="checkbox"]:checked ~ .toggle-label {
                    color: #00e676;
                    text-shadow: 0 0 5px rgba(0, 255, 200, 0.5);
                }


                :root {

                    --primary-glow: #00b7ff;
                    --card-dark: #181a1c;
                    --text-light: #f1f1f1;
                    --radius: 14px;
                }

                .admin-slider {
                    max-width: 1200px;
                    margin: 40px auto;
                    padding: 25px;
                    border-radius: var(--radius);
                    background: linear-gradient(180deg, rgba(255, 255, 255, 0.015), rgba(255, 255, 255, 0.01));
                    box-shadow: 0 0 25px rgba(0, 0, 0, 0.6);
                    color: var(--text-light);
                }

                .admin-slider h2 {
                    text-align: center;
                    color: var(--primary-glow);
                    margin-bottom: 30px;
                    font-weight: 700;
                }

                .slider-main {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 25px;
                }

                @media (max-width: 900px) {
                    .slider-main {
                        grid-template-columns: 1fr;
                    }
                }

                .slider-add-card {
                    background: var(--card-dark);
                    padding: 25px;
                    border-radius: var(--radius);
                    display: flex;
                    flex-direction: column;
                    gap: 15px;
                    box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
                    max-height: 500px;

                }

                .input {
                    padding: 10px 12px;
                    border-radius: 10px;
                    border: 1px solid #333;
                    background: #222;
                    color: #eee;
                    font-size: 1rem;
                }

                .upload-area {
                    border: 2px dashed #444;
                    border-radius: 12px;
                    padding: 25px;
                    text-align: center;
                    background: #1b1d1f;
                }

                .upload-icon {
                    width: 40px;
                    height: 40px;
                    stroke: var(--primary-glow);
                    margin-bottom: 10px;
                }

                .preview-multi {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 16px;
                    margin-top: 10px;
                }

                .preview-item {
                    position: relative;
                    border-radius: 12px;
                    overflow: hidden;
                    background: #222;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
                }

                .preview-item img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    border-radius: 12px;
                }

                .delete-btn {
                    position: absolute;
                    top: 8px;
                    right: 8px;
                    background: rgba(255, 0, 60, 0.9);
                    border: none;
                    border-radius: 100%;
                    width: 20px;
                    height: 20px;
                    color: #fff;
                    font-size: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    opacity: 0;
                    transition: opacity 0.25s ease, transform 0.25s ease;
                }

                .preview-item:hover .delete-btn {
                    opacity: 1;
                    transform: scale(1.05);
                }


                .preview-item:hover .delete-btn {
                    opacity: 1;
                }

                .btn-primary {
                    background: linear-gradient(135deg, var(--primary), var(--primary-glow));
                    color: #fff;
                    border: none;
                    border-radius: 10px;
                    padding: 12px 18px;
                    font-weight: 600;
                    cursor: pointer;
                }

                .slider-list {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
                    gap: 18px;
                }

                .slider-card {
                    background: #1f2225;
                    border-radius: 14px;
                    padding: 12px;
                    transition: 0.3s;
                }

                .slider-card img {
                    width: 100%;
                    height: 120px;
                    object-fit: cover;
                    border-radius: 10px;
                }

                .btn-delete {
                    background: #441111;
                    border: none;
                    border-radius: 6px;
                    padding: 5px 10px;
                    color: #fff;
                }

                .btn-delete:hover {
                    background: #a22;
                }

                .error-text {
                    color: #ff4b4b;
                    font-size: 0.85rem;
                }
            </style>
        </div>
    </section>
</div>

