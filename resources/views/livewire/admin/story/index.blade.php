<div class="story-container">
    <form wire:submit.prevent="submit" class="story-form">


        <section class="story-section" style="    max-height: 500px;">
            <h2>📱 افزودن استوری جدید</h2>

            <!-- عنوان -->
            <label class="form-label">عنوان استوری</label>
            <input type="text" wire:model="title" placeholder="مثلاً: جشنواره پاییزی" class="form-input">
            @error('title')
            <div  style="top:-10px" id="mas-red">{{ $message }}</div>
            @enderror


            <div class="media-upload">

                <div class="upload-box">
                    @if ($cover)
                        <div class="preview-full">
                            <img src="{{ $cover->temporaryUrl() }}" alt="Preview" class="media-full">
                            <button type="button" class="delete-btn" wire:click="removeCover">✕</button>
                        </div>
                    @else
                        <div class="upload-area"
                             x-data="{ isUploading: false, progress: 0 }"
                             x-on:livewire-upload-start="isUploading = true; progress = 0"
                             x-on:livewire-upload-progress="progress = $event.detail.progress"
                             x-on:livewire-upload-finish="isUploading = false"
                             x-on:livewire-upload-error="isUploading = false">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15.75 10.5l4.5 2.25-4.5 2.25M4.5 19.5h9a2.25 2.25 0 002.25-2.25v-10.5A2.25 2.25 0 0013.5 4.5h-9A2.25 2.25 0 002.25 6.75v10.5A2.25 2.25 0 004.5 19.5z"/>
                            </svg>

                            <p>برای آپلود کاور کلیک کنید یا فایل را بکشید</p>

                            <label class="upload-label">
                                <span class="upload-btn-text">انتخاب فایل</span>
                                <input type="file" wire:model="cover" accept="image/*" style="display:none;">
                            </label>

                            <!-- نوار پیشرفت -->
                            <div x-show="isUploading" x-cloak class="progress-wrapper">
                                <div class="progress-bar">
                                    <div class="progress-inner" :style="`width: ${progress}%`"></div>
                                </div>
                                <div class="progress-info">
                                    <span x-text="Math.round(progress) + '%'"></span>
                                </div>
                            </div>
                        </div>

                    @endif
                        @error('cover')
                        <div id="mas-red">{{ $message }}</div>
                        @enderror

                </div>

                <!-- 🎬 ویدیو -->
                <div class="upload-box">
                    @if ($video)
                        <div class="preview-full">
                            <video controls class="media-full">
                                <source src="{{ $video->temporaryUrl() }}" type="video/mp4">
                            </video>
                            <button type="button" class="delete-btn" wire:click="removeVideo">✕</button>
                        </div>
                    @else
                        <div class="upload-area"
                             x-data="{ isUploading: false, progress: 0 }"
                             x-on:livewire-upload-start="isUploading = true; progress = 0"
                             x-on:livewire-upload-progress="progress = $event.detail.progress"
                             x-on:livewire-upload-finish="isUploading = false"
                             x-on:livewire-upload-error="isUploading = false">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15.75 10.5l4.5 2.25-4.5 2.25M4.5 19.5h9a2.25 2.25 0 002.25-2.25v-10.5A2.25 2.25 0 0013.5 4.5h-9A2.25 2.25 0 002.25 6.75v10.5A2.25 2.25 0 004.5 19.5z"/>
                            </svg>

                            <p>برای آپلود ویدیو کلیک کنید یا فایل را بکشید</p>

                            <label class="upload-label">
                                <span class="upload-btn-text">انتخاب فایل</span>
                                <input type="file" wire:model="video" accept="video/*" style="display:none;">
                            </label>

                            <!-- نوار پیشرفت -->
                            <div x-show="isUploading" x-cloak class="progress-wrapper">
                                <div class="progress-bar">
                                    <div class="progress-inner" :style="`width: ${progress}%`"></div>
                                </div>
                                <div class="progress-info">
                                    <span x-text="Math.round(progress) + '%'"></span>
                                </div>
                            </div>
                        </div>
                    @endif
                        @error('video')
                        <div id="mas-red">{{ $message }}</div>
                        @enderror

                </div>
                <style>

                    .preview-full {
                        position: relative;
                        width: 100%;
                        height: 190px;
                        border-radius: 12px;
                        overflow: hidden;
                        background: #000;
                        transition: all 0.3s ease;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                    }

                    .preview-full:hover .delete-btn {
                        opacity: 1;
                        transform: translate(-50%, -50%) scale(1);
                    }

                    .delete-btn {
                        position: absolute;
                        top: 50%;
                        left: 50%;
                        /* 👇 حالت اولیه */
                        transform: translate(-50%, -50%) scale(0.8);
                        transform-origin: center center; /* مهم برای حفظ وسط */
                        background:rgba(60, 60, 80, 0.82);
                        color: #fff;
                        border: none;
                        width: 45px;
                        height: 45px;
                        font-size: 18px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        opacity: 0;
                        transition: opacity 0.3s ease, transform 0.25s ease;
                        backdrop-filter: blur(4px);
                        z-index: 10;
                    }

                    .delete-btn:hover {
                        background: rgba(255, 50, 50, 0.95);

                        transform: translate(-50%, -50%) scale(1.15);
                    }

                    /* بقیه استایل‌ها بدون تغییر */
                    body {

                        font-family: "Vazirmatn", sans-serif;
                        color: #e6edf3;
                        direction: rtl;
                        margin: 0;
                    }

                    .story-container {
                        display: flex;
                        justify-content: center;
                        align-items: flex-start;
                        padding: 40px 20px;
                    }

                    .story-form {
                        display: flex;
                        gap: 30px;
                        flex-wrap: wrap;
                        max-width: 1100px;
                        width: 100%;
                    }

                    .story-section, .story-list-section {
                        flex: 1;
                        min-width: 420px;
                        backdrop-filter: blur(20px);
                        background: rgba(22, 27, 34, 0.85);
                        border: 1px solid rgba(240, 246, 252, 0.08);
                        border-radius: 20px;
                        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
                        padding: 30px 25px;
                        transition: transform 0.2s ease, box-shadow 0.3s ease;
                    }

                    .story-section:hover, .story-list-section:hover {
                        transform: translateY(-3px);
                        box-shadow: 0 12px 45px rgba(0, 0, 0, 0.45);
                    }

                    h2 {
                        text-align: center;
                        margin-bottom: 25px;
                        font-size: 21px;
                        font-weight: 600;
                        color: #f0f6fc;
                    }

                    .form-label {
                        display: block;
                        margin-bottom: 8px;
                        font-size: 14px;
                        color: #c9d1d9;
                    }

                    .form-input {
                        width: 100%;
                        padding: 12px;
                        border-radius: 10px;
                        border: 1px solid #30363d;
                        background: rgba(13, 17, 23, 0.8);
                        color: #fff;
                        margin-bottom: 15px;
                        transition: all 0.3s;
                    }

                    .form-input:focus {
                        border-color: #58a6ff;
                        box-shadow: 0 0 8px rgba(88, 166, 255, 0.3);
                        outline: none;
                    }

                    .media-upload {
                        display: flex;
                        gap: 15px;
                        flex-wrap: wrap;
                    }

                    .upload-box {
                        flex: 1;
                        border-radius: 12px;
                        background: linear-gradient(145deg, #1c2128, #161b22);
                        padding: 0;
                        overflow: hidden;
                        background: rgba(22, 27, 34, 0.85);
                    }

                    .upload-area {
                        border: 2px dashed #30363d;
                        border-radius: 12px;
                        padding: 35px 20px;
                        text-align: center;
                        background-color: rgba(13, 17, 23, 0.8);
                        cursor: pointer;
                        transition: all 0.3s ease;
                    }

                    .upload-area:hover {
                        border-color: #58a6ff;
                        background-color: rgba(22, 27, 34, 0.8);
                    }

                    .upload-area svg {
                        width: 50px;
                        height: 50px;
                        stroke: #8b949e;
                        margin-bottom: 10px;
                    }

                    .upload-area p {
                        font-size: 13px;
                        color: #8b949e;
                    }

                    .upload-label {
                        display: block;
                        margin-top: 10px;
                    }

                    .upload-btn-text {
                        color: #58a6ff;
                        font-size: 14px;
                        cursor: pointer;
                    }

                    .media-full {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    }

                    .progress-bar {
                        background: #1e293b;
                        border-radius: 10px;
                        height: 12px;
                        overflow: hidden;
                        margin-top: 10px;
                    }

                    .progress-inner {
                        background: linear-gradient(90deg, #3b82f6, #06b6d4);
                        height: 100%;
                        width: 0%;
                        border-radius: 10px;
                        transition: width 0.2s ease;
                    }

                    .progress-info {
                        display: flex;
                        justify-content: space-between;
                        margin-top: 6px;
                        font-size: 13px;
                        color: #cbd5e1;
                    }

                    .btn-primary {
                        width: 100%;
                        margin-top: 20px;
                        padding: 12px;
                        border: none;
                        border-radius: 10px;
                        background: linear-gradient(135deg, #2ea043, #3fb950);
                        color: #fff;
                        font-size: 15px;
                        cursor: pointer;
                    }

                    .btn-primary:hover {
                        background: linear-gradient(135deg, #3fb950, #56d364);
                    }

                    .loader {
                        margin: 15px auto;
                        border: 4px solid #30363d;
                        border-top: 4px solid #58a6ff;
                        border-radius: 50%;
                        width: 28px;
                        height: 28px;
                        animation: spin 1s linear infinite;
                    }

                    @keyframes spin {
                        to { transform: rotate(360deg); }
                    }

                    @media (max-width: 900px) {
                        .story-form {
                            flex-direction: column;
                        }
                    }

                </style>
            </div>

            <button type="submit" wire:loading.remove class="btn-primary">➕ افزودن استوری</button>
            <button type="submit" wire:loading class="btn-primary">درحال بارگذاری</button>

        </section>

        <section class="story-list-section" style="width: 100px">
            <h2>📋 لیست استوری‌ها</h2>

            <ul class="story-list">
                @foreach($stories as $story)
                    <li class="story-item">
                        <div class="story-media"> <div class="story-cover-wrapper">
                                <img src="{{ asset($story->cover_path) }}" alt="{{ $story->title }}" class="story-cover">
                                <span class="story-title">{{ $story->title }}</span>
                            </div>
                            @if($story->video_path)
                                <div class="video-wrapper">
                                    <video class="story-video" controls>
                                        <source src="{{ asset($story->video_path) }}" type="video/mp4">
                                        مرورگر شما از ویدیو پشتیبانی نمی‌کند.
                                    </video>
                                </div>
                            @endif

                            <style>
                                .toggle-container {
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                    font-family: "Poppins", sans-serif;
                                    font-size: 14px;
                                    color: #eee;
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
                                    box-shadow: inset 0 1px 4px rgba(0,0,0,0.4);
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
                                    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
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
                                    text-shadow: 0 0 5px rgba(0,255,200,0.5);
                                }
                            </style>

                            <label class="toggle-container">
                                <div class="toggle-wrapper">
                                    <input
                                        type="checkbox"
                                        id="toggle-{{ $story->id }}"
                                        wire:change="toggleActive({{ $story->id }})"
                                        @if($story->is_active) checked @endif
                                    >
                                    <div class="toggle-switch"></div>
                                </div>
                                <span class="toggle-label">انتشار</span>
                            </label>
                            <div class="story-details">

                                <style>
                                    .story-cover-wrapper {
                                        position: relative;
                                        display: inline-block;
                                        overflow: hidden;
                                        border-radius: 14px;
                                        cursor: pointer;
                                        transition: transform 0.3s ease;
                                    }

                                    .story-cover-wrapper:hover {
                                        transform: scale(1.03);
                                    }

                                    .story-cover {
                                        display: block;
                                        width: 100%;
                                        height: auto;
                                        border-radius: 14px;
                                        transition: filter 0.4s ease;
                                    }

                                    .story-cover-wrapper:hover .story-cover {
                                        filter: brightness(70%) blur(1px);
                                    }

                                    .story-title {
                                        position: absolute;
                                        bottom: 0;
                                        left: 0;
                                        width: 100%;
                                        padding: 10px;
                                        text-align: center;
                                        font-size: 1rem;
                                        color: #fff;
                                        background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
                                        opacity: 0;
                                        transform: translateY(20px);
                                        transition: all 0.4s ease;
                                    }

                                    .story-cover-wrapper:hover .story-title {
                                        opacity: 1;
                                        transform: translateY(0);
                                    }
                                </style>

                            </div>

                        </div>


                        <div class="story-actions">
                            <button type="button" wire:click="delete({{ $story->id }})" class="btn-delete" title="حذف">
                                🗑️
                            </button>
                        </div>



                    </li>
                @endforeach
            </ul>

            <style>
                /* 🌑 تم دارک مدرن - اصلاح شده */
                .story-list-section {
                    background: rgba(20, 20, 30, 0.9);
                    border-radius: 20px;
                    box-shadow: 0 0 20px rgba(0,0,0,0.4);
                    padding: 24px;
                    margin-top: 24px;
                    backdrop-filter: blur(10px);
                    direction: rtl;
                    color: #e0e0e0;
                    position: relative;
                    top: -22px;
                }

                .story-list-section h2 {
                    font-size: 22px;
                    margin-bottom: 20px;
                    color: #8ab4f8;
                    font-weight: 700;
                    border-bottom: 1px solid rgba(255,255,255,0.08);
                    padding-bottom: 8px;
                }

                .story-list {
                    list-style: none;
                    margin: 0;
                    padding: 0;
                    display: grid;
                    gap: 18px;
                }

                .story-item {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 14px;
                    background: rgba(40, 40, 55, 0.7);
                    border-radius: 14px;
                    padding: 12px 16px;
                    border: 1px solid rgba(255,255,255,0.05);
                    transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
                    min-height: 90px;
                    max-width: 485px;
                }

                .story-item:hover {
                    background: rgba(60, 60, 80, 0.82);
                    transform: translateY(-3px);
                    box-shadow: 0 8px 20px rgba(138, 180, 248, 0.08);
                }

                .story-media {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    flex: 0 0 auto; /* محتوای رسانه اندازه ثابت نگه داشته می‌شود */
                }

                .story-cover {
                    width: 90px;
                    height: 90px;
                    border-radius: 12px;
                    object-fit: cover;
                    border: 2px solid rgba(255,255,255,0.06);
                    transition: transform .25s ease, box-shadow .25s ease;
                    box-shadow: 0 0 10px rgba(0,0,0,0.35);
                    flex-shrink: 0;
                    display: block;
                }

                .story-cover:hover {
                    transform: scale(1.06);
                    box-shadow: 0 0 15px rgba(138,180,248,0.28);
                }

                /* 🎥 ویدیو - انعطاف‌پذیر و با اندازه ثابت */
                .video-wrapper {
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 0 10px rgba(0,0,0,0.45);
                    display: block;
                    flex-shrink: 0;
                    margin-inline-start: 12px; /* جهت‌پذیر برای RTL/LTR */
                }

                .story-video {
                    display: block;
                    width: 160px;
                    height: 90px;
                    border-radius: 12px;
                    object-fit: cover;
                    background: #000;
                    border: 1px solid rgba(255,255,255,0.06);
                }

                /* حذف استایل‌های داخلی کنترل ویدیو که باعث ناسازگاری میشه */
                /* (قصداً استایل‌های ::-webkit-media-controls حذف شدند) */

                .story-details {
                    flex: 1 1 auto;
                    min-width: 0; /* مهم برای truncation در فلکس */
                    overflow: hidden;
                }

                .story-title {
                    display: inline-block;
                    font-size: 17px;
                    font-weight: 600;
                    color: #f1f3f4;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .story-actions {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex: 0 0 auto;
                }


                .btn-delete {
                    background:rgba(40, 40, 55, 0.7);
                    border: none;
                    color: #fff;
                    font-size: 18px;

                    padding: 8px 12px;
                    cursor: pointer;

                    flex-shrink: 0;
                    line-height: 1;
                }

                .btn-delete:hover {

                    transform: scale(1.06);
                    box-shadow: 0 10px 24px rgba(255,71,87,0.18);
                }

                .btn-delete:active {
                    transform: scale(0.98);
                }

                /* واکنش‌گرایی ساده برای صفحه‌های کوچک */
                @media (max-width: 540px) {
                    .story-item {
                        padding: 10px;
                        gap: 10px;
                    }

                    .story-video {
                        width: 120px;
                        height: 70px;
                    }

                    .story-cover {
                        width: 72px;
                        height: 72px;
                    }

                    .story-title {
                        font-size: 15px;
                    }
                }
            </style>

            {{$stories->links('layouts.admin.pagination.pagination')}}
        </section>





    </form>




</div>
