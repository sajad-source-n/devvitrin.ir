<div class="story-section">
    <div class="stories-grid">
        @foreach($stories as $index => $story)
            <div class="story-item">
                <img
                    src="{{ asset($story->cover_path) }}"
                    alt="{{ $story->title }}"
                    wire:click="open({{ $story->id }})"
                >
                <span>{{ $story->title }}</span>
            </div>

            @if($openStoryId === $story->id)
                <div class="video-modal" wire:click.self="close">

                    <video
                        id="video-{{ $index }}"
                        controls
                        autoplay
                        class="video-clean"
                    >
                        <source src="{{ asset($story->video_path) }}" type="video/mp4">
                        مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.
                    </video>
                </div>
            @endif
        @endforeach
    </div>

    <script>
        window.addEventListener('story-opened', event => {
            document.body.style.overflow = 'hidden';
            const video = document.getElementById(`video-${event.detail.id - 1}`);
            if (video) video.play();
        });

        window.addEventListener('story-closed', () => {
            document.body.style.overflow = 'auto';
            document.querySelectorAll('video').forEach(v => v.pause());
        });
    </script>


    <style>
        .video-modal {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(6px);
            z-index: 9999;
            transition: opacity 0.3s ease-in-out;
            overflow: hidden;
        }

        .video-clean {
            max-width: 90%;
            max-height: 80vh;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            outline: none;
        }

        @media (max-width: 768px) {
            .video-clean {
                width: 95%;
                height: auto;
            }

        }

        :root {
            --story-bg: transparent;
        }

        body.dark-mode {
            --story-bg: transparent;
        }

        .story-section {
            margin: 25px auto;
            padding: 15px 0 10px;
            background: var(--story-bg);
        }

        .stories-grid {
            display: flex;
            gap: 18px;
            padding: 0 18px;
            flex-wrap: nowrap;
        }

        .stories-grid::-webkit-scrollbar {
            display: none;
        }

        .story-item {
            flex: 0 0 auto;
            width: 82px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease, filter 0.3s ease;
            position: relative;
            transform-origin: center bottom;
            top: 15px;
        }

        .story-item img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            padding: 3px;
            object-fit: cover;
            background: var(--bg-light);
            background-image: linear-gradient(var(--bg-light), var(--bg-light)),
            linear-gradient(135deg, #ff4d4d, #ff9a00, #ffd500, #00e0ff, #007bff);
            background-origin: border-box;
            background-clip: content-box, border-box;
            transition: transform 0.35s ease, box-shadow 0.35s ease, filter 0.35s ease;
        }

        .story-item span {
            display: block;
            font-size: 0.82rem;
            margin-top: 7px;
            color: var(--text-dark);
            font-weight: 500;
            letter-spacing: -0.2px;
            height: 35px;
        }

        .story-item:hover {
            transform: translateY(-6px);
        }

        .story-item:hover img {
            transform: scale(1.08);
            box-shadow: 0 8px 20px rgba(255, 77, 77, 0.4);
            filter: brightness(1.1);
        }

        body.dark-mode .story-item img {
            background-image: linear-gradient(#1f1f1f, #1f1f1f),
            linear-gradient(135deg, #00b7ff, #007bff, #0047ff);
        }

        body.dark-mode .story-item:hover img {
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.5);
            filter: brightness(1.15);
        }

        body.dark-mode .story-item span {
            color: #e8f1ff;
        }
    </style>
</div>
