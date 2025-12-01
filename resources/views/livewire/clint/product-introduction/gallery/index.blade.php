<div class="gallery">
    @if($coverImage)
        <img
            src="{{ asset($coverImage->path) }}"
            alt="{{ $coverImage->product->name ?? 'Product Cover' }}"
            class="main"
        >
    @endif

    <div class="thumbs">
        @foreach($thumbnails as $thumb)
            <img
                src="{{ asset($thumb->path) }}"
                alt="{{ $thumb->product->name ?? 'Thumbnail' }}"
                class="thumb cursor-pointer {{ $coverImage && $coverImage->id === $thumb->id ? 'ring-2 ring-blue-500' : '' }}"
                wire:click="setCoverImage({{ $thumb->id }})"
            >
        @endforeach
    </div>
</div>
