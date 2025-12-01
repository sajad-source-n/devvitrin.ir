<?php

namespace App\Livewire\Clint\ProductIntroduction\Gallery;

use Livewire\Component;

class Index extends Component
{
    public $images;     // از parent گرفته میشه
    public $coverImage; // برای عکس کاور
    public $thumbnails;

    public function setCoverImage($imageId)
    {
        $selectedImage = $this->images->firstWhere('id', $imageId);

        if ($selectedImage) {
            // مسیر فعلی عکس
            $path = $selectedImage->path;

            // جایگزینی اندازه در مسیر (small یا medium → large)
            $largePath = preg_replace('/\/(small|medium)\//', '/large/', $path);

            // ساخت آبجکت جدید برای coverImage
            $this->coverImage = (object)[
                'id' => $selectedImage->id,
                'path' => $largePath,
                'is_cover' => true,
                'product_id' => $selectedImage->product_id,
            ];
        }
    }


    public function mount($images)
    {
        $this->images = $images;

        // پیدا کردن عکسی که is_cover = true داره
        $this->coverImage = $images->where('is_cover', true)->first();
        $this->thumbnails = $this->images->where('size', 'small');
    }

    public function render()
    {
        return view('livewire.clint.product-introduction.gallery.index', [
            'coverImage' => $this->coverImage,
        ])->layout('layouts.client.app');
    }
}
